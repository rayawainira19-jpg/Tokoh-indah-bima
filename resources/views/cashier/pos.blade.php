@extends('layouts.panel')
@section('title', 'Transaksi Baru')

@section('content')
<form method="post" action="{{ route('cashier.pos.store') }}" class="row g-3" data-pos>
    @csrf
    <div class="col-xl-7">
        <input type="search" class="form-control mb-2" placeholder="Cari produk..." data-pos-search>
        @foreach($categories as $category)
            @if($category->products->isNotEmpty())
                <h2 class="h6 mt-3">{{ $category->name }}</h2>
                @foreach($category->products as $product)
                    <div class="pos-item" data-item data-name="{{ $product->name }}" data-price="{{ $product->price }}">
                        <div class="me-auto min-w-0">
                            {{ $product->name }}<br>
                            <small>@rupiah($product->price) · {{ $product->isOrderable() ? 'stok '.$product->stock : 'tidak tersedia' }}</small>
                        </div>
                        <button type="button" class="btn btn-outline-dark" data-step="-1" aria-label="Kurangi" @disabled(! $product->isOrderable())>−</button>
                        <input class="form-control qty" type="number" name="items[{{ $product->id }}]" value="{{ old('items.'.$product->id, 0) }}" min="0" max="{{ $product->isOrderable() ? min(99, $product->stock) : 0 }}" aria-label="Jumlah {{ $product->name }}">
                        <button type="button" class="btn btn-brand" data-step="1" aria-label="Tambah" @disabled(! $product->isOrderable())>+</button>
                    </div>
                @endforeach
            @endif
        @endforeach
    </div>

    <div class="col-xl-5">
        <div class="sheet sticky-xl-top">
            <h2 class="h5">Rincian Transaksi</h2>
            <div data-pos-lines></div>
            <div class="total-row"><span>Subtotal</span><strong data-pos-total>Rp0</strong></div>
            <label class="form-label w-100">Jenis layanan
                <select class="form-select" name="service_type">
                    <option value="pickup" @selected(old('service_type', 'pickup') === 'pickup')>Diambil di toko</option>
                    <option value="delivery" @selected(old('service_type') === 'delivery')>Diantar kurir</option>
                </select>
            </label>
            <label class="form-label w-100">Catatan internal (opsional)
                <input class="form-control" name="note" value="{{ old('note') }}" placeholder="Contoh: dibungkus kado">
            </label>
            <label class="form-label w-100">Kode promo (opsional)
                <input class="form-control" name="promo_code" value="{{ old('promo_code') }}">
            </label>
            <label class="form-label w-100">Uang diterima (tunai)
                <input class="form-control form-control-lg" type="number" name="amount_received" value="{{ old('amount_received') }}" min="0" required data-pos-received>
            </label>
            <div class="total-row"><span>Perkiraan kembalian</span><strong data-pos-change>Rp0</strong></div>
            <p class="small text-secondary">Total akhir, potongan promo, dan kembalian dihitung kembali oleh server.</p>
            <button class="btn btn-brand btn-lg w-100">Simpan Transaksi &amp; Cetak Struk</button>
        </div>
    </div>
</form>
@endsection
