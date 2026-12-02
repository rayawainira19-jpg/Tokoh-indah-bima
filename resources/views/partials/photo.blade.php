@if($product->imageUrl())
    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="product-photo" loading="lazy">
@else
    <div class="product-photo product-empty" aria-hidden="true">{{ \Illuminate\Support\Str::substr($product->name, 0, 1) }}</div>
@endif
