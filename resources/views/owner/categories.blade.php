@extends('layouts.panel')
@section('title', 'Kategori Produk')

@section('content')
<form method="post" action="{{ route('owner.categories.store') }}" class="row g-2 mb-3">
    @csrf
    <div class="col-md-6"><input class="form-control" name="name" placeholder="Nama kategori" required></div>
    <div class="col-md-3"><input class="form-control" type="number" min="0" name="sort_order" placeholder="Urutan"></div>
    <div class="col-md-3 d-grid"><button class="btn btn-brick">Tambah</button></div>
</form>
@foreach($categories as $category)
    <div class="sheet d-flex flex-wrap gap-2 align-items-center">
        <form method="post" action="{{ route('owner.categories.update', $category) }}" class="d-flex flex-wrap gap-2 me-auto">
            @csrf @method('put')
            <input class="form-control w-auto" name="name" value="{{ $category->name }}" required aria-label="Nama">
            <input class="form-control qty" type="number" min="0" name="sort_order" value="{{ $category->sort_order }}" aria-label="Urutan">
            <button class="btn btn-outline-dark">Simpan</button>
        </form>
        <small>{{ $category->products_count }} produk</small>
        <form method="post" action="{{ route('owner.categories.destroy', $category) }}" data-confirm="Hapus kategori ini?">
            @csrf @method('delete')<button class="btn btn-outline-danger">Hapus</button>
        </form>
    </div>
@endforeach
@endsection
