@extends('layouts.panel')
@section('title', 'Data Kasir')

@section('content')
<form method="post" action="{{ route('owner.cashiers.store') }}" class="sheet row g-2 mx-0">
    @csrf
    <div class="col-md-4"><input class="form-control" name="name" placeholder="Nama kasir" required></div>
    <div class="col-md-4"><input class="form-control" type="email" name="email" placeholder="Email login" required></div>
    <div class="col-md-3"><input class="form-control" type="password" name="password" placeholder="Password awal" required autocomplete="new-password"></div>
    <div class="col-md-1 d-grid"><button class="btn btn-brick">Tambah</button></div>
</form>
@forelse($cashiers as $cashier)
    <form method="post" action="{{ route('owner.cashiers.update', $cashier) }}" class="sheet row g-2 mx-0 align-items-center">
        @csrf @method('put')
        <div class="col-md-3"><input class="form-control" name="name" value="{{ $cashier->name }}" required aria-label="Nama kasir"></div>
        <div class="col-md-3"><input class="form-control" type="email" name="email" value="{{ $cashier->email }}" required aria-label="Email login"></div>
        <div class="col-md-3"><input class="form-control" type="password" name="password" placeholder="Password baru (opsional)" autocomplete="new-password" aria-label="Password baru"></div>
        <label class="col-md-2"><input type="checkbox" name="is_active" value="1" @checked($cashier->is_active)> Aktif</label>
        <div class="col-md-1 d-grid"><button class="btn btn-outline-dark">Simpan</button></div>
    </form>
@empty
    <p>Belum ada akun kasir.</p>
@endforelse
@endsection
