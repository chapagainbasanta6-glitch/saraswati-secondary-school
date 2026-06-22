<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    /**
     * Dispatch an automated WhatsApp alert using the Fonnte API Engine.
     */
    public function send(string $phone, string $message): bool
    {
        if (empty(trim($phone))) {
            Log::warning('FonnteService: Empty phone number provided, skipping execution.');
            return false;
        }

        try {
            $formattedPhone = $this->formatPhone($phone);
            $token = config('services.fonnte.token');

            if (empty($token)) {
                Log::error('FonnteService: Missing Fonnte API Token config value.');
                return false;
            }

            $response = Http::timeout(15)
                ->withoutVerifying() // Fixes local SSL environment constraints (Windows/cURL)
                ->withHeaders([
                    'Authorization' => trim($token),
                ])
                ->post('https://api.fonnte.com/send', [
                    'target'      => $formattedPhone,
                    'message'     => $message,
                    'countryCode' => config('services.fonnte.country_code', '977'),
                ]);

            $body = $response->json();

            // Loose comparison handle to accommodate both strict booleans and truthy string signatures securely
            if ($response->successful() && isset($body['status']) && $body['status'] == true) {
                Log::info("FonnteService: Message successfully transmitted to {$formattedPhone}");
                return true;
            }

            Log::warning("FonnteService: API rejected request for {$formattedPhone}", ['response' => $body]);
            return false;

        } catch (\Exception $e) {
            Log::error("FonnteService: Exception caught for target {$phone}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Standardizes variant text layouts into clean international format targets (e.g., 97798XXXXXXXX).
     */
    public function formatPhone(string $phone): string
    {
        // Strip everything that isn't a base numeral digit
        $clean = preg_replace('/\D/', '', $phone);

        // If the number already starts with 977, strip it temporarily to check the core phone number length
        if (str_starts_with($clean, '977')) {
            $clean = substr($clean, 3);
        }

        // Clean any accidental leading zeros from standard local inputs (e.g., 098... or 01...)
        $clean = ltrim($clean, '0');

        // Prepend the standard Nepali international country code wrapper back onto the sanitized local digits
        return '977' . $clean;
    }
}
