<x-public-layout>
    <div class="mx-auto max-w-lg">
        <p class="text-xs uppercase tracking-[0.3em] text-shu">整理券 · Nomor Antrian</p>
        <h1 class="mt-2 font-serif text-3xl font-bold">Ambil Nomor</h1>

        <form method="POST" action="{{ route('ticket.store') }}" class="mt-8 space-y-6 bg-white/70 p-8">
            @csrf
            @include('partials.ticket-fields')

            <div class="border-t border-sumi/10 pt-4 text-xs text-sumi/60">
                <p class="mb-2 uppercase tracking-widest">Kategori meja</p>
                <ul class="space-y-1">
                    @foreach ($categories as $c)
                        <li><span class="font-serif font-bold text-shu">{{ $c->prefix }}</span> — {{ $c->name }} ({{ $c->range_label }})</li>
                    @endforeach
                </ul>
            </div>

            <button class="w-full bg-sumi py-4 font-serif text-lg font-bold tracking-wide text-washi transition hover:bg-shu">Ambil Nomor</button>
        </form>
    </div>
</x-public-layout>
