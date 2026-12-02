<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function __construct(private ReportService $reports) {}

    public function index(Request $request)
    {
        [$from, $to, $group] = $this->filters($request);
        $transactions = $this->reports->transactions($from, $to);

        return view('owner.reports', [
            'from' => $from,
            'to' => $to,
            'group' => $group,
            'transactions' => $transactions,
            'periods' => $this->reports->grouped($transactions, $group),
            'bestSellers' => $this->reports->bestSellers($from, $to, 10),
        ]);
    }

    public function export(Request $request)
    {
        [$from, $to] = $this->filters($request);
        $transactions = $this->reports->transactions($from, $to);

        return response()->streamDownload(function () use ($transactions) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            $write = fn (array $row) => fputcsv($out, array_map($this->safeCell(...), $row), ';', '"', '');
            $write(['Invoice', 'Tanggal', 'Kode Transaksi', 'Kasir', 'Metode', 'Total']);

            foreach ($transactions as $transaction) {
                $write([
                    $transaction->invoice_number,
                    $transaction->paid_at->format('Y-m-d H:i'),
                    $transaction->order->code,
                    $transaction->cashier->name ?? '-',
                    'Tunai',
                    $transaction->total,
                ]);
            }
            fclose($out);
        }, "laporan-{$from->format('Ymd')}-{$to->format('Ymd')}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filters(Request $request): array
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'group' => ['nullable', 'in:day,week,month'],
        ]);
        $from = isset($data['from']) ? Carbon::parse($data['from']) : today()->startOfMonth();
        $to = isset($data['to']) ? Carbon::parse($data['to']) : today();

        return [$from, $to, $data['group'] ?? 'day'];
    }

    private function safeCell(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
