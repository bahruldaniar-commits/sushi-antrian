<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-shu">Daftar Antrian</p>
                <h1 class="font-serif text-3xl font-bold">{{ \Illuminate\Support\Carbon::parse($date)->translatedFormat('l, d F Y') }}</h1>
            </div>
            <form method="GET" class="flex flex-wrap items-end gap-3 text-sm">
                <label class="block">
                    <span class="text-xs text-sumi/60">Tanggal</span>
                    <input type="date" name="date" value="{{ $date }}" class="mt-1 block border-sumi/20 bg-white py-1.5 text-sm focus:border-shu focus:ring-shu">
                </label>
                <label class="block">
                    <span class="text-xs text-sumi/60">Status</span>
                    <select name="status" class="mt-1 block border-sumi/20 bg-white py-1.5 text-sm focus:border-shu focus:ring-shu">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Ticket::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="bg-sumi px-4 py-2 text-washi hover:bg-shu">Terapkan</button>
                @if (request()->hasAny(['date', 'status']))
                    <a href="{{ route('dashboard') }}" class="py-2 text-sumi/60 hover:text-shu">Reset</a>
                @endif
            </form>
        </div>
    </x-slot>

    {{-- Isi di dalam data-live diperbarui otomatis (lihat layouts/app) --}}
    <div data-live>

    <div class="grid gap-4 sm:grid-cols-3">
        @foreach ([['Total antrian', $summary['total'], 'border-sumi'], ['Masih menunggu', $summary['menunggu'], 'border-shu'], ['Selesai', $summary['selesai'], 'border-kin']] as [$label, $value, $border])
            <div class="border-t-2 {{ $border }} bg-white/70 p-5">
                <p class="text-xs uppercase tracking-[0.2em] text-sumi/50">{{ $label }}</p>
                <p class="mt-1 font-serif text-4xl font-bold">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        @foreach ($categories as $category)
            @php($list = $tickets->get($category->id, collect()))
            <section class="bg-white/70">
                <header class="flex items-center justify-between bg-sumi px-5 py-3 text-washi">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-shu font-serif font-bold">{{ $category->prefix }}</span>
                        <div>
                            <p class="font-serif font-bold">{{ $category->name }}</p>
                            <p class="text-xs text-washi/60">{{ $category->range_label }}</p>
                        </div>
                    </div>
                    <span class="text-xs text-kin">{{ $list->count() }} antrian</span>
                </header>

                <ul class="divide-y divide-sumi/10">
                    @forelse ($list as $ticket)
                        <li class="px-5 py-4 {{ $ticket->status === 'dipanggil' ? 'bg-shu/5' : '' }}">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-serif text-2xl font-bold {{ in_array($ticket->status, ['batal', 'selesai']) ? 'text-sumi/40' : '' }}">{{ $ticket->code }}</p>
                                    <p class="text-sm">{{ $ticket->name }} · {{ $ticket->party_size }} org</p>
                                    @if ($ticket->phone)<p class="text-xs text-sumi/50">{{ $ticket->phone }}</p>@endif
                                </div>
                                @include('partials.status-badge')
                            </div>

                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                                @foreach (['panggil' => 'Panggil', 'panggil-ulang' => 'Panggil ulang', 'selesai' => 'Selesai', 'lewati' => 'Lewati'] as $action => $label)
                                    @if ($ticket->canDo($action))
                                        <form method="POST" action="{{ route('tickets.action', $ticket) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="action" value="{{ $action }}">
                                            <button class="px-3 py-1.5 font-medium {{ in_array($action, ['panggil', 'panggil-ulang']) ? 'bg-shu text-washi hover:bg-shu-dark' : ($action === 'selesai' ? 'bg-sumi text-washi hover:bg-sumi-soft' : 'border border-sumi/30 hover:border-sumi') }}">{{ $label }}</button>
                                        </form>
                                    @endif
                                @endforeach
                                <span class="flex-1"></span>
                                <a href="{{ route('tickets.edit', $ticket) }}" class="text-sumi/60 hover:text-shu">Edit</a>
                                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus antrian {{ $ticket->code }}?')">
                                    @csrf @method('DELETE')
                                    <button class="text-sumi/60 hover:text-shu">Hapus</button>
                                </form>
                            </div>
                        </li>
                    @empty
                        <li class="px-5 py-10 text-center text-sm text-sumi/40">Belum ada antrian.</li>
                    @endforelse
                </ul>
            </section>
        @endforeach
    </div>
    </div>
</x-app-layout>
