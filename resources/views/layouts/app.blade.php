<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-washi font-sans text-sumi antialiased">
    <div class="min-h-screen">
        @include('layouts.navigation')

        @isset($header)
            <header class="border-b border-sumi/10">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            @include('partials.flash')
            {{ $slot }}
        </main>
    </div>

    {{-- Pembaruan otomatis: halaman yang punya [data-live] mengambil ulang isinya tiap 5 detik --}}
    <div id="live-badge" class="fixed bottom-4 right-4 hidden items-center gap-2 bg-sumi px-3 py-1.5 text-xs text-washi shadow print:hidden">
        <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span> Live
    </div>
    <script>
        (() => {
            const box = document.querySelector('[data-live]');
            if (!box) return;
            const badge = document.getElementById('live-badge');
            badge.classList.replace('hidden', 'flex');

            const refresh = async () => {
                // Jangan ganggu staf yang sedang mengisi/menekan sesuatu di daftar
                if (document.hidden || box.contains(document.activeElement)) return;
                try {
                    const res = await fetch(location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                    if (res.redirected || !res.ok) return; // mis. sesi login habis
                    const fresh = new DOMParser().parseFromString(await res.text(), 'text/html').querySelector('[data-live]');
                    if (fresh && fresh.innerHTML !== box.innerHTML) box.innerHTML = fresh.innerHTML;
                    badge.style.opacity = 1;
                } catch (e) {
                    badge.style.opacity = .4; // server/internet terputus
                }
            };
            setInterval(refresh, 5000);
            document.addEventListener('visibilitychange', () => !document.hidden && refresh());
        })();
    </script>
</body>
</html>
