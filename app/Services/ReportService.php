<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Models\Transaction;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class ReportService
{
    public function transactions(CarbonInterface $from, CarbonInterface $to): Collection
    {
        return Transaction::with(['order', 'cashier', 'payment'])
            ->whereHas('order', fn ($query) => $query->where('source', 'pos'))
            ->whereBetween('paid_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->latest('paid_at')->get();
    }

    public function grouped(Collection $transactions, string $group): Collection
    {
        return $transactions
            ->groupBy(fn (Transaction $transaction) => match ($group) {
                'week' => $transaction->paid_at->copy()->startOfWeek()->format('Y-m-d'),
                'month' => $transaction->paid_at->format('Y-m'),
                default => $transaction->paid_at->format('Y-m-d'),
            })
            ->map(fn (Collection $rows, string $period) => [
                'period' => $period,
                'count' => $rows->count(),
                'total' => $rows->sum('total'),
            ])->sortKeys()->values();
    }

    public function bestSellers(?CarbonInterface $from = null, ?CarbonInterface $to = null, int $limit = 5): Collection
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('transactions', 'transactions.order_id', '=', 'order_items.order_id')
            ->where('orders.source', 'pos')
            ->when($from, fn ($query) => $query->where('transactions.paid_at', '>=', $from->copy()->startOfDay()))
            ->when($to, fn ($query) => $query->where('transactions.paid_at', '<=', $to->copy()->endOfDay()))
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as sold, SUM(order_items.subtotal) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('sold')->limit($limit)->get();
    }
}
