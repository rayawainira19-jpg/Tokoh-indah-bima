<?php

namespace App\Http\Controllers;

use App\Services\PhoneVerificationService;
use Illuminate\Http\Request;

class PhoneVerificationController extends Controller
{
    public function notice(Request $request)
    {
        return view('auth.verify-phone', ['user' => $request->user()]);
    }

    public function send(Request $request, PhoneVerificationService $verification)
    {
        $status = $verification->send($request->user());

        return match ($status) {
            'sent' => back()->with('success', 'Kode OTP dikirim melalui WhatsApp. Kode berlaku 10 menit.'),
            'cooldown' => back()->withErrors(['phone' => 'Tunggu 60 detik sebelum meminta kode baru.']),
            'already_verified' => redirect()->route(
                $request->user()->hasVerifiedEmail() ? $request->user()->homeRoute() : 'verification.notice'
            )->with('success', 'Nomor WhatsApp sudah terverifikasi.'),
            default => back()->withErrors(['phone' => 'Kode OTP gagal dikirim. Periksa nomor dan konfigurasi Fonnte, lalu coba lagi.']),
        };
    }

    public function verify(Request $request, PhoneVerificationService $verification)
    {
        $data = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $status = $verification->verify($request->user(), $data['code']);

        if ($status === 'verified') {
            $destination = $request->user()->hasVerifiedEmail()
                ? $request->user()->homeRoute()
                : 'verification.notice';

            return redirect()->route($destination)->with('success', 'Nomor WhatsApp berhasil diverifikasi.');
        }

        $message = match ($status) {
            'expired' => 'Kode OTP sudah kedaluwarsa. Minta kode baru.',
            'attempts_exceeded' => 'Batas percobaan habis. Minta kode OTP baru.',
            'missing' => 'Belum ada kode OTP aktif. Minta kode terlebih dahulu.',
            default => 'Kode OTP salah. Periksa kembali kode yang diterima.',
        };

        return back()->withErrors(['code' => $message])->withInput();
    }
}
