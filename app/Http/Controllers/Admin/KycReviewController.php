<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreKyc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class KycReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'under_review');
        $allowed = ['pending', 'under_review', 'approved', 'rejected', 'all'];

        if (!in_array($status, $allowed)) {
            $status = 'under_review';
        }

        $kycs = StoreKyc::with(['store:id,name,slug,owner_id,country_code,city', 'store.owner:id,first_name,last_name,email'])
            ->when($status !== 'all', fn($q) => $q->where('kyc_status', $status))
            ->orderByDesc('submitted_at')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Kyc/Index', [
            'kycs'          => $kycs,
            'currentStatus' => $status,
            'counts'        => [
                'pending'      => StoreKyc::where('kyc_status', 'pending')->count(),
                'under_review' => StoreKyc::where('kyc_status', 'under_review')->count(),
                'approved'     => StoreKyc::where('kyc_status', 'approved')->count(),
                'rejected'     => StoreKyc::where('kyc_status', 'rejected')->count(),
            ],
        ]);
    }

    public function show(StoreKyc $kyc)
    {
        $kyc->load([
            'store:id,name,slug,owner_id,country_code,city,phone_contact,email_contact',
            'store.owner:id,first_name,last_name,email,phone_number',
            'reviewer:id,first_name,last_name',
        ]);

        return Inertia::render('Admin/Kyc/Show', [
            'kyc'       => $kyc,
            'docUrl'    => route('admin.kyc.document', [$kyc, 'id_document']),
            'selfieUrl' => route('admin.kyc.document', [$kyc, 'selfie']),
        ]);
    }

    public function document(StoreKyc $kyc, string $type)
    {
        abort_unless(in_array($type, ['id_document', 'selfie']), 404);

        $path = $type === 'selfie' ? $kyc->selfie_url : $kyc->id_document_url;

        abort_unless($path && Storage::disk('local')->exists($path), 404);

        $fullPath = Storage::disk('local')->path($path);

        return response()->file($fullPath);
    }

    public function approve(Request $request, StoreKyc $kyc)
    {
        $kyc->update([
            'kyc_status'       => 'approved',
            'reviewed_by'      => $request->user()->id,
            'reviewed_at'      => now(),
            'rejection_reason' => null,
        ]);

        $kyc->store->update(['status' => 'active']);

        return redirect()->route('admin.kyc.index')->with('status', 'kyc-approved');
    }

    public function reject(Request $request, StoreKyc $kyc)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $kyc->update([
            'kyc_status'       => 'rejected',
            'reviewed_by'      => $request->user()->id,
            'reviewed_at'      => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        return redirect()->route('admin.kyc.index')->with('status', 'kyc-rejected');
    }
}
