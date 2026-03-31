<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorController extends Controller
{
    public function __construct(private TwoFactorService $twoFactor) {}

    /**
     * Affiche la page de saisie du code OTP.
     */
    public function show(): Response|RedirectResponse
    {
        if (! session()->has('pending_2fa_user_id')) {
            return redirect()->route('login');
        }

        return Inertia::render('Auth/TwoFactor', [
            'status' => session('status'),
        ]);
    }

    /**
     * Vérifie le code OTP et connecte l'utilisateur.
     */
    public function store(Request $request): RedirectResponse
    {
        if (! session()->has('pending_2fa_user_id')) {
            return redirect()->route('login');
        }

        $request->validate([
            'code' => ['required', 'string', 'size:6', 'regex:/^\d{6}$/'],
        ]);

        $user = User::find(session('pending_2fa_user_id'));

        if (! $user || ! $this->twoFactor->verify($user, $request->code)) {
            return back()->withErrors(['code' => trans('auth.two_factor_failed')]);
        }

        $remember = session('pending_2fa_remember', false);

        session()->forget(['pending_2fa_user_id', 'pending_2fa_remember']);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        if ($user->isAdmin() || $user->isModerator()) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        return redirect()->intended(route('Home', absolute: false));
    }

    /**
     * Renvoie un nouveau code OTP par SMS.
     */
    public function resend(Request $request): RedirectResponse
    {
        if (! session()->has('pending_2fa_user_id')) {
            return redirect()->route('login');
        }

        $user = User::find(session('pending_2fa_user_id'));

        if ($user) {
            $this->twoFactor->generateAndSend($user);
        }

        return back()->with('status', 'code-resent');
    }
}
