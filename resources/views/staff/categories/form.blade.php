<x-app-layout>
    <x-slot name="header">
        <p class="text-xs uppercase tracking-[0.3em] text-shu">Kategori Meja</p>
        <h1 class="font-serif text-3xl font-bold">{{ $category->exists ? 'Edit '.$category->name : 'Tambah Kategori' }}</h1>
    </x-slot>

    <form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" class="max-w-lg space-y-6 bg-white/70 p-8">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <div class="grid grid-cols-3 gap-4">
            <div class="col-span-2">
                <label for="name" class="block text-sm font-medium">Nama</label>
                <input id="name" name="name" required maxlength="50" value="{{ old('name', $category->name) }}" class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>
            <div>
                <label for="prefix" class="block text-sm font-medium">Awalan</label>
                <input id="prefix" name="prefix" required maxlength="1" value="{{ old('prefix', $category->prefix) }}" class="mt-1 w-full border-sumi/20 bg-white uppercase focus:border-shu focus:ring-shu">
                <x-input-error :messages="$errors->get('prefix')" class="mt-1" />
            </div>
            <div>
                <label for="min_people" class="block text-sm font-medium">Min. orang</label>
                <input id="min_people" name="min_people" type="number" min="1" max="50" required value="{{ old('min_people', $category->min_people) }}" class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
                <x-input-error :messages="$errors->get('min_people')" class="mt-1" />
            </div>
            <div>
                <label for="max_people" class="block text-sm font-medium">Maks. orang</label>
                <input id="max_people" name="max_people" type="number" min="1" max="50" value="{{ old('max_people', $category->max_people) }}" class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
                <x-input-error :messages="$errors->get('max_people')" class="mt-1" />
            </div>
        </div>
        <p class="text-xs text-sumi/50">Kosongkan "Maks. orang" untuk kategori tanpa batas atas (mis. 5+ orang).</p>

        <div class="flex gap-3">
            <button class="bg-sumi px-6 py-2.5 text-washi hover:bg-shu">Simpan</button>
            <a href="{{ route('categories.index') }}" class="px-4 py-2.5 text-sumi/60 hover:text-sumi">Batal</a>
        </div>
    </form>
</x-app-layout>
