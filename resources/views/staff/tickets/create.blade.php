<x-app-layout>
    <x-slot name="header">
        <p class="text-xs uppercase tracking-[0.3em] text-shu">Tamu Walk-in</p>
        <h1 class="font-serif text-3xl font-bold">Buat Antrian Baru</h1>
    </x-slot>

    <form method="POST" action="{{ route('tickets.store') }}" class="max-w-lg space-y-6 bg-white/70 p-8">
        @csrf
        @include('partials.ticket-fields')
        <div class="flex gap-3">
            <button class="bg-sumi px-6 py-2.5 text-washi hover:bg-shu">Simpan</button>
            <a href="{{ route('dashboard') }}" class="px-4 py-2.5 text-sumi/60 hover:text-sumi">Batal</a>
        </div>
    </form>
</x-app-layout>
