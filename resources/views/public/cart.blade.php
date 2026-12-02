@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<section class="container section narrow">
    <h1>Keranjang</h1>
    @forelse($lines as $line)
        <div class="sheet d-flex flex-wrap align-items-center gap-2">
            <div class="me-auto">
                <strong>{{ $line->product->name }}</strong><br>
                <small>@rupiah($line->product->price) × {{ $line->quantity }} = @rupiah($line->subtotal)</small>
            </div>
            <form method="post" action="{{ route('cart.update', $line->product) }}" class="d-flex gap-1">
                @csrf @method('patch')
                <input class="form-control form-control-sm qty" type="number" name="quantity" min="0" max="{{ min(99, $line->product->stock) }}" value="{{ $line->quantity }}" aria-label="Jumlah {{ $line->product->name }}">
                <button class="btn btn-sm btn-outline-dark">Ubah</button>
            </form>
            <form method="post" action="{{ route('cart.destroy', $line->product->id) }}">
                @csrf @method('delete')
                <button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
        </div>
    @empty
        <p>Keranjang masih kosong. <a href="{{ route('menu') }}">Lihat menu</a></p>
    @endforelse

    @if($lines->isNotEmpty())
        <div class="total-row"><span>Subtotal</span><strong>@rupiah($subtotal)</strong></div>
        <p class="small text-secondary">Ongkos antar dan potongan promo dihitung saat checkout.</p>
        <a class="btn btn-brick w-100" href="{{ route('checkout') }}">Lanjut ke checkout</a>
    @endif
</section>
@endsection
