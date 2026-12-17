<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-shu">Menu</p>
                <h1 class="font-serif text-3xl font-bold">Menu Makanan</h1>
            </div>
            <div class="flex flex-wrap items-end gap-3">
                <form method="GET" class="flex gap-2 text-sm">
                    <input name="cari" value="{{ request('cari') }}" placeholder="Cari menu…" class="border-sumi/20 bg-white py-1.5 text-sm focus:border-shu focus:ring-shu">
                    <select name="kategori" class="border-sumi/20 bg-white py-1.5 text-sm focus:border-shu focus:ring-shu">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected(request('kategori') == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <button class="border border-sumi/30 px-3 hover:border-sumi">Cari</button>
                </form>
                <a href="{{ route('menu-items.create') }}" class="bg-sumi px-5 py-2 text-sm text-washi hover:bg-shu">+ Tambah Menu</a>
            </div>
        </div>
    </x-slot>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($items as $item)
            <div class="flex flex-col bg-white/70 {{ $item->is_available ? '' : 'opacity-60' }}">
                @if ($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="h-40 w-full object-cover">
                @else
                    <div class="flex h-40 items-center justify-center bg-sumi font-serif text-5xl text-kin">{{ mb_substr($item->name, 0, 1) }}</div>
                @endif
                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-xs uppercase tracking-widest text-sumi/50">{{ $item->category->name }}</p>
                            <p class="font-serif text-lg font-bold">{{ $item->name }}</p>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 text-xs {{ $item->is_available ? 'bg-emerald-700 text-white' : 'border border-sumi/30 text-sumi/60' }}">{{ $item->is_available ? 'Tersedia' : 'Habis' }}</span>
                    </div>
                    <p class="mt-1 text-sm text-sumi/60">{{ $item->description }}</p>
                    <div class="mt-auto flex items-center justify-between pt-4 text-sm">
                        <span class="font-medium text-shu">{{ rupiah($item->price) }}</span>
                        <div class="flex gap-4">
                            <a href="{{ route('menu-items.edit', $item) }}" class="text-sumi/60 hover:text-shu">Edit</a>
                            <form method="POST" action="{{ route('menu-items.destroy', $item) }}" onsubmit="return confirm('Hapus menu {{ $item->name }}?')">
                                @csrf @method('DELETE')
                                <button class="text-sumi/60 hover:text-shu">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-full py-16 text-center text-sumi/40">Tidak ada menu.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $items->links() }}</div>
</x-app-layout>
