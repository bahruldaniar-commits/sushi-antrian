<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;

class PublicQueueController extends Controller
{
    public function home()
    {
        $waiting = Ticket::today()->where('status', Ticket::MENUNGGU)->count();

        return view('public.home', compact('waiting'));
    }

    public function create()
    {
        $categories = Category::orderBy('min_people')->get();

        return view('public.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'party_size' => ['required', 'integer', 'min:1', 'max:50'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
        ], [], ['name' => 'nama', 'party_size' => 'jumlah orang', 'phone' => 'nomor HP']);

        if (! Category::forPartySize($data['party_size'])) {
            return back()->withInput()->withErrors(['party_size' => 'Maaf, belum ada kategori meja untuk jumlah orang ini.']);
        }

        $ticket = Ticket::issue($data);

        return redirect()->route('ticket.show', $ticket->token);
    }

    public function show(string $token)
    {
        $ticket = Ticket::with('category')->where('token', $token)->firstOrFail();

        return view('public.ticket', compact('ticket'));
    }

    public function cancel(string $token)
    {
        $ticket = Ticket::where('token', $token)->firstOrFail();

        if ($ticket->status !== Ticket::MENUNGGU) {
            return back()->with('error', 'Tiket ini sudah tidak bisa dibatalkan.');
        }

        $ticket->update(['status' => Ticket::BATAL]);

        return back()->with('status', 'Antrian Anda telah dibatalkan.');
    }
}
