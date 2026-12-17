<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-shu">Manajemen Pesanan</p>
                <h1 class="font-serif text-3xl font-bold">{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, d F Y') }}</h1>
            </div>
            <div class="flex flex-wrap items-end gap-3">
                <form method="GET" class="flex flex-wrap items-end gap-2 text-sm">
                    <input type="date" name="date" value="{{ $date }}" class="border-sumi/20 bg-white py-1.5 text-sm focus:border-shu focus:ring-shu">
                    <select name="status" class="border-sumi/20 bg-white py-1.5 text-sm focus:border-shu focus:ring-shu">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Order::STATUSES as $k => $v)
                            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <select name="bayar" class="border-sumi/20 bg-white py-1.5 text-sm focus:border-shu focus:ring-shu">
                        <option value="">Semua pembayaran</option>
                        @foreach (\App\Models\Order::PAYMENT_STATUSES as $k => $v)
                            <option value="{{ $k }}" @selected(request('bayar') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <button class="border border-sumi/30 px-3 py-1.5 hover:border-sumi">Terapkan</button>
                </form>
                <a href="{{ route('orders.create') }}" class="bg-sumi px-5 py-2 text-sm text-washi hover:bg-shu">+ Pesanan Baru</a>
            </div>
        </div>
    </x-slot>

    {{-- Isi di dalam data-live diperbarui otomatis (lihat layouts/app) --}}
    <div data-live>

    <div class="mb-6 flex flex-wrap gap-2 text-sm">
        @foreach (\App\Models\Order::STATUSES as $k => $v)
            <a href="{{ route('orders.index', ['date' => $date, 'status' => $k]) }}"
               class="border px-4 py-2 {{ request('status') === $k ? 'border-shu bg-shu text-washi' : 'border-sumi/20 bg-white/60 hover:border-sumi' }}">
                {{ $v }} <strong class="ml-1">{{ $counts[$k] ?? 0 }}</strong>
            </a>
        @endforeach
    </div>

    <div class="overflow-x-auto">
        <table class="w-full bg-white/70 text-left text-sm">
            <thead class="bg-sumi text-xs uppercase tracking-widest text-washi">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Pemesan</th>
                    <th class="px-5 py-3">Item</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Aksi cepat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sumi/10">
                @forelse ($orders as $order)
                    <tr class="{{ $order->status === 'siap' ? 'bg-shu/5' : '' }}">
                        <td class="px-5 py-4">
                            <a href="{{ route('orders.show', $order) }}" class="font-serif font-bold hover:text-shu">{{ $order->code }}</a>
                            <p class="text-xs text-sumi/50">{{ $order->created_at->format('H:i') }}</p>
                        </td>
                        <td class="px-5 py-4">
                            {{ $order->customer_name }}
                            @if ($order->table_number)<p class="text-xs text-sumi/50">Meja {{ $order->table_number }}</p>@endif
                        </td>
                        <td class="px-5 py-4">{{ $order->items_count }}</td>
                        <td class="px-5 py-4 font-medium">{{ rupiah($order->total) }}</td>
                        <td class="px-5 py-4"><div class="flex flex-wrap gap-1">@include('partials.order-badges')</div></td>
                        <td class="px-5 py-4">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                @foreach (\App\Models\Order::NEXT[$order->status] as $next)
                                    <form method="POST" action="{{ route('orders.status', $order) }}" @if ($next === 'batal') onsubmit="return confirm('Batalkan pesanan {{ $order->code }}?')" @endif>
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $next }}">
                                        <button class="px-3 py-1.5 {{ $next === 'batal' ? 'border border-sumi/30 hover:border-shu hover:text-shu' : 'bg-sumi text-washi hover:bg-shu' }}">
                                            {{ $next === 'batal' ? 'Batalkan' : '→ '.\App\Models\Order::STATUSES[$next] }}
                                        </button>
                                    </form>
                                @endforeach
                                <a href="{{ route('orders.show', $order) }}" class="text-sumi/60 hover:text-shu">Detail</a>
                                @if ($order->payment_status !== 'lunas')
                                    <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan {{ $order->code }} ({{ $order->customer_name }})? Data tidak bisa dikembalikan.')">
                                        @csrf @method('DELETE')
                                        <button class="text-shu/80 hover:text-shu hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-sumi/40">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    </div>
</x-app-layout>
