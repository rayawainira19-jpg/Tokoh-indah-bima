<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Throwable;

class EmailVerificationController extends Controller
{
    public function notice(Request $request)
    {
        return view('auth.verify-account', ['user' => $request->user()]);
    }

    public function verify(EmailVerificationRequest $request)
    {
        if (! $request->user()->hasVerifiedEmail()) {
            $request->fulfill();
        }

        return $request->user()->hasVerifiedPhone()
            ? redirect()->route($request->user()->homeRoute())->with('success', 'Email berhasil diverifikasi.')
            : redirect()->route('phone.notice')->with('success', 'Email berhasil diverifikasi. Lanjutkan verifikasi WhatsApp.');
    }

    public function resend(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return back()->with('success', 'Email akun ini sudah terverifikasi.');
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors(['email' => 'Email verifikasi belum dapat dikirim. Periksa pengaturan SMTP aplikasi.']);
        }

        return back()->with('success', 'Tautan verifikasi dikirim. Periksa kotak masuk dan folder spam.');
    }
}
