<x-public-layout>
    <div class="mx-auto max-w-md">
        <div class="relative bg-white shadow-xl">
            <div class="bg-sumi px-8 py-4 text-center text-xs uppercase tracking-[0.3em] text-kin">Sushi Antrian · 整理券</div>

            <div class="px-8 py-10 text-center">
                <p class="text-sm text-sumi/60">Nomor antrian Anda</p>
                <p class="mt-2 font-serif text-7xl font-extrabold tracking-wider {{ $ticket->status === 'dipanggil' ? 'text-shu' : '' }}">{{ $ticket->code }}</p>
                <div class="mt-4">@include('partials.status-badge')</div>

                @if ($ticket->status === 'menunggu')
                    <p class="mt-6 text-sumi/70">
                        @if ($ticket->aheadCount() === 0)
                            Anda <strong>berikutnya</strong>. Mohon bersiap.
                        @else
                            Ada <strong class="font-serif text-2xl text-sumi">{{ $ticket->aheadCount() }}</strong> rombongan di depan Anda.
                        @endif
                    </p>
                @elseif ($ticket->status === 'dipanggil')
                    <p class="mt-6 font-serif text-xl font-bold text-shu">Silakan menuju meja kasir sekarang.</p>
                @elseif ($ticket->status === 'dilewati')
                    <p class="mt-6 text-sumi/70">Nomor Anda sempat dilewati. Silakan hubungi staf kami.</p>
                @elseif ($ticket->status === 'selesai')
                    <p class="mt-6 text-sumi/70">Arigatou gozaimasu! Selamat menikmati.</p>
                @else
                    <p class="mt-6 text-sumi/70">Antrian ini telah dibatalkan.</p>
                @endif
            </div>

            <dl class="grid grid-cols-2 gap-y-2 border-t border-dashed border-sumi/20 px-8 py-6 text-sm">
                <dt class="text-sumi/50">Nama</dt><dd class="text-right">{{ $ticket->name }}</dd>
                <dt class="text-sumi/50">Rombongan</dt><dd class="text-right">{{ $ticket->party_size }} orang · {{ $ticket->category->name }}</dd>
                <dt class="text-sumi/50">Tanggal</dt><dd class="text-right">{{ $ticket->queue_date->translatedFormat('d M Y') }}</dd>
            </dl>
        </div>

        <div class="mt-6 flex items-center justify-between text-sm">
            <a href="{{ url()->current() }}" class="border border-sumi/20 px-4 py-2 hover:border-sumi">↻ Perbarui status</a>
            @if ($ticket->status === 'menunggu')
                <form method="POST" action="{{ route('ticket.cancel', $ticket->token) }}" onsubmit="return confirm('Batalkan antrian ini?')">
                    @csrf
                    <button class="px-4 py-2 text-shu hover:underline">Batalkan antrian</button>
                </form>
            @endif
        </div>
        @if (in_array($ticket->status, ['menunggu', 'dipanggil', 'selesai']))
            <a href="{{ route('menu', ['tiket' => $ticket->token]) }}" class="mt-6 block bg-sumi py-3 text-center font-serif font-bold tracking-wide text-washi hover:bg-shu">Pesan Makanan Sekarang</a>
        @endif
        <p class="mt-6 text-center text-xs text-sumi/50">Simpan atau bookmark halaman ini untuk memantau antrian Anda.</p>
    </div>
</x-public-layout>
