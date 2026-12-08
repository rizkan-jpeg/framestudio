@php $editing = $package->exists; @endphp
<x-layouts.app :title="$editing ? 'Edit paket' : 'Paket baru'">
    <x-page-header eyebrow="Paket" :title="$editing ? $package->name : 'Paket baru'" />
    <form method="POST" action="{{ $editing ? route('admin.packages.update', $package) : route('admin.packages.store') }}" class="grid gap-6 lg:grid-cols-[1.5fr_1fr]">
        @csrf @if ($editing) @method('PUT') @endif
        <section class="panel grid gap-4 p-6 sm:grid-cols-2">
            <x-field label="Nama paket" name="name" :value="$package->name" />
            <x-field label="Kategori" name="category" type="select" :options="\App\Models\Package::CATEGORIES" :value="$package->category" />
            <x-field class="sm:col-span-2" label="Tagline" name="tagline" :value="$package->tagline" />
            <x-field label="Harga (Rp)" name="price" type="number" :value="$package->price" />
            <x-field label="Durasi (jam)" name="hours" type="number" :value="$package->hours" hint="Jam mulai yang membuat sesi lewat 21.00 otomatis disembunyikan" />
            <x-field label="Jumlah foto edit" name="edited_photos" type="number" :value="$package->edited_photos" />
            <x-field class="sm:col-span-2" label="Deskripsi" name="description" type="textarea" rows="4" :value="$package->description" />
            <x-field class="sm:col-span-2" label="Yang didapat (satu per baris)" name="includes_text" type="textarea" rows="5" :value="implode(PHP_EOL, $package->includes ?? [])" />
            @error('includes')<p class="text-xs text-danger sm:col-span-2">{{ $message }}</p>@enderror
        </section>
        <section class="space-y-6">
            <div class="panel p-6">
                <x-field label="Foto (ID Unsplash, pisahkan koma)" name="photos_text" type="textarea" rows="3" :value="implode(', ', $package->photos ?? [])" hint="1–4 foto. Foto pertama jadi sampul." />
                @error('photos')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                @foreach ($errors->get('photos.*') as $m)<p class="mt-1 text-xs text-danger">{{ $m[0] }}</p>@endforeach
                <label class="mt-5 flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="active" value="1" @checked(old('active', $package->active)) class="size-4 accent-[#c23b2c]"> Aktif (tampil dan bisa dibooking)</label>
            </div>
            <div class="flex gap-3"><button class="btn btn-primary flex-1">{{ $editing ? 'Simpan perubahan' : 'Tambah paket' }}</button><a href="{{ route('admin.packages.index') }}" class="btn btn-ghost">Batal</a></div>
        </section>
    </form>
</x-layouts.app>
