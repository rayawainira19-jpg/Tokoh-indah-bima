@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<section class="container section narrow">
    <h1>Riwayat pesanan</h1>
    @forelse($orders as $order)
        <a class="sheet d-flex justify-content-between" href="{{ route('orders.show', $order) }}">
            <span><strong>{{ $order->code }}</strong><br><small>{{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->serviceLabel() }}</small></span>
            <span class="text-end">@rupiah($order->total)<br><span class="status status-{{ $order->status }}">{{ $order->statusLabel() }}</span></span>
        </a>
    @empty
        <p>Belum ada pesanan. <a href="{{ route('menu') }}">Pesan sekarang</a></p>
    @endforelse
    {{ $orders->links() }}
</section>
@endsection
