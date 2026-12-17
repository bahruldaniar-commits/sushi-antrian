<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-shu">Menu</p>
                <h1 class="font-serif text-3xl font-bold">Kategori Makanan</h1>
            </div>
            <a href="{{ route('menu-categories.create') }}" class="bg-sumi px-5 py-2.5 text-sm text-washi hover:bg-shu">+ Tambah Kategori</a>
        </div>
    </x-slot>

    <table class="w-full bg-white/70 text-left text-sm">
        <thead class="bg-sumi text-xs uppercase tracking-widest text-washi">
            <tr>
                <th class="px-5 py-3">Urutan</th>
                <th class="px-5 py-3">Nama</th>
                <th class="px-5 py-3">Deskripsi</th>
                <th class="px-5 py-3">Jumlah menu</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-sumi/10">
            @forelse ($categories as $category)
                <tr>
                    <td class="px-5 py-4 text-sumi/50">{{ $category->sort_order }}</td>
                    <td class="px-5 py-4 font-serif text-base font-bold">{{ $category->name }}</td>
                    <td class="px-5 py-4 text-sumi/70">{{ $category->description }}</td>
                    <td class="px-5 py-4">
                        <a href="{{ route('menu-items.index', ['kategori' => $category->id]) }}" class="underline decoration-sumi/30 hover:text-shu">{{ $category->items_count }} menu</a>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex justify-end gap-4">
                            <a href="{{ route('menu-categories.edit', $category) }}" class="text-sumi/60 hover:text-shu">Edit</a>
                            <form method="POST" action="{{ route('menu-categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                @csrf @method('DELETE')
                                <button class="text-sumi/60 hover:text-shu">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-sumi/40">Belum ada kategori makanan.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p class="mt-4 text-xs text-sumi/50">Kategori yang masih berisi menu tidak bisa dihapus.</p>
</x-app-layout>
