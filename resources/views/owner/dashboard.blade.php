@extends('layouts.panel')
@section('title', 'Dashboard Pemilik')

@section('content')
<div class="figures">
    <div><small>Total pendapatan</small><strong>@rupiah($revenue)</strong></div>
    <div><small>Total transaksi</small><strong>{{ $transactionCount }}</strong></div>
    <div><small>Transaksi hari ini</small><strong>{{ $transactionsToday }}</strong></div>
    <div><small>Jumlah produk</small><strong>{{ $productCount }}</strong></div>
    <div><small>Kasir aktif</small><strong>{{ $activeCashierCount }} / {{ $cashierCount }}</strong></div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="sheet">
            <h2 class="h6">Diagram pendapatan setiap hari</h2>
            <p class="small text-secondary mb-2">Tujuh hari terakhir · jumlah transaksi {{ $chart->sum('count') }}</p>
            @php $maxTotal = max(1, $chart->max('total')); @endphp
            <div class="chart">
                @foreach($chart as $point)
                    <div title="{{ $point['label'] }}: Rp{{ number_format($point['total'], 0, ',', '.') }}">
                        <small>{{ $point['total'] > 0 ? number_format($point['total'] / 1000, 0, ',', '.').'rb' : '-' }}</small>
                        <span @class(['alt' => $point['total'] === $chart->max('total') && $point['total'] > 0]) style="height: {{ round($point['total'] / $maxTotal * 130) }}px"></span>
                        <small>{{ $point['label'] }}</small>
                    </div>
                @endforeach
            </div>
            <p class="chart-note mb-0">Angka di atas batang = pendapatan hari itu (ribuan rupiah); batang tertinggi ditandai kuning.</p>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="sheet">
            <h2 class="h6">Diagram jumlah transaksi setiap hari</h2>
            @php $maxCount = max(1, $chart->max('count')); @endphp
            <div class="chart">
                @foreach($chart as $point)
                    <div title="{{ $point['label'] }}: {{ $point['count'] }} transaksi">
                        <small>{{ $point['count'] ?: '-' }}</small>
                        <span style="height: {{ round($point['count'] / $maxCount * 130) }}px"></span>
                        <small>{{ $point['label'] }}</small>
                    </div>
                @endforeach
            </div>
            <p class="chart-note mb-0">Angka di atas batang = banyaknya transaksi tunai yang selesai hari itu.</p>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="sheet">
            <h2 class="h6">Diagram barang laku</h2>
            <p class="small text-secondary mb-2">Lima produk yang paling banyak terjual (seluruh periode)</p>
            @php $maxSold = max(1, $bestSellers->max('sold')); @endphp
            @forelse($bestSellers as $item)
                <div class="chart-h mb-2">
                    <div @class(['top' => $loop->first])>
                        <span class="text-truncate" title="{{ $item->product_name }}">{{ $item->product_name }}</span>
                        <span class="track"><span style="width: {{ max(4, round($item->sold / $maxSold * 100)) }}%"></span></span>
                        <span class="val" title="Pendapatan Rp{{ number_format($item->revenue, 0, ',', '.') }}">{{ $item->sold }} buah</span>
                    </div>
                </div>
            @empty
                <p class="mb-0">Belum ada data penjualan.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="sheet">
            <h2 class="h6">Aktivitas pembayaran</h2>
            @forelse($activities as $transaction)
                <div>{{ $transaction->paid_at->format('d/m H:i') }} · {{ $transaction->cashier->name ?? '-' }} menerima @rupiah($transaction->total) ({{ $transaction->order->code }})</div>
            @empty
                <p class="mb-0">Belum ada aktivitas.</p>
            @endforelse
        </div>
    </div>
</div>

<h2 class="h5 mt-2">Transaksi terbaru</h2>
@include('partials.order-table', ['orders' => $latestOrders->load('transaction')])
@endsection
