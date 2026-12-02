@extends('layouts.base')

@php
    $links = auth()->user()->role === 'owner'
        ? [
            ['owner.dashboard', 'speedometer2', 'Dashboard'],
            ['owner.products.index', 'basket3', 'Data Produk'],
            ['owner.categories.index', 'tags', 'Kategori'],
            ['owner.cashiers.index', 'person-badge', 'Data Kasir'],
            ['staff.transactions.index', 'receipt', 'Transaksi Berjalan'],
            ['owner.transactions', 'journal-text', 'Riwayat Transaksi'],
            ['owner.promotions.index', 'percent', 'Promo'],
            ['owner.reports', 'bar-chart', 'Laporan'],
            ['owner.settings', 'gear', 'Pengaturan'],
        ]
        : [
            ['cashier.dashboard', 'speedometer2', 'Dashboard'],
            ['cashier.pos', 'calculator', 'Transaksi Baru'],
            ['staff.transactions.index', 'receipt', 'Transaksi Berjalan'],
            ['cashier.history', 'clock-history', 'Riwayat Saya'],
            ['cashier.stock', 'box-seam', 'Stok Produk'],
        ];
@endphp

@section('body')
<div class="panel">
    <aside class="panel-side">
        <div class="brand text-white">{{ $store['name'] }}</div>
        <small class="d-block mb-3 opacity-75">{{ auth()->user()->name }} · {{ auth()->user()->role === 'owner' ? 'Pemilik' : 'Kasir' }}</small>
        <nav>
            @foreach($links as [$route, $icon, $label])
                <a href="{{ route($route) }}" @class(['active' => request()->routeIs($route)])><i class="bi bi-{{ $icon }}"></i> {{ $label }}</a>
            @endforeach
            <form method="post" action="{{ route('logout') }}">@csrf<button><i class="bi bi-box-arrow-right"></i> Keluar</button></form>
        </nav>
    </aside>
    <main class="panel-main">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h1 class="h3 mb-0">@yield('title')</h1>
            <span class="small text-secondary">{{ now()->format('d/m/Y H:i') }} WITA</span>
        </div>
        @include('partials.alerts')
        @yield('content')
    </main>
</div>
@endsection
