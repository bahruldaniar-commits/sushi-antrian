@php($canEditItems = $order->payment_status !== 'lunas' && $order->items->count() > 1)
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-shu">Detail Pesanan</p>
                <h1 class="font-serif text-3xl font-bold">{{ $order->code }}</h1>
                <div class="mt-2 flex gap-2">@include('partials.order-badges')</div>
            </div>
            <div class="flex gap-4 text-sm">
                <a href="{{ route('orders.index', ['date' => $order->created_at->toDateString()]) }}" class="text-sumi/60 hover:text-sumi">← Daftar pesanan</a>
                <a href="{{ route('orders.edit', $order) }}" class="text-sumi/60 hover:text-shu">Edit data</a>
                <a href="{{ route('order.show', $order->token) }}" target="_blank" class="text-sumi/60 hover:text-shu">Struk pelanggan ↗</a>
            </div>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="bg-white/70 lg:col-span-2">
            <table class="w-full text-sm">
                <thead class="border-b border-sumi/10 text-left text-xs uppercase tracking-widest text-sumi/50">
                    <tr>
                        <th class="px-6 py-3">Menu</th>
                        <th class="px-6 py-3 text-right">Harga</th>
                        <th class="px-6 py-3 text-right">Jumlah</th>
                        <th class="px-6 py-3 text-right">Subtotal</th>
                        @if ($canEditItems)<th class="w-px px-6 py-3"></th>@endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-sumi/10">
                    @foreach ($order->items as $line)
                        <tr>
                            <td class="px-6 py-3 font-medium">{{ $line->name }}</td>
                            <td class="px-6 py-3 text-right">{{ rupiah($line->price) }}</td>
                            <td class="px-6 py-3 text-right">{{ $line->quantity }}</td>
                            <td class="px-6 py-3 text-right">{{ rupiah($line->subtotal) }}</td>
                            @if ($canEditItems)
                                <td class="px-6 py-3 text-right">
                                    <form method="POST" action="{{ route('orders.items.destroy', [$order, $line]) }}" onsubmit="return confirm('Hapus {{ $line->quantity }}× {{ $line->name }} dari pesanan?')">
                                        @csrf @method('DELETE')
                                        <button class="text-xs text-shu/80 hover:text-shu hover:underline" title="Hapus menu ini">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-sumi">
                        <td colspan="3" class="px-6 py-4 font-serif text-lg font-bold">Total</td>
                        <td class="px-6 py-4 text-right font-serif text-xl font-bold text-shu">{{ rupiah($order->total) }}</td>
                        @if ($canEditItems)<td></td>@endif
                    </tr>
                </tfoot>
            </table>

            <dl class="grid grid-cols-2 gap-y-2 border-t border-sumi/10 px-6 py-5 text-sm sm:grid-cols-4">
                <dt class="text-sumi/50">Pemesan</dt><dd>{{ $order->customer_name }}</dd>
                <dt class="text-sumi/50">Meja</dt><dd>{{ $order->table_number ?? '—' }}</dd>
                <dt class="text-sumi/50">Antrian</dt><dd>{{ $order->ticket?->code ?? '—' }}</dd>
                <dt class="text-sumi/50">Dibuat</dt><dd>{{ $order->created_at->translatedFormat('d M Y H:i') }}</dd>
                <dt class="text-sumi/50">Catatan</dt><dd class="sm:col-span-3">{{ $order->note ?? '—' }}</dd>
            </dl>
        </div>

        <div class="space-y-6">
            <section class="bg-white/70 p-6">
                <h2 class="font-serif text-lg font-bold">Status Pesanan</h2>
                @if (\App\Models\Order::NEXT[$order->status])
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach (\App\Models\Order::NEXT[$order->status] as $next)
                            <form method="POST" action="{{ route('orders.status', $order) }}" @if ($next === 'batal') onsubmit="return confirm('Batalkan pesanan ini?')" @endif>
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $next }}">
                                <button class="px-4 py-2 text-sm {{ $next === 'batal' ? 'border border-sumi/30 hover:border-shu hover:text-shu' : 'bg-sumi text-washi hover:bg-shu' }}">
                                    {{ $next === 'batal' ? 'Batalkan' : 'Ubah ke '.\App\Models\Order::STATUSES[$next] }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @else
                    <p class="mt-2 text-sm text-sumi/60">Pesanan sudah {{ strtolower($order->status_label) }}.</p>
                @endif
            </section>

            <section class="bg-white/70 p-6">
                <h2 class="font-serif text-lg font-bold">Pembayaran</h2>
                @if ($order->paid_at)
                    <p class="mt-1 text-sm text-sumi/60">{{ $order->payment_method_label }} · {{ $order->paid_at->translatedFormat('d M Y H:i') }}</p>
                @endif
                <form method="POST" action="{{ route('orders.payment', $order) }}" class="mt-4 space-y-3 text-sm">
                    @csrf @method('PATCH')
                    <select name="payment_status" class="w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
                        @foreach (\App\Models\Order::PAYMENT_STATUSES as $k => $v)
                            <option value="{{ $k }}" @selected($order->payment_status === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <select name="payment_method" class="w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
                        <option value="">— Metode pembayaran —</option>
                        @foreach (\App\Models\Order::PAYMENT_METHODS as $k => $v)
                            <option value="{{ $k }}" @selected(old('payment_method', $order->payment_method) === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('payment_method')" />
                    <x-input-error :messages="$errors->get('payment_status')" />
                    <button class="w-full bg-emerald-700 py-2.5 text-white hover:bg-emerald-800">Simpan Pembayaran</button>
                </form>
            </section>

            @if ($order->payment_status !== 'lunas')
                <form method="POST" action="{{ route('orders.destroy', $order) }}" onsubmit="return confirm('Hapus pesanan {{ $order->code }}?')">
                    @csrf @method('DELETE')
                    <button class="text-sm text-sumi/50 hover:text-shu">Hapus pesanan ini</button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
