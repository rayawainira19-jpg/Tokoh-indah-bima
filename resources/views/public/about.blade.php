@extends('layouts.app')
@section('title', 'Tentang')

@section('content')
<section class="container section narrow">
    <h1>Tentang {{ $store['name'] }}</h1>
    <p>{{ $store['description'] }}</p>
    <h2>Jam operasional</h2>
    <p>{{ $store['opening_hours'] }}</p>
    <h2>Alamat</h2>
    <p>{{ $store['address'] }}</p>
</section>
@endsection
