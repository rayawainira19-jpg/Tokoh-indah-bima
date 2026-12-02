@extends('layouts.app')
@section('title', $product->name)

@section('content')
<section class="container section row g-4 mx-auto">
    <div class="col-md-5">
        @include('partials.photo')
        @if($product->images->count() > 1)
            <div class="d-flex gap-2 mt-2">
                @foreach($product->images->skip(1) as $image)
                    <img class="thumb" src="{{ \Illuminate\Support\Facades\Storage::url($image->path) }}" alt="{{ $product->name }}">
                @endforeach
            </div>
        @endif
    </div>
    <div class="col-md-7">
        <small class="text-secondary">{{ $product->category->name }}</small>
        <h1>{{ $product->name }}</h1>
        <p class="h4">@rupiah($product->price)</p>
        <p>{{ $product->description }}</p>
        <p>{{ $product->isOrderable() ? "Tersedia ({$product->stock} porsi)" : 'Sedang habis' }}</p>
        @if($product->isOrderable())
            <form method="post" action="{{ route('cart.store', $product) }}" class="d-flex gap-2">
                @csrf
                <input class="form-control qty" type="number" name="quantity" value="1" min="1" max="{{ min(99, $product->stock) }}" aria-label="Jumlah">
                <button class="btn btn-brick">Tambah ke keranjang</button>
            </form>
        @endif
        <a class="d-inline-block mt-3" href="{{ route('menu') }}">Kembali ke menu</a>
    </div>
</section>
@endsection
