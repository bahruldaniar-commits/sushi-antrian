<x-public-layout>
    <section class="relative overflow-hidden bg-sumi px-8 py-20 text-center text-washi sm:px-16">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-shu/90"></div>
        <div class="relative">
            <p class="font-serif text-lg tracking-[0.4em] text-kin">いらっしゃいませ</p>
            <h1 class="mt-4 font-serif text-4xl font-extrabold leading-tight sm:text-6xl">Irasshaimase</h1>
            <p class="mx-auto mt-5 max-w-md text-washi/70">Ambil nomor antrian Anda, lalu tunggu dengan tenang. Kami akan memanggil Anda saat meja siap.</p>

            <a href="{{ route('ticket.create') }}"
               class="mt-10 inline-block bg-shu px-12 py-5 font-serif text-xl font-bold tracking-wide shadow-lg transition hover:bg-shu-dark">
                Ambil Nomor Antrian
            </a>
            <a href="{{ route('menu') }}" class="mt-10 ml-0 inline-block border border-washi/40 px-10 py-5 font-serif text-xl font-bold tracking-wide transition hover:border-kin hover:text-kin sm:ml-3">Lihat Menu</a>
        </div>
    </section>

    <section class="mt-10 grid gap-6 sm:grid-cols-3">
        <div class="border-t-2 border-shu bg-white/60 p-6 sm:col-span-1">
            <p class="text-xs uppercase tracking-[0.25em] text-sumi/50">Sedang menunggu</p>
            <p class="mt-2 font-serif text-5xl font-bold">{{ $waiting }}</p>
            <p class="text-sm text-sumi/60">rombongan hari ini</p>
        </div>
        <div class="bg-white/60 p-6 text-sm leading-relaxed text-sumi/70 sm:col-span-2">
            <p class="font-serif text-lg font-bold text-sumi">Cara kerja</p>
            <ol class="mt-3 list-inside list-decimal space-y-1">
                <li>Isi nama dan jumlah orang dalam rombongan.</li>
                <li>Simpan halaman tiket Anda untuk memantau posisi antrian.</li>
                <li>Saat status menjadi <strong class="text-shu">Dipanggil</strong>, silakan menuju meja kasir.</li>
            </ol>
        </div>
    </section>
</x-public-layout>
