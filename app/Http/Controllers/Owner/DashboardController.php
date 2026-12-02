<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\ReportService;

class DashboardController extends Controller
{
    public function __invoke(ReportService $reports)
    {
        $from = today()->subDays(6);
        $byDay = $reports->grouped($reports->transactions($from, today()), 'day')->keyBy('period');
        $chart = collect(range(0, 6))->map(function (int $offset) use ($from, $byDay) {
            $date = $from->copy()->addDays($offset);
            $row = $byDay->get($date->format('Y-m-d'));

            return ['label' => $date->format('d/m'), 'total' => $row['total'] ?? 0, 'count' => $row['count'] ?? 0];
        });

        $sales = Transaction::whereHas('order', fn ($query) => $query->where('source', 'pos'));

        return view('owner.dashboard', [
            'revenue' => (int) (clone $sales)->sum('total'),
            'transactionCount' => (clone $sales)->count(),
            'cashierCount' => User::where('role', User::CASHIER)->count(),
            'activeCashierCount' => User::where('role', User::CASHIER)->where('is_active', true)->count(),
            'productCount' => Product::count(),
            'transactionsToday' => Order::where('source', 'pos')->whereDate('created_at', today())->count(),
            'bestSellers' => $reports->bestSellers(),
            'chart' => $chart,
            'latestOrders' => Order::where('source', 'pos')->latest()->latest('id')->limit(6)->get(),
            'activities' => Transaction::with(['order', 'cashier'])
                ->whereHas('order', fn ($query) => $query->where('source', 'pos'))
                ->latest('paid_at')->limit(6)->get(),
        ]);
    }
}
