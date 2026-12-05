<x-app-layout title="Dashboard">
    @php
        $hour = (int) now()->format('H');
        $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
        $firstName = explode(' ', trim(auth()->user()->name))[0];
        $daysLeft = $nextReservation ? (int) today()->diffInDays($nextReservation->date, false) : null;
    @endphp

    {{-- Greeting --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-800/50">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                {{ now()->translatedFormat('l, d F Y') }}
            </p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">
                {{ $greeting }}, {{ $firstName }} <span class="inline-block origin-bottom-right animate-float-slow">👋</span>
            </h2>
            <p class="mt-1 text-sm text-slate-500">Berikut ringkasan aktivitas reservasi ruangan Anda hari ini.</p>
        </div>
        <div class="flex gap-2.5">
            <a href="{{ route('schedule') }}" class="btn-outline btn-sm">
                <x-icon name="calendar" class="h-4 w-4" /> Lihat Jadwal
            </a>
            <a href="{{ route('reservations.create') }}" class="btn-primary btn-sm">
                <x-icon name="plus" class="h-4 w-4" /> Ajukan Reservasi
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @php
            $statCards = [
                ['label' => 'Total Reservasi', 'value' => $stats['total'], 'icon' => 'clipboard', 'tone' => 'emerald', 'note' => 'Seluruh pengajuan Anda'],
                ['label' => 'Menunggu', 'value' => $stats['pending'], 'icon' => 'clock', 'tone' => 'amber', 'note' => 'Sedang ditinjau admin'],
                ['label' => 'Disetujui', 'value' => $stats['approved'], 'icon' => 'check-circle', 'tone' => 'teal', 'note' => 'Reservasi aktif'],
                ['label' => 'Jam Pemakaian', 'value' => $stats['hours'].' jam', 'icon' => 'chart', 'tone' => 'gold', 'note' => 'Bulan ini'],
            ];
            $toneClasses = [
                'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
                'amber' => 'bg-amber-50 text-amber-600 ring-amber-500/15',
                'teal' => 'bg-teal-50 text-teal-700 ring-teal-600/10',
                'gold' => 'bg-amber-50 text-amber-600 ring-amber-500/15',
            ];
        @endphp

        @foreach ($statCards as $card)
            <div class="card group relative overflow-hidden p-4 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-emerald-950/5 sm:p-5">
                <div class="absolute -right-6 -top-6 h-20 w-20 rounded-full bg-emerald-50/70 transition group-hover:scale-125"></div>
                <div class="relative flex items-start justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl ring-1 ring-inset {{ $toneClasses[$card['tone']] }}">
                        <x-icon :name="$card['icon']" class="h-5 w-5" />
                    </span>
                    <x-icon name="arrow-up-right" class="h-4 w-4 text-slate-300" />
                </div>
                <p class="relative mt-4 text-2xl font-extrabold tracking-tight text-ink-900">{{ $card['value'] }}</p>
                <p class="relative mt-0.5 text-[11px] font-bold text-slate-500">{{ $card['label'] }}</p>
                <p class="relative mt-2 text-[10px] text-slate-400">{{ $card['note'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-3">
        <div class="space-y-5 xl:col-span-2">
            {{-- Next reservation --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-900 via-emerald-950 to-[#141518] p-6 text-white shadow-xl shadow-emerald-950/15 sm:p-7">
                <div class="pointer-events-none absolute inset-0 bg-dots opacity-25"></div>
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-amber-400/10 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-20 right-24 h-48 w-48 rounded-full bg-emerald-500/15 blur-3xl"></div>

                <div class="relative">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[9.5px] font-bold uppercase tracking-[0.18em] text-amber-300">
                            <x-icon name="calendar-check" class="h-3.5 w-3.5" /> Reservasi berikutnya
                        </span>
                        @if ($nextReservation)
                            <span class="rounded-full bg-white/8 px-2.5 py-1 text-[10px] font-bold text-emerald-100/70 ring-1 ring-inset ring-white/10">
                                {{ $daysLeft === 0 ? 'Hari ini' : ($daysLeft === 1 ? 'Besok' : $daysLeft.' hari lagi') }}
                            </span>
                        @endif
                    </div>

                    @if ($nextReservation)
                        <div class="mt-5 flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
                            <div>
                                <h3 class="text-2xl font-extrabold sm:text-3xl">{{ $nextReservation->room->name }}</h3>
                                <p class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-emerald-100/60">
                                    <span class="flex items-center gap-1.5"><x-icon name="calendar" class="h-3.5 w-3.5" /> {{ $nextReservation->date->translatedFormat('l, d F Y') }}</span>
                                    <span class="flex items-center gap-1.5"><x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $nextReservation->room->location }}</span>
                                </p>
                                <p class="mt-3 max-w-md text-xs leading-relaxed text-emerald-100/45">{{ Str::limit($nextReservation->purpose, 90) }}</p>
                            </div>
                            <div class="shrink-0">
                                <p class="text-[9.5px] font-bold uppercase tracking-[0.18em] text-emerald-200/40">Waktu</p>
                                <p class="mt-1 text-3xl font-extrabold tracking-tight text-amber-300">{{ $nextReservation->start_label }}<span class="text-lg text-emerald-100/40"> – </span>{{ $nextReservation->end_label }}</p>
                                <p class="mt-0.5 text-[10px] text-emerald-100/40">WITA · {{ $nextReservation->duration }}</p>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-2.5">
                            <a href="{{ route('reservations.show', $nextReservation) }}" class="btn bg-white px-4 py-2.5 text-emerald-950 hover:bg-emerald-50">
                                Lihat Detail <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('rooms.show', $nextReservation->room) }}" class="btn border border-white/15 bg-white/5 px-4 py-2.5 text-white backdrop-blur hover:bg-white/10">
                                <x-icon name="building" class="h-4 w-4" /> Info Ruangan
                            </a>
                        </div>
                    @else
                        <div class="mt-5">
                            <h3 class="text-2xl font-extrabold">Belum ada jadwal mendatang</h3>
                            <p class="mt-2 max-w-md text-sm leading-relaxed text-emerald-100/50">Ajukan reservasi pertama Anda dan mulai gunakan ruangan FEBI sesuai kebutuhan kegiatan.</p>
                            <a href="{{ route('reservations.create') }}" class="btn-gold mt-5">
                                <x-icon name="plus" class="h-4 w-4" /> Ajukan Reservasi
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Upcoming --}}
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between border-b border-emerald-950/5 px-5 py-4">
                    <div>
                        <h3 class="text-base font-extrabold text-ink-900">Jadwal Mendatang</h3>
                        <p class="text-[11px] text-slate-400">Reservasi aktif dan menunggu persetujuan</p>
                    </div>
                    <a href="{{ route('reservations.index') }}" class="text-xs font-bold text-emerald-800 transition hover:text-emerald-950">Lihat semua →</a>
                </div>

                <div class="divide-y divide-emerald-950/5">
                    @forelse ($upcoming as $reservation)
                        <a href="{{ route('reservations.show', $reservation) }}" class="group flex items-center gap-4 px-5 py-4 transition hover:bg-emerald-50/40">
                            <div class="flex h-12 w-12 shrink-0 flex-col items-center justify-center rounded-xl border border-emerald-950/8 bg-[#f7f7f8] text-emerald-900">
                                <span class="text-base font-extrabold leading-none">{{ $reservation->date->format('d') }}</span>
                                <span class="mt-0.5 text-[8px] font-bold uppercase tracking-wide text-emerald-700/60">{{ $reservation->date->translatedFormat('M') }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-bold text-ink-900">{{ $reservation->room->name }}</p>
                                <p class="mt-0.5 flex items-center gap-3 text-[11px] text-slate-400">
                                    <span class="flex items-center gap-1"><x-icon name="clock" class="h-3.5 w-3.5" /> {{ $reservation->start_label }} – {{ $reservation->end_label }}</span>
                                    <span class="hidden items-center gap-1 sm:flex"><x-icon name="users" class="h-3.5 w-3.5" /> {{ $reservation->participants }} orang</span>
                                </p>
                            </div>
                            <x-status-badge :reservation="$reservation" />
                            <x-icon name="chevron-right" class="h-4 w-4 shrink-0 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-emerald-700" />
                        </a>
                    @empty
                        <div class="px-5 py-10 text-center">
                            <p class="text-sm font-semibold text-slate-500">Belum ada jadwal mendatang.</p>
                            <a href="{{ route('reservations.create') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-emerald-700">Buat reservasi sekarang →</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Side column --}}
        <div class="space-y-5">
            <div class="card p-5">
                <h3 class="text-base font-extrabold text-ink-900">Akses Cepat</h3>
                <p class="text-[11px] text-slate-400">Menu yang sering Anda gunakan</p>

                <div class="mt-4 space-y-2">
                    @php
                        $actions = [
                            ['route' => route('reservations.create'), 'icon' => 'plus', 'title' => 'Ajukan Reservasi', 'desc' => 'Pesan ruangan baru', 'tone' => 'bg-emerald-900 text-amber-300'],
                            ['route' => route('rooms.index'), 'icon' => 'building', 'title' => 'Cari Ruangan', 'desc' => 'Filter kapasitas & fasilitas', 'tone' => 'bg-emerald-50 text-emerald-700'],
                            ['route' => route('schedule'), 'icon' => 'calendar', 'title' => 'Jadwal Ruangan', 'desc' => 'Cek ketersediaan real-time', 'tone' => 'bg-amber-50 text-amber-600'],
                            ['route' => route('reservations.index'), 'icon' => 'clipboard', 'title' => 'Riwayat Reservasi', 'desc' => 'Pantau status pengajuan', 'tone' => 'bg-teal-50 text-teal-700'],
                        ];
                    @endphp
                    @foreach ($actions as $action)
                        <a href="{{ $action['route'] }}" class="group flex items-center gap-3 rounded-xl border border-transparent p-2.5 transition hover:border-emerald-950/6 hover:bg-[#f7f7f8]">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $action['tone'] }}">
                                <x-icon :name="$action['icon']" class="h-4.5 w-4.5" />
                            </span>
                            <div class="flex-1">
                                <p class="text-xs font-bold text-ink-900">{{ $action['title'] }}</p>
                                <p class="text-[10px] text-slate-400">{{ $action['desc'] }}</p>
                            </div>
                            <x-icon name="chevron-right" class="h-4 w-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-emerald-700" />
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="relative overflow-hidden rounded-2xl border border-amber-300/40 bg-gradient-to-br from-amber-50 to-[#fafafa] p-5">
                <div class="pointer-events-none absolute -right-8 -top-8 h-24 w-24 rounded-full bg-amber-200/60 blur-xl"></div>
                <div class="relative flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-400 text-emerald-950">
                        <x-icon name="shield" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <p class="text-xs font-extrabold text-amber-950">Validasi jadwal otomatis</p>
                        <p class="mt-1 text-[11px] leading-relaxed text-amber-800/60">Sistem akan menolak pengajuan jika jadwal ruangan sudah dipakai pada waktu yang sama. Pastikan waktu yang Anda pilih benar.</p>
                    </div>
                </div>
            </div>

            <div class="card p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-extrabold text-ink-900">Aktivitas Terakhir</h3>
                    <x-icon name="clock" class="h-4 w-4 text-slate-300" />
                </div>
                <div class="mt-4 space-y-4">
                    @forelse ($recent->take(4) as $reservation)
                        <div class="flex gap-3">
                            <div class="flex flex-col items-center">
                                <span class="mt-1 h-2 w-2 rounded-full {{ ['bg-amber-400', 'bg-emerald-500', 'bg-rose-400', 'bg-slate-300'][$loop->index % 4] }}"></span>
                                @if (! $loop->last)
                                    <span class="mt-1 w-px flex-1 bg-emerald-950/8"></span>
                                @endif
                            </div>
                            <div class="pb-1">
                                <p class="text-[11px] font-bold text-ink-900">{{ $reservation->room->name }}</p>
                                <p class="mt-0.5 text-[10px] leading-relaxed text-slate-400">{{ $reservation->date->translatedFormat('d M Y') }} · {{ $reservation->start_label }}–{{ $reservation->end_label }}</p>
                                <p class="mt-1 text-[9.5px] font-bold uppercase tracking-wide {{ $reservation->status_tone === 'amber' ? 'text-amber-600' : ($reservation->status_tone === 'rose' ? 'text-rose-500' : 'text-emerald-600') }}">{{ $reservation->status_label }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="py-3 text-center text-xs text-slate-400">Belum ada aktivitas.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Recent table --}}
    <div class="card mt-5 overflow-hidden">
        <div class="flex items-center justify-between border-b border-emerald-950/5 px-5 py-4">
            <h3 class="text-base font-extrabold text-ink-900">Reservasi Terbaru</h3>
            <a href="{{ route('reservations.index') }}" class="text-xs font-bold text-emerald-800 hover:text-emerald-950">Semua riwayat →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px]">
                <thead class="table-head">
                    <tr>
                        <th>Kode</th>
                        <th>Ruangan</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-body divide-y divide-emerald-950/5">
                    @forelse ($recent as $reservation)
                        <tr class="transition hover:bg-emerald-50/30">
                            <td><span class="font-mono text-[11px] font-bold text-emerald-800">{{ $reservation->code }}</span></td>
                            <td>
                                <p class="text-xs font-bold text-ink-900">{{ $reservation->room->name }}</p>
                                <p class="text-[10px] text-slate-400">{{ $reservation->room->location }}</p>
                            </td>
                            <td>
                                <p class="text-xs font-semibold text-slate-600">{{ $reservation->date->translatedFormat('d M Y') }}</p>
                                <p class="text-[10px] text-slate-400">{{ $reservation->start_label }} – {{ $reservation->end_label }}</p>
                            </td>
                            <td><x-status-badge :reservation="$reservation" /></td>
                            <td class="text-right">
                                <a href="{{ route('reservations.show', $reservation) }}" class="btn-ghost btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-xs text-slate-400">Belum ada reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
