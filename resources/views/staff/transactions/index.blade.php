<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-shu">Riwayat Transaksi</p>
                <h1 class="font-serif text-3xl font-bold">{{ $from->translatedFormat('d M Y') }} – {{ $to->translatedFormat('d M Y') }}</h1>
            </div>
            <form method="GET" class="flex flex-wrap items-end gap-2 text-sm">
                <label>
                    <span class="block text-xs text-sumi/60">Dari</span>
                    <input type="date" name="dari" value="{{ $from->toDateString() }}" class="mt-1 border-sumi/20 bg-white py-1.5 text-sm focus:border-shu focus:ring-shu">
                </label>
                <label>
                    <span class="block text-xs text-sumi/60">Sampai</span>
                    <input type="date" name="sampai" value="{{ $to->toDateString() }}" class="mt-1 border-sumi/20 bg-white py-1.5 text-sm focus:border-shu focus:ring-shu">
                </label>
                <label>
                    <span class="block text-xs text-sumi/60">Metode</span>
                    <select name="metode" class="mt-1 border-sumi/20 bg-white py-1.5 text-sm focus:border-shu focus:ring-shu">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Order::PAYMENT_METHODS as $k => $v)
                            <option value="{{ $k }}" @selected($method === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="bg-sumi px-4 py-2 text-washi hover:bg-shu">Terapkan</button>
            </form>
        </div>
    </x-slot>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="border-t-2 border-emerald-700 bg-white/70 p-5">
            <p class="text-xs uppercase tracking-[0.2em] text-sumi/50">Pendapatan</p>
            <p class="mt-1 font-serif text-3xl font-bold">{{ rupiah($summary['revenue']) }}</p>
        </div>
        <div class="border-t-2 border-sumi bg-white/70 p-5">
            <p class="text-xs uppercase tracking-[0.2em] text-sumi/50">Transaksi lunas</p>
            <p class="mt-1 font-serif text-3xl font-bold">{{ $summary['count'] }}</p>
        </div>
        <div class="border-t-2 border-shu bg-white/70 p-5">
            <p class="text-xs uppercase tracking-[0.2em] text-sumi/50">Dikembalikan</p>
            <p class="mt-1 font-serif text-3xl font-bold">{{ rupiah($summary['refund']) }}</p>
        </div>
    </div>

    @if ($byMethod->isNotEmpty())
        <div class="mt-4 flex flex-wrap gap-3 text-sm">
            @foreach ($byMethod as $row)
                <span class="bg-white/60 px-4 py-2">
                    {{ \App\Models\Order::PAYMENT_METHODS[$row->payment_method] ?? '—' }}:
                    <strong>{{ rupiah($row->total) }}</strong>
                    <span class="text-sumi/50">({{ $row->jumlah }}×)</span>
                </span>
            @endforeach
        </div>
    @endif

    <div class="mt-6 overflow-x-auto">
        <table class="w-full bg-white/70 text-left text-sm">
            <thead class="bg-sumi text-xs uppercase tracking-widest text-washi">
                <tr>
                    <th class="px-5 py-3">Waktu bayar</th>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Pemesan</th>
                    <th class="px-5 py-3">Metode</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sumi/10">
                @forelse ($transactions as $order)
                    <tr>
                        <td class="px-5 py-3 text-sumi/70">{{ $order->paid_at?->translatedFormat('d M Y H:i') }}</td>
                        <td class="px-5 py-3"><a href="{{ route('orders.show', $order) }}" class="font-serif font-bold hover:text-shu">{{ $order->code }}</a></td>
                        <td class="px-5 py-3">{{ $order->customer_name }} <span class="text-xs text-sumi/50">· {{ $order->items_count }} item</span></td>
                        <td class="px-5 py-3">{{ $order->payment_method_label ?? '—' }}</td>
                        <td class="px-5 py-3">{{ $order->payment_label }}</td>
                        <td class="px-5 py-3 text-right font-medium {{ $order->payment_status === 'refund' ? 'text-sumi/40 line-through' : '' }}">{{ rupiah($order->total) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-12 text-center text-sumi/40">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $transactions->links() }}</div>
</x-app-layout>
