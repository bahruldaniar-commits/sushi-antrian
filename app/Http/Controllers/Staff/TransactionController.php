<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->date('dari')?->startOfDay() ?? now()->startOfMonth();
        $to = $request->date('sampai')?->endOfDay() ?? now()->endOfDay();
        $method = array_key_exists($request->query('metode'), Order::PAYMENT_METHODS) ? $request->query('metode') : null;

        $query = Order::whereIn('payment_status', ['lunas', 'refund'])
            ->whereBetween('paid_at', [$from, $to])
            ->when($method, fn ($q) => $q->where('payment_method', $method));

        $summary = [
            'count' => (clone $query)->where('payment_status', 'lunas')->count(),
            'revenue' => (clone $query)->where('payment_status', 'lunas')->sum('total'),
            'refund' => (clone $query)->where('payment_status', 'refund')->sum('total'),
        ];

        $byMethod = (clone $query)->where('payment_status', 'lunas')
            ->selectRaw('payment_method, count(*) as jumlah, sum(total) as total')
            ->groupBy('payment_method')->get();

        $transactions = $query->withCount('items')->latest('paid_at')->paginate(20)->withQueryString();

        return view('staff.transactions.index', compact('transactions', 'summary', 'byMethod', 'from', 'to', 'method'));
    }
}
