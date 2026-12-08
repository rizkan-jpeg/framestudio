@php $u = fn ($id, $w, $h) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&h={$h}&q=75"; @endphp
<x-layouts.public>
    <section class="mx-auto grid max-w-[1280px] gap-10 px-6 pb-20 pt-6 lg:grid-cols-[1fr_1.15fr] lg:items-center">
        <div class="fade-up">
            <p class="text-[11px] font-semibold uppercase tracking-[.32em] text-accent">Pernikahan · portrait · keluarga · produk</p>
            <h1 class="mt-6 font-display text-[56px] font-medium leading-[.95] tracking-tight sm:text-[84px]">Momen yang<br><em class="font-semibold">pantas dibingkai.</em></h1>
            <p class="mt-7 max-w-md text-[15px] leading-relaxed text-bone/70">Pilih paket, lihat jam yang masih kosong untuk setiap fotografer, lalu kunci jadwal dengan DP 50%. Foto hasil edit dikirim lewat galeri online setelah pelunasan.</p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('packages.index') }}" class="bg-bone px-7 py-3.5 text-[13px] font-semibold uppercase tracking-[.18em] text-night hover:bg-white">Lihat paket</a>
                <a href="#alur" class="border border-bone/30 px-7 py-3.5 text-[13px] font-semibold uppercase tracking-[.18em] hover:border-bone">Cara booking</a>
            </div>
        </div>
        <div class="grid grid-cols-[1.2fr_1fr] gap-3 fade-up">
            <img src="{{ $u('1639330907580-1be70acbc1e1', 700, 980) }}" alt="Foto pernikahan" class="row-span-2 h-full w-full object-cover">
            <img src="{{ $u('1544005313-94ddf0286df2', 560, 470) }}" alt="Foto portrait" class="aspect-[6/5] w-full object-cover">
            <img src="{{ $u('1542291026-7eec264c27ff', 560, 470) }}" alt="Foto produk sepatu" class="aspect-[6/5] w-full object-cover">
        </div>
    </section>

    <section class="border-y border-white/10">
        <div class="mx-auto grid max-w-[1280px] grid-cols-2 divide-x divide-white/10 px-6 text-center sm:grid-cols-4">
            @foreach ([[$packages->count(), 'paket aktif'], [$photographers->count(), 'fotografer'], ['50%', 'DP untuk konfirmasi'], ['H-3', 'batas booking & batal']] as [$v, $l])
                <div class="py-8"><p class="font-display text-4xl font-semibold italic">{{ $v }}</p><p class="mt-1 text-[11px] uppercase tracking-[.22em] text-bone/50">{{ $l }}</p></div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-[1280px] px-6 pt-20">
        <div class="flex flex-wrap items-end justify-between gap-4"><h2 class="font-display text-5xl font-medium">Paket <em>pilihan</em></h2><a href="{{ route('packages.index') }}" class="text-[12px] font-semibold uppercase tracking-[.2em] text-bone/60 hover:text-bone">Semua paket →</a></div>
        <div class="mt-10 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($packages->take(4) as $p)<x-package-card :package="$p" />@endforeach
        </div>
    </section>

    <section id="alur" class="mx-auto mt-24 max-w-[1280px] px-6">
        <div class="grid gap-px bg-white/10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['01', 'Pilih paket', 'Durasi, jumlah foto edit, dan isi paket tertulis jelas sejak awal.'], ['02', 'Pilih jadwal', 'Jam yang semua fotografernya penuh otomatis tertutup. Bisa pilih fotografer atau biarkan sistem memilih.'], ['03', 'Bayar DP 50%', 'Jadwal ditahan setelah booking dan terkonfirmasi setelah DP (simulasi).'], ['04', 'Terima galeri', 'Setelah sesi dan pelunasan, link galeri online dikirim ke dashboardmu.']] as [$n, $t, $d])
                <div class="bg-night p-7"><p class="font-display text-5xl italic text-accent">{{ $n }}</p><p class="mt-5 text-lg font-semibold">{{ $t }}</p><p class="mt-2 text-sm leading-relaxed text-bone/60">{{ $d }}</p></div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto mt-24 grid max-w-[1280px] gap-10 px-6 lg:grid-cols-[1fr_1.2fr] lg:items-center">
        <img src="{{ $u('1471341971476-ae15ff5dd4ea', 900, 700) }}" alt="Peralatan kamera di studio" class="aspect-[9/7] w-full object-cover">
        <div>
            <h2 class="font-display text-5xl font-medium">Tim <em>fotografer</em></h2>
            <div class="mt-8 divide-y divide-white/10 border-y border-white/10">
                @foreach ($photographers as $ph)
                    <div class="flex items-center gap-5 py-5"><span class="grid size-12 shrink-0 place-items-center rounded-full border border-bone/30 font-display text-lg italic">{{ $ph->initials() }}</span><div><p class="font-semibold">{{ $ph->name }} <span class="ml-2 text-[11px] uppercase tracking-[.2em] text-accent">{{ $ph->specialty }}</span></p><p class="mt-0.5 text-sm text-bone/60">{{ $ph->bio }}</p></div></div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.public>
