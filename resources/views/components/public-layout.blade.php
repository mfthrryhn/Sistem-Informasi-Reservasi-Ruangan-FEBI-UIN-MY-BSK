@props(['title' => 'Sistem Informasi Reservasi Ruangan FEBI'])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <meta name="description" content="Sistem Informasi Reservasi Ruangan FEBI UIN MY BSK berbasis web dengan validasi jadwal otomatis. Ajukan peminjaman ruangan kampus secara online, mudah dan transparan.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f4f5f7]" x-data="{ mobileOpen: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 16">

<header class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
        :class="scrolled ? 'border-b border-emerald-950/8 bg-[#f4f5f7]/90 backdrop-blur-xl shadow-[0_10px_30px_-24px_rgba(15,23,42,.4)]' : 'bg-transparent'">
    <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <x-logo />

        <nav class="hidden items-center gap-1 lg:flex">
            <a href="{{ route('home') }}#beranda" class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-emerald-900/5 hover:text-emerald-900">Beranda</a>
            <a href="{{ route('home') }}#ruangan" class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-emerald-900/5 hover:text-emerald-900">Ruangan</a>
            <a href="{{ route('home') }}#fitur" class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-emerald-900/5 hover:text-emerald-900">Fitur</a>
            <a href="{{ route('home') }}#cara-kerja" class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-emerald-900/5 hover:text-emerald-900">Cara Kerja</a>
        </nav>

        <div class="hidden items-center gap-2.5 lg:flex">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-outline btn-sm">
                    <x-icon name="home" class="h-4 w-4" /> Dashboard
                </a>
                <a href="{{ route('reservations.create') }}" class="btn-primary btn-sm">
                    <x-icon name="plus" class="h-4 w-4" /> Ajukan Reservasi
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary btn-sm">
                    Daftar Sekarang <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            @endauth
        </div>

        <button type="button" @click="mobileOpen = ! mobileOpen"
                class="flex h-10 w-10 items-center justify-center rounded-xl border border-emerald-950/8 bg-white/80 text-emerald-900 backdrop-blur lg:hidden">
            <x-icon name="menu" class="h-5 w-5" x-show="! mobileOpen" />
            <x-icon name="x" class="h-5 w-5" x-show="mobileOpen" x-cloak />
        </button>
    </div>

    <div x-cloak x-show="mobileOpen" x-transition.origin.top
         class="border-t border-emerald-950/5 bg-[#f4f5f7]/98 px-4 pb-5 pt-3 backdrop-blur-xl lg:hidden">
        <nav class="space-y-1">
            <a href="{{ route('home') }}#beranda" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-emerald-900/5">Beranda</a>
            <a href="{{ route('home') }}#ruangan" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-emerald-900/5">Ruangan</a>
            <a href="{{ route('home') }}#fitur" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-emerald-900/5">Fitur</a>
            <a href="{{ route('home') }}#cara-kerja" class="block rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-emerald-900/5">Cara Kerja</a>
        </nav>
        <div class="mt-4 grid grid-cols-2 gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-outline w-full">Dashboard</a>
                <a href="{{ route('reservations.create') }}" class="btn-primary w-full">Reservasi</a>
            @else
                <a href="{{ route('login') }}" class="btn-outline w-full">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary w-full">Daftar</a>
            @endauth
        </div>
    </div>
</header>

<main class="overflow-hidden">
    {{ $slot }}
</main>

<footer class="relative overflow-hidden bg-emerald-950 text-emerald-100">
    <div class="pointer-events-none absolute inset-0 bg-dots opacity-30"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-emerald-600/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1.4fr,1fr,1fr,1.1fr]">
            <div>
                <x-logo light />
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-emerald-100/60">
                    Platform reservasi ruangan Fakultas Ekonomi dan Bisnis Islam UIN MY BSK. Ajukan, pantau, dan gunakan ruangan kampus dengan lebih mudah, cepat, dan tanpa bentrok jadwal.
                </p>
                <div class="mt-6 flex gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/8 ring-1 ring-inset ring-white/10">
                        <x-icon name="mail" class="h-4 w-4 text-amber-300" />
                    </span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/8 ring-1 ring-inset ring-white/10">
                        <x-icon name="phone" class="h-4 w-4 text-amber-300" />
                    </span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/8 ring-1 ring-inset ring-white/10">
                        <x-icon name="map-pin" class="h-4 w-4 text-amber-300" />
                    </span>
                </div>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-amber-300">Navigasi</h4>
                <ul class="mt-4 space-y-2.5 text-sm text-emerald-100/60">
                    <li><a href="{{ route('home') }}#beranda" class="transition hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('home') }}#ruangan" class="transition hover:text-white">Daftar Ruangan</a></li>
                    <li><a href="{{ route('home') }}#fitur" class="transition hover:text-white">Fitur Sistem</a></li>
                    <li><a href="{{ route('home') }}#cara-kerja" class="transition hover:text-white">Cara Kerja</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-amber-300">Akun</h4>
                <ul class="mt-4 space-y-2.5 text-sm text-emerald-100/60">
                    <li><a href="{{ route('login') }}" class="transition hover:text-white">Masuk</a></li>
                    <li><a href="{{ route('register') }}" class="transition hover:text-white">Daftar Akun</a></li>
                    <li><a href="{{ route('reservations.create') }}" class="transition hover:text-white">Ajukan Reservasi</a></li>
                    <li><a href="{{ route('schedule') }}" class="transition hover:text-white">Jadwal Ruangan</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-[0.18em] text-amber-300">Kontak</h4>
                <ul class="mt-4 space-y-3 text-sm text-emerald-100/60">
                    <li class="flex gap-2.5"><x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-300" /> Gedung FEBI, Kampus UIN MY BSK, Banjarmasin</li>
                    <li class="flex gap-2.5"><x-icon name="mail" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-300" /> reservasi@febi.uinmybsk.ac.id</li>
                    <li class="flex gap-2.5"><x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-300" /> Senin – Jumat, 07.00 – 22.00 WITA</li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-white/8 pt-6 text-[11px] text-emerald-100/40 sm:flex-row">
            <p>&copy; {{ date('Y') }} FEBI UIN MY BSK. Seluruh hak cipta dilindungi.</p>
            <p>Sistem Informasi Reservasi Ruangan Berbasis Web dengan Validasi Jadwal</p>
        </div>
    </div>
</footer>

</body>
</html>
