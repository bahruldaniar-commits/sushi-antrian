<x-app-layout>
    <x-slot name="header">
        <p class="text-xs uppercase tracking-[0.3em] text-shu">Manajemen Pesanan</p>
        <h1 class="font-serif text-3xl font-bold">Pesanan Baru</h1>
    </x-slot>

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf
        <div class="mb-8 bg-white/70 p-6">@include('partials.order-customer-fields')</div>

        @if ($categories->isEmpty())
            <p class="bg-white/70 p-6">Belum ada menu yang tersedia. <a href="{{ route('menu-items.create') }}" class="text-shu underline">Tambah menu</a>.</p>
        @else
            @include('partials.menu-picker', ['submitLabel' => 'Simpan Pesanan'])
        @endif
    </form>
</x-app-layout>
