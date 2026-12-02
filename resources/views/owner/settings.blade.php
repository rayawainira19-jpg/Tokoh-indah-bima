@extends('layouts.panel')
@section('title', 'Pengaturan Toko')

@section('content')
<form method="post" action="{{ route('owner.settings.update') }}" class="sheet narrow-form">
    @csrf @method('put')
    <h2 class="h6">Informasi toko</h2>
    <label class="form-label w-100">Nama toko
        <input class="form-control" name="name" value="{{ old('name', $settings['name']) }}" required>
    </label>
    <label class="form-label w-100">Alamat toko
        <textarea class="form-control" name="address" rows="2">{{ old('address', $settings['address']) }}</textarea>
    </label>
    <label class="form-label w-100">Jam operasional
        <input class="form-control" name="opening_hours" value="{{ old('opening_hours', $settings['opening_hours']) }}">
    </label>
    <button class="btn btn-brick">Simpan Pengaturan</button>
</form>

@endsection
