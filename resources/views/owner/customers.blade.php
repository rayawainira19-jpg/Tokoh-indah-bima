@extends('layouts.panel')
@section('title', 'Data Pelanggan')

@section('content')
<div class="table-responsive sheet">
    <table class="table mb-0">
        <thead><tr><th>Nama</th><th>Email</th><th>WhatsApp</th><th>Pesanan</th></tr></thead>
        <tbody>
        @forelse($customers as $customer)
            <tr><td>{{ $customer->name }}</td><td>{{ $customer->email }}</td><td>{{ $customer->phone }}</td><td>{{ $customer->orders_count }}</td></tr>
        @empty
            <tr><td colspan="4">Belum ada pelanggan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $customers->links() }}
@endsection
