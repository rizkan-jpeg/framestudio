@props(['title' => null, 'description' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · ' : '' }}FrameStudio — booking jasa fotografi</title>
    <meta name="description" content="{{ $description ?? 'FrameStudio: pilih paket foto pernikahan, portrait, keluarga, atau produk, cek jadwal fotografer, lalu booking dengan DP 50%. Proyek portofolio dengan data contoh.' }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="{{ config('kit.fonts') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-night text-bone antialiased">
<p class="border-b border-white/10 px-4 py-1.5 text-center text-[11px] tracking-wide text-bone/60">{{ config('kit.demo_notice') }}</p>
<header>
    <div class="mx-auto flex max-w-[1280px] items-center justify-between px-6 py-6">
        <a href="{{ route('home') }}" class="flex items-baseline gap-1.5">
            <span class="font-display text-[28px] font-semibold italic leading-none">Frame</span><span class="text-[11px] font-semibold uppercase tracking-[.32em] text-bone/70">Studio</span><span class="ml-0.5 size-1.5 rounded-full bg-accent"></span>
        </a>
        <nav class="flex items-center gap-1 text-[13px] font-medium sm:gap-6">
            @foreach (['wedding', 'portrait', 'product'] as $c)
                <a href="{{ route('packages.index', ['kategori' => $c]) }}" class="hidden uppercase tracking-[.18em] text-bone/60 hover:text-bone md:inline">{{ \App\Models\Package::CATEGORIES[$c] }}</a>
            @endforeach
            <a href="{{ route('packages.index') }}" class="hidden uppercase tracking-[.18em] text-bone/60 hover:text-bone sm:inline">Semua paket</a>
            @auth
                <a href="{{ route(auth()->user()->homeRoute()) }}" class="ml-2 border border-bone/40 px-4 py-2 uppercase tracking-[.18em] hover:bg-bone hover:text-night">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-2 uppercase tracking-[.18em] text-bone/60 hover:text-bone">Masuk</a>
                <a href="{{ route('register') }}" class="border border-bone/40 px-4 py-2 uppercase tracking-[.18em] hover:bg-bone hover:text-night">Daftar</a>
            @endauth
        </nav>
    </div>
</header>
@if (session('ok') || session('error'))<div class="mx-auto max-w-[1280px] px-6 text-ink [&>div]:mb-4"><x-flash /></div>@endif
{{ $slot }}
<footer class="mt-24 border-t border-white/10">
    <div class="mx-auto flex max-w-[1280px] flex-wrap items-end justify-between gap-4 px-6 py-10 text-xs text-bone/50">
        <div><p class="font-display text-2xl italic text-bone">FrameStudio</p><p class="mt-1">Proyek portofolio Laravel oleh Rizkan Aziz · studio dan fotografer fiktif</p></div>
        <p>Foto: Unsplash (kredit di README) · pembayaran simulasi</p>
    </div>
</footer>
</body>
</html>
