@php
    $statusColors = ['baru' => 'bg-washi-deep text-sumi', 'diproses' => 'bg-kin/20 text-kin border border-kin/40', 'siap' => 'bg-shu text-washi', 'selesai' => 'bg-sumi text-washi', 'batal' => 'text-sumi/40 line-through border border-sumi/20'];
    $payColors = ['belum_bayar' => 'border border-shu/50 text-shu', 'lunas' => 'bg-emerald-700 text-white', 'refund' => 'border border-sumi/30 text-sumi/60'];
@endphp
<span class="inline-block px-2.5 py-0.5 text-xs font-medium {{ $statusColors[$order->status] ?? '' }}">{{ $order->status_label }}</span>
<span class="inline-block px-2.5 py-0.5 text-xs font-medium {{ $payColors[$order->payment_status] ?? '' }}">{{ $order->payment_label }}</span>
