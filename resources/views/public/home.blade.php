@extends('layouts.app')

@section('content')
<section class="container hero row g-4 align-items-center mx-auto">
    <div class="col-lg-6">
        <p class="hero-status">{{ $store['is_open'] === '1' ? 'Warung sedang buka' : 'Warung sedang tutup' }} · {{ $store['opening_hours'] }}</p>
        <h1>{{ $store['tagline'] }}</h1>
        <p class="lead">{{ $store['description'] }}</p>
        <a href="{{ route('menu') }}" class="btn btn-brick btn-lg">Pesan Sekarang</a>
    </div>
    <div class="col-lg-6">
        @if($store['hero_image'])
            <img src="{{ \Illuminate\Support\Facades\Storage::url($store['hero_image']) }}" alt="Masakan {{ $store['name'] }}" class="hero-photo">
        @else
            <div class="hero-photo hero-board">
                <span>Hari ini ada</span>
                @foreach($favorites->take(4) as $item)<strong>{{ $item->name }}</strong>@endforeach
            </div>
        @endif
    </div>
</section>

<section class="container section">
    <h2>Menu favorit</h2>
    <div class="row">
        @forelse($favorites as $product)
            <div class="col-lg-6">
                <a class="price-row" href="{{ route('menu.show', $product) }}">
                    <span>{{ $product->name }}</span><i></i><strong>@rupiah($product->price)</strong>
                </a>
            </div>
        @empty
            <p>Menu favorit belum dipilih.</p>
        @endforelse
    </div>
</section>

<section class="container section">
    <h2>Kategori</h2>
    <div class="d-flex flex-wrap gap-2">
        @foreach($categories as $category)
            <a class="chip" href="{{ route('menu', ['category' => $category->slug]) }}">{{ $category->name }} <small>{{ $category->products_count }}</small></a>
        @endforeach
    </div>
</section>

@if($promotions->isNotEmpty())
<section class="container section">
    <h2>Promo berjalan</h2>
    @foreach($promotions as $promo)
        <div class="promo">
            <strong>{{ $promo->title }}</strong>
            <span>{{ $promo->description }}</span>
            <span>Kode <code>{{ $promo->code }}</code> · min. @rupiah($promo->min_order) · sampai {{ $promo->ends_at->format('d/m/Y') }}</span>
        </div>
    @endforeach
</section>
@endif

<section class="container section">
    <h2>Kenapa makan di sini</h2>
    <ul class="plain-list">
        @foreach(preg_split('/\R/', $store['advantages'], -1, PREG_SPLIT_NO_EMPTY) as $advantage)
            <li><i class="bi bi-check2"></i> {{ $advantage }}</li>
        @endforeach
    </ul>
</section>

@if($testimonials->isNotEmpty())
<section class="container section">
    <h2>Kata pelanggan</h2>
    <div class="row g-4">
        @foreach($testimonials as $review)
            <blockquote class="col-md-4 quote">
                <div aria-label="{{ $review->rating }} dari 5">{{ str_repeat('★', $review->rating) }}</div>
                <p>{{ $review->comment }}</p>
                <footer>{{ $review->user->name }}</footer>
            </blockquote>
        @endforeach
    </div>
</section>
@endif

<section class="container section">
    <h2>Lokasi &amp; kontak</h2>
    <p>{{ $store['address'] }}</p>
    @if($store['maps_url'])<a class="btn btn-outline-dark" href="{{ $store['maps_url'] }}" target="_blank" rel="noopener">Buka peta</a>@endif
    @if($store['whatsapp'])<a class="btn btn-brick" href="https://wa.me/{{ $store['whatsapp'] }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> Chat WhatsApp</a>@endif
</section>
@endsection
