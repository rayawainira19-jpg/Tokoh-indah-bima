@extends('layouts.panel')
@section('title', 'Struk Transaksi')

@section('content')
<div class="receipt">
    <div class="text-center">
        <strong>{{ $store['name'] }}</strong><br>{{ $store['address'] }}
    </div>
    <hr>
    {{ $order->transaction->invoice_number }}<br>
    {{ $order->transaction->paid_at->format('d/m/Y H:i') }}<br>
    Kasir: {{ $order->transaction->cashier->name ?? '-' }}<br>
    {{ $order->serviceLabel() }}
    <hr>
    @foreach($order->items as $item)
        <div>{{ $item->product_name }}</div>
        <div class="d-flex justify-content-between"><span>{{ $item->quantity }} × @rupiah($item->price)</span><span>@rupiah($item->subtotal)</span></div>
    @endforeach
    <hr>
    <div class="d-flex justify-content-between"><span>Subtotal</span><span>@rupiah($order->subtotal)</span></div>
    @if($order->discount)<div class="d-flex justify-content-between"><span>Potongan promo</span><span>-@rupiah($order->discount)</span></div>@endif
    <div class="d-flex justify-content-between"><strong>Total</strong><strong>@rupiah($order->total)</strong></div>
    <div class="d-flex justify-content-between"><span>Tunai</span><span>@rupiah($order->transaction->payment->amount_received)</span></div>
    <div class="d-flex justify-content-between"><span>Kembali</span><span>@rupiah($order->transaction->payment->change_amount)</span></div>
    <hr>
    <div class="text-center">Terima kasih.</div>
</div>
<div class="d-print-none mt-3 d-flex gap-2">
    <button class="btn btn-brick" type="button" data-print>Cetak / Simpan PDF</button>
    <a class="btn btn-outline-dark" href="{{ route('staff.transactions.show', $order) }}">Detail Transaksi</a>
</div>
@endsection
