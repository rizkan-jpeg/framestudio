<x-layouts.app :title="$booking->code">
    <x-page-header :eyebrow="'Booking '.$booking->code" :title="$booking->package->name" :subtitle="$booking->date->translatedFormat('l, j F Y').' · '.$booking->start.'–'.$booking->end.' WIB'">
        <x-slot:actions><x-badge :tone="\App\Models\Booking::TONES[$booking->status]">{{ \App\Models\Booking::STATUSES[$booking->status] }}</x-badge></x-slot:actions>
    </x-page-header>
    @if ($booking->status !== 'cancelled')<x-booking-steps :booking="$booking" class="mb-8 max-w-3xl" />@endif

    <div class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        <section class="panel p-6">
            <dl class="grid gap-5 sm:grid-cols-2">
                <div><dt class="eyebrow">Fotografer</dt><dd class="mt-1 font-semibold">{{ $booking->photographer->name }}</dd><dd class="text-sm text-muted">{{ $booking->photographer->specialty }}</dd></div>
                <div><dt class="eyebrow">Lokasi</dt><dd class="mt-1 font-semibold">{{ $booking->location }}</dd></div>
                <div><dt class="eyebrow">Durasi & hasil</dt><dd class="mt-1 font-semibold">{{ $booking->package->hours }} jam · {{ $booking->package->edited_photos }} foto edit</dd></div>
                <div><dt class="eyebrow">Catatan</dt><dd class="mt-1 text-sm">{{ $booking->notes ?: '—' }}</dd></div>
                @if ($booking->admin_note)<div class="sm:col-span-2"><dt class="eyebrow">Pesan studio</dt><dd class="mt-1 border-l-2 border-accent pl-3 text-sm">{{ $booking->admin_note }}</dd></div>@endif
            </dl>
            @if ($booking->status === 'delivered' && $booking->gallery_url)
                <a href="{{ $booking->gallery_url }}" target="_blank" rel="noopener" class="btn btn-primary mt-8"><x-icon name="camera" /> Buka galeri foto</a>
            @endif
        </section>
        <section class="panel p-6">
            <p class="font-semibold">Pembayaran</p>
            <div class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-muted">Total paket</span><span class="font-semibold">{{ rupiah($booking->total) }}</span></div>
                <div class="flex justify-between"><span class="text-muted">DP 50%</span><span>{{ rupiah($booking->dp_amount) }} @if ($booking->dp_paid_at)<span class="text-ok">✓</span>@endif</span></div>
                <div class="flex justify-between"><span class="text-muted">Pelunasan</span><span>{{ rupiah($booking->total - $booking->dp_amount) }} @if ($booking->paid_off_at)<span class="text-ok">✓</span>@endif</span></div>
                <div class="flex justify-between border-t border-line pt-2 font-semibold"><span>Sisa tagihan</span><span>{{ rupiah($booking->status === 'cancelled' ? 0 : $booking->balance()) }}</span></div>
            </div>
            @if ($booking->status === 'pending')
                <form method="POST" action="{{ route('bookings.dp', $booking) }}" class="mt-5">@csrf<button class="btn btn-primary w-full">Bayar DP {{ rupiah($booking->dp_amount) }} (simulasi)</button></form>
            @elseif (in_array($booking->status, ['confirmed', 'shot']) && ! $booking->paid_off_at)
                <form method="POST" action="{{ route('bookings.payoff', $booking) }}" class="mt-5">@csrf<button class="btn btn-primary w-full">Lunasi {{ rupiah($booking->balance()) }} (simulasi)</button></form>
                <p class="mt-2 text-xs text-muted">Galeri dikirim setelah lunas.</p>
            @endif
            @if ($booking->cancellable())
                <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="mt-3">@csrf<button class="btn btn-ghost w-full" data-confirm="Batalkan booking ini?{{ $booking->dp_paid_at ? ' DP tidak dikembalikan.' : '' }}">Batalkan booking</button></form>
            @endif
            <p class="mt-4 text-xs text-muted">Pembayaran adalah simulasi; tidak ada uang yang ditransfer.</p>
        </section>
    </div>
</x-layouts.app>
