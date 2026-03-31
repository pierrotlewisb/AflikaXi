<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Envoie un SMS au numéro donné.
     *
     * Driver configuré via SMS_DRIVER dans .env :
     *   - "log"           → logue le message (développement)
     *   - "africastalking" → Africa's Talking API (production Afrique de l'Ouest)
     *   - "vonage"        → Vonage (ex-Nexmo) API
     */
    public function send(string $to, string $message): bool
    {
        $driver = config('services.sms.driver', 'log');

        return match ($driver) {
            'africastalking' => $this->sendViaAfricasTalking($to, $message),
            'vonage'         => $this->sendViaVonage($to, $message),
            default          => $this->sendViaLog($to, $message),
        };
    }

    private function sendViaLog(string $to, string $message): bool
    {
        Log::channel('daily')->info("[SMS] To: {$to} | Message: {$message}");
        return true;
    }

    private function sendViaAfricasTalking(string $to, string $message): bool
    {
        $apiKey   = config('services.sms.africastalking.api_key');
        $username = config('services.sms.africastalking.username');
        $from     = config('services.sms.africastalking.sender', 'AflikaXi');

        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'apiKey' => $apiKey,
            'Accept' => 'application/json',
        ])->asForm()->post('https://api.africastalking.com/version1/messaging', [
            'username' => $username,
            'to'       => $to,
            'message'  => $message,
            'from'     => $from,
        ]);

        return $response->successful();
    }

    private function sendViaVonage(string $to, string $message): bool
    {
        $key    = config('services.sms.vonage.key');
        $secret = config('services.sms.vonage.secret');
        $from   = config('services.sms.vonage.from', 'AflikaXi');

        // Normalise le numéro (supprime le + initial)
        $to = ltrim($to, '+');

        $response = \Illuminate\Support\Facades\Http::post('https://rest.nexmo.com/sms/json', [
            'api_key'    => $key,
            'api_secret' => $secret,
            'to'         => $to,
            'from'       => $from,
            'text'       => $message,
        ]);

        $data = $response->json();
        return ($data['messages'][0]['status'] ?? '1') === '0';
    }
}
