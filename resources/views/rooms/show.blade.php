<x-app-layout :title="$room->name">
    <div class="mb-4">
        <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 transition hover:text-emerald-800">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke daftar ruangan
        </a>
    </div>

    <div class="grid gap-5 xl:grid-cols-[1.55fr,1fr]">
        <div class="space-y-5">
            {{-- Hero --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-800 via-emerald-900 to-emerald-950 shadow-xl shadow-emerald-950/10">
                <div class="absolute inset-0 flex items-center justify-center opacity-20">
                    <x-icon name="building" class="h-40 w-40 text-white" />
                </div>
                <img src="{{ $room->photo_url }}" alt="Foto {{ $room->name }}" class="h-[260px] w-full object-cover sm:h-[340px]" onerror="this.style.display='none'">
                <div class="absolute inset-0 bg-gradient-to-t from-emerald-950 via-emerald-950/30 to-transparent"></div>

                <div class="absolute inset-x-5 bottom-5 sm:inset-x-7 sm:bottom-7">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-amber-400 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide text-emerald-950">{{ $room->code }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-2.5 py-1 text-[10px] font-bold text-white backdrop-blur ring-1 ring-inset ring-white/20">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> Ruangan aktif
                        </span>
                    </div>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ $room->name }}</h2>
                    <div class="mt-2 flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-emerald-100/75">
                        <span class="flex items-center gap-1.5"><x-icon name="map-pin" class="h-4 w-4" /> {{ $room->location }}</span>
                        <span class="flex items-center gap-1.5"><x-icon name="users" class="h-4 w-4" /> Kapasitas {{ $room->capacity }} orang</span>
                        <span class="flex items-center gap-1.5"><x-icon name="clock" class="h-4 w-4" /> 07.00 – 22.00 WITA</span>
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div class="card p-5 sm:p-6">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                        <x-icon name="info" class="h-4.5 w-4.5" />
                    </span>
                    <h3 class="text-base font-extrabold text-ink-900">Tentang ruangan</h3>
                </div>
                <p class="mt-4 text-[13.5px] leading-relaxed text-slate-500">{{ $room->description ?: 'Belum ada deskripsi untuk ruangan ini.' }}</p>

                <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <div class="rounded-xl border border-emerald-950/6 bg-[#f7f7f8] p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kapasitas</p>
                        <p class="mt-1 text-lg font-extrabold text-ink-900">{{ $room->capacity }} <span class="text-xs font-semibold text-slate-400">orang</span></p>
                    </div>
                    <div class="rounded-xl border border-emerald-950/6 bg-[#f7f7f8] p-3">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Fasilitas</p>
                        <p class="mt-1 text-lg font-extrabold text-ink-900">{{ count($room->facilities ?? []) }} <span class="text-xs font-semibold text-slate-400">item</span></p>
                    </div>
                    <div class="col-span-2 rounded-xl border border-emerald-950/6 bg-[#f7f7f8] p-3 sm:col-span-1">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Lokasi</p>
                        <p class="mt-1 truncate text-xs font-bold text-ink-900">{{ $room->location }}</p>
                    </div>
                </div>
            </div>

            {{-- Facilities --}}
            <div class="card p-5 sm:p-6">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-500/10">
                        <x-icon name="sparkles" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <h3 class="text-base font-extrabold text-ink-900">Fasilitas ruangan</h3>
                        <p class="text-[11px] text-slate-400">Perlengkapan yang tersedia di dalam ruangan</p>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-3">
                    @forelse ($room->facility_icons as $facility)
                        <div class="flex items-center gap-2.5 rounded-xl border border-emerald-950/6 bg-[#fafafa] px-3 py-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-900/5 text-emerald-700">
                                <x-icon :name="$facility['icon']" class="h-4 w-4" />
                            </span>
                            <span class="text-[11.5px] font-bold text-slate-600">{{ $facility['name'] }}</span>
                        </div>
                    @empty
                        <p class="col-span-full text-xs text-slate-400">Informasi fasilitas belum tersedia.</p>
                    @endforelse
                </div>
            </div>

            {{-- Schedule --}}
            <div class="card p-5 sm:p-6" x-data="{ showDates: false }">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                            <x-icon name="calendar" class="h-4.5 w-4.5" />
                        </span>
                        <div>
                            <h3 class="text-base font-extrabold text-ink-900">Jadwal ketersediaan</h3>
                            <p class="text-[11px] text-slate-400">{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="hidden items-center gap-3 rounded-lg border border-emerald-950/8 bg-white px-3 py-2 text-[9.5px] font-bold text-slate-500 sm:flex">
                            <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-sm bg-emerald-200"></span> Tersedia</span>
                            <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-sm bg-amber-300"></span> Menunggu</span>
                            <span class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-sm bg-rose-400"></span> Terpakai</span>
                        </div>
                        <button type="button" @click="showDates = ! showDates" class="btn-outline btn-sm">
                            <x-icon name="calendar" class="h-3.5 w-3.5" /> Ganti tanggal
                        </button>
                    </div>
                </div>

                <div x-cloak x-show="showDates" x-transition class="mt-4 flex flex-wrap items-center gap-2 rounded-xl border border-emerald-950/5 bg-[#f7f7f8] p-3">
                    @foreach ($dateOptions as $option)
                        <a href="{{ route('rooms.show', ['room' => $room, 'date' => $option->toDateString()]) }}"
                           class="flex min-w-[58px] flex-col items-center rounded-lg border px-2.5 py-1.5 text-center transition
                               {{ $date === $option->toDateString() ? 'border-emerald-900 bg-emerald-900 text-white' : 'border-emerald-950/8 bg-white text-slate-600 hover:border-emerald-700/30' }}">
                            <span class="text-[9px] font-bold uppercase tracking-wide {{ $date === $option->toDateString() ? 'text-emerald-200' : 'text-slate-400' }}">{{ $option->translatedFormat('D') }}</span>
                            <span class="text-sm font-extrabold">{{ $option->format('d') }}</span>
                        </a>
                    @endforeach
                    <form method="GET" action="{{ route('rooms.show', $room) }}" class="ml-auto flex items-center gap-2">
                        <input type="date" name="date" value="{{ $date }}" min="{{ today()->toDateString() }}" class="input h-9 w-auto py-1 text-xs">
                        <button class="btn-outline btn-sm h-9">Tampilkan</button>
                    </form>
                </div>

                <div class="mt-5 overflow-x-auto pb-1">
                    <div class="min-w-[640px]">
                        <div class="flex gap-1">
                            @foreach ($slots as $slot)
                                <div class="flex-1 text-center text-[8.5px] font-bold text-slate-400">{{ sprintf('%02d', $slot['hour']) }}:00</div>
                            @endforeach
                        </div>

                        <div class="mt-1.5 flex gap-1">
                            @foreach ($slots as $slot)
                                @php
                                    $isToday = $date === today()->toDateString();
                                    $isNow = $isToday && (int) now()->format('H') === $slot['hour'];
                                    $reservation = $slot['reservation'];
                                @endphp

                                @if ($reservation)
                                    <div title="{{ $reservation->start_label }}–{{ $reservation->end_label }} · {{ $reservation->status_label }}"
                                         class="timeline-cell flex-1 cursor-help {{ $reservation->status === 'approved' ? 'timeline-approved' : 'timeline-pending' }} {{ $isNow ? 'ring-2 ring-emerald-700/50' : '' }}"></div>
                                @else
                                    <a href="{{ route('reservations.create', ['room_id' => $room->id, 'date' => $date, 'start_time' => $slot['start'], 'end_time' => $slot['end']]) }}"
                                       title="Tersedia · Klik untuk reservasi {{ $slot['start'] }}–{{ $slot['end'] }}"
                                       class="timeline-cell timeline-free block flex-1 {{ $isNow ? 'ring-2 ring-emerald-700/50' : '' }}"></a>
                                @endif
                            @endforeach
                        </div>

                        <div class="mt-2 flex justify-between text-[8.5px] font-bold uppercase tracking-wide text-slate-300">
                            <span>07:00</span><span>12:00</span><span>17:00</span><span>22:00</span>
                        </div>
                    </div>
                </div>

                <p class="mt-3 flex items-center gap-1.5 text-[10px] text-slate-400">
                    <x-icon name="info" class="h-3.5 w-3.5" /> Klik kotak hijau untuk langsung mengajukan reservasi pada jam tersebut.
                </p>

                @php
                    $dayReservations = $slots->pluck('reservation')->filter()->unique('id')->values();
                @endphp

                @if ($dayReservations->isNotEmpty())
                    <div class="mt-5 border-t border-emerald-950/5 pt-4">
                        <p class="mb-2.5 text-[11px] font-bold text-slate-500">Reservasi pada tanggal ini</p>
                        <div class="space-y-2">
                            @foreach ($dayReservations as $item)
                                <div class="flex items-center gap-3 rounded-xl border border-emerald-950/6 bg-[#fafafa] px-3 py-2.5">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $item->status === 'approved' ? 'bg-rose-50 text-rose-500' : 'bg-amber-50 text-amber-600' }}">
                                        <x-icon :name="$item->status === 'approved' ? 'ban' : 'clock'" class="h-4 w-4" />
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[11.5px] font-bold text-ink-900">{{ $item->start_label }} – {{ $item->end_label }}</p>
                                        <p class="truncate text-[10px] text-slate-400">{{ $item->purpose }}</p>
                                    </div>
                                    <x-status-badge :reservation="$item" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right column --}}
        <div class="space-y-5">
            <div class="card sticky top-[88px] overflow-hidden">
                <div class="relative overflow-hidden bg-gradient-to-br from-emerald-900 to-emerald-950 px-5 py-4 text-white">
                    <div class="pointer-events-none absolute inset-0 bg-dots opacity-25"></div>
                    <div class="relative flex items-center justify-between">
                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-[0.18em] text-amber-300">Formulir reservasi</p>
                            <h3 class="mt-0.5 text-base font-extrabold">Pesan ruangan ini</h3>
                        </div>
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 ring-1 ring-inset ring-white/15">
                            <x-icon name="calendar-check" class="h-4.5 w-4.5 text-amber-300" />
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('reservations.store') }}" class="space-y-4 p-5">
                    @csrf
                    <input type="hidden" name="room_id" value="{{ $room->id }}">

                    <div>
                        <label class="label">Tanggal</label>
                        <input type="date" name="date" value="{{ old('date', $date) }}" min="{{ today()->toDateString() }}"
                               max="{{ today()->addDays(config('ruangan.max_booking_days'))->toDateString() }}"
                               class="input @error('date') input-error @enderror" required>
                        @error('date') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="label">Mulai</label>
                            <input type="time" name="start_time" value="{{ old('start_time') }}" min="07:00" max="22:00"
                                   class="input @error('start_time') input-error @enderror" required>
                        </div>
                        <div>
                            <label class="label">Selesai</label>
                            <input type="time" name="end_time" value="{{ old('end_time') }}" min="07:00" max="22:00"
                                   class="input @error('end_time') input-error @enderror" required>
                        </div>
                    </div>
                    <p class="text-[10px] text-slate-400">Jam operasional 07.00 – 22.00 WITA.</p>
                    @error('start_time') <p class="error-text">{{ $message }}</p> @enderror
                    @error('end_time') <p class="error-text">{{ $message }}</p> @enderror

                    <div>
                        <label class="label">Jumlah Peserta</label>
                        <input type="number" name="participants" value="{{ old('participants', 20) }}" min="1" max="{{ $room->capacity }}"
                               class="input @error('participants') input-error @enderror" required>
                        <p class="hint">Maksimal {{ $room->capacity }} orang sesuai kapasitas ruangan.</p>
                        @error('participants') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="label">Keperluan</label>
                        <textarea name="purpose" rows="3" placeholder="Contoh: Seminar proposal skripsi mahasiswa Manajemen..."
                                  class="input resize-none @error('purpose') input-error @enderror" required>{{ old('purpose') }}</textarea>
                        @error('purpose') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="rounded-xl border border-emerald-600/15 bg-emerald-50/70 px-3 py-2.5">
                        <div class="flex gap-2 text-[10px] leading-relaxed text-emerald-900/70">
                            <x-icon name="shield" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                            <p>Jadwal akan divalidasi otomatis. Jika bentrok, pengajuan tidak akan diproses.</p>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full py-3">
                        Kirim Pengajuan <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                    <p class="text-center text-[10px] text-slate-400">Pengajuan akan diverifikasi oleh admin fakultas.</p>
                </form>
            </div>

            @if ($upcoming->isNotEmpty())
                <div class="card p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-ink-900">Jadwal mendatang</h3>
                        <a href="{{ route('schedule') }}" class="text-[10px] font-bold text-emerald-700">Semua jadwal →</a>
                    </div>
                    <div class="mt-3 space-y-2">
                        @foreach ($upcoming as $item)
                            <div class="flex items-center gap-2.5 rounded-xl border border-emerald-950/5 bg-[#fafafa] px-3 py-2">
                                <span class="flex h-8 w-8 shrink-0 flex-col items-center justify-center rounded-lg bg-emerald-900/5 text-emerald-900">
                                    <span class="text-[10px] font-extrabold leading-none">{{ $item->date->format('d') }}</span>
                                    <span class="text-[7px] font-bold uppercase">{{ $item->date->translatedFormat('M') }}</span>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[10.5px] font-bold text-ink-900">{{ $item->start_label }} – {{ $item->end_label }}</p>
                                    <p class="truncate text-[9.5px] text-slate-400">{{ Str::limit($item->purpose, 42) }}</p>
                                </div>
                                <span class="h-2 w-2 shrink-0 rounded-full {{ $item->status === 'approved' ? 'bg-rose-400' : 'bg-amber-400' }}" title="{{ $item->status_label }}"></span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
