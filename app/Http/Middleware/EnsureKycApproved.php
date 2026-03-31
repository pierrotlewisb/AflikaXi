<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKycApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user  = $request->user();
        $store = $user?->store;

        if (!$store || !$store->kyc || !$store->kyc->isApproved()) {
            return redirect()->route('vendor.kyc');
        }

        return $next($request);
    }
}
