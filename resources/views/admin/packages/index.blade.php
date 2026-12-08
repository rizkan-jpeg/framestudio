<x-layouts.app title="Paket">
    <x-page-header eyebrow="Katalog" title="Paket foto" :subtitle="$packages->count().' paket'">
        <x-slot:actions><a href="{{ route('admin.packages.create') }}" class="btn btn-primary"><x-icon name="plus" /> Paket baru</a></x-slot:actions>
    </x-page-header>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>Paket</th><th>Kategori</th><th>Durasi</th><th class="text-right">Harga</th><th class="text-right">Booking</th><th></th></tr></thead>
            <tbody>@foreach ($packages as $p)
                <tr @class(['opacity-50' => ! $p->active])>
                    <td><div class="flex items-center gap-3"><img src="{{ $p->photoUrl(0, 100, 100) }}" alt="" class="size-11 object-cover"><div><p class="font-semibold">{{ $p->name }}</p><p class="text-xs text-muted">{{ $p->active ? $p->tagline : 'Nonaktif' }}</p></div></div></td>
                    <td class="text-sm">{{ \App\Models\Package::CATEGORIES[$p->category] }}</td>
                    <td class="text-sm">{{ $p->hours }} jam · {{ $p->edited_photos }} foto</td>
                    <td class="whitespace-nowrap text-right font-semibold">{{ rupiah($p->price) }}</td>
                    <td class="text-right tabular-nums">{{ $p->bookings_count }}</td>
                    <td class="whitespace-nowrap text-right"><a href="{{ route('admin.packages.edit', $p) }}" class="btn btn-ghost btn-sm">Edit</a>
                        <form method="POST" action="{{ route('admin.packages.destroy', $p) }}" class="inline">@csrf @method('DELETE')<button class="btn btn-danger btn-sm" data-confirm="Hapus paket ini? Paket yang sudah punya booking hanya dinonaktifkan.">Hapus</button></form></td>
                </tr>
            @endforeach</tbody>
        </table>
    </div>
</x-layouts.app>
