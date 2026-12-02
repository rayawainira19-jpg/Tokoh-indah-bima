@extends('layouts.panel')
@section('title', 'Ketersediaan Produk')

@section('content')
<div class="table-responsive sheet">
    <table class="table mb-0">
        <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th></tr></thead>
        <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td><td>{{ $product->category->name }}</td><td>@rupiah($product->price)</td>
                <td>{{ $product->stock }}</td><td>{{ $product->isOrderable() ? 'Tersedia' : 'Habis' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $products->links() }}
@endsection
