<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class FonnteWhatsApp
{
    public function sendVerificationCode(string $phone, string $code): bool
    {
        $token = (string) config('fonnte.token');

        if ($token === '') {
            return false;
        }

        try {
            $response = Http::asForm()
                ->withHeaders(['Authorization' => $token])
                ->timeout(20)
                ->post((string) config('fonnte.endpoint'), [
                    'target' => $phone,
                    'message' => "Kode verifikasi Waroeng Tegal Raya: {$code}. Kode berlaku 10 menit. Jangan berikan kode ini kepada siapa pun.",
                    'countryCode' => '62',
                ]);

            return $response->successful() && $response->json('status') === true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
