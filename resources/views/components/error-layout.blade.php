@props([
    'code' => '404',
    'title' => 'Halaman tidak ditemukan',
    'description' => 'Halaman yang Anda cari tidak tersedia atau telah dipindahkan.',
    'icon' => 'search',
])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} · {{ $title }} · Reservasi Ruangan FEBI</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen overflow-hidden bg-gradient-to-br from-emerald-950 via-[#232529] to-[#141518] text-white">
    <div class="pointer-events-none absolute inset-0 bg-dots opacity-30"></div>
    <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-emerald-500/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-40 -left-24 h-96 w-96 rounded-full bg-amber-400/10 blur-3xl"></div>

    <div class="relative mx-auto flex min-h-screen w-full max-w-3xl flex-col px-5 py-8 sm:px-8">
        <x-logo light subtitle="FEBI · UIN MY BSK" />

        <div class="flex flex-1 items-center justify-center py-10">
            <div class="w-full overflow-hidden rounded-3xl border border-white/10 bg-white/[0.06] shadow-2xl shadow-emerald-950/40 backdrop-blur">
                <div class="h-1.5 w-full bg-gradient-to-r from-amber-400 via-emerald-400 to-amber-400"></div>

                <div class="px-6 py-10 text-center sm:px-10 sm:py-12">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-400 text-emerald-950 shadow-lg shadow-amber-500/20">
                        <x-icon :name="$icon" class="h-8 w-8" />
                    </span>

                    <p class="mt-6 font-display text-[78px] leading-none text-amber-300 sm:text-[96px]">{{ $code }}</p>
                    <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-white sm:text-3xl">{{ $title }}</h1>
                    <p class="mx-auto mt-3 max-w-lg text-sm leading-relaxed text-emerald-100/60">{{ $description }}</p>

                    <div class="mt-8 flex flex-col items-center justify-center gap-2.5 sm:flex-row">
                        <a href="{{ route('home') }}" class="btn-gold w-full sm:w-auto">
                            <x-icon name="home" class="h-4 w-4" /> Kembali ke Beranda
                        </a>
                        @auth
                            <a href="{{ auth()->user()->isAdmin() && ! request()->routeIs('home') ? route('admin.dashboard') : route('dashboard') }}"
                               class="btn w-full border border-white/15 bg-white/10 text-white hover:bg-white/15 sm:w-auto">
                                <x-icon name="external" class="h-4 w-4" /> Ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn w-full border border-white/15 bg-white/10 text-white hover:bg-white/15 sm:w-auto">
                                <x-icon name="lock" class="h-4 w-4" /> Masuk ke Akun
                            </a>
                        @endauth
                        <button type="button" onclick="history.back()"
                                class="btn w-full text-emerald-100/60 hover:bg-white/5 hover:text-white sm:w-auto">
                            <x-icon name="arrow-left" class="h-4 w-4" /> Halaman Sebelumnya
                        </button>
                    </div>
                </div>

                <div class="border-t border-white/8 bg-emerald-950/30 px-6 py-4 text-center">
                    <p class="text-[10.5px] leading-relaxed text-emerald-100/40">
                        Jika Anda yakin ini sebuah kesalahan, silakan hubungi administrator fakultas.
                        &copy; {{ date('Y') }} FEBI UIN MY BSK.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
