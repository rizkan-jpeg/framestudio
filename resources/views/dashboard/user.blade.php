<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Halo, {{ Str::before(auth()->user()->name, ' ') }}" title="Sesi fotomu" subtitle="Status booking, pembayaran, dan galeri.">
        <x-slot:actions><a href="{{ route('packages.index') }}" class="btn btn-primary"><x-icon name="camera" /> Booking sesi baru</a></x-slot:actions>
    </x-page-header>

    @if ($next)
        <a href="{{ route('bookings.show', $next) }}" class="mb-6 grid overflow-hidden border border-line bg-surface sm:grid-cols-[220px_1fr]">
            <img src="{{ $next->package->photoUrl(0, 440, 360) }}" alt="" class="h-full max-h-56 w-full object-cover">
            <div class="p-6">
                <p class="eyebrow">Sesi berikutnya · {{ $next->code }}</p>
                <p class="mt-2 font-display text-4xl font-semibold">{{ $next->package->name }}</p>
                <p class="mt-1 text-muted">{{ $next->date->translatedFormat('l, j F Y') }} · {{ $next->start }}–{{ $next->end }} · {{ $next->photographer->name }}</p>
                <x-booking-steps :booking="$next" class="mt-6 max-w-xl" />
                @if ($next->status === 'pending')<p class="mt-4 text-sm font-semibold text-accent">Bayar DP {{ rupiah($next->dp_amount) }} untuk mengonfirmasi →</p>@endif
            </div>
        </a>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1.5fr_1fr]">
        <section class="panel overflow-x-auto">
            <div class="flex items-center justify-between border-b border-line px-5 py-4"><p class="font-semibold">Riwayat booking</p><a href="{{ route('bookings.index') }}" class="text-xs font-semibold underline">Semua</a></div>
            @if ($bookings->isEmpty())
                <x-empty title="Belum ada booking" icon="camera">Pilih paket untuk sesi pertamamu.</x-empty>
            @else
            <table class="table"><tbody>
                @foreach ($bookings->take(6) as $b)
                    <tr class="cursor-pointer" onclick="location='{{ route('bookings.show', $b) }}'">
                        <td><p class="font-semibold">{{ $b->package->name }}</p><p class="text-xs text-muted">{{ $b->code }}</p></td>
                        <td class="whitespace-nowrap text-sm">{{ $b->date->translatedFormat('j M Y') }}</td>
                        <td><x-badge :tone="\App\Models\Booking::TONES[$b->status]">{{ \App\Models\Booking::STATUSES[$b->status] }}</x-badge></td>
                        <td class="text-right text-sm">@if ($b->status === 'delivered' && $b->gallery_url)<a href="{{ $b->gallery_url }}" target="_blank" rel="noopener" class="font-semibold text-accent underline">Galeri</a>@elseif ($b->balance() > 0 && $b->status !== 'cancelled')<span class="text-muted">sisa {{ rupiah($b->balance(), true) }}</span>@endif</td>
                    </tr>
                @endforeach
            </tbody></table>
            @endif
        </section>
        <section>
            <p class="mb-3 font-semibold">Paket populer</p>
            <div class="space-y-3">@foreach ($packages as $p)
                <a href="{{ route('packages.show', $p) }}" class="flex gap-4 border border-line bg-surface p-3 hover:border-ink">
                    <img src="{{ $p->photoUrl(0, 200, 200) }}" alt="" class="size-20 object-cover">
                    <div class="py-1"><p class="font-display text-2xl font-semibold leading-tight">{{ $p->name }}</p><p class="text-sm text-muted">{{ rupiah($p->price) }} · {{ $p->hours }} jam</p></div>
                </a>
            @endforeach</div>
        </section>
    </div>
</x-layouts.app>
