<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-shu">Pengaturan</p>
                <h1 class="font-serif text-3xl font-bold">Kategori Meja</h1>
            </div>
            <a href="{{ route('categories.create') }}" class="bg-sumi px-5 py-2.5 text-sm text-washi hover:bg-shu">+ Tambah Kategori</a>
        </div>
    </x-slot>

    <table class="w-full bg-white/70 text-left text-sm">
        <thead class="bg-sumi text-xs uppercase tracking-widest text-washi">
            <tr>
                <th class="px-5 py-3">Awalan</th>
                <th class="px-5 py-3">Nama</th>
                <th class="px-5 py-3">Kapasitas</th>
                <th class="px-5 py-3">Total antrian</th>
                <th class="px-5 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-sumi/10">
            @forelse ($categories as $category)
                <tr>
                    <td class="px-5 py-4"><span class="flex h-9 w-9 items-center justify-center rounded-full bg-shu font-serif font-bold text-washi">{{ $category->prefix }}</span></td>
                    <td class="px-5 py-4 font-serif text-base font-bold">{{ $category->name }}</td>
                    <td class="px-5 py-4">{{ $category->range_label }}</td>
                    <td class="px-5 py-4">{{ $category->tickets_count }}</td>
                    <td class="px-5 py-4">
                        <div class="flex justify-end gap-4">
                            <a href="{{ route('categories.edit', $category) }}" class="text-sumi/60 hover:text-shu">Edit</a>
                            <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                @csrf @method('DELETE')
                                <button class="text-sumi/60 hover:text-shu">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-sumi/40">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
    <p class="mt-4 text-xs text-sumi/50">Pastikan rentang kapasitas antar kategori tidak tumpang tindih. Kategori yang sudah memiliki antrian tidak bisa dihapus.</p>
</x-app-layout>
