<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    protected string $token;
    protected string $baseUrl = 'https://api.fonnte.com';

    public function __construct()
    {
        $this->token = config('fonnte.token', '');
    }

    /**
     * Send a WhatsApp message via Fonnte API.
     */
    public function sendMessage(string $phone, string $message): array
    {
        if (empty($this->token)) {
            Log::warning('Fonnte token is not configured.');
            return [
                'success' => false,
                'message' => 'Fonnte token belum dikonfigurasi.',
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->post("{$this->baseUrl}/send", [
                'target' => $this->formatPhone($phone),
                'message' => $message,
                'countryCode' => '62',
            ]);

            $data = $response->json();

            if ($response->successful() && ($data['status'] ?? false)) {
                Log::info("WhatsApp sent to {$phone}", $data);
                return [
                    'success' => true,
                    'message' => 'Pesan berhasil dikirim.',
                    'response' => $data,
                ];
            }

            Log::error("WhatsApp failed to {$phone}", $data ?? []);
            return [
                'success' => false,
                'message' => $data['reason'] ?? 'Gagal mengirim pesan.',
                'response' => $data,
            ];
        } catch (\Exception $e) {
            Log::error("WhatsApp exception to {$phone}: {$e->getMessage()}");
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Format phone number for Indonesian format.
     */
    protected function formatPhone(string $phone): string
    {
        // Remove spaces and dashes
        $phone = preg_replace('/[\s\-]/', '', $phone);

        // Convert 08xx to 628xx
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        // Add 62 prefix if not present
        if (!str_starts_with($phone, '62') && !str_starts_with($phone, '+62')) {
            $phone = '62' . $phone;
        }

        // Remove + prefix
        $phone = ltrim($phone, '+');

        return $phone;
    }
}
