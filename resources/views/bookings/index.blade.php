<x-layouts.app title="Booking saya">
    <x-page-header eyebrow="Booking" title="Booking saya" />
    <div class="panel overflow-x-auto">
        @if ($bookings->isEmpty())
            <x-empty title="Belum ada booking" icon="camera"><a href="{{ route('packages.index') }}" class="font-semibold underline">Lihat paket</a></x-empty>
        @else
        <table class="table">
            <thead><tr><th>Kode</th><th>Paket</th><th>Jadwal</th><th>Fotografer</th><th>Status</th><th class="text-right">Dibayar</th></tr></thead>
            <tbody>@foreach ($bookings as $b)
                <tr>
                    <td><a href="{{ route('bookings.show', $b) }}" class="font-mono text-sm font-semibold underline">{{ $b->code }}</a></td>
                    <td class="font-medium">{{ $b->package->name }}</td>
                    <td class="whitespace-nowrap text-sm">{{ $b->date->translatedFormat('D, j M Y') }}<br><span class="text-muted">{{ $b->start }}–{{ $b->end }}</span></td>
                    <td class="text-sm">{{ $b->photographer->name }}</td>
                    <td><x-badge :tone="\App\Models\Booking::TONES[$b->status]">{{ \App\Models\Booking::STATUSES[$b->status] }}</x-badge></td>
                    <td class="whitespace-nowrap text-right text-sm">{{ rupiah($b->paid()) }}<br><span class="text-muted">dari {{ rupiah($b->total) }}</span></td>
                </tr>
            @endforeach</tbody>
        </table>
        @endif
    </div>
</x-layouts.app>
