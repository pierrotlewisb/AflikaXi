<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreKyc;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users'    => User::count(),
            'total_vendors'  => Store::count(),
            'total_products' => Product::count(),
            'kyc_pending'    => StoreKyc::where('kyc_status', 'pending')->count(),
            'kyc_review'     => StoreKyc::where('kyc_status', 'under_review')->count(),
            'kyc_approved'   => StoreKyc::where('kyc_status', 'approved')->count(),
            'kyc_rejected'   => StoreKyc::where('kyc_status', 'rejected')->count(),
        ];

        $recentKycs = StoreKyc::with(['store.owner'])
            ->latest('submitted_at')
            ->limit(5)
            ->get()
            ->map(fn($k) => [
                'id'            => $k->id,
                'store_name'    => $k->store?->name,
                'owner_name'    => trim(($k->store?->owner?->first_name ?? '') . ' ' . ($k->store?->owner?->last_name ?? '')),
                'owner_email'   => $k->store?->owner?->email,
                'kyc_status'    => $k->kyc_status,
                'business_type' => $k->business_type,
                'submitted_at'  => $k->submitted_at?->toDateString(),
            ]);

        $recentUsers = User::latest()->limit(5)->get()->map(fn($u) => [
            'id'         => $u->id,
            'name'       => trim("{$u->first_name} {$u->last_name}"),
            'email'      => $u->email,
            'role'       => $u->role,
            'created_at' => $u->created_at->toDateString(),
        ]);

        return inertia('Admin/Dashboard', compact('stats', 'recentKycs', 'recentUsers'));
    }
}
