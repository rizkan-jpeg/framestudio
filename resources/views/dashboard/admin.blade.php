<x-layouts.app title="Dashboard">
    <x-page-header eyebrow="Studio" title="Jadwal & pemasukan" :subtitle="now()->translatedFormat('l, j F Y')">
        <x-slot:actions><a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="btn btn-primary"><x-icon name="calendar" /> Booking masuk</a></x-slot:actions>
    </x-page-header>
    <div class="mb-6 grid grid-cols-2 gap-px border border-line bg-line lg:grid-cols-4">
        <div class="bg-ink p-5 text-bone"><p class="eyebrow text-bone/60">Pemasukan {{ now()->translatedFormat('F') }}</p><p class="mt-2 font-display text-[38px] font-semibold leading-none">{{ rupiah($stats['income'], true) }}</p><p class="mt-2 text-xs text-bone/50">DP + pelunasan (simulasi)</p></div>
        <x-stat class="bg-surface p-5" label="Sesi 7 hari" :value="$stats['week']" hint="terkonfirmasi" />
        <x-stat class="bg-surface p-5" label="Menunggu DP" :value="$stats['pending']" hint="jadwal ditahan" />
        <x-stat class="bg-surface p-5" label="Perlu dikirim" :value="$stats['deliver']" hint="sudah dipotret" />
    </div>

    <section class="panel overflow-x-auto">
        <p class="border-b border-line px-5 py-4 font-semibold">Jadwal fotografer · 7 hari</p>
        <table class="w-full min-w-[860px] table-fixed text-sm">
            <thead><tr class="border-b border-line"><th class="w-40 px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-muted">Fotografer</th>@foreach ($days as $d)<th @class(['px-2 py-3 text-left text-xs font-semibold', 'text-accent' => $d->isToday(), 'text-muted' => ! $d->isToday()])>{{ $d->translatedFormat('D') }} <span class="font-display text-lg">{{ $d->format('j') }}</span></th>@endforeach</tr></thead>
            <tbody>@foreach ($photographers as $ph)
                <tr class="border-b border-line last:border-0">
                    <td class="px-4 py-3 align-top"><p class="font-semibold">{{ $ph->name }}</p><p class="text-xs text-muted">{{ $ph->specialty }}</p></td>
                    @foreach ($days as $d)
                        <td class="px-1.5 py-2 align-top">@foreach (($week[$ph->id.'|'.$d->toDateString()] ?? collect())->sortBy('start') as $b)
                            <a href="{{ route('admin.bookings.show', $b) }}" @class(['mb-1 block border-l-2 px-2 py-1.5 text-[11px] leading-tight', 'border-accent bg-accent/10' => $b->status === 'confirmed', 'border border-l-2 border-dashed border-warn bg-surface text-muted' => $b->status === 'pending'])><span class="font-semibold">{{ $b->start }}–{{ $b->end }}</span><br>{{ Str::limit($b->package->name, 18) }}</a>
                        @endforeach</td>
                    @endforeach
                </tr>
            @endforeach</tbody>
        </table>
        <p class="flex gap-4 border-t border-line px-5 py-3 text-xs text-muted"><span class="inline-flex items-center gap-1.5"><span class="size-2.5 bg-accent"></span>Terkonfirmasi</span><span class="inline-flex items-center gap-1.5"><span class="size-2.5 border border-dashed border-warn"></span>Menunggu DP</span></p>
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="panel">
            <p class="border-b border-line px-5 py-4 font-semibold">Perlu dikirim ke klien</p>
            @forelse ($toDeliver as $b)
                <a href="{{ route('admin.bookings.show', $b) }}" class="flex items-center justify-between gap-3 border-b border-line px-5 py-3 last:border-0 hover:bg-paper/60">
                    <div><p class="text-sm font-semibold">{{ $b->user->name }} · {{ $b->package->name }}</p><p class="text-xs text-muted">Dipotret {{ $b->date->translatedFormat('j M') }} · {{ $b->paid_off_at ? 'lunas' : 'belum lunas' }}</p></div>
                    <x-badge :tone="$b->paid_off_at ? 'ok' : 'warn'">{{ $b->paid_off_at ? 'Siap kirim' : 'Tunggu pelunasan' }}</x-badge>
                </a>
            @empty
                <x-empty title="Tidak ada antrean pengiriman" icon="check" />
            @endforelse
        </section>
        <section class="panel p-5">
            <p class="font-semibold">Nilai booking per kategori</p>
            @php $max = max(1, $byCategory->max('value')); @endphp
            <div class="mt-5 space-y-4">@foreach ($byCategory as $c)
                <div><div class="flex justify-between text-sm"><span class="font-medium">{{ \App\Models\Package::CATEGORIES[$c->category] }} <span class="text-muted">· {{ $c->n }} booking</span></span><span class="font-semibold">{{ rupiah($c->value, true) }}</span></div>
                <div class="mt-1.5 h-2 bg-line"><div class="h-full bg-ink" style="width: {{ round($c->value / $max * 100) }}%"></div></div></div>
            @endforeach</div>
        </section>
    </div>
</x-layouts.app>
