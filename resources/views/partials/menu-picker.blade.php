{{-- Butuh: $categories (dengan items). Membuat input items[id] dan total berjalan via Alpine. --}}
<div x-data="{
        qty: {},
        prices: @js($categories->flatMap->items->pluck('price', 'id')),
        get total() { return Object.entries(this.qty).reduce((s, [id, q]) => s + (this.prices[id] || 0) * q, 0) },
        get count() { return Object.values(this.qty).reduce((s, q) => s + q, 0) },
        rp(n) { return 'Rp ' + n.toLocaleString('id-ID') },
        inc(id) { this.qty[id] = Math.min((this.qty[id] || 0) + 1, 50) },
        dec(id) { this.qty[id] = Math.max((this.qty[id] || 0) - 1, 0) },
    }" x-init="@foreach ($categories->flatMap->items as $item) qty[{{ $item->id }}] = {{ (int) old('items.'.$item->id, 0) }}; @endforeach">

    <x-input-error :messages="$errors->get('items')" class="mb-4" />

    @foreach ($categories as $category)
        <section class="mb-10">
            <div class="mb-4 flex items-baseline gap-3 border-b border-sumi/15 pb-2">
                <h2 class="font-serif text-2xl font-bold">{{ $category->name }}</h2>
                @if ($category->description)<p class="text-sm text-sumi/50">{{ $category->description }}</p>@endif
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($category->items as $item)
                    <div class="flex gap-4 bg-white/70 p-4" :class="qty[{{ $item->id }}] > 0 && 'ring-2 ring-shu'">
                        @if ($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="h-20 w-20 shrink-0 object-cover">
                        @else
                            <div class="flex h-20 w-20 shrink-0 items-center justify-center bg-sumi font-serif text-2xl text-kin">{{ mb_substr($item->name, 0, 1) }}</div>
                        @endif
                        <div class="flex flex-1 flex-col">
                            <p class="font-serif text-lg font-bold leading-tight">{{ $item->name }}</p>
                            @if ($item->description)<p class="mt-0.5 text-xs text-sumi/60">{{ $item->description }}</p>@endif
                            <div class="mt-auto flex items-center justify-between pt-2">
                                <span class="font-medium text-shu">{{ rupiah($item->price) }}</span>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="dec({{ $item->id }})" class="h-7 w-7 border border-sumi/30 hover:border-shu hover:text-shu" aria-label="Kurangi">−</button>
                                    <input type="number" name="items[{{ $item->id }}]" min="0" max="50" x-model.number="qty[{{ $item->id }}]"
                                           class="w-12 border-sumi/20 p-1 text-center text-sm focus:border-shu focus:ring-shu">
                                    <button type="button" @click="inc({{ $item->id }})" class="h-7 w-7 bg-sumi text-washi hover:bg-shu" aria-label="Tambah">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach

    <div class="sticky bottom-0 z-10 -mx-6 mt-6 flex items-center justify-between gap-4 bg-sumi px-6 py-4 text-washi shadow-2xl">
        <div>
            <p class="text-xs uppercase tracking-widest text-kin"><span x-text="count"></span> item</p>
            <p class="font-serif text-2xl font-bold" x-text="rp(total)"></p>
        </div>
        <button class="bg-shu px-8 py-3 font-serif text-lg font-bold tracking-wide hover:bg-shu-dark disabled:opacity-40" :disabled="count === 0">{{ $submitLabel ?? 'Pesan Sekarang' }}</button>
    </div>
</div>
