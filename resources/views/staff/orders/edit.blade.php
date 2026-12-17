<x-app-layout>
    <x-slot name="header">
        <p class="text-xs uppercase tracking-[0.3em] text-shu">Edit Pesanan</p>
        <h1 class="font-serif text-3xl font-bold">{{ $order->code }}</h1>
    </x-slot>

    <form method="POST" action="{{ route('orders.update', $order) }}" class="max-w-3xl space-y-6 bg-white/70 p-8">
        @csrf @method('PUT')
        @include('partials.order-customer-fields')
        <p class="text-xs text-sumi/50">Isi menu tidak dapat diubah setelah dipesan. Batalkan dan buat pesanan baru jika perlu.</p>
        <div class="flex gap-3">
            <button class="bg-sumi px-6 py-2.5 text-washi hover:bg-shu">Simpan</button>
            <a href="{{ route('orders.show', $order) }}" class="px-4 py-2.5 text-sumi/60 hover:text-sumi">Batal</a>
        </div>
    </form>
</x-app-layout>
