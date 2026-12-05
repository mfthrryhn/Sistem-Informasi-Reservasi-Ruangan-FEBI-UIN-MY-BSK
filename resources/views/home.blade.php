<x-public-layout>
    {{-- ================= HERO ================= --}}
    <section id="beranda" class="relative pt-[76px]">
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute inset-0 bg-grid mask-fade-b opacity-70"></div>
            <div class="absolute -left-40 top-10 h-[500px] w-[500px] rounded-full bg-emerald-300/25 blur-3xl"></div>
            <div class="absolute -right-32 top-0 h-[520px] w-[520px] rounded-full bg-amber-200/30 blur-3xl"></div>
            <div class="absolute left-1/3 top-2/3 h-64 w-64 rounded-full bg-teal-200/20 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 pb-16 pt-14 sm:px-6 lg:px-8 lg:pb-24 lg:pt-20">
            <div class="grid items-center gap-14 lg:grid-cols-[1.05fr,0.95fr]">
                <div data-reveal>
                    <span class="section-eyebrow">
                        <span class="flex h-4 w-4 items-center justify-center rounded-full bg-emerald-700 text-white">
                            <x-icon name="check" class="h-2.5 w-2.5" />
                        </span>
                        Sistem Reservasi Ruangan · FEBI UIN MY BSK
                    </span>

                    <h1 class="mt-6 text-balance text-[42px] font-extrabold leading-[1.04] tracking-[-0.03em] text-ink-900 sm:text-6xl lg:text-[68px]">
                        Reservasi ruangan kampus, kini
                        <span class="relative whitespace-nowrap font-display font-normal italic text-emerald-800">
                            tanpa ribet.
                            <svg class="absolute -bottom-2 left-0 h-3 w-full text-amber-400/70" viewBox="0 0 300 12" fill="none" preserveAspectRatio="none">
                                <path d="M2 9c60-6 120-7 180-4 40 2 80 3 116 1" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </h1>

                    <p class="mt-6 max-w-xl text-[15px] leading-relaxed text-slate-500 sm:text-base">
                        Ajukan peminjaman ruangan secara online, lihat jadwal yang tersedia, dan biarkan sistem memvalidasi bentrok jadwal untuk Anda. Transparan dari pengajuan hingga persetujuan admin.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ route('reservations.create') }}" class="btn-primary px-6 py-3.5 text-sm">
                                Ajukan Reservasi <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('rooms.index') }}" class="btn-outline px-6 py-3.5 text-sm">
                                <x-icon name="building" class="h-4 w-4" /> Jelajahi Ruangan
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn-primary px-6 py-3.5 text-sm">
                                Mulai Sekarang <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('login') }}" class="btn-outline px-6 py-3.5 text-sm">
                                <x-icon name="lock" class="h-4 w-4" /> Masuk Akun
                            </a>
                        @endauth
                    </div>

                    <div class="mt-9 flex flex-wrap items-center gap-x-7 gap-y-4">
                        <div class="flex -space-x-2.5">
                            @foreach (['AF', 'SN', 'MR', 'DL'] as $i => $initial)
                                <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#f4f5f7] text-[10px] font-extrabold text-white shadow-sm
                                    {{ ['bg-emerald-700', 'bg-amber-500', 'bg-teal-700', 'bg-emerald-900'][$i] }}">{{ $initial }}</span>
                            @endforeach
                            <span class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-[#f4f5f7] bg-white text-[9px] font-extrabold text-emerald-900 shadow-sm">+{{ max($stats['users'] - 4, 0) }}</span>
                        </div>
                        <div class="text-xs leading-relaxed text-slate-500">
                            <p class="font-bold text-ink-900">Mahasiswa & dosen FEBI</p>
                            <p>Sudah menggunakan sistem reservasi terpadu</p>
                        </div>
                        <div class="hidden h-8 w-px bg-emerald-950/10 sm:block"></div>
                        <div class="flex items-center gap-2">
                            <div class="flex text-amber-400">
                                @foreach (range(1, 5) as $star)
                                    <x-icon name="star" class="h-3.5 w-3.5 fill-amber-400" />
                                @endforeach
                            </div>
                            <span class="text-[11px] font-semibold text-slate-500">Mudah & cepat</span>
                        </div>
                    </div>
                </div>

                {{-- Hero visual --}}
                <div class="relative mx-auto w-full max-w-[520px] lg:max-w-none" data-reveal>
                    <div class="pointer-events-none absolute left-1/2 top-1/2 h-[380px] w-[380px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-dashed border-emerald-800/15"></div>
                    <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-[2rem] bg-amber-300/60 blur-xl"></div>

                    <div class="relative rounded-[26px] border border-white/70 bg-white/90 p-2 shadow-[0_40px_80px_-40px_rgba(15,23,42,.45)] backdrop-blur">
                        <div class="rounded-[20px] border border-emerald-950/5 bg-[#fafafa] p-5">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-800/50">Jadwal hari ini</p>
                                    <h3 class="mt-1 text-lg font-extrabold text-ink-900">Ketersediaan Ruangan</h3>
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-900/10 bg-white px-2.5 py-1.5 text-[10px] font-bold text-slate-500">
                                    <x-icon name="calendar" class="h-3.5 w-3.5 text-emerald-700" /> {{ now()->translatedFormat('d M') }}
                                </span>
                            </div>

                            <div class="mt-5 space-y-2.5">
                                @forelse ($featuredRooms as $index => $room)
                                    @php
                                        $barWidth = [62, 38, 55][$index] ?? 50;
                                        $tone = ['bg-emerald-500', 'bg-rose-400', 'bg-amber-400'][$index] ?? 'bg-emerald-500';
                                        $status = ['Tersedia', 'Terpakai', 'Hampir penuh'][$index] ?? 'Tersedia';
                                    @endphp
                                    <div class="rounded-2xl border border-emerald-950/6 bg-white p-3.5 transition hover:border-emerald-800/20 hover:shadow-sm">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 ring-1 ring-inset ring-emerald-600/10">
                                                <x-icon name="building" class="h-4 w-4" />
                                            </span>
                                            <div class="min-w-0 flex-1">
                                                <p class="truncate text-xs font-bold text-ink-900">{{ $room->name }}</p>
                                                <p class="text-[10px] text-slate-400">{{ $room->capacity }} orang · {{ $room->code }}</p>
                                            </div>
                                            <span class="flex items-center gap-1 text-[9px] font-bold uppercase tracking-wide text-slate-400">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $tone }}"></span> {{ $status }}
                                            </span>
                                        </div>
                                        <div class="mt-2.5 flex items-center gap-2">
                                            <span class="text-[9px] font-bold text-slate-300">07:00</span>
                                            <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-100">
                                                <div class="h-full rounded-full {{ $tone }}" style="width: {{ $barWidth }}%"></div>
                                            </div>
                                            <span class="text-[9px] font-bold text-slate-300">22:00</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="rounded-2xl border border-dashed border-emerald-900/10 p-6 text-center text-xs text-slate-400">Belum ada data ruangan.</div>
                                @endforelse
                            </div>

                            <div class="mt-4 flex items-center justify-between rounded-xl bg-emerald-950 px-3.5 py-3">
                                <div class="flex items-center gap-2 text-[10px] font-semibold text-emerald-100/70">
                                    <x-icon name="shield" class="h-4 w-4 text-amber-300" /> Validasi bentrok otomatis aktif
                                </div>
                                <span class="flex h-2 w-2 animate-pulse-soft rounded-full bg-emerald-400"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Floating cards --}}
                    <div class="absolute -left-4 top-24 hidden animate-float rounded-2xl border border-white bg-white/95 p-3 shadow-xl shadow-emerald-950/10 backdrop-blur sm:block">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                <x-icon name="check-circle" class="h-4 w-4" />
                            </span>
                            <div>
                                <p class="text-[10px] font-bold text-ink-900">Reservasi disetujui</p>
                                <p class="text-[9px] text-slate-400">Seminar FEBI · 08.00 WITA</p>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-6 -right-2 hidden animate-float-slow rounded-2xl border border-white bg-white/95 p-3 shadow-xl shadow-emerald-950/10 backdrop-blur sm:block">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                                <x-icon name="calendar-check" class="h-4 w-4" />
                            </span>
                            <div>
                                <p class="text-[10px] font-bold text-ink-900">Jadwal aman</p>
                                <p class="text-[9px] text-slate-400">Tidak ada bentrok</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= STATS ================= --}}
    <section class="relative border-y border-emerald-950/5 bg-white/60">
        <div class="mx-auto grid max-w-7xl grid-cols-2 divide-emerald-950/5 px-4 sm:grid-cols-4 sm:divide-x sm:px-6 lg:px-8">
            @php
                $statItems = [
                    ['icon' => 'building', 'value' => $stats['rooms'].'+', 'label' => 'Ruangan aktif'],
                    ['icon' => 'calendar-check', 'value' => $stats['reservations'].'+', 'label' => 'Reservasi disetujui'],
                    ['icon' => 'sparkles', 'value' => $stats['facilities'], 'label' => 'Jenis fasilitas'],
                    ['icon' => 'users', 'value' => $stats['users'].'+', 'label' => 'Pengguna terdaftar'],
                ];
            @endphp
            @foreach ($statItems as $item)
                <div class="flex items-center gap-4 px-2 py-6 sm:justify-center sm:py-7" data-reveal>
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-900/5 text-emerald-800 ring-1 ring-inset ring-emerald-900/8">
                        <x-icon :name="$item['icon']" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-xl font-extrabold tracking-tight text-ink-900 sm:text-2xl">{{ $item['value'] }}</p>
                        <p class="text-[10.5px] font-semibold text-slate-400">{{ $item['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= ROOMS ================= --}}
    <section id="ruangan" class="relative py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end" data-reveal>
                <div class="max-w-xl">
                    <span class="section-eyebrow"><x-icon name="building" class="h-3.5 w-3.5" /> Ruangan Unggulan</span>
                    <h2 class="mt-4 text-balance text-3xl font-extrabold tracking-tight text-ink-900 sm:text-4xl">
                        Temukan ruangan yang <span class="font-display italic text-emerald-800">tepat</span> untuk kegiatan Anda
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-500">
                        Dari aula besar hingga ruang diskusi, semua informasi kapasitas, fasilitas, dan jadwal tersedia dalam satu tempat.
                    </p>
                </div>
                <a href="{{ route('rooms.index') }}" class="btn-outline shrink-0">
                    Lihat semua ruangan <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featuredRooms as $room)
                    <div data-reveal>
                        <x-room-card :room="$room" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= FEATURES ================= --}}
    <section id="fitur" class="relative overflow-hidden bg-white py-20 lg:py-28">
        <div class="pointer-events-none absolute inset-0 bg-dots-dark opacity-40"></div>
        <div class="pointer-events-none absolute -right-32 top-1/4 h-96 w-96 rounded-full bg-emerald-100/60 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center" data-reveal>
                <span class="section-eyebrow"><x-icon name="sparkles" class="h-3.5 w-3.5" /> Fitur Utama</span>
                <h2 class="mt-4 text-balance text-3xl font-extrabold tracking-tight text-ink-900 sm:text-4xl">
                    Dirancang untuk pengalaman reservasi yang <span class="font-display italic text-emerald-800">tanpa hambatan</span>
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-500">
                    Semua yang Anda butuhkan untuk mengelola peminjaman ruangan kampus, dari pencarian hingga persetujuan.
                </p>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @php
                    $features = [
                        ['icon' => 'calendar-check', 'title' => 'Validasi Jadwal Otomatis', 'desc' => 'Sistem memeriksa bentrok jadwal secara instan saat Anda mengajukan reservasi.'],
                        ['icon' => 'search', 'title' => 'Pencarian Cerdas', 'desc' => 'Temukan ruangan berdasarkan kapasitas, fasilitas, dan ketersediaan waktu.'],
                        ['icon' => 'clock', 'title' => 'Jadwal Real-time', 'desc' => 'Lihat ketersediaan seluruh ruangan dalam tampilan timeline yang mudah dibaca.'],
                        ['icon' => 'shield', 'title' => 'Persetujuan Admin', 'desc' => 'Setiap pengajuan diperiksa admin sebelum ruangan resmi dapat digunakan.'],
                        ['icon' => 'clipboard', 'title' => 'Riwayat Reservasi', 'desc' => 'Pantau status dan seluruh riwayat peminjaman Anda kapan saja lewat dashboard.'],
                        ['icon' => 'users', 'title' => 'Untuk Mahasiswa & Dosen', 'desc' => 'Satu akun untuk seluruh sivitas akademika dengan proses yang setara dan transparan.'],
                    ];
                @endphp

                @foreach ($features as $feature)
                    <div class="group relative overflow-hidden rounded-2xl border border-emerald-950/7 bg-[#fafafa] p-6 transition-all duration-300 hover:-translate-y-1 hover:border-emerald-800/20 hover:bg-white hover:shadow-[0_24px_50px_-32px_rgba(15,23,42,.4)]" data-reveal>
                        <div class="absolute -right-8 -top-8 h-24 w-24 rounded-full bg-emerald-100/0 transition group-hover:bg-emerald-100/70"></div>
                        <span class="relative flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-900 text-amber-300 shadow-lg shadow-emerald-950/15 transition group-hover:scale-105 group-hover:bg-emerald-800">
                            <x-icon :name="$feature['icon']" class="h-5 w-5" />
                        </span>
                        <h3 class="relative mt-5 text-base font-extrabold text-ink-900">{{ $feature['title'] }}</h3>
                        <p class="relative mt-2 text-[13px] leading-relaxed text-slate-500">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= HOW IT WORKS ================= --}}
    <section id="cara-kerja" class="relative py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-14 lg:grid-cols-[0.9fr,1.1fr]">
                <div class="lg:sticky lg:top-28" data-reveal>
                    <span class="section-eyebrow"><x-icon name="info" class="h-3.5 w-3.5" /> Cara Kerja</span>
                    <h2 class="mt-4 text-balance text-3xl font-extrabold tracking-tight text-ink-900 sm:text-4xl">
                        Tiga langkah, ruangan siap <span class="font-display italic text-emerald-800">digunakan.</span>
                    </h2>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-500">
                        Proses pengajuan yang sederhana dengan validasi berlapis, sehingga jadwal kuliah dan kegiatan fakultas tetap berjalan lancar.
                    </p>

                    <div class="mt-8 rounded-2xl border border-amber-400/30 bg-amber-50/70 p-5">
                        <div class="flex gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-400 text-emerald-950">
                                <x-icon name="alert" class="h-4.5 w-4.5" />
                            </span>
                            <div>
                                <p class="text-xs font-bold text-amber-900">Tips sebelum mengajukan</p>
                                <p class="mt-1 text-[11px] leading-relaxed text-amber-800/70">Siapkan tanggal, durasi, dan perkiraan jumlah peserta. Pastikan tidak ada agenda lain pada waktu yang sama.</p>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('register') }}" class="btn-primary mt-6">
                        Daftar & Ajukan Reservasi <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="relative space-y-4">
                    <div class="absolute bottom-8 left-[27px] top-8 hidden w-px bg-gradient-to-b from-emerald-300 via-emerald-200 to-transparent sm:block"></div>

                    @php
                        $steps = [
                            ['n' => '01', 'icon' => 'user', 'title' => 'Daftar & masuk akun', 'desc' => 'Buat akun menggunakan email aktif, NIM/NIP, dan program studi Anda. Login untuk mengakses seluruh fitur reservasi.'],
                            ['n' => '02', 'icon' => 'search', 'title' => 'Pilih ruangan & jadwal', 'desc' => 'Cari ruangan sesuai kapasitas dan fasilitas, lalu tentukan tanggal, waktu mulai, waktu selesai, serta keperluan kegiatan.'],
                            ['n' => '03', 'icon' => 'check-circle', 'title' => 'Tunggu persetujuan & gunakan', 'desc' => 'Sistem memvalidasi bentrok jadwal, lalu admin meninjau pengajuan. Setelah disetujui, ruangan siap Anda gunakan sesuai jadwal.'],
                        ];
                    @endphp

                    @foreach ($steps as $step)
                        <div class="relative flex gap-5 rounded-2xl border border-emerald-950/7 bg-white p-5 transition-all duration-300 hover:border-emerald-800/20 hover:shadow-lg hover:shadow-emerald-950/5 sm:p-6" data-reveal>
                            <div class="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-950 text-amber-300 shadow-lg shadow-emerald-950/20">
                                <x-icon :name="$step['icon']" class="h-6 w-6" />
                            </div>
                            <div class="pt-0.5">
                                <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-emerald-700/50">Langkah {{ $step['n'] }}</span>
                                <h3 class="mt-1 text-base font-extrabold text-ink-900">{{ $step['title'] }}</h3>
                                <p class="mt-1.5 text-[13px] leading-relaxed text-slate-500">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="px-4 pb-24 sm:px-6 lg:px-8">
        <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[32px] bg-gradient-to-br from-emerald-900 via-emerald-950 to-[#141518] px-6 py-14 text-white shadow-[0_40px_90px_-40px_rgba(15,23,42,.7)] sm:px-12 lg:px-16 lg:py-16" data-reveal>
            <div class="pointer-events-none absolute inset-0 bg-dots opacity-30"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-amber-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 left-1/4 h-80 w-80 rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute right-10 top-10 hidden h-40 w-40 rotate-12 rounded-[2rem] border border-white/10 lg:block"></div>

            <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-amber-300/30 bg-amber-400/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.18em] text-amber-300">
                        <span class="h-1.5 w-1.5 animate-pulse-soft rounded-full bg-amber-400"></span> Siap digunakan hari ini
                    </span>
                    <h2 class="mt-5 text-balance text-3xl font-extrabold tracking-tight sm:text-4xl">
                        Mulai reservasi ruangan Anda dalam <span class="font-display italic font-normal text-amber-300">hitungan menit.</span>
                    </h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-emerald-100/60">
                        Tidak perlu antre atau menghubungi pengelola secara manual. Semua proses pengajuan dan persetujuan tercatat rapi di sistem.
                    </p>
                </div>
                <div class="flex shrink-0 flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="btn-gold px-6 py-3.5">Daftar Akun <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    <a href="{{ route('login') }}" class="btn border border-white/15 bg-white/5 px-6 py-3.5 text-white backdrop-blur hover:bg-white/10">Masuk</a>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
