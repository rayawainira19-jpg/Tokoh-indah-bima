<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/** Keranjang disimpan di session sebagai [product_id => jumlah]. Harga selalu dibaca dari database. */
class CartService
{
    private const KEY = 'cart';

    public const MAX_QTY = 99;

    public function raw(): array
    {
        return session(self::KEY, []);
    }

    public function add(Product $product, int $quantity): void
    {
        $this->set($product, ($this->raw()[$product->id] ?? 0) + $quantity);
    }

    public function set(Product $product, int $quantity): void
    {
        $quantity = min($quantity, $product->stock, self::MAX_QTY);

        if ($quantity < 1) {
            $this->remove($product->id);

            return;
        }

        $cart = $this->raw();
        $cart[$product->id] = $quantity;
        session([self::KEY => $cart]);
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        session([self::KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function lines(): Collection
    {
        $cart = $this->raw();

        $products = Product::with('images')->whereIn('id', array_keys($cart))->get();

        // Buang menu yang sudah dihapus pemilik agar checkout tidak macet.
        foreach (array_diff(array_keys($cart), $products->modelKeys()) as $missingId) {
            $this->remove($missingId);
        }

        return $products->map(fn (Product $product) => (object) [
                'product' => $product,
                'quantity' => $cart[$product->id],
                'subtotal' => $product->price * $cart[$product->id],
            ]);
    }
}
