<x-app-layout title="Jadwal Ruangan">
    @php
        $totalSlots = $schedule->count() * count($hours);
        $bookedSlots = $schedule->sum(fn ($row) => $row['slots']->filter(fn ($slot) => $slot['reservation'])->count());
        $freePercent = $totalSlots > 0 ? round((($totalSlots - $bookedSlots) / $totalSlots) * 100) : 100;
        $prevDate = $dateCarbon->copy()->subDay();
        $nextDate = $dateCarbon->copy()->addDay();
        $isToday = $date === today()->toDateString();
    @endphp

    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="calendar" class="h-3.5 w-3.5" /> Jadwal Real-time</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Ketersediaan seluruh ruangan</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Pilih tanggal untuk melihat ruangan mana yang masih kosong pada jam tertentu.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('schedule', ['date' => $prevDate->toDateString()]) }}" class="btn-outline btn-sm h-10 w-10 !px-0" title="Hari sebelumnya">
                <x-icon name="chevron-left" class="h-4 w-4" />
            </a>
            <form method="GET" action="{{ route('schedule') }}" class="flex items-center gap-2">
                <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"
                       class="input h-10 w-auto py-1.5 text-xs font-semibold">
            </form>
            <a href="{{ route('schedule', ['date' => $nextDate->toDateString()]) }}" class="btn-outline btn-sm h-10 w-10 !px-0" title="Hari berikutnya">
                <x-icon name="chevron-right" class="h-4 w-4" />
            </a>
            @if (! $isToday)
                <a href="{{ route('schedule') }}" class="btn-primary btn-sm h-10">Hari Ini</a>
            @endif
        </div>
    </div>

    <div class="mt-5 grid grid-cols-2 gap-3 lg:grid-cols-4">
        <div class="card flex items-center gap-3 p-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                <x-icon name="calendar-check" class="h-5 w-5" />
            </span>
            <div>
                <p class="text-lg font-extrabold leading-tight text-ink-900">{{ $dateCarbon->translatedFormat('d M Y') }}</p>
                <p class="text-[10px] font-semibold text-slate-400">{{ $dateCarbon->translatedFormat('l') }}</p>
            </div>
        </div>
        <div class="card flex items-center gap-3 p-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700 ring-1 ring-inset ring-teal-600/10">
                <x-icon name="building" class="h-5 w-5" />
            </span>
            <div>
                <p class="text-lg font-extrabold leading-tight text-ink-900">{{ $schedule->count() }}</p>
                <p class="text-[10px] font-semibold text-slate-400">Ruangan aktif</p>
            </div>
        </div>
        <div class="card flex items-center gap-3 p-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-500 ring-1 ring-inset ring-rose-500/10">
                <x-icon name="clipboard" class="h-5 w-5" />
            </span>
            <div>
                <p class="text-lg font-extrabold leading-tight text-ink-900">{{ $totalBookings }}</p>
                <p class="text-[10px] font-semibold text-slate-400">Reservasi terjadwal</p>
            </div>
        </div>
        <div class="card flex items-center gap-3 p-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-500/10">
                <x-icon name="sparkles" class="h-5 w-5" />
            </span>
            <div>
                <p class="text-lg font-extrabold leading-tight text-ink-900">{{ $freePercent }}%</p>
                <p class="text-[10px] font-semibold text-slate-400">Slot masih tersedia</p>
            </div>
        </div>
    </div>

    <div class="card mt-5 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-emerald-950/5 px-5 py-4">
            <div class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                    <x-icon name="clock" class="h-4.5 w-4.5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-ink-900">Timeline ketersediaan</h3>
                    <p class="text-[10px] text-slate-400">{{ $dateCarbon->translatedFormat('l, d F Y') }} · 07.00 – 22.00 WITA</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3 rounded-lg border border-emerald-950/8 bg-white px-3 py-2 text-[9.5px] font-bold text-slate-500">
                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-emerald-100 ring-1 ring-inset ring-emerald-600/15"></span> Tersedia</span>
                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-amber-300"></span> Menunggu</span>
                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-rose-400"></span> Disetujui</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <div class="min-w-[1180px]">
                <div class="grid grid-cols-[210px_repeat(15,minmax(0,1fr))] border-b border-emerald-950/5 bg-[#f7f7f8]">
                    <div class="px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-emerald-950/45">Ruangan</div>
                    @foreach ($hours as $hour)
                        <div class="border-l border-emerald-950/5 py-3 text-center text-[9px] font-bold text-slate-400">{{ sprintf('%02d', $hour) }}:00</div>
                    @endforeach
                </div>

                @forelse ($schedule as $row)
                    <div class="grid grid-cols-[210px_repeat(15,minmax(0,1fr))] border-b border-emerald-950/5 last:border-0 hover:bg-emerald-50/20">
                        <a href="{{ route('rooms.show', ['room' => $row['room'], 'date' => $date]) }}" class="flex items-center gap-2.5 px-4 py-3 transition hover:bg-emerald-50/40">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-900/5 text-emerald-700">
                                <x-icon name="building" class="h-4 w-4" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-[11px] font-bold text-ink-900">{{ $row['room']->name }}</p>
                                <p class="text-[9px] text-slate-400">{{ $row['room']->capacity }} orang · {{ $row['room']->code }}</p>
                            </div>
                        </a>

                        @foreach ($row['slots'] as $slot)
                            @php
                                $reservation = $slot['reservation'];
                                $isNow = $isToday && (int) now()->format('H') === $slot['hour'];
                            @endphp
                            <div class="border-l border-emerald-950/5 px-1 py-2">
                                @if ($reservation)
                                    <div title="{{ $reservation->start_label }}–{{ $reservation->end_label }} · {{ $reservation->status_label }} · {{ $reservation->purpose }}"
                                         class="timeline-cell flex h-8 cursor-help items-center justify-center {{ $reservation->status === 'approved' ? 'timeline-approved' : 'timeline-pending' }} {{ $isNow ? 'ring-2 ring-emerald-700/50' : '' }}">
                                        <span class="h-1.5 w-1.5 rounded-full bg-white/80"></span>
                                    </div>
                                @else
                                    <a href="{{ route('reservations.create', ['room_id' => $row['room']->id, 'date' => $date, 'start_time' => sprintf('%02d:00', $slot['hour']), 'end_time' => sprintf('%02d:00', $slot['hour'] + 1)]) }}"
                                       title="Tersedia · Klik untuk reservasi {{ sprintf('%02d:00', $slot['hour']) }}–{{ sprintf('%02d:00', $slot['hour'] + 1) }}"
                                       class="timeline-cell timeline-free flex h-8 items-center justify-center hover:ring-2 hover:ring-emerald-600/30 {{ $isNow ? 'ring-2 ring-emerald-700/50' : '' }}"></a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="px-6 py-16 text-center text-sm text-slate-400">Belum ada ruangan aktif.</div>
                @endforelse
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-emerald-950/5 bg-[#f7f7f8] px-5 py-3 text-[10px] text-slate-400">
            <p class="flex items-center gap-1.5"><x-icon name="info" class="h-3.5 w-3.5" /> Arahkan kursor ke kotak berwarna untuk melihat detail reservasi.</p>
            <p>Klik kotak hijau untuk langsung mengajukan reservasi.</p>
        </div>
    </div>

    {{-- Booking details --}}
    @php
        $dayBookings = $schedule->flatMap(fn ($row) => $row['room']->reservations->map(fn ($reservation) => ['room' => $row['room'], 'reservation' => $reservation]))->sortBy(fn ($item) => $item['reservation']->start_time)->values();
    @endphp

    <div class="mt-5">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-extrabold text-ink-900">Detail pemesanan · {{ $dateCarbon->translatedFormat('d F Y') }}</h3>
            <a href="{{ route('reservations.create') }}" class="btn-outline btn-sm"><x-icon name="plus" class="h-4 w-4" /> Reservasi Baru</a>
        </div>

        @if ($dayBookings->isEmpty())
            <div class="card mt-3 flex flex-col items-center justify-center px-6 py-12 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
                    <x-icon name="calendar-check" class="h-6 w-6" />
                </span>
                <p class="mt-4 text-sm font-extrabold text-ink-900">Seluruh ruangan masih kosong</p>
                <p class="mt-1 max-w-sm text-xs leading-relaxed text-slate-500">Belum ada reservasi pada tanggal ini. Waktu yang tepat untuk mengajukan kegiatan Anda.</p>
                <a href="{{ route('reservations.create', ['date' => $date]) }}" class="btn-primary btn-sm mt-4">Ajukan Sekarang</a>
            </div>
        @else
            <div class="mt-3 grid gap-3 lg:grid-cols-2">
                @foreach ($dayBookings as $item)
                    @php $reservation = $item['reservation']; @endphp
                    <div class="card flex gap-3.5 p-4">
                        <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-emerald-900 text-white">
                            <span class="text-sm font-extrabold leading-none">{{ $reservation->start_label }}</span>
                            <span class="mt-0.5 text-[8px] font-semibold uppercase tracking-wide text-emerald-200/70">{{ $reservation->end_label }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-xs font-extrabold text-ink-900">{{ $item['room']->name }}</p>
                                    <p class="text-[9.5px] text-slate-400">{{ $item['room']->location }}</p>
                                </div>
                                <x-status-badge :reservation="$reservation" />
                            </div>
                            <p class="mt-1.5 line-clamp-2 text-[11px] leading-relaxed text-slate-500">{{ $reservation->purpose }}</p>
                            <div class="mt-1.5 flex items-center gap-3 text-[9.5px] font-semibold text-slate-400">
                                <span class="flex items-center gap-1"><x-icon name="user" class="h-3 w-3" /> {{ $reservation->user->name }}</span>
                                <span class="flex items-center gap-1"><x-icon name="users" class="h-3 w-3" /> {{ $reservation->participants }} peserta</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
