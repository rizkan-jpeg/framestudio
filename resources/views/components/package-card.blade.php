@props(['package'])
<a href="{{ route('packages.show', $package) }}" {{ $attributes->class('group block') }}>
    <div class="aspect-[4/5] overflow-hidden bg-white/5"><img src="{{ $package->photoUrl(0, 640, 800) }}" alt="{{ $package->name }}" loading="lazy" class="size-full object-cover transition duration-700 group-hover:scale-[1.04]"></div>
    <p class="mt-4 text-[11px] font-semibold uppercase tracking-[.24em] text-accent">{{ \App\Models\Package::CATEGORIES[$package->category] }} · {{ $package->hours }} jam</p>
    <p class="mt-1.5 font-display text-[28px] font-semibold leading-tight">{{ $package->name }}</p>
    <p class="mt-1 text-sm text-bone/60">{{ $package->tagline }}</p>
    <p class="mt-3 text-[15px] font-semibold">{{ rupiah($package->price) }} <span class="font-normal text-bone/50">· {{ $package->edited_photos }} foto edit</span></p>
</a>
