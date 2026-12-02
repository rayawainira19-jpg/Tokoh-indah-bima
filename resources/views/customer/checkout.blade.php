@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<section class="container section row g-4 mx-auto">
    <form class="col-lg-7" method="post" action="{{ route('checkout.store') }}">
        @csrf
        <h1>Checkout</h1>
        <label class="form-label w-100">Nama pelanggan
            <input class="form-control" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required maxlength="100">
        </label>
        <label class="form-label w-100">Nomor WhatsApp
            <input class="form-control" name="phone" inputmode="tel" value="{{ old('phone', auth()->user()->phone) }}" required placeholder="08xxxxxxxxxx">
        </label>
        <label class="form-label w-100">Jenis layanan
            <select class="form-select" name="service_type" data-service>
                @foreach(\App\Models\Order::SERVICES as $value => $label)
                    <option value="{{ $value }}" @selected(old('service_type', 'takeaway') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label class="form-label w-100" data-show="dine_in">Nomor meja
            <select class="form-select" name="dining_table_id">
                <option value="">Pilih meja</option>
                @foreach($tables as $table)
                    <option value="{{ $table->id }}" @selected((string) old('dining_table_id') === (string) $table->id)>Meja {{ $table->number }}</option>
                @endforeach
            </select>
        </label>
        <div data-show="delivery">
            @if($addresses->isNotEmpty())
                <label class="form-label w-100">Alamat tersimpan
                    <select class="form-select" data-fill-address>
                        <option value="">Ketik alamat baru</option>
                        @foreach($addresses as $address)<option value="{{ $address->address }}">{{ $address->label }}</option>@endforeach
                    </select>
                </label>
            @endif
            <label class="form-label w-100">Alamat pengantaran
                <textarea class="form-control" name="address" id="address" maxlength="500">{{ old('address') }}</textarea>
            </label>
        </div>
        <label class="form-label w-100">Catatan pesanan
            <textarea class="form-control" name="note" maxlength="500">{{ old('note') }}</textarea>
        </label>
        <label class="form-label w-100">Kode promo (opsional)
            <input class="form-control" name="promo_code" value="{{ old('promo_code') }}">
        </label>
        <button class="btn btn-brick w-100">Kirim pesanan</button>
    </form>

    <aside class="col-lg-5">
        <div class="sheet">
            <h2 class="h5">Daftar menu</h2>
            @foreach($lines as $line)
                <div class="d-flex justify-content-between"><span>{{ $line->quantity }}× {{ $line->product->name }}</span><span>@rupiah($line->subtotal)</span></div>
            @endforeach
            <div class="total-row"><span>Subtotal</span><strong>@rupiah($subtotal)</strong></div>
            <div data-show="delivery" class="d-flex justify-content-between"><span>Ongkos antar</span><span>@rupiah($store['delivery_fee'])</span></div>
            <p class="small text-secondary mb-0">Pembayaran tunai ke kasir atau saat pesanan diantar. Total akhir (setelah promo) tampil di halaman pesanan.</p>
        </div>
    </aside>
</section>
@endsection
