@extends('layouts.panel')
@section('title', 'Riwayat Transaksi Saya')

@section('content')
<div class="table-responsive sheet">
    <table class="table align-middle mb-0">
        <thead><tr><th>Invoice</th><th>Waktu</th><th>Total</th><th>Diterima</th><th>Kembali</th><th></th></tr></thead>
        <tbody>
        @forelse($transactions as $transaction)
            <tr>
                <td>{{ $transaction->invoice_number }}</td>
                <td>{{ $transaction->paid_at->format('d/m/Y H:i') }}</td>
                <td>@rupiah($transaction->total)</td>
                <td>@rupiah($transaction->payment->amount_received)</td>
                <td>@rupiah($transaction->payment->change_amount)</td>
                <td><a href="{{ route('staff.transactions.receipt', $transaction->order) }}">Struk</a></td>
            </tr>
        @empty
            <tr><td colspan="6">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $transactions->links() }}
@endsection
