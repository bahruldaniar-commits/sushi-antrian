<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="bg-sumi font-sans text-sumi antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-6">
        <a href="{{ route('home') }}" class="flex flex-col items-center gap-3">
            <x-application-logo class="h-16 w-16" />
            <span class="font-serif text-2xl font-bold tracking-wide text-washi">Sushi Antrian</span>
            <span class="text-xs uppercase tracking-[0.3em] text-kin">Ruang Staf</span>
        </a>
        <div class="mt-8 w-full bg-washi px-8 py-8 shadow-2xl sm:max-w-md">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
