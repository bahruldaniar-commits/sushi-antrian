<x-app-layout>
    <x-slot name="header">
        <p class="text-xs uppercase tracking-[0.3em] text-shu">Menu Makanan</p>
        <h1 class="font-serif text-3xl font-bold">{{ $item->exists ? 'Edit '.$item->name : 'Tambah Menu' }}</h1>
    </x-slot>

    @if ($categories->isEmpty())
        <p class="bg-white/70 p-6">Buat <a href="{{ route('menu-categories.create') }}" class="text-shu underline">kategori makanan</a> terlebih dahulu.</p>
    @else
        <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('menu-items.update', $item) : route('menu-items.store') }}" class="max-w-2xl space-y-5 bg-white/70 p-8">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="block text-sm font-medium">Nama menu</label>
                    <input id="name" name="name" required maxlength="100" value="{{ old('name', $item->name) }}" class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <label for="menu_category_id" class="block text-sm font-medium">Kategori</label>
                    <select id="menu_category_id" name="menu_category_id" required class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('menu_category_id', $item->menu_category_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('menu_category_id')" class="mt-1" />
                </div>
                <div>
                    <label for="price" class="block text-sm font-medium">Harga (Rp)</label>
                    <input id="price" name="price" type="number" min="0" step="500" required value="{{ old('price', $item->price) }}" class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
                    <x-input-error :messages="$errors->get('price')" class="mt-1" />
                </div>
                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $item->is_available)) class="border-sumi/30 text-shu focus:ring-shu">
                        Tersedia untuk dipesan
                    </label>
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium">Deskripsi <span class="text-sumi/40">(opsional)</span></label>
                <textarea id="description" name="description" rows="3" maxlength="500" class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">{{ old('description', $item->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-1" />
            </div>

            <div>
                <label for="image" class="block text-sm font-medium">Foto <span class="text-sumi/40">(opsional, maks. 2 MB)</span></label>
                @if ($item->image_url)
                    <div class="mt-2 flex items-center gap-4">
                        <img src="{{ $item->image_url }}" class="h-20 w-20 object-cover" alt="">
                        <label class="inline-flex items-center gap-2 text-sm">
                            <input type="checkbox" name="remove_image" value="1" class="border-sumi/30 text-shu focus:ring-shu"> Hapus foto
                        </label>
                    </div>
                @endif
                <input id="image" name="image" type="file" accept="image/*" class="mt-2 block text-sm">
                <x-input-error :messages="$errors->get('image')" class="mt-1" />
            </div>

            <div class="flex gap-3">
                <button class="bg-sumi px-6 py-2.5 text-washi hover:bg-shu">Simpan</button>
                <a href="{{ route('menu-items.index') }}" class="px-4 py-2.5 text-sumi/60 hover:text-sumi">Batal</a>
            </div>
        </form>
    @endif
</x-app-layout>
