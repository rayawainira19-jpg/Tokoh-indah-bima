<div class="table-responsive sheet">
    <table class="table align-middle mb-0">
        <thead><tr><th>Kode</th><th>Waktu</th><th>Layanan</th><th>Total</th><th>Status</th><th>Pembayaran</th><th></th></tr></thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td>{{ $order->code }}</td>
                <td>{{ $order->created_at->format('d/m H:i') }}</td>
                <td>{{ $order->serviceLabel() }}</td>
                <td>@rupiah($order->total)</td>
                <td><span class="status status-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                <td>{{ $order->transaction ? 'Lunas' : 'Belum' }}</td>
                <td><a class="btn btn-sm btn-outline-dark" href="{{ route('staff.transactions.show', $order) }}">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="7">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
