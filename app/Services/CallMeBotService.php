<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CallMeBotService
{
    public function send(string $phone, string $apikey, string $message): bool
    {
        if (empty($phone) || empty($apikey)) {
            Log::warning("CallMeBot: missing phone or apikey for {$phone}");
            return false;
        }

        try {
            $res = Http::timeout(10)->get('https://api.callmebot.com/whatsapp.php', [
                'phone'  => $this->formatPhone($phone),
                'text'   => $message,
                'apikey' => $apikey,
            ]);

            if ($res->successful() && str_contains($res->body(), 'Message Queued')) {
                Log::info("WhatsApp sent to {$phone}");
                return true;
            }

            Log::warning("CallMeBot failed for {$phone}: " . $res->body());
            return false;

        } catch (\Exception $e) {
            Log::error("CallMeBot exception for {$phone}: " . $e->getMessage());
            return false;
        }
    }

    public function formatPhone(string $phone): string
    {
        $clean = preg_replace('/\D/', '', $phone);

        if (str_starts_with($clean, '977')) return '+' . $clean;
        if (str_starts_with($clean, '0'))  return '+977' . ltrim($clean, '0');
        if (strlen($clean) === 10)          return '+977' . $clean;

        return '+' . $clean;
    }
}
