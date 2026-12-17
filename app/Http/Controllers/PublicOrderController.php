<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;

class PublicOrderController extends Controller
{
    public function menu(Request $request)
    {
        $ticket = $request->filled('tiket')
            ? Ticket::where('token', $request->query('tiket'))->first()
            : null;

        $categories = MenuCategory::orderBy('sort_order')
            ->with(['items' => fn ($q) => $q->where('is_available', true)->orderBy('name')])
            ->get()
            ->filter(fn ($c) => $c->items->isNotEmpty());

        return view('public.menu', compact('categories', 'ticket'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'table_number' => ['nullable', 'string', 'max:10'],
            'note' => ['nullable', 'string', 'max:500'],
            'ticket_token' => ['nullable', 'string', 'exists:tickets,token'],
            'items' => ['required', 'array'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
        ], [], ['customer_name' => 'nama', 'table_number' => 'nomor meja', 'note' => 'catatan', 'items' => 'menu']);

        if (! empty($data['ticket_token'])) {
            $data['ticket_id'] = Ticket::where('token', $data['ticket_token'])->value('id');
        }

        $order = Order::place($data, $data['items']);

        return redirect()->route('order.show', $order->token);
    }

    public function show(string $token)
    {
        $order = Order::with('items')->where('token', $token)->firstOrFail();

        return view('public.order', compact('order'));
    }
}
