<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();

        // Si le 2FA est activé et que l'utilisateur a un numéro de téléphone
        if ($user->two_factor_enabled && $user->phone_number) {
            Auth::logout();

            session([
                'pending_2fa_user_id' => $user->id,
                'pending_2fa_remember' => $request->boolean('remember'),
            ]);

            app(TwoFactorService::class)->generateAndSend($user);

            $request->session()->regenerate();

            return redirect()->route('two-factor.show');
        }

        $request->session()->regenerate();

        if($request->user()->isAdmin()) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }
        // dd('ici');
        return redirect()->intended(route('Home', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
