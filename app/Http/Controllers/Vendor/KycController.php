<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\StoreKyc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class KycController extends Controller
{
    public function show(Request $request)
    {
        $store = $request->user()->store;

        if (!$store) {
            return redirect()->route('vendor.store.create');
        }

        $kyc = $store->kyc;

        // Déjà approuvé → dashboard vendeur
        if ($kyc && $kyc->isApproved()) {
            return redirect()->route('vendor.vendor.dashboard');
        }

        // En attente de review ou rejeté → page de statut
        if ($kyc && ($kyc->isUnderReview() || $kyc->isRejected())) {
            return Inertia::render('Vendor/KycStatus', [
                'store' => $store->only('id', 'name', 'slug', 'status'),
                'kyc'   => $kyc->only('kyc_status', 'rejection_reason', 'submitted_at', 'reviewed_at'),
            ]);
        }

        // Formulaire (nouveau ou resoumission après rejet)
        return Inertia::render('Vendor/KycForm', [
            'store' => $store->only('id', 'name', 'slug'),
            'kyc'   => $kyc ? $kyc->only('business_name', 'business_type', 'registration_number', 'id_document_type') : null,
        ]);
    }

    public function submit(Request $request)
    {
        $store = $request->user()->store;

        if (!$store) {
            return redirect()->route('vendor.store.create');
        }

        $validated = $request->validate([
            'business_name'       => 'required|string|max:200',
            'business_type'       => 'required|in:individual,company,association',
            'registration_number' => 'nullable|string|max:100',
            'id_document_type'    => 'required|in:passport,national_id,driver_license',
            'id_document'         => 'required|file|mimes:jpeg,png,jpg,pdf|max:5120',
            'selfie'              => 'required|file|mimes:jpeg,png,jpg|max:3072',
            'payment_type'        => 'required|in:mobile_money,bank_account',
            'mm_provider'         => 'required_if:payment_type,mobile_money|nullable|string|max:50',
            'mm_number'           => 'required_if:payment_type,mobile_money|nullable|string|max:20',
            'mm_name'             => 'required_if:payment_type,mobile_money|nullable|string|max:100',
            'bank_name'           => 'required_if:payment_type,bank_account|nullable|string|max:100',
            'bank_account_number' => 'required_if:payment_type,bank_account|nullable|string|max:50',
            'bank_account_name'   => 'required_if:payment_type,bank_account|nullable|string|max:100',
            'bank_iban'           => 'nullable|string|max:34',
        ]);

        // Supprimer anciens fichiers si resoumission
        if ($store->kyc) {
            Storage::disk('local')->delete($store->kyc->id_document_url ?? '');
            Storage::disk('local')->delete($store->kyc->selfie_url ?? '');
        }

        $idDocPath  = $request->file('id_document')->store("kyc/{$store->id}", 'local');
        $selfiePath = $request->file('selfie')->store("kyc/{$store->id}", 'local');

        $mobileMoney = null;
        $bankAccount = null;

        if ($validated['payment_type'] === 'mobile_money') {
            $mobileMoney = [
                'provider' => $validated['mm_provider'],
                'number'   => $validated['mm_number'],
                'name'     => $validated['mm_name'],
            ];
        } else {
            $bankAccount = [
                'bank_name'      => $validated['bank_name'],
                'account_number' => $validated['bank_account_number'],
                'account_name'   => $validated['bank_account_name'],
                'iban'           => $validated['bank_iban'] ?? null,
            ];
        }

        $data = [
            'store_id'            => $store->id,
            'business_name'       => $validated['business_name'],
            'business_type'       => $validated['business_type'],
            'registration_number' => $validated['registration_number'] ?? null,
            'id_document_type'    => $validated['id_document_type'],
            'id_document_url'     => $idDocPath,
            'selfie_url'          => $selfiePath,
            'mobile_money_info'   => $mobileMoney,
            'bank_account_info'   => $bankAccount,
            'kyc_status'          => 'under_review',
            'submitted_at'        => now(),
            'rejection_reason'    => null,
            'reviewed_by'         => null,
            'reviewed_at'         => null,
        ];

        if ($store->kyc) {
            $store->kyc->update($data);
        } else {
            StoreKyc::create($data);
        }

        return redirect()->route('vendor.kyc')->with('status', 'kyc-submitted');
    }
}
