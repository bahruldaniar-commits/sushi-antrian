<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-washi font-sans text-sumi antialiased">
    <header class="border-b border-sumi/10">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <x-application-logo class="h-10 w-10" />
                <span class="font-serif text-xl font-bold tracking-wide">Sushi Antrian</span>
            </a>
            <nav class="flex items-center gap-6"><a href="{{ route('menu') }}" class="text-sm hover:text-shu">Menu</a>
            <a href="{{ route('login') }}" class="text-xs uppercase tracking-[0.2em] text-sumi/50 hover:text-shu">Staf</a></nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-12">
        @include('partials.flash')
        {{ $slot }}
    </main>

    <footer class="py-10 text-center text-xs tracking-widest text-sumi/40">
        いらっしゃいませ · Selamat datang
    </footer>
</body>
</html>
