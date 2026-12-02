@extends('layouts.panel')
@section('title', 'Transaksi '.$order->code)

@section('content')
<div class="row g-3">
    <div class="col-lg-7">@include('partials.order-summary')</div>
    <div class="col-lg-5">
        @if($order->nextStatuses())
            <div class="sheet">
                <h2 class="h6">Perbarui proses transaksi</h2>
                @foreach($order->nextStatuses() as $next)
                    <form class="d-inline" method="post" action="{{ route('staff.transactions.status', $order) }}">
                        @csrf @method('patch')
                        <input type="hidden" name="status" value="{{ $next }}">
                        <button class="btn btn-dark mb-1">{{ \App\Models\Order::STATUSES[$next] }}</button>
                    </form>
                @endforeach
            </div>
        @endif
        @if($order->transaction)
            <a class="btn btn-outline-dark" href="{{ route('staff.transactions.receipt', $order) }}">Lihat Struk</a>
        @endif
    </div>
</div>
@endsection
