@php
    $links = [
        ['dashboard', 'Antrian', 'dashboard'],
        ['tickets.create', 'Walk-in', 'tickets.create'],
        ['categories.index', 'Kategori Meja', 'categories.*'],
        ['orders.index', 'Pesanan', 'orders.*'],
        ['menu-items.index', 'Menu', 'menu-items.*'],
        ['menu-categories.index', 'Kategori Menu', 'menu-categories.*'],
        ['transactions.index', 'Transaksi', 'transactions.*'],
        ['qr.menu', 'QR Code', 'qr.*'],
    ];
@endphp
<nav x-data="{ open: false }" class="bg-sumi text-washi print:hidden">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-8">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <x-application-logo class="h-9 w-9" />
                <span class="font-serif text-lg font-bold tracking-wide">Sushi Antrian</span>
            </a>
            <div class="hidden gap-5 text-sm xl:flex">
                @foreach ($links as [$route, $label, $pattern])
                    <a href="{{ route($route) }}"
                       class="border-b-2 py-5 {{ request()->routeIs($pattern) ? 'border-shu text-washi' : 'border-transparent text-washi/60 hover:text-washi' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        <div class="hidden items-center gap-4 text-sm xl:flex">
            <a href="{{ route('home') }}" target="_blank" class="text-washi/60 hover:text-washi">Halaman Pelanggan ↗</a>
            <a href="{{ route('profile.edit') }}" class="text-washi/60 hover:text-washi">{{ Auth::user()->name }}</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="border border-washi/30 px-3 py-1 text-xs uppercase tracking-widest hover:border-shu hover:bg-shu">Keluar</button>
            </form>
        </div>

        <button @click="open = !open" class="xl:hidden" aria-label="Menu">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div x-show="open" x-cloak class="space-y-1 border-t border-sumi-line px-4 py-3 text-sm xl:hidden">
        @foreach ($links as [$route, $label, $pattern])
            <a href="{{ route($route) }}" class="block py-2 {{ request()->routeIs($pattern) ? 'text-shu' : '' }}">{{ $label }}</a>
        @endforeach
        <a href="{{ route('profile.edit') }}" class="block py-2">Profil</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="py-2">Keluar</button></form>
    </div>
</nav>
