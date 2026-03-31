<?php

namespace App\Http\Controllers;

use App\Models\UserAddress;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class Profilcontroller extends Controller
{
    public function show(Request $request)
    {
        $user      = $request->user();
        $addresses = $user->addresses()->orderByDesc('is_default')->orderBy('created_at')->get();

        return Inertia::render('Profil', [
            'addresses' => $addresses,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'first_name'         => 'required|string|max:100',
            'last_name'          => 'required|string|max:100',
            'email'              => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone_number'       => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
            'preferred_language' => 'required|in:FR,EN',
            'preferred_currency' => 'required|in:XOF,USD,EUR,GHS,NGN,KES,MAD,DZD,TND',
        ]);

        $user->update($validated);

        return back()->with('status', 'profile_updated');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user = $request->user();

        if ($user->avatar_url) {
            Storage::disk('public')->delete($user->avatar_url);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar_url' => $path]);

        return back()->with('status', 'avatar_updated');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status', 'password_updated');
    }

    // ─── Adresses ──────────────────────────────────────────────────────────────

    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'label'          => 'nullable|string|max:50',
            'full_name'      => 'required|string|max:200',
            'phone'          => 'nullable|string|max:20',
            'street_line1'   => 'required|string|max:500',
            'street_line2'   => 'nullable|string|max:500',
            'city'           => 'required|string|max:100',
            'state_province' => 'nullable|string|max:100',
            'postal_code'    => 'nullable|string|max:20',
            'country_code'   => 'required|string|size:2',
            'is_default'     => 'boolean',
        ]);

        $user = $request->user();

        if (!empty($validated['is_default'])) {
            $user->addresses()->update(['is_default' => false]);
        }

        if ($user->addresses()->count() === 0) {
            $validated['is_default'] = true;
        }

        $user->addresses()->create($validated);

        return back()->with('status', 'address_added');
    }

    public function updateAddress(Request $request, UserAddress $address)
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'label'          => 'nullable|string|max:50',
            'full_name'      => 'required|string|max:200',
            'phone'          => 'nullable|string|max:20',
            'street_line1'   => 'required|string|max:500',
            'street_line2'   => 'nullable|string|max:500',
            'city'           => 'required|string|max:100',
            'state_province' => 'nullable|string|max:100',
            'postal_code'    => 'nullable|string|max:20',
            'country_code'   => 'required|string|size:2',
            'is_default'     => 'boolean',
        ]);

        if (!empty($validated['is_default'])) {
            $request->user()->addresses()->update(['is_default' => false]);
        }

        $address->update($validated);

        return back()->with('status', 'address_updated');
    }

    public function destroyAddress(Request $request, UserAddress $address)
    {
        abort_if($address->user_id !== $request->user()->id, 403);
        $address->delete();
        return back()->with('status', 'address_deleted');
    }

    public function setDefaultAddress(Request $request, UserAddress $address)
    {
        abort_if($address->user_id !== $request->user()->id, 403);
        $request->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);
        return back()->with('status', 'address_default_set');
    }

    // ─── 2FA ───────────────────────────────────────────────────────────────────

    public function enableTwoFactor(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $user = $request->user();

        if (! $user->phone_number) {
            return back()->withErrors(['2fa' => 'Aucun numéro de téléphone renseigné.']);
        }

        $twoFactor->generateAndSend($user);

        return back()->with('status', '2fa_code_sent');
    }

    public function confirmTwoFactor(Request $request, TwoFactorService $twoFactor): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6', 'regex:/^\d{6}$/'],
        ]);

        $user = $request->user();

        if (! $twoFactor->verify($user, $request->code)) {
            return back()->withErrors(['2fa_code' => __('auth.two_factor_failed')]);
        }

        $user->update(['two_factor_enabled' => true]);

        return back()->with('status', '2fa_enabled');
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $request->user()->update(['two_factor_enabled' => false]);

        return back()->with('status', '2fa_disabled');
    }
}
