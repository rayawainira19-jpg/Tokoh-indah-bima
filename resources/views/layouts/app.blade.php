@extends('layouts.base')

@section('body')
<div class="awning"></div>
<nav class="navbar navbar-expand-lg site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('home') }}">{{ $store['name'] }}</a>
        <a class="btn btn-outline-dark btn-sm ms-auto me-2 order-lg-2" href="{{ route('cart.index') }}" aria-label="Keranjang">
            <i class="bi bi-basket2"></i> <span class="badge text-bg-danger">{{ $cartCount }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse order-lg-1" id="nav">
            <ul class="navbar-nav ms-auto me-lg-3">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('menu') }}">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang</a></li>
                @auth
                    @if(auth()->user()->role === 'customer')
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Pesanan Saya</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile') }}">Profil</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    @endif
                    <li class="nav-item">
                        <form method="post" action="{{ route('logout') }}">@csrf<button class="nav-link btn btn-link">Keluar</button></form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    <div class="container">@include('partials.alerts')</div>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container row g-4 mx-auto">
        <div class="col-md-5">
            <div class="brand text-white">{{ $store['name'] }}</div>
            <p class="mt-2 mb-0">{{ $store['tagline'] }}</p>
        </div>
        <div class="col-md-4">
            <strong>Alamat &amp; jam buka</strong>
            <p class="mb-0">{{ $store['address'] }}<br>{{ $store['opening_hours'] }}</p>
        </div>
        <div class="col-md-3">
            <strong>Hubungi kami</strong><br>
            @if($store['whatsapp'])
                <a href="https://wa.me/{{ $store['whatsapp'] }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> WhatsApp</a><br>
            @endif
            @if($store['maps_url'])
                <a href="{{ $store['maps_url'] }}" target="_blank" rel="noopener"><i class="bi bi-geo-alt"></i> Lihat lokasi</a>
            @endif
        </div>
    </div>
</footer>
@endsection
