<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected string $gatewayUrl;
    protected string $token;
    protected string $schoolName;

    public function __construct()
    {
        $this->gatewayUrl = rtrim(config('services.traccar_sms.url', ''), '/');
        $this->token      = config('services.traccar_sms.token', '');
        $this->schoolName = config('app.school_name', 'Our School');
    }

    public function sendAbsenceAlert(string $phone, string $studentName, string $roll, string $className, string $date): array
    {
        $message = "Namaskar! Tapaaiko ward {$studentName} (Roll: {$roll}) {$className} ma {$date} ma ABSENT hunubhayo. Kripaya school ma samparka garnuhos. - {$this->schoolName}";
        return $this->send($phone, $message);
    }

    public function sendLateAlert(string $phone, string $studentName, string $roll, string $className, string $date): array
    {
        $message = "Namaskar! Tapaaiko ward {$studentName} (Roll: {$roll}) {$className} ma {$date} ma DHILO aaunubhayo. - {$this->schoolName}";
        return $this->send($phone, $message);
    }

    protected function send(string $phone, string $message): array
    {
        if (empty($this->gatewayUrl)) {
            return ['success' => false, 'error' => 'TRACCAR_SMS_URL not set in .env'];
        }

        $phone = $this->formatPhone($phone);

        try {
            $response = Http::timeout(20)
                ->withHeaders([
                    'Content-Type'  => 'application/json',
                    'Authorization' => $this->token,
                ])
                ->post($this->gatewayUrl . '/', [
                    'to'      => $phone,
                    'message' => $message,
                ]);

            if ($response->successful()) {
                Log::info("SMS sent to {$phone}");
                return ['success' => true, 'error' => null];
            }

            $error = 'HTTP ' . $response->status() . ': ' . $response->body();
            Log::warning("SMS failed to {$phone}: {$error}");
            return ['success' => false, 'error' => $error];

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('SMS connection error: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Cannot reach phone gateway. Is the phone on same WiFi?'];

        } catch (\Exception $e) {
            Log::error('SMS exception: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Format phone to international format +977XXXXXXXXXX
     * Input:  9801234567  /  9779801234567  /  +9779801234567
     * Output: +9779801234567
     */
    protected function formatPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (strlen($phone) === 10 && str_starts_with($phone, '9')) {
            return '+977' . $phone;
        }

        if (str_starts_with($phone, '977') && strlen($phone) === 13) {
            return '+' . $phone;
        }

        return '+' . $phone;
    }
}
