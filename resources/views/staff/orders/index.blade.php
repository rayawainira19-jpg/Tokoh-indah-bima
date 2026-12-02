@extends('layouts.panel')
@section('title', 'Transaksi Berjalan')

@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a @class(['chip', 'active' => ! $status]) href="{{ route('staff.transactions.index') }}">Semua</a>
    @foreach(\App\Models\Order::STATUSES as $value => $label)
        <a @class(['chip', 'active' => $status === $value]) href="{{ route('staff.transactions.index', ['status' => $value]) }}">{{ $label }}</a>
    @endforeach
</div>
@include('partials.order-table')
{{ $orders->links() }}
@endsection
