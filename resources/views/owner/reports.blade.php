@extends('layouts.panel')
@section('title', request()->routeIs('owner.transactions') ? 'Riwayat Transaksi' : 'Laporan Penjualan')

@section('content')
<div class="d-print-none">
    <div class="d-flex flex-wrap gap-2 mb-2">
        <a class="chip" href="{{ route('owner.reports', ['from' => today()->toDateString(), 'to' => today()->toDateString()]) }}">Hari ini</a>
        <a class="chip" href="{{ route('owner.reports', ['from' => today()->startOfWeek()->toDateString(), 'to' => today()->toDateString()]) }}">Minggu ini</a>
        <a class="chip" href="{{ route('owner.reports', ['from' => today()->startOfMonth()->toDateString(), 'to' => today()->toDateString()]) }}">Bulan ini</a>
    </div>
    <form class="row g-2 mb-3" method="get" action="{{ route('owner.reports') }}">
        <label class="col-md-3">Dari<input class="form-control" type="date" name="from" value="{{ $from->toDateString() }}"></label>
        <label class="col-md-3">Sampai<input class="form-control" type="date" name="to" value="{{ $to->toDateString() }}"></label>
        <label class="col-md-3">Kelompokkan
            <select class="form-select" name="group">
                <option value="day" @selected($group === 'day')>Harian</option>
                <option value="week" @selected($group === 'week')>Mingguan</option>
                <option value="month" @selected($group === 'month')>Bulanan</option>
            </select>
        </label>
        <div class="col-md-3 d-flex align-items-end gap-2">
            <button class="btn btn-dark">Tampilkan</button>
            <a class="btn btn-outline-dark" href="{{ route('owner.reports.export', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}">CSV</a>
            <button class="btn btn-outline-dark" type="button" data-print>PDF</button>
        </div>
    </form>
</div>

<p>Periode {{ $from->format('d/m/Y') }} sampai {{ $to->format('d/m/Y') }}</p>
<div class="figures">
    <div><small>Total pendapatan</small><strong>@rupiah($transactions->sum('total'))</strong></div>
    <div><small>Total transaksi</small><strong>{{ $transactions->count() }}</strong></div>
    <div><small>Produk terlaku (unit)</small><strong>{{ $bestSellers->sum('sold') }}</strong></div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="sheet">
            <h2 class="h6">Diagram pendapatan setiap hari</h2>
            @php
                $maxPeriod = max(1, $periods->max('total'));
                $periodLabel = fn ($value) => strlen((string) $value) === 7
                    ? \Carbon\Carbon::createFromFormat('Y-m', $value)->format('m/Y')
                    : \Carbon\Carbon::parse($value)->format('d/m');
            @endphp
            @forelse($periods as $period)
                <div class="chart-h mb-2">
                    <div @class(['top' => $period['total'] === $periods->max('total')])>
                        <span title="{{ $periodLabel($period['period']) }}">{{ $periodLabel($period['period']) }}</span>
                        <span class="track"><span style="width: {{ max(4, round($period['total'] / $maxPeriod * 100)) }}%"></span></span>
                        <span class="val">{{ number_format($period['total'] / 1000, 0, ',', '.') }}rb <small>({{ $period['count'] }} trx)</small></span>
                    </div>
                </div>
            @empty
                <p class="mb-0">Tidak ada transaksi.</p>
            @endforelse
            <p class="chart-note mb-0">Batang terpanjang = pendapatan terbesar pada periode {{ ['day' => 'harian', 'week' => 'mingguan', 'month' => 'bulanan'][$group] }}.</p>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="sheet">
            <h2 class="h6">Diagram barang laku</h2>
            <p class="small text-secondary mb-2">Sepuluh produk paling banyak terjual pada periode ini</p>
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
                <p class="mb-0">Tidak ada data.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="sheet">
    <h2 class="h6">Ringkasan {{ ['day' => 'harian', 'week' => 'mingguan (tanggal Senin)', 'month' => 'bulanan'][$group] }}</h2>
    @forelse($periods as $period)
        <div class="d-flex justify-content-between"><span>{{ $periodLabel($period['period']) }} ({{ $period['count'] }} transaksi)</span><strong>@rupiah($period['total'])</strong></div>
    @empty
        <p class="mb-0">Tidak ada transaksi.</p>
    @endforelse
</div>

<h2 class="h5">Riwayat pembayaran</h2>
<div class="table-responsive sheet">
    <table class="table mb-0">
        <thead><tr><th>Invoice</th><th>Waktu</th><th>Kasir</th><th>Total</th><th></th></tr></thead>
        <tbody>
        @forelse($transactions as $trx)
            <tr>
                <td>{{ $trx->invoice_number }}</td><td>{{ $trx->paid_at->format('d/m/Y H:i') }}</td>
                <td>{{ $trx->cashier->name ?? '-' }}</td><td>@rupiah($trx->total)</td>
                <td class="d-print-none"><a href="{{ route('staff.transactions.receipt', $trx->order) }}">Struk</a></td>
            </tr>
        @empty
            <tr><td colspan="5">Tidak ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
