@extends('layouts.app')
@section('title', $order->code)

@section('content')
<section class="container section narrow" @if(! in_array($order->status, ['completed', 'cancelled'])) data-autorefresh="30" @endif>
    <h1 class="h3">Pesanan {{ $order->code }}</h1>

    @if($order->status !== 'cancelled')
        @php $steps = array_diff(array_keys(\App\Models\Order::STATUSES), ['cancelled']); $current = array_search($order->status, array_values($steps)); @endphp
        <ol class="steps">
            @foreach(array_values($steps) as $index => $step)
                <li @class(['done' => $index <= $current])>{{ \App\Models\Order::STATUSES[$step] }}</li>
            @endforeach
        </ol>
    @endif

    @include('partials.order-summary')

    @if($order->status === 'completed' && ! $order->testimonial)
        <form method="post" action="{{ route('orders.review', $order) }}" class="sheet">
            @csrf
            <h2 class="h5">Beri ulasan</h2>
            <select class="form-select mb-2" name="rating" aria-label="Nilai">
                @for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} bintang</option>@endfor
            </select>
            <textarea class="form-control mb-2" name="comment" required maxlength="500" placeholder="Bagaimana rasanya?"></textarea>
            <button class="btn btn-dark">Kirim ulasan</button>
        </form>
    @endif
    <a href="{{ route('orders.index') }}">Semua pesanan</a>
</section>
@endsection
