<x-layouts.app :title="$booking->code">
    <x-page-header :eyebrow="'Booking '.$booking->code" :title="$booking->user->name.' · '.$booking->package->name" :subtitle="$booking->date->translatedFormat('l, j F Y').' · '.$booking->start.'–'.$booking->end.' · '.$booking->photographer->name">
        <x-slot:actions><a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost">← Semua booking</a></x-slot:actions>
    </x-page-header>
    @if ($booking->status !== 'cancelled')<x-booking-steps :booking="$booking" class="mb-8 max-w-3xl" />@endif
    <div class="grid gap-6 lg:grid-cols-[1fr_1fr]">
        <section class="panel p-6 text-sm">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div><dt class="eyebrow">Klien</dt><dd class="mt-1 font-semibold">{{ $booking->user->name }}</dd><dd class="text-muted">{{ $booking->user->email }}</dd></div>
                <div><dt class="eyebrow">Lokasi</dt><dd class="mt-1 font-semibold">{{ $booking->location }}</dd></div>
                <div><dt class="eyebrow">Catatan klien</dt><dd class="mt-1">{{ $booking->notes ?: '—' }}</dd></div>
                <div><dt class="eyebrow">Pembayaran</dt><dd class="mt-1 font-semibold">{{ rupiah($booking->paid()) }} / {{ rupiah($booking->total) }}</dd><dd class="text-muted">DP {{ $booking->dp_paid_at?->translatedFormat('j M, H.i') ?? 'belum' }} · lunas {{ $booking->paid_off_at?->translatedFormat('j M, H.i') ?? 'belum' }}</dd></div>
            </dl>
        </section>
        <section class="panel p-6">
            <p class="font-semibold">Perbarui status</p>
            <p class="mt-1 text-xs text-muted">Alur: Menunggu DP → Terkonfirmasi → Sudah dipotret → Foto dikirim (wajib lunas + link galeri).</p>
            <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="mt-5 grid gap-4">@csrf @method('PATCH')
                <x-field label="Status" name="status" type="select" :options="collect(\App\Models\Booking::STATUSES)->only(array_merge([$booking->status], \App\Models\Booking::FLOW[$booking->status]))->all()" :value="$booking->status" />
                <x-field label="Link galeri (https)" name="gallery_url" :value="$booking->gallery_url" placeholder="https://galeri.contoh.test/..." />
                <x-field label="Pesan untuk klien" name="admin_note" :value="$booking->admin_note" />
                <button class="btn btn-primary">Simpan</button>
            </form>
        </section>
    </div>
</x-layouts.app>
