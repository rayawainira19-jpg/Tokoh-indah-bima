@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
<section class="container section auth">
    <h1>Daftar pelanggan</h1>
    <p class="text-muted">Gunakan email yang dapat dibuka dan nomor WhatsApp aktif. Keduanya akan diverifikasi sebelum MOE dapat memesan.</p>
    <form method="post" action="{{ route('register') }}">
        @csrf
        <label class="form-label w-100">Nama<input class="form-control" name="name" value="{{ old('name') }}" required></label>
        <label class="form-label w-100">Email<input class="form-control" type="email" name="email" value="{{ old('email') }}" required></label>
        <label class="form-label w-100">Nomor WhatsApp<input class="form-control" name="phone" value="{{ old('phone') }}" inputmode="tel" required placeholder="08xxxxxxxxxx atau 628xxxxxxxxxx"></label>
        <label class="form-label w-100">Password (min. 8 karakter)<input class="form-control" type="password" name="password" required autocomplete="new-password"></label>
        <label class="form-label w-100">Ulangi password<input class="form-control" type="password" name="password_confirmation" required autocomplete="new-password"></label>
        <button class="btn btn-brick w-100">Buat akun</button>
    </form>
</section>
@endsection
