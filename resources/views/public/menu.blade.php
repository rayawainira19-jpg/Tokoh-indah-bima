@extends('layouts.app')
@section('title', 'Menu')

@section('content')
<section class="container section">
    <h1>Daftar menu</h1>

    <form class="row g-2 mb-4" method="get">
        <div class="col-12 col-md-4"><input class="form-control" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama makanan"></div>
        <div class="col-6 col-md-2">
            <select class="form-select" name="category" aria-label="Kategori">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2"><input class="form-control" type="number" min="0" step="500" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="Harga maks."></div>
        <div class="col-6 col-md-2">
            <select class="form-select" name="sort" aria-label="Urutkan">
                @foreach(['name' => 'Nama A-Z', 'price_asc' => 'Termurah', 'price_desc' => 'Termahal', 'newest' => 'Terbaru', 'popular' => 'Terlaris'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['sort'] ?? 'name') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2 d-grid"><button class="btn btn-dark">Terapkan</button></div>
        <label class="col-12"><input type="checkbox" name="available" value="1" @checked($filters['available'] ?? false)> Hanya yang tersedia</label>
    </form>

    <div class="row g-4">
        @forelse($products as $product)
            <article class="col-6 col-lg-3 d-flex flex-column">
                <a href="{{ route('menu.show', $product) }}">@include('partials.photo')</a>
                <small class="text-secondary mt-2">{{ $product->category->name }}</small>
                <h2 class="h6 mb-1"><a href="{{ route('menu.show', $product) }}">{{ $product->name }}</a></h2>
                <p class="small text-secondary flex-grow-1">{{ \Illuminate\Support\Str::limit($product->description, 60) }}</p>
                <div class="d-flex justify-content-between mb-2">
                    <strong>@rupiah($product->price)</strong>
                    <small>{{ $product->isOrderable() ? 'Tersedia' : 'Habis' }}</small>
                </div>
                <form method="post" action="{{ route('cart.store', $product) }}" class="d-grid">
                    @csrf
                    <button class="btn btn-brick btn-sm" @disabled(! $product->isOrderable())>Tambah</button>
                </form>
            </article>
        @empty
            <p>Tidak ada menu yang cocok. <a href="{{ route('menu') }}">Hapus filter</a></p>
        @endforelse
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</section>
@endsection
