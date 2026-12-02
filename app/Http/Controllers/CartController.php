<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        $lines = $this->cart->lines();

        return view('public.cart', ['lines' => $lines, 'subtotal' => $lines->sum('subtotal')]);
    }

    public function store(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1', 'max:99']]);

        if (! $product->isOrderable()) {
            return back()->withErrors(['items' => $product->name.' sedang tidak tersedia.']);
        }

        $this->cart->add($product, (int) ($data['quantity'] ?? 1));

        return back()->with('success', $product->name.' masuk ke keranjang.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:99']]);

        $this->cart->set($product, (int) $data['quantity']);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(int $productId)
    {
        $this->cart->remove($productId);

        return back()->with('success', 'Menu dihapus dari keranjang.');
    }
}
