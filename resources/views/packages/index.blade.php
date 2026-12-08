<x-layouts.public title="Paket foto">
    <section class="mx-auto max-w-[1280px] px-6 pt-8">
        <h1 class="font-display text-6xl font-medium">{{ $category ? \App\Models\Package::CATEGORIES[$category] : 'Semua' }} <em>paket</em></h1>
        <nav class="mt-8 flex flex-wrap gap-2 border-b border-white/10 pb-6 text-[12px] font-semibold uppercase tracking-[.18em]">
            <a href="{{ route('packages.index') }}" @class(['px-4 py-2', 'bg-bone text-night' => ! $category, 'text-bone/60 hover:text-bone' => $category])>Semua</a>
            @foreach (\App\Models\Package::CATEGORIES as $k => $v)<a href="{{ route('packages.index', ['kategori' => $k]) }}" @class(['px-4 py-2', 'bg-bone text-night' => $category === $k, 'text-bone/60 hover:text-bone' => $category !== $k])>{{ $v }}</a>@endforeach
        </nav>
        @if ($packages->isEmpty())
            <p class="py-20 text-center text-bone/60">Belum ada paket di kategori ini.</p>
        @else
            <div class="mt-10 grid gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">@foreach ($packages as $p)<x-package-card :package="$p" />@endforeach</div>
        @endif
    </section>
</x-layouts.public>
