<?php

namespace App\Services;

use App\Models\TwoFactorCode;
use App\Models\User;

class TwoFactorService
{
    public function __construct(private SmsService $sms) {}

    /**
     * Génère un code OTP, le sauvegarde en DB, et envoie le SMS.
     * Retourne false si l'utilisateur n'a pas de numéro de téléphone.
     */
    public function generateAndSend(User $user): bool
    {
        if (! $user->phone_number) {
            return false;
        }

        // Supprime les anciens codes non utilisés
        TwoFactorCode::where('user_id', $user->id)
            ->whereNull('used_at')
            ->delete();

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        TwoFactorCode::create([
            'user_id'    => $user->id,
            'code'       => $code,
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
        ]);

        $message = __('sms.two_factor_code', ['code' => $code, 'app' => 'AflikaXi']);

        return $this->sms->send($user->phone_number, $message);
    }

    /**
     * Vérifie le code saisi par l'utilisateur.
     */
    public function verify(User $user, string $code): bool
    {
        $record = TwoFactorCode::where('user_id', $user->id)
            ->where('code', $code)
            ->whereNull('used_at')
            ->first();

        if (! $record || ! $record->isValid()) {
            return false;
        }

        $record->update(['used_at' => now()]);

        return true;
    }
}
