@extends('layouts.app')
@section('title', 'Profil')

@section('content')
<section class="container section narrow">
    <h1>Profil saya</h1>
    <form method="post" action="{{ route('profile.update') }}" class="sheet">
        @csrf @method('put')
        <label class="form-label w-100">Nama<input class="form-control" name="name" value="{{ old('name', $user->name) }}" required></label>
        <label class="form-label w-100">Email<input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
        <label class="form-label w-100">Nomor WhatsApp<input class="form-control" name="phone" value="{{ old('phone', $user->phone) }}" inputmode="tel" required></label>
        <label class="form-label w-100">Password lama (wajib jika email/nomor diubah atau password diganti)<input class="form-control" type="password" name="current_password" autocomplete="current-password"></label>
        <label class="form-label w-100">Password baru<input class="form-control" type="password" name="password" autocomplete="new-password"></label>
        <label class="form-label w-100">Ulangi password baru<input class="form-control" type="password" name="password_confirmation" autocomplete="new-password"></label>
        <button class="btn btn-brick">Simpan</button>
    </form>

    @if ($user->hasVerifiedEmail() && $user->hasVerifiedPhone())
    <h2 class="h4 mt-4">Alamat pengantaran</h2>
    @foreach($user->addresses as $address)
        <div class="sheet d-flex justify-content-between align-items-center gap-2">
            <span><strong>{{ $address->label }}</strong><br>{{ $address->address }}</span>
            <form method="post" action="{{ route('addresses.destroy', $address) }}" data-confirm="Hapus alamat ini?">
                @csrf @method('delete')<button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
        </div>
    @endforeach
    <form method="post" action="{{ route('addresses.store') }}" class="row g-2">
        @csrf
        <div class="col-md-3"><input class="form-control" name="label" placeholder="Label (Rumah)" required></div>
        <div class="col-md-7"><input class="form-control" name="address" placeholder="Alamat lengkap" required></div>
        <div class="col-md-2 d-grid"><button class="btn btn-dark">Tambah</button></div>
    </form>
    @else
        <p class="text-muted mt-4">Alamat pengantaran dapat dikelola setelah email dan nomor WhatsApp terverifikasi.</p>
    @endif
</section>
@endsection
