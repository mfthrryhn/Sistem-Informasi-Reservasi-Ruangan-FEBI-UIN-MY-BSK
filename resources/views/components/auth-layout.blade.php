@props(['title' => 'Masuk', 'wide' => false])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · Reservasi Ruangan FEBI</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f5f7]">

<div class="grid min-h-screen lg:grid-cols-[1.02fr,1fr]">
    {{-- Brand panel --}}
    <aside class="relative hidden overflow-hidden bg-emerald-950 px-12 py-10 text-white lg:flex lg:flex-col lg:justify-between xl:px-16">
        <div class="pointer-events-none absolute inset-0 bg-dots opacity-40"></div>
        <div class="pointer-events-none absolute -right-32 -top-32 h-[420px] w-[420px] rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -left-24 h-[380px] w-[380px] rounded-full bg-amber-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute right-12 top-1/3 h-40 w-40 rotate-12 rounded-[2rem] border border-white/10"></div>
        <div class="pointer-events-none absolute right-24 top-1/3 h-40 w-40 rotate-45 rounded-[2rem] border border-amber-300/10"></div>

        <div class="relative">
            <x-logo light />
        </div>

        <div class="relative max-w-xl py-12">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-amber-300 backdrop-blur">
                <span class="h-1.5 w-1.5 animate-pulse-soft rounded-full bg-amber-400"></span>
                Reservasi Ruangan FEBI
            </span>

            <h1 class="mt-6 text-[44px] font-extrabold leading-[1.05] tracking-tight xl:text-[54px]">
                Satu ruang untuk<br>
                <span class="font-display font-normal italic text-amber-300">setiap ide besar.</span>
            </h1>
            <p class="mt-5 max-w-md text-[15px] leading-relaxed text-emerald-100/60">
                Ajukan peminjaman ruangan kampus secara online, pantau status persetujuan, dan pastikan jadwal Anda tidak bentrok dengan reservasi lain.
            </p>

            <div class="mt-8 grid gap-3 sm:grid-cols-2">
                <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur transition hover:bg-white/8">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-400 text-emerald-950">
                        <x-icon name="calendar-check" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <p class="text-xs font-bold">Validasi Otomatis</p>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-emerald-100/50">Cegah bentrok jadwal secara real-time.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur transition hover:bg-white/8">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-400/20 text-emerald-200 ring-1 ring-inset ring-emerald-300/20">
                        <x-icon name="shield" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <p class="text-xs font-bold">Aman & Terverifikasi</p>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-emerald-100/50">Hanya akun terdaftar yang dapat mengajukan.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="relative flex items-center justify-between border-t border-white/10 pt-5 text-[10px] text-emerald-100/35">
            <p>&copy; {{ date('Y') }} FEBI UIN MY BSK</p>
            <p class="uppercase tracking-[0.16em]">Sistem Reservasi Terpadu</p>
        </div>
    </aside>

    {{-- Form panel --}}
    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-8">
        <div class="w-full {{ $wide ? 'max-w-2xl' : 'max-w-[440px]' }}">
            <div class="mb-8 flex items-center justify-between lg:hidden">
                <x-logo />
                <a href="{{ route('home') }}" class="text-xs font-bold text-emerald-800">Beranda</a>
            </div>

            {{ $slot }}

            <p class="mt-8 text-center text-[11px] leading-relaxed text-slate-400">
                &copy; {{ date('Y') }} FEBI UIN MY BSK · Sistem Informasi Reservasi Ruangan<br>
                Dibangun untuk memudahkan seluruh sivitas akademika.
            </p>
        </div>
    </main>
</div>

</body>
</html>
