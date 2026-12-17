<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date('date')?->toDateString() ?? today()->toDateString();

        $orders = Order::withCount('items')
            ->whereDate('created_at', $date)
            ->when(array_key_exists($request->query('status'), Order::STATUSES), fn ($q) => $q->where('status', $request->query('status')))
            ->when(array_key_exists($request->query('bayar'), Order::PAYMENT_STATUSES), fn ($q) => $q->where('payment_status', $request->query('bayar')))
            ->latest()
            ->get();

        $counts = Order::whereDate('created_at', $date)
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('staff.orders.index', compact('orders', 'counts', 'date'));
    }

    public function create()
    {
        $categories = MenuCategory::orderBy('sort_order')
            ->with(['items' => fn ($q) => $q->where('is_available', true)->orderBy('name')])
            ->get()
            ->filter(fn ($c) => $c->items->isNotEmpty());

        return view('staff.orders.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'table_number' => ['nullable', 'string', 'max:10'],
            'note' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
        ], [], ['customer_name' => 'nama', 'table_number' => 'nomor meja', 'items' => 'menu']);

        $order = Order::place($data, $data['items']);

        return redirect()->route('orders.show', $order)->with('status', "Pesanan {$order->code} dibuat.");
    }

    public function show(Order $order)
    {
        $order->load('items', 'ticket.category');

        return view('staff.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('staff.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $order->update($request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'table_number' => ['nullable', 'string', 'max:10'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [], ['customer_name' => 'nama', 'table_number' => 'nomor meja', 'note' => 'catatan']));

        return redirect()->route('orders.show', $order)->with('status', 'Data pesanan diperbarui.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $status = $request->validate(['status' => ['required', Rule::in(Order::NEXT[$order->status] ?? [])]], [
            'status.in' => 'Perubahan status tidak diizinkan dari status saat ini.',
        ])['status'];

        $order->update(['status' => $status]);

        return back()->with('status', "Pesanan {$order->code} kini {$order->status_label}.");
    }

    public function updatePayment(Request $request, Order $order)
    {
        $data = $request->validate([
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'payment_method' => ['required_if:payment_status,lunas', 'nullable', Rule::in(array_keys(Order::PAYMENT_METHODS))],
        ], ['payment_method.required_if' => 'Pilih metode pembayaran.'], ['payment_method' => 'metode pembayaran']);

        if ($data['payment_status'] === 'refund' && $order->payment_status !== 'lunas') {
            return back()->with('error', 'Hanya pesanan yang sudah lunas yang bisa dikembalikan.');
        }

        $order->update([
            'payment_status' => $data['payment_status'],
            'payment_method' => $data['payment_status'] === 'belum_bayar' ? null : ($data['payment_method'] ?? $order->payment_method),
            'paid_at' => match ($data['payment_status']) {
                'lunas' => $order->paid_at ?? now(),
                'belum_bayar' => null,
                default => $order->paid_at,
            },
        ]);

        return back()->with('status', "Pembayaran {$order->code}: {$order->payment_label}.");
    }

    public function destroy(Order $order)
    {
        if ($order->payment_status === 'lunas') {
            return back()->with('error', 'Pesanan yang sudah lunas tidak bisa dihapus agar riwayat transaksi tetap utuh.');
        }

        $code = $order->code;
        $order->delete();

        // Kembali ke daftar dengan filter yang sama; dari halaman detail -> ke daftar
        $back = url()->previous();
        $target = str_starts_with($back, route('orders.index').'?') ? $back : route('orders.index');

        return redirect()->to($target)->with('status', "Pesanan {$code} dihapus.");
    }

    /** Hapus satu menu yang salah dari pesanan, lalu hitung ulang total. */
    public function destroyItem(Order $order, OrderItem $item)
    {
        if ($order->payment_status === 'lunas') {
            return back()->with('error', 'Pesanan yang sudah lunas tidak bisa diubah agar riwayat transaksi tetap utuh.');
        }

        if ($order->items()->count() <= 1) {
            return back()->with('error', 'Ini menu terakhir di pesanan. Hapus seluruh pesanan jika memang salah.');
        }

        $name = $item->name;
        $item->delete();
        $order->update(['total' => $order->items()->sum('subtotal')]);

        return back()->with('status', "{$name} dihapus dari pesanan {$order->code}.");
    }
}
