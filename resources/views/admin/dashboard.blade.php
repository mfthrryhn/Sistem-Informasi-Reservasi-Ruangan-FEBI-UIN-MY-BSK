<x-app-layout title="Ringkasan Admin">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-emerald-800/50">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span> Panel Administrator
            </p>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Ringkasan operasional</h2>
            <p class="mt-1 text-sm text-slate-500">Pantau pengajuan, gunakan data untuk mengambil keputusan, dan kelola seluruh ruangan FEBI.</p>
        </div>
        <div class="flex gap-2.5">
            <a href="{{ route('admin.rooms.create') }}" class="btn-outline btn-sm"><x-icon name="plus" class="h-4 w-4" /> Tambah Ruangan</a>
            <a href="{{ route('admin.reservations.index', ['status' => 'pending']) }}" class="btn-primary btn-sm"><x-icon name="clipboard" class="h-4 w-4" /> Tinjau Pengajuan</a>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @php
            $cards = [
                ['label' => 'Perlu persetujuan', 'value' => $stats['pending'], 'icon' => 'clock', 'tone' => 'bg-amber-50 text-amber-600 ring-amber-500/15', 'link' => route('admin.reservations.index', ['status' => 'pending']), 'note' => 'Menunggu tindakan'],
                ['label' => 'Reservasi disetujui', 'value' => $stats['approved'], 'icon' => 'check-circle', 'tone' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10', 'link' => route('admin.reservations.index', ['status' => 'approved']), 'note' => 'Total keseluruhan'],
                ['label' => 'Jadwal hari ini', 'value' => $stats['today'], 'icon' => 'calendar-check', 'tone' => 'bg-teal-50 text-teal-700 ring-teal-600/10', 'link' => route('admin.reservations.index'), 'note' => now()->translatedFormat('d F Y')],
                ['label' => 'Pengguna terdaftar', 'value' => $stats['users'], 'icon' => 'users', 'tone' => 'bg-sky-50 text-sky-700 ring-sky-600/10', 'link' => route('admin.users.index'), 'note' => $stats['rooms'].' ruangan aktif'],
            ];
        @endphp

        @foreach ($cards as $card)
            <a href="{{ $card['link'] }}" class="card group relative overflow-hidden p-4 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-emerald-950/5 sm:p-5">
                <div class="absolute -right-6 -top-6 h-20 w-20 rounded-full bg-emerald-50/60 transition group-hover:scale-125"></div>
                <div class="relative flex items-start justify-between">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl ring-1 ring-inset {{ $card['tone'] }}">
                        <x-icon :name="$card['icon']" class="h-5 w-5" />
                    </span>
                    <x-icon name="arrow-up-right" class="h-4 w-4 text-slate-300 transition group-hover:text-emerald-700" />
                </div>
                <p class="relative mt-4 text-2xl font-extrabold tracking-tight text-ink-900">{{ $card['value'] }}</p>
                <p class="relative text-[11px] font-bold text-slate-500">{{ $card['label'] }}</p>
                <p class="relative mt-1 text-[10px] text-slate-400">{{ $card['note'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-3">
        {{-- Chart --}}
        <div class="card p-5 xl:col-span-2">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-ink-900">Tren pengajuan reservasi</h3>
                    <p class="text-[10px] text-slate-400">Enam bulan terakhir</p>
                </div>
                <span class="badge-emerald"><x-icon name="chart" class="h-3.5 w-3.5" /> {{ $chartMonths->sum('count') }} total</span>
            </div>

            <div class="mt-6 flex h-44 items-end gap-3">
                @foreach ($chartMonths as $month)
                    @php $height = max(6, round(($month['count'] / $maxChart) * 100)); @endphp
                    <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2" title="{{ $month['full'] }}: {{ $month['count'] }} pengajuan">
                        <span class="text-[10px] font-bold text-slate-500 opacity-0 transition group-hover:opacity-100">{{ $month['count'] }}</span>
                        <div class="w-full max-w-[56px] rounded-t-lg bg-gradient-to-t from-emerald-900 to-emerald-600 transition group-hover:from-emerald-800 group-hover:to-emerald-500 {{ $loop->last ? 'from-amber-500 to-amber-300' : '' }}"
                             style="height: {{ $height }}%"></div>
                        <span class="text-[9px] font-bold uppercase tracking-wide text-slate-400">{{ $month['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Top rooms --}}
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-extrabold text-ink-900">Ruangan terpopuler</h3>
                    <p class="text-[10px] text-slate-400">Berdasarkan reservasi disetujui</p>
                </div>
                <x-icon name="building" class="h-4 w-4 text-slate-300" />
            </div>

            <div class="mt-5 space-y-4">
                @forelse ($topRooms as $room)
                    <div>
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="truncate pr-2 font-bold text-slate-600">{{ $room->name }}</span>
                            <span class="font-extrabold text-emerald-800">{{ $room->approved_count }}×</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-emerald-50">
                            <div class="h-full rounded-full bg-gradient-to-r from-emerald-700 to-emerald-500" style="width: {{ round(($room->approved_count / $maxRoom) * 100) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada data.</p>
                @endforelse
            </div>

            <a href="{{ route('admin.rooms.index') }}" class="btn-outline btn-sm mt-5 w-full">Kelola ruangan</a>
        </div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-2">
        {{-- Pending --}}
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-emerald-950/5 px-5 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <x-icon name="clock" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-ink-900">Menunggu persetujuan</h3>
                        <p class="text-[10px] text-slate-400">{{ $stats['pending'] }} pengajuan perlu ditinjau</p>
                    </div>
                </div>
                <a href="{{ route('admin.reservations.index', ['status' => 'pending']) }}" class="text-[10px] font-bold text-emerald-700">Lihat semua →</a>
            </div>

            <div class="divide-y divide-emerald-950/5">
                @forelse ($pendingReservations as $reservation)
                    <div class="flex items-center gap-3 px-5 py-3.5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-700 to-emerald-950 text-[10px] font-extrabold text-white">{{ $reservation->user->initials }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[11.5px] font-bold text-ink-900">{{ $reservation->user->name }}</p>
                            <p class="truncate text-[10px] text-slate-400">{{ $reservation->room->name }} · {{ $reservation->date->translatedFormat('d M') }}, {{ $reservation->start_label }}–{{ $reservation->end_label }}</p>
                        </div>
                        <a href="{{ route('admin.reservations.show', $reservation) }}" class="btn-primary btn-sm shrink-0">Tinjau</a>
                    </div>
                @empty
                    <div class="flex flex-col items-center px-5 py-10 text-center">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><x-icon name="check-circle" class="h-5 w-5" /></span>
                        <p class="mt-2 text-xs font-bold text-slate-600">Semua pengajuan telah diproses</p>
                        <p class="text-[10px] text-slate-400">Tidak ada pengajuan yang menunggu.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Today's schedule --}}
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-emerald-950/5 px-5 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                        <x-icon name="calendar" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-ink-900">Jadwal hari ini</h3>
                        <p class="text-[10px] text-slate-400">{{ now()->translatedFormat('l, d F Y') }}</p>
                    </div>
                </div>
                <a href="{{ route('schedule') }}" class="text-[10px] font-bold text-emerald-700">Timeline →</a>
            </div>

            <div class="divide-y divide-emerald-950/5">
                @forelse ($todayReservations as $reservation)
                    <div class="flex items-center gap-3 px-5 py-3">
                        <div class="flex h-10 w-10 shrink-0 flex-col items-center justify-center rounded-lg bg-[#f4f5f7] text-emerald-900">
                            <span class="text-[10px] font-extrabold leading-none">{{ $reservation->start_label }}</span>
                            <span class="text-[7px] font-semibold uppercase text-slate-400">{{ $reservation->end_label }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[11.5px] font-bold text-ink-900">{{ $reservation->room->name }}</p>
                            <p class="truncate text-[10px] text-slate-400">{{ $reservation->purpose }}</p>
                        </div>
                        <span class="h-2 w-2 shrink-0 rounded-full {{ $reservation->status === 'approved' ? 'bg-emerald-500' : 'bg-amber-400' }}" title="{{ $reservation->status_label }}"></span>
                    </div>
                @empty
                    <div class="flex flex-col items-center px-5 py-10 text-center">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><x-icon name="calendar" class="h-5 w-5" /></span>
                        <p class="mt-2 text-xs font-bold text-slate-600">Tidak ada kegiatan hari ini</p>
                        <p class="text-[10px] text-slate-400">Seluruh ruangan belum dijadwalkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
