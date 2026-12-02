@extends('layouts.panel')
@section('title', 'Data Produk')

@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-brick" href="{{ route('owner.products.create') }}">Tambah produk</a>
    <form class="d-flex gap-2 ms-auto">
        <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk">
        <button class="btn btn-outline-dark">Cari</button>
    </form>
</div>
<div class="table-responsive sheet">
    <table class="table align-middle mb-0">
        <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $product->name }}@if($product->is_featured) <i class="bi bi-star-fill" title="Favorit"></i>@endif</td>
                <td>{{ $product->category->name }}</td>
                <td>@rupiah($product->price)</td>
                <td>{{ $product->stock }}</td>
                <td>{{ $product->isOrderable() ? 'Tersedia' : 'Tidak tersedia' }}</td>
                <td class="d-flex gap-1">
                    <a class="btn btn-sm btn-outline-dark" href="{{ route('owner.products.edit', $product) }}">Ubah</a>
                    <form method="post" action="{{ route('owner.products.destroy', $product) }}" data-confirm="Hapus {{ $product->name }}?">
                        @csrf @method('delete')<button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $products->links() }}
@endsection
