<x-app-layout>
    <x-slot name="header">
        <p class="text-xs uppercase tracking-[0.3em] text-shu">Edit Antrian</p>
        <h1 class="font-serif text-3xl font-bold">{{ $ticket->code }}</h1>
    </x-slot>

    <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="max-w-lg space-y-6 bg-white/70 p-8">
        @csrf @method('PUT')
        @include('partials.ticket-fields')
        <p class="text-xs text-sumi/50">Jika jumlah orang berpindah kategori, antrian mendapat nomor baru di urutan akhir kategori tersebut.</p>
        <div class="flex gap-3">
            <button class="bg-sumi px-6 py-2.5 text-washi hover:bg-shu">Simpan Perubahan</button>
            <a href="{{ route('dashboard', ['date' => $ticket->queue_date->toDateString()]) }}" class="px-4 py-2.5 text-sumi/60 hover:text-sumi">Batal</a>
        </div>
    </form>
</x-app-layout>
