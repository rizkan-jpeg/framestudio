@props(['booking'])
@php
$steps = [['Jadwal ditahan', true], ['DP dibayar', (bool) $booking->dp_paid_at], ['Sesi foto', in_array($booking->status, ['shot', 'delivered'])], ['Lunas', (bool) $booking->paid_off_at], ['Galeri dikirim', $booking->status === 'delivered']];
@endphp
<ol {{ $attributes->class('grid grid-cols-5 gap-2') }}>
    @foreach ($steps as $i => [$label, $done])
        <li><span @class(['block h-1', 'bg-accent' => $done, 'bg-line' => ! $done])></span><span @class(['mt-2 block text-[11px] font-semibold uppercase tracking-wider', 'text-ink' => $done, 'text-muted' => ! $done])>{{ $label }}</span></li>
    @endforeach
</ol>
