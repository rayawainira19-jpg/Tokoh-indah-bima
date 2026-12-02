<div class="sheet">
    <p class="mb-2">
        <span class="status status-{{ $order->status }}">{{ $order->statusLabel() }}</span>
        {{ $order->serviceLabel() }}
    </p>
    @if($order->note)<p class="mb-2">Catatan internal: {{ $order->note }}</p>@endif
    @foreach($order->items as $item)
        <div class="d-flex justify-content-between"><span>{{ $item->quantity }}× {{ $item->product_name }}</span><span>@rupiah($item->subtotal)</span></div>
    @endforeach
    <hr>
    <div class="d-flex justify-content-between"><span>Subtotal</span><span>@rupiah($order->subtotal)</span></div>
    @if($order->discount)<div class="d-flex justify-content-between"><span>Potongan promo</span><span>-@rupiah($order->discount)</span></div>@endif
    <div class="total-row"><span>Total</span><strong>@rupiah($order->total)</strong></div>
    <small>{{ $order->transaction ? 'Lunas · '.$order->transaction->invoice_number : 'Belum dibayar' }}</small>
</div>
