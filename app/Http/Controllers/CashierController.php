<?php

namespace App\Http\Controllers;

use App\Http\Requests\PosOrderRequest;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CashierController extends Controller
{
    public function dashboard(Request $request)
    {
        $today = Transaction::where('cashier_id', $request->user()->id)
            ->whereHas('order', fn ($query) => $query->where('source', 'pos'))
            ->whereDate('paid_at', today());

        return view('cashier.dashboard', [
            'todayCount' => (clone $today)->count(),
            'todayTotal' => (int) (clone $today)->sum('total'),
            'incoming' => Order::with('transaction')
                ->where('source', 'pos')
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->oldest()->get(),
        ]);
    }

    public function create()
    {
        return view('cashier.pos', [
            'categories' => Category::orderBy('sort_order')
                ->with(['products' => fn ($query) => $query->orderBy('name')])->get(),
        ]);
    }

    public function store(PosOrderRequest $request, OrderService $orders)
    {
        $data = $request->validated();
        $order = $orders->createPaid($data, $data['items'], $request->user(), (int) $data['amount_received']);

        return redirect()->route('staff.transactions.receipt', $order)->with('success', 'Transaksi berhasil disimpan.');
    }

    public function history(Request $request)
    {
        return view('cashier.history', [
            'transactions' => Transaction::with(['order', 'payment'])
                ->where('cashier_id', $request->user()->id)
                ->whereHas('order', fn ($query) => $query->where('source', 'pos'))
                ->latest('paid_at')->latest('id')->paginate(20),
        ]);
    }

    public function stock()
    {
        return view('cashier.stock', [
            'products' => Product::with('category')->orderBy('name')->paginate(30),
        ]);
    }
}
