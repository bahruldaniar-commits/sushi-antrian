<x-public-layout>
    <div class="mx-auto max-w-md">
        <div class="bg-white shadow-xl">
            <div class="bg-sumi px-8 py-4 text-center text-xs uppercase tracking-[0.3em] text-kin">Sushi Antrian · 御会計</div>
            <div class="px-8 pt-8 text-center">
                <p class="text-sm text-sumi/60">Kode pesanan</p>
                <p class="mt-1 font-serif text-3xl font-extrabold tracking-wide">{{ $order->code }}</p>
                <div class="mt-3 flex justify-center gap-2">@include('partials.order-badges')</div>
                <p class="mt-4 text-sm text-sumi/70">
                    @switch($order->status)
                        @case('baru') Pesanan diterima dan menunggu diproses dapur. @break
                        @case('diproses') Chef sedang menyiapkan pesanan Anda. @break
                        @case('siap') Pesanan siap! Segera disajikan ke meja Anda. @break
                        @case('selesai') Arigatou gozaimasu! Selamat menikmati. @break
                        @default Pesanan ini dibatalkan.
                    @endswitch
                </p>
            </div>

            <table class="mt-6 w-full border-t border-dashed border-sumi/20 text-sm">
                <tbody>
                    @foreach ($order->items as $line)
                        <tr>
                            <td class="py-2 pl-8">{{ $line->name }} <span class="text-sumi/50">× {{ $line->quantity }}</span></td>
                            <td class="py-2 pr-8 text-right">{{ rupiah($line->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="border-t border-dashed border-sumi/20">
                    <tr>
                        <td class="py-4 pl-8 font-serif text-lg font-bold">Total</td>
                        <td class="py-4 pr-8 text-right font-serif text-lg font-bold text-shu">{{ rupiah($order->total) }}</td>
                    </tr>
                </tfoot>
            </table>

            <dl class="grid grid-cols-2 gap-y-1 border-t border-sumi/10 px-8 py-5 text-xs">
                <dt class="text-sumi/50">Nama</dt><dd class="text-right">{{ $order->customer_name }}</dd>
                @if ($order->table_number)<dt class="text-sumi/50">Meja</dt><dd class="text-right">{{ $order->table_number }}</dd>@endif
                @if ($order->note)<dt class="text-sumi/50">Catatan</dt><dd class="text-right">{{ $order->note }}</dd>@endif
                <dt class="text-sumi/50">Waktu</dt><dd class="text-right">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</dd>
            </dl>
        </div>

        @if ($order->payment_status === 'belum_bayar' && $order->status !== 'batal')
            <p class="mt-6 bg-shu/10 px-4 py-3 text-center text-sm text-shu-dark">Silakan lakukan pembayaran di kasir dengan menyebutkan kode pesanan.</p>
        @endif

        <div class="mt-6 flex justify-between text-sm">
            <a href="{{ url()->current() }}" class="border border-sumi/20 px-4 py-2 hover:border-sumi">↻ Perbarui status</a>
            <a href="{{ route('menu') }}" class="px-4 py-2 text-shu hover:underline">Pesan lagi</a>
        </div>
    </div>
</x-public-layout>
