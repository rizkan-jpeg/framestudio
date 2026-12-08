<x-layouts.app title="Fotografer">
    <x-page-header eyebrow="Tim" title="Fotografer" subtitle="Fotografer nonaktif tidak bisa dipilih untuk booking baru." />
    <div class="grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        <div class="space-y-4">
            @foreach ($photographers as $ph)
                <form method="POST" action="{{ route('admin.photographers.update', $ph) }}" @class(['panel grid gap-3 p-5 sm:grid-cols-[auto_1fr_1fr]', 'opacity-60' => ! $ph->active])>@csrf @method('PATCH')
                    <span class="grid size-12 place-items-center rounded-full bg-ink font-display text-lg italic text-bone">{{ $ph->initials() }}</span>
                    <x-field label="Nama" name="name" :value="$ph->name" />
                    <x-field label="Spesialisasi" name="specialty" :value="$ph->specialty" />
                    <x-field class="sm:col-span-3" label="Bio singkat" name="bio" :value="$ph->bio" />
                    <div class="flex flex-wrap items-center justify-between gap-3 sm:col-span-3">
                        <p class="text-xs text-muted">{{ $ph->upcoming_count }} sesi mendatang · {{ $ph->done_count }} sesi selesai</p>
                        <div class="flex items-center gap-4"><label class="flex items-center gap-2 text-sm"><input type="checkbox" name="active" value="1" @checked($ph->active) class="size-4 accent-[#c23b2c]"> Aktif</label><button class="btn btn-primary btn-sm">Simpan</button></div>
                    </div>
                </form>
            @endforeach
        </div>
        <form method="POST" action="{{ route('admin.photographers.store') }}" class="panel grid gap-4 self-start p-6">@csrf
            <p class="font-semibold">Tambah fotografer</p>
            <x-field label="Nama" name="name" />
            <x-field label="Spesialisasi" name="specialty" />
            <x-field label="Bio singkat" name="bio" type="textarea" rows="2" />
            <button class="btn btn-primary">Tambah</button>
        </form>
    </div>
</x-layouts.app>
