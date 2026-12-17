<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date('date')?->toDateString() ?? today()->toDateString();
        $status = $request->query('status');

        $base = Ticket::whereDate('queue_date', $date);

        $summary = [
            'total' => (clone $base)->count(),
            'menunggu' => (clone $base)->where('status', Ticket::MENUNGGU)->count(),
            'selesai' => (clone $base)->where('status', Ticket::SELESAI)->count(),
        ];

        $tickets = (clone $base)->with('category')
            ->when(array_key_exists($status, Ticket::STATUSES), fn ($q) => $q->where('status', $status))
            ->orderBy('number')
            ->get()
            ->groupBy('category_id');

        $categories = Category::orderBy('min_people')->get();

        return view('staff.tickets.index', compact('tickets', 'categories', 'summary', 'date', 'status'));
    }

    public function create()
    {
        return view('staff.tickets.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if (! Category::forPartySize($data['party_size'])) {
            return back()->withInput()->withErrors(['party_size' => 'Tidak ada kategori untuk jumlah orang ini.']);
        }

        $ticket = Ticket::issue($data);

        return redirect()->route('dashboard')->with('status', "Antrian {$ticket->code} dibuat untuk {$ticket->name}.");
    }

    public function edit(Ticket $ticket)
    {
        return view('staff.tickets.edit', compact('ticket'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $data = $this->validated($request);
        $category = Category::forPartySize($data['party_size']);

        if (! $category) {
            return back()->withInput()->withErrors(['party_size' => 'Tidak ada kategori untuk jumlah orang ini.']);
        }

        DB::transaction(function () use ($ticket, $data, $category) {
            // Pindah kategori => dapat nomor baru di urutan akhir kategori tujuan.
            if ($category->id !== $ticket->category_id) {
                $last = Ticket::where('category_id', $category->id)
                    ->whereDate('queue_date', $ticket->queue_date)
                    ->lockForUpdate()
                    ->max('number');
                $ticket->category_id = $category->id;
                $ticket->number = ($last ?? 0) + 1;
            }
            $ticket->fill($data)->save();
        });

        return redirect()->route('dashboard', ['date' => $ticket->queue_date->toDateString()])
            ->with('status', "Antrian {$ticket->fresh('category')->code} diperbarui.");
    }

    public function destroy(Ticket $ticket)
    {
        $code = $ticket->code;
        $ticket->delete();

        return back()->with('status', "Antrian {$code} dihapus.");
    }

    public function action(Request $request, Ticket $ticket)
    {
        $action = $request->validate(['action' => ['required', 'in:'.implode(',', array_keys(Ticket::ACTIONS))]])['action'];

        if (! $ticket->canDo($action)) {
            return back()->with('error', 'Aksi tidak sesuai dengan status antrian.');
        }

        $ticket->apply($action);

        return back()->with('status', "Antrian {$ticket->code} kini berstatus {$ticket->status_label}.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'party_size' => ['required', 'integer', 'min:1', 'max:50'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
        ], [], ['name' => 'nama', 'party_size' => 'jumlah orang', 'phone' => 'nomor HP']);
    }
}
