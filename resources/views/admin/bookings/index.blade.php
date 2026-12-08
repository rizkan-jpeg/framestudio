<x-layouts.app title="Booking">
    <x-page-header eyebrow="Booking" title="Semua booking" />
    <div class="mb-4 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('admin.bookings.index') }}" @class(['btn btn-sm', 'btn-primary' => ! $status, 'btn-ghost' => $status])>Semua</a>
        @foreach (\App\Models\Booking::STATUSES as $k => $v)<a href="{{ route('admin.bookings.index', ['status' => $k]) }}" @class(['btn btn-sm', 'btn-primary' => $status === $k, 'btn-ghost' => $status !== $k])>{{ $v }} <span class="opacity-60">{{ $counts[$k] ?? 0 }}</span></a>@endforeach
    </div>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Kode</th><th>Klien</th><th>Paket</th><th>Jadwal</th><th>Fotografer</th><th>Status</th><th class="text-right">Dibayar</th></tr></thead>
            <tbody>
            @forelse ($bookings as $b)
                <tr>
                    <td><a href="{{ route('admin.bookings.show', $b) }}" class="font-mono text-sm font-semibold underline">{{ $b->code }}</a></td>
                    <td class="text-sm font-medium">{{ $b->user->name }}</td>
                    <td class="text-sm">{{ $b->package->name }}</td>
                    <td class="whitespace-nowrap text-sm">{{ $b->date->translatedFormat('D, j M') }}<br><span class="text-muted">{{ $b->start }}–{{ $b->end }}</span></td>
                    <td class="text-sm">{{ $b->photographer->name }}</td>
                    <td><x-badge :tone="\App\Models\Booking::TONES[$b->status]">{{ \App\Models\Booking::STATUSES[$b->status] }}</x-badge></td>
                    <td class="whitespace-nowrap text-right text-sm">{{ rupiah($b->paid(), true) }} <span class="text-muted">/ {{ rupiah($b->total, true) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7"><x-empty title="Tidak ada booking" icon="calendar" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $bookings->links() }}</div>
</x-layouts.app>
