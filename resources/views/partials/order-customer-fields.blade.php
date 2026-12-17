@php($order = $order ?? null)
<div class="grid gap-4 sm:grid-cols-3">
    <div>
        <label for="customer_name" class="block text-sm font-medium">Nama pemesan</label>
        <input id="customer_name" name="customer_name" required maxlength="100" value="{{ old('customer_name', $order?->customer_name ?? ($ticket->name ?? '')) }}"
               class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
        <x-input-error :messages="$errors->get('customer_name')" class="mt-1" />
    </div>
    <div>
        <label for="table_number" class="block text-sm font-medium">Nomor meja <span class="text-sumi/40">(opsional)</span></label>
        <input id="table_number" name="table_number" maxlength="10" value="{{ old('table_number', $order?->table_number) }}"
               class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
        <x-input-error :messages="$errors->get('table_number')" class="mt-1" />
    </div>
    <div>
        <label for="note" class="block text-sm font-medium">Catatan <span class="text-sumi/40">(opsional)</span></label>
        <input id="note" name="note" maxlength="500" placeholder="mis. tanpa wasabi" value="{{ old('note', $order?->note) }}"
               class="mt-1 w-full border-sumi/20 bg-white focus:border-shu focus:ring-shu">
        <x-input-error :messages="$errors->get('note')" class="mt-1" />
    </div>
</div>
