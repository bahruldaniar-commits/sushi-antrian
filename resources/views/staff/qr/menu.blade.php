<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4 print:hidden">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-shu">QR Code</p>
                <h1 class="font-serif text-3xl font-bold">{{ $title }}</h1>
                <div class="mt-3 flex gap-2 text-sm">
                    <a href="{{ route('qr.menu', ['tujuan' => 'antrian']) }}" class="px-3 py-1 {{ $target === 'antrian' ? 'bg-shu text-washi' : 'border border-sumi/20 hover:border-shu' }}">QR Antrian</a>
                    <a href="{{ route('qr.menu', ['tujuan' => 'menu']) }}" class="px-3 py-1 {{ $target === 'menu' ? 'bg-shu text-washi' : 'border border-sumi/20 hover:border-shu' }}">QR Menu</a>
                </div>
            </div>
            <button type="button" onclick="window.print()" class="bg-sumi px-4 py-2 text-sm text-washi hover:bg-shu">Cetak QR</button>
        </div>
    </x-slot>

    <div class="grid gap-8 lg:grid-cols-2">
        {{-- Kartu yang dicetak dan ditaruh di meja --}}
        <div class="mx-auto w-full max-w-sm border-t-4 border-shu bg-white p-8 text-center shadow-sm">
            <p class="text-xs uppercase tracking-[0.3em] text-shu">Sushi Antrian</p>
            <h2 class="mt-2 font-serif text-2xl font-bold">{{ $title }}</h2>
            <div class="mx-auto mt-6 w-64 [&>svg]:h-auto [&>svg]:w-full">{!! $svg !!}</div>
            <p class="mt-6 text-sm text-sumi/70">{{ $caption }}</p>
            <p class="mt-2 break-all text-xs text-sumi/40">{{ $url }}</p>
        </div>

        <div class="space-y-4 text-sm print:hidden">
            <form method="GET" class="bg-white/70 p-5">
                <input type="hidden" name="tujuan" value="{{ $target }}">
                <label class="block">
                    <span class="block text-xs uppercase tracking-[0.2em] text-sumi/50">Alamat yang dituju QR</span>
                    <input type="url" name="url" value="{{ $url }}" class="mt-2 w-full border-sumi/20 bg-white text-sm focus:border-shu focus:ring-shu">
                </label>
                <div class="mt-3 flex gap-2">
                    <button class="bg-sumi px-4 py-2 text-washi hover:bg-shu">Buat Ulang QR</button>
                    <a href="{{ route('qr.menu', ['tujuan' => $target]) }}" class="border border-sumi/20 px-4 py-2 hover:border-shu">Pakai alamat otomatis</a>
                </div>
            </form>

            @if ($isLocal)
                <div class="border-l-4 border-shu bg-white/70 p-4">
                    <p class="font-semibold">QR ini hanya bisa dibuka di laptop ini.</p>
                    <p class="mt-1 text-sumi/70">Alamat 127.0.0.1 di HP menunjuk ke HP itu sendiri. Ganti dengan IP WiFi laptop, misalnya <code>http://192.168.1.116:8000/menu</code>.</p>
                </div>
            @endif

            <div class="bg-white/70 p-5">
                <p class="font-semibold">Agar bisa discan dari HP:</p>
                <ol class="mt-2 list-decimal space-y-1 pl-5 text-sumi/70">
                    <li>HP dan laptop tersambung ke WiFi yang sama.</li>
                    <li>Jalankan server dengan <code>php artisan serve --host=0.0.0.0 --port=8000</code>.</li>
                    <li>Kalau tidak terbuka di HP, izinkan PHP di Windows Firewall (Private network).</li>
                </ol>
            </div>
        </div>
    </div>
</x-app-layout>
