@extends('layouts.app')
@section('title', 'Verifikasi WhatsApp')

@section('content')
<section class="container section auth">
    <h1>Verifikasi nomor WhatsApp</h1>
    <p>Kami menggunakan kode OTP untuk memastikan nomor telepon benar-benar dapat menerima pesan WhatsApp.</p>
    <p>Nomor akun: <strong>{{ $user->phone }}</strong></p>

    @if ($user->hasVerifiedPhone())
        <p class="text-success">Nomor WhatsApp sudah terverifikasi.</p>
        <a class="btn btn-brick w-100" href="{{ route($user->homeRoute()) }}">Lanjutkan</a>
    @else
        <p>Kode berlaku 10 menit dan maksimal dapat dicoba 5 kali.</p>
        <form method="post" action="{{ route('phone.verify') }}">
            @csrf
            <label class="form-label w-100">Kode OTP 6 digit
                <input class="form-control" name="code" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="one-time-code" required>
            </label>
            <button class="btn btn-brick w-100">Verifikasi nomor</button>
        </form>

        <form method="post" action="{{ route('phone.send') }}" class="mt-3">
            @csrf
            <button class="btn btn-outline-secondary w-100">Kirim / kirim ulang kode OTP</button>
        </form>
    @endif

    <p class="small text-muted mt-3">Data email atau nomor salah? <a href="{{ route('profile') }}">Perbarui data kontak di profil</a>.</p>
    <p class="small text-muted mt-3">Tidak menerima kode? Pastikan nomor benar, WhatsApp aktif, dan layanan Fonnte sudah dikonfigurasi.</p>
</section>
@endsection
