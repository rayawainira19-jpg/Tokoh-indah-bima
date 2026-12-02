<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Pengelolaan proses transaksi internal oleh Owner dan Kasir. */
class StaffOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        return view('staff.orders.index', [
            'status' => $status,
            'orders' => Order::with('transaction')
                ->where('source', 'pos')
                ->when(is_string($status) && isset(Order::STATUSES[$status]), fn ($query) => $query->where('status', $status))
                ->latest()->latest('id')->paginate(20)->withQueryString(),
        ]);
    }

    public function show(Request $request, Order $order)
    {
        $this->guardCashier($request, $order);

        return view('staff.orders.show', ['order' => $order->load(['items', 'transaction.payment', 'transaction.cashier'])]);
    }

    public function status(Request $request, Order $order, OrderService $orders)
    {
        $this->guardCashier($request, $order);
        $data = $request->validate(['status' => ['required', Rule::in(array_keys(Order::STATUSES))]]);
        $orders->changeStatus($order, $data['status']);

        return back()->with('success', 'Status transaksi diperbarui.');
    }

    public function receipt(Request $request, Order $order)
    {
        $this->guardCashier($request, $order);
        abort_unless($order->isPaid(), 404);

        return view('staff.orders.receipt', ['order' => $order->load(['items', 'transaction.payment', 'transaction.cashier'])]);
    }

    private function guardCashier(Request $request, Order $order): void
    {
        abort_unless($order->source === 'pos', 404);

        $user = $request->user();
        if ($user->role !== User::CASHIER) {
            return;
        }

        $stillActive = ! in_array($order->status, ['completed', 'cancelled'], true);
        abort_unless($stillActive || $order->transaction?->cashier_id === $user->id, 403);
    }
}
