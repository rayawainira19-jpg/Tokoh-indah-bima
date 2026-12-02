@extends('layouts.panel')
@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
<form method="post" enctype="multipart/form-data" class="sheet narrow-form"
      action="{{ $product->exists ? route('owner.products.update', $product) : route('owner.products.store') }}">
    @csrf
    @if($product->exists) @method('put') @endif

    <label class="form-label w-100">Nama<input class="form-control" name="name" value="{{ old('name', $product->name) }}" required></label>
    <label class="form-label w-100">Kategori
        <select class="form-select" name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </label>
    <label class="form-label w-100">Deskripsi<textarea class="form-control" name="description">{{ old('description', $product->description) }}</textarea></label>
    <div class="row">
        <label class="form-label col-6">Harga (Rp)<input class="form-control" type="number" name="price" min="100" value="{{ old('price', $product->price) }}" required></label>
        <label class="form-label col-6">Stok<input class="form-control" type="number" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required></label>
    </div>
    <label class="d-block"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product->is_available))> Tersedia dijual</label>
    <label class="d-block mb-3"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Produk unggulan (tanda bintang pada daftar)</label>
    <label class="form-label w-100">Foto (JPG/PNG/WEBP, maks. 2 MB per foto)
        <input class="form-control" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
    </label>
    <button class="btn btn-brick">Simpan</button>
    <a class="btn btn-link" href="{{ route('owner.products.index') }}">Batal</a>
</form>

@if($product->exists && $product->images->isNotEmpty())
    <div class="d-flex flex-wrap gap-3">
        @foreach($product->images as $image)
            <form method="post" action="{{ route('owner.images.destroy', $image) }}" data-confirm="Hapus foto ini?">
                @csrf @method('delete')
                <img class="thumb d-block mb-1" src="{{ \Illuminate\Support\Facades\Storage::url($image->path) }}" alt="Foto {{ $product->name }}">
                <button class="btn btn-sm btn-outline-danger">Hapus foto</button>
            </form>
        @endforeach
    </div>
@endif
@endsection
