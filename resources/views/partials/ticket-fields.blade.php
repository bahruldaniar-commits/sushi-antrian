@php($ticket = $ticket ?? null)
<div>
    <label for="name" class="block text-sm font-medium">Nama</label>
    <input id="name" name="name" type="text" required maxlength="100" value="{{ old('name', $ticket?->name) }}"
           class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
    <x-input-error :messages="$errors->get('name')" class="mt-1" />
</div>
<div>
    <label for="party_size" class="block text-sm font-medium">Jumlah orang</label>
    <input id="party_size" name="party_size" type="number" min="1" max="50" required value="{{ old('party_size', $ticket?->party_size ?? 2) }}"
           class="mt-1 w-32 border-sumi/20 bg-white focus:border-shu focus:ring-shu">
    <p class="mt-1 text-xs text-sumi/50">Kategori meja ditentukan otomatis dari jumlah orang.</p>
    <x-input-error :messages="$errors->get('party_size')" class="mt-1" />
</div>
<div>
    <label for="phone" class="block text-sm font-medium">Nomor HP <span class="text-sumi/40">(opsional)</span></label>
    <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone', $ticket?->phone) }}"
           class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
    <x-input-error :messages="$errors->get('phone')" class="mt-1" />
</div>
