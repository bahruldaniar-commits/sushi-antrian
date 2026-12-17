<x-public-layout>
    <p class="text-xs uppercase tracking-[0.3em] text-shu">お品書き · Oshinagaki</p>
    <h1 class="mt-2 font-serif text-4xl font-bold">Menu Kami</h1>
    @if ($ticket)
        <p class="mt-2 text-sm text-sumi/60">Pesanan akan dikaitkan dengan antrian <strong class="text-sumi">{{ $ticket->code }}</strong>.</p>
    @endif

    <form method="POST" action="{{ route('order.store') }}" class="mt-8">
        @csrf
        @if ($ticket)<input type="hidden" name="ticket_token" value="{{ $ticket->token }}">@endif

        <div class="mb-10 bg-white/70 p-6">
            @include('partials.order-customer-fields')
        </div>

        @if ($categories->isEmpty())
            <p class="py-16 text-center text-sumi/50">Menu belum tersedia.</p>
        @else
            @include('partials.menu-picker')
        @endif
    </form>
</x-public-layout>
