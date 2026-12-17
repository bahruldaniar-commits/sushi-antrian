<x-app-layout>
    <x-slot name="header">
        <p class="text-xs uppercase tracking-[0.3em] text-shu">Kategori Makanan</p>
        <h1 class="font-serif text-3xl font-bold">{{ $category->exists ? 'Edit '.$category->name : 'Tambah Kategori' }}</h1>
    </x-slot>

    <form method="POST" action="{{ $category->exists ? route('menu-categories.update', $category) : route('menu-categories.store') }}" class="max-w-lg space-y-5 bg-white/70 p-8">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <div>
            <label for="name" class="block text-sm font-medium">Nama</label>
            <input id="name" name="name" required maxlength="50" value="{{ old('name', $category->name) }}" class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>
        <div>
            <label for="description" class="block text-sm font-medium">Deskripsi <span class="text-sumi/40">(opsional)</span></label>
            <input id="description" name="description" maxlength="255" value="{{ old('description', $category->description) }}" class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
            <x-input-error :messages="$errors->get('description')" class="mt-1" />
        </div>
        <div>
            <label for="sort_order" class="block text-sm font-medium">Urutan tampil</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="999" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="mt-1 w-28 border-sumi/20 bg-white focus:border-shu focus:ring-shu">
            <x-input-error :messages="$errors->get('sort_order')" class="mt-1" />
        </div>

        <div class="flex gap-3">
            <button class="bg-sumi px-6 py-2.5 text-washi hover:bg-shu">Simpan</button>
            <a href="{{ route('menu-categories.index') }}" class="px-4 py-2.5 text-sumi/60 hover:text-sumi">Batal</a>
        </div>
    </form>
</x-app-layout>
