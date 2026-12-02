@extends('layouts.panel')
@section('title', 'Promo')

@section('content')
<h2 class="h6">Promo baru</h2>
@include('owner.partials.promo-form', ['promo' => new \App\Models\Promotion(['is_active' => true, 'type' => 'percent'])])
<h2 class="h6 mt-4">Daftar promo</h2>
@forelse($promotions as $promo)
    @include('owner.partials.promo-form')
    <form method="post" action="{{ route('owner.promotions.destroy', $promo) }}" class="mb-3" data-confirm="Hapus promo {{ $promo->code }}?">
        @csrf @method('delete')<button class="btn btn-sm btn-outline-danger">Hapus {{ $promo->code }}</button>
    </form>
@empty
    <p>Belum ada promo.</p>
@endforelse
@endsection
