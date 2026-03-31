<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoyaltyAccount;
use App\Models\OauthAccount;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirect(string $provider): RedirectResponse
    {
        $this->validateProvider($provider);

        return Socialite::driver($provider)->stateless()->redirect();
    }

    public function callback(string $provider): RedirectResponse
    {
        $this->validateProvider($provider);

        $socialUser = Socialite::driver($provider)->stateless()->user();

        // 1. Cherche un compte OAuth existant
        $oauthAccount = OauthAccount::where('provider', $provider)
            ->where('provider_user_id', $socialUser->getId())
            ->with('user')
            ->first();

        if ($oauthAccount) {
            // Met à jour les tokens
            $oauthAccount->update([
                'access_token'  => $socialUser->token,
                'refresh_token' => $socialUser->refreshToken,
                'expires_at'    => $socialUser->expiresIn
                    ? now()->addSeconds($socialUser->expiresIn)
                    : null,
            ]);
            $user = $oauthAccount->user;
        } else {
            // 2. Cherche un utilisateur existant par email
            $user = $socialUser->getEmail()
                ? User::where('email', $socialUser->getEmail())->first()
                : null;

            if (! $user) {
                // 3. Crée le compte utilisateur
                $nameParts = explode(' ', $socialUser->getName() ?? 'Utilisateur', 2);
                $user = User::create([
                    'email'      => $socialUser->getEmail(),
                    'first_name' => $nameParts[0],
                    'last_name'  => $nameParts[1] ?? null,
                    'avatar_url' => $socialUser->getAvatar(),
                    'role'       => 'buyer',
                    'status'     => 'active',
                    'password'   => bcrypt(Str::random(24)),
                ]);

                // Crée le compte fidélité
                LoyaltyAccount::create([
                    'user_id'       => $user->id,
                    'referral_code' => strtoupper(Str::random(8)),
                ]);
            }

            // 4. Lie le compte OAuth
            OauthAccount::create([
                'user_id'          => $user->id,
                'provider'         => $provider,
                'provider_user_id' => $socialUser->getId(),
                'access_token'     => $socialUser->token,
                'refresh_token'    => $socialUser->refreshToken,
                'expires_at'       => $socialUser->expiresIn
                    ? now()->addSeconds($socialUser->expiresIn)
                    : null,
                'created_at'       => now(),
            ]);
        }

        // Met à jour avatar si absent
        if (!$user->avatar_url && $socialUser->getAvatar()) {
            $user->update(['avatar_url' => $socialUser->getAvatar()]);
        }

        Auth::login($user, true);

        return redirect(route('Home'));
    }

    private function validateProvider(string $provider): void
    {
        abort_unless(in_array($provider, ['google', 'facebook']), 404);
    }
}
