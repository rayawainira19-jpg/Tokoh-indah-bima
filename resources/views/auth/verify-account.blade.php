@extends('layouts.app')
@section('title', 'Verifikasi Email')

@section('content')
<section class="container section auth">
    <h1>Verifikasi email</h1>
    <p>Untuk melindungi akun, MOE perlu membuktikan bahwa alamat email ini dapat diakses.</p>
    <p><strong>{{ $user->email }}</strong></p>

    @if ($user->hasVerifiedEmail())
        <p class="text-success">Email sudah terverifikasi.</p>
    @else
        <p>Kami mengirim tautan verifikasi ke email tersebut. Buka pesan dari Waroeng Tegal Raya, lalu tekan tautan verifikasi. Periksa juga folder spam/promosi.</p>
        <form method="post" action="{{ route('verification.send') }}">
            @csrf
            <button class="btn btn-brick w-100">Kirim ulang tautan verifikasi</button>
        </form>
    @endif

    <hr class="my-4">
    <p class="small text-muted mt-3">Email salah atau tidak bisa diakses? <a href="{{ route('profile') }}">Perbarui data kontak di profil</a>.</p>

    <p class="mb-1">Status verifikasi WhatsApp:</p>
    @if ($user->hasVerifiedPhone())
        <p class="text-success">Nomor {{ $user->phone }} sudah terverifikasi.</p>
    @else
        <p>Nomor {{ $user->phone }} belum terverifikasi.</p>
        <a class="btn btn-outline-secondary w-100" href="{{ route('phone.notice') }}">Lanjutkan verifikasi WhatsApp</a>
    @endif
</section>
@endsection
