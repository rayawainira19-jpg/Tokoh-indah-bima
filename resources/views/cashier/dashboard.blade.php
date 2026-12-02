@extends('layouts.panel')
@section('title', 'Dashboard Kasir')

@section('content')
<div class="figures">
    <div><small>Transaksi saya hari ini</small><strong>{{ $todayCount }}</strong></div>
    <div><small>Uang masuk hari ini</small><strong>@rupiah($todayTotal)</strong></div>
    <div><small>Transaksi berjalan</small><strong>{{ $incoming->count() }}</strong></div>
</div>
<a class="btn btn-brick btn-lg mb-3" href="{{ route('cashier.pos') }}">+ Transaksi Baru</a>
<h2 class="h5">Transaksi yang sedang diproses</h2>
<div data-autorefresh="30">
    @include('partials.order-table', ['orders' => $incoming])
</div>
@endsection
