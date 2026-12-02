<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /** Buat transaksi kasir dan pembayaran secara atomik; stok terkunci selama proses. */
    public function createPaid(array $data, array $items, User $cashier, int $received): Order
    {
        $items = array_filter(array_map('intval', $items), fn (int $qty) => $qty > 0);
        if ($items === []) {
            $this->fail('items', 'Pilih minimal satu produk.');
        }

        return DB::transaction(function () use ($data, $items, $cashier, $received) {
            $products = Product::whereIn('id', array_keys($items))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $lines = [];
            $subtotal = 0;

            foreach ($items as $productId => $quantity) {
                $product = $products->get($productId);

                if (! $product || ! $product->isOrderable()) {
                    $this->fail('items', ($product->name ?? 'Salah satu produk').' sedang tidak tersedia.');
                }
                if ($quantity > $product->stock) {
                    $this->fail('items', "Stok {$product->name} hanya tersisa {$product->stock}.");
                }

                $lineTotal = $product->price * $quantity;
                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'subtotal' => $lineTotal,
                ];
                $subtotal += $lineTotal;
                $product->decrement('stock', $quantity);
            }

            $promotion = $this->resolvePromotion($data['promo_code'] ?? null, $subtotal);
            $discount = $promotion?->discountFor($subtotal) ?? 0;
            $total = $subtotal - $discount;

            if ($received < $total) {
                $this->fail('amount_received', 'Uang diterima kurang dari total pembayaran.');
            }

            $service = $data['service_type'];
            $order = Order::create([
                'code' => $this->uniqueCode('IDB'),
                'created_by' => $cashier->id,
                'promotion_id' => $promotion?->id,
                'source' => 'pos',
                'service_type' => $service,
                'status' => 'confirmed',
                'note' => $data['note'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
            ]);

            $order->items()->createMany($lines);
            $this->recordPayment($order, $received, $cashier);

            return $order->fresh(['items', 'transaction.payment', 'transaction.cashier']);
        });
    }

    public function changeStatus(Order $order, string $status): void
    {
        DB::transaction(function () use ($order, $status) {
            $locked = Order::with(['transaction'])->lockForUpdate()->findOrFail($order->id);

            if (! in_array($status, $locked->nextStatuses(), true)) {
                $this->fail('status', 'Perubahan status transaksi tidak diizinkan.');
            }

            $locked->update(['status' => $status]);
        });

        $order->refresh();
    }

    private function recordPayment(Order $order, int $received, User $cashier): Transaction
    {
        $transaction = $order->transaction()->create([
            'cashier_id' => $cashier->id,
            'invoice_number' => $this->uniqueCode('INV'),
            'total' => $order->total,
            'paid_at' => now(),
        ]);

        $transaction->payment()->create([
            'method' => 'cash',
            'amount' => $order->total,
            'amount_received' => $received,
            'change_amount' => $received - $order->total,
        ]);

        return $transaction;
    }

    private function resolvePromotion(?string $code, int $subtotal): ?Promotion
    {
        if (blank($code)) {
            return null;
        }

        $promotion = Promotion::running()->where('code', Str::upper(trim($code)))->first();
        if (! $promotion) {
            $this->fail('promo_code', 'Kode promo tidak ditemukan atau sudah berakhir.');
        }
        if ($subtotal < $promotion->min_order) {
            $this->fail('promo_code', 'Belanja minimal Rp'.number_format($promotion->min_order, 0, ',', '.').' untuk memakai promo ini.');
        }

        return $promotion;
    }

    private function uniqueCode(string $prefix): string
    {
        return $prefix.'-'.now()->format('ymd').'-'.Str::upper(Str::random(6));
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
