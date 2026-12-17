@if (session('status'))
    <div class="mb-6 border-l-4 border-kin bg-white/70 px-4 py-3 text-sm text-sumi">{{ session('status') }}</div>
@endif
@if (session('error'))
    <div class="mb-6 border-l-4 border-shu bg-white/70 px-4 py-3 text-sm text-shu-dark">{{ session('error') }}</div>
@endif
