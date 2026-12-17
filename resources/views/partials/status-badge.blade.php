@php($colors = [
    'menunggu' => 'bg-washi-deep text-sumi',
    'dipanggil' => 'bg-shu text-washi',
    'selesai' => 'bg-sumi text-washi',
    'batal' => 'bg-transparent text-sumi/40 line-through border border-sumi/20',
    'dilewati' => 'bg-kin/20 text-kin border border-kin/40',
])
<span class="inline-block px-2.5 py-0.5 text-xs font-medium tracking-wide {{ $colors[$ticket->status] ?? '' }}">{{ $ticket->status_label }}</span>
