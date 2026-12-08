<x-layouts.public :title="$package->name" :description="$package->name.' — '.$package->tagline">
    <section class="mx-auto grid max-w-[1280px] gap-12 px-6 pt-6 lg:grid-cols-[1.1fr_1fr]">
        <div>
            <div class="grid grid-cols-2 gap-3">
                <img src="{{ $package->photoUrl(0, 900, 1100) }}" alt="{{ $package->name }}" class="col-span-2 aspect-[4/3] w-full object-cover">
                @foreach (array_slice($package->photos, 1, 2) as $i => $p)<img src="{{ $package->photoUrl($i + 1, 600, 600) }}" alt="" class="aspect-square w-full object-cover">@endforeach
            </div>
        </div>
        <div>
            <a href="{{ route('packages.index', ['kategori' => $package->category]) }}" class="text-[11px] font-semibold uppercase tracking-[.28em] text-accent">{{ \App\Models\Package::CATEGORIES[$package->category] }}</a>
            <h1 class="mt-3 font-display text-6xl font-medium leading-none">{{ $package->name }}</h1>
            <p class="mt-4 text-bone/70">{{ $package->tagline }}</p>
            <p class="mt-6 font-display text-4xl font-semibold italic">{{ rupiah($package->price) }}</p>
            <p class="text-sm text-bone/50">DP 50%: {{ rupiah(intdiv($package->price, 2)) }}</p>
            <dl class="mt-8 grid grid-cols-2 border-y border-white/10 text-sm"><div class="border-r border-white/10 py-4"><dt class="text-bone/50">Durasi sesi</dt><dd class="mt-1 text-lg font-semibold">{{ $package->hours }} jam</dd></div><div class="py-4 pl-5"><dt class="text-bone/50">Foto edit</dt><dd class="mt-1 text-lg font-semibold">{{ $package->edited_photos }} foto</dd></div></dl>
            <ul class="mt-6 space-y-2 text-sm">@foreach ($package->includes as $i)<li class="flex gap-3"><span class="mt-2 size-1.5 shrink-0 rounded-full bg-accent"></span>{{ $i }}</li>@endforeach</ul>
            <p class="mt-6 text-sm leading-relaxed text-bone/70">{{ $package->description }}</p>

            <div id="jadwal" class="mt-10 bg-bone p-6 text-ink sm:p-8">
                <p class="font-display text-3xl font-semibold">Pilih jadwal</p>
                <form method="GET" action="{{ route('packages.show', $package) }}#jadwal" class="mt-4" data-autosubmit>
                    <label class="label" for="tanggal">Tanggal sesi</label>
                    <input id="tanggal" type="date" name="tanggal" value="{{ $date->toDateString() }}" min="{{ today()->addDays(3)->toDateString() }}" max="{{ today()->addDays(90)->toDateString() }}" class="input">
                </form>
                @guest
                    <p class="mt-5 text-sm text-muted">Masuk sebagai klien untuk booking.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary mt-3 w-full">Masuk untuk booking</a>
                @else
                    @if (auth()->user()->role !== 'user')
                        <p class="mt-5 text-sm text-muted">Masuk sebagai admin. <a href="{{ route('admin.packages.edit', $package) }}" class="font-semibold underline">Edit paket</a></p>
                    @else
                        <form method="POST" action="{{ route('bookings.store', $package) }}" class="mt-5 grid gap-4">@csrf
                            <input type="hidden" name="date" value="{{ $date->toDateString() }}">
                            @error('date')<p class="text-xs text-danger">{{ $message }}</p>@enderror
                            <div>
                                <p class="label">Jam mulai · {{ $date->translatedFormat('l, j F') }}</p>
                                <div class="grid grid-cols-3 gap-2 sm:grid-cols-5">
                                    @foreach ($slots as $start => $free)
                                        <label @class(['cursor-pointer' => $free, 'cursor-not-allowed opacity-40' => ! $free])>
                                            <input type="radio" name="start" value="{{ $start }}" class="peer sr-only" @disabled(! $free) @checked(old('start') === $start)>
                                            <span class="block border border-line py-2.5 text-center peer-checked:border-ink peer-checked:bg-ink peer-checked:text-bone"><span class="block text-sm font-semibold">{{ $start }}</span><span class="block text-[10px] uppercase tracking-wider">{{ $free ? count($free).' fotografer' : 'penuh' }}</span></span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('start')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                            </div>
                            <x-field label="Fotografer" name="photographer_id" type="select" :options="['' => 'Pilihkan yang tersedia'] + $photographers->mapWithKeys(fn ($p) => [$p->id => $p->name.' — '.$p->specialty])->all()" />
                            <x-field label="Lokasi pemotretan" name="location" :value="$package->category === 'studio' || $package->category === 'product' ? 'Studio FrameStudio' : ''" placeholder="Alamat / nama gedung" />
                            <x-field label="Catatan (opsional)" name="notes" type="textarea" rows="2" placeholder="Konsep, jumlah orang, dll." />
                            <button class="btn btn-primary w-full py-3 uppercase tracking-[.16em]">Tahan jadwal · bayar DP nanti</button>
                        </form>
                    @endif
                @endguest
            </div>
        </div>
    </section>

    <section class="mx-auto mt-24 max-w-[1280px] px-6">
        <h2 class="font-display text-4xl font-medium">Paket <em>lainnya</em></h2>
        <div class="mt-8 grid gap-6 sm:grid-cols-3">@foreach ($others as $p)<x-package-card :package="$p" />@endforeach</div>
    </section>
</x-layouts.public>
