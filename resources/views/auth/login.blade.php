@extends('layouts.base')
@section('title', 'Masuk')

@section('body')
<main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <section class="sheet auth w-100">
        <div class="text-center mb-4">
            <div class="brand">{{ $store['name'] }}</div>
            <h1 class="h4 mt-3 mb-1">Masuk ke Sistem Kasir</h1>
            <p class="text-secondary mb-0">Akses khusus Pemilik dan Kasir.</p>
        </div>
        @include('partials.alerts')
        <form method="post" action="{{ route('login') }}">
            @csrf
            <label class="form-label w-100">Email
                <input class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </label>
            <label class="form-label w-100">Password
                <input class="form-control" type="password" name="password" required autocomplete="current-password">
            </label>
            <label class="d-block mb-3"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button class="btn btn-brick w-100">Masuk</button>
        </form>
        <p class="small text-secondary text-center mt-3 mb-0">Aplikasi internal toko INDAH BIMA · Pemilik &amp; Kasir</p>
    </section>
</main>
@endsection
