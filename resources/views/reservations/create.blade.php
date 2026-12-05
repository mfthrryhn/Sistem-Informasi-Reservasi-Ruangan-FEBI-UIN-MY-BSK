<x-app-layout title="Ajukan Reservasi">
    @php
        $roomData = $rooms->map(fn ($room) => [
            'id' => $room->id,
            'name' => $room->name,
            'code' => $room->code,
            'location' => $room->location,
            'capacity' => $room->capacity,
            'photo' => $room->photo_url,
            'facilities' => collect($room->facility_icons)->pluck('name')->take(6)->values(),
        ])->values();
    @endphp

    <div class="mb-5">
        <a href="{{ route('reservations.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 transition hover:text-emerald-800">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke reservasi saya
        </a>
    </div>

    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="calendar-check" class="h-3.5 w-3.5" /> Formulir Reservasi</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Ajukan peminjaman ruangan</h2>
            <p class="mt-1 max-w-2xl text-sm text-slate-500">Lengkapi detail kegiatan Anda. Sistem akan memvalidasi jadwal untuk mencegah bentrok dengan reservasi lain.</p>
        </div>

        <div class="flex items-center gap-1.5 text-[10px] font-bold">
            <span class="flex items-center gap-1.5 rounded-full bg-emerald-900 px-3 py-1.5 text-white"><span class="flex h-4 w-4 items-center justify-center rounded-full bg-amber-400 text-[9px] text-emerald-950">1</span> Pilih ruangan</span>
            <span class="h-px w-3 bg-emerald-950/15"></span>
            <span class="flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-slate-400 ring-1 ring-inset ring-emerald-950/8"><span class="flex h-4 w-4 items-center justify-center rounded-full bg-slate-100 text-[9px]">2</span> Atur jadwal</span>
            <span class="h-px w-3 bg-emerald-950/15"></span>
            <span class="flex items-center gap-1.5 rounded-full bg-white px-3 py-1.5 text-slate-400 ring-1 ring-inset ring-emerald-950/8"><span class="flex h-4 w-4 items-center justify-center rounded-full bg-slate-100 text-[9px]">3</span> Kirim</span>
        </div>
    </div>

    <form method="POST" action="{{ route('reservations.store') }}"
          x-data="reservationForm({{ Js::from([
              'roomId' => old('room_id', $selectedRoom?->id),
              'date' => old('date', $prefill['date']),
              'start' => old('start_time', $prefill['start_time']),
              'end' => old('end_time', $prefill['end_time']),
              'participants' => old('participants', 20),
              'rooms' => $roomData,
          ]) }})"
          class="mt-6 grid gap-5 xl:grid-cols-[1.5fr,1fr]">
        @csrf

        <div class="card overflow-hidden">
            <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                    <x-icon name="clipboard" class="h-4.5 w-4.5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-ink-900">Detail pengajuan</h3>
                    <p class="text-[10px] text-slate-400">Semua kolom bertanda wajib harus diisi</p>
                </div>
            </div>

            <div class="space-y-5 p-5 sm:p-6">
                <div>
                    <label for="room_id" class="label">Ruangan <span class="text-rose-500">*</span></label>
                    <select id="room_id" name="room_id" x-model="roomId" required class="input @error('room_id') input-error @enderror">
                        <option value="" disabled>— Pilih ruangan yang ingin dipinjam —</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }} · {{ $room->code }} · kapasitas {{ $room->capacity }} orang</option>
                        @endforeach
                    </select>
                    @error('room_id') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="date" class="label">Tanggal Penggunaan <span class="text-rose-500">*</span></label>
                        <input id="date" type="date" name="date" x-model="date" required
                               min="{{ today()->toDateString() }}"
                               max="{{ today()->addDays(config('ruangan.max_booking_days'))->toDateString() }}"
                               class="input @error('date') input-error @enderror">
                        @error('date') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="start_time" class="label">Waktu Mulai <span class="text-rose-500">*</span></label>
                        <input id="start_time" type="time" name="start_time" x-model="start" min="07:00" max="22:00" required
                               class="input @error('start_time') input-error @enderror">
                        @error('start_time') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="end_time" class="label">Waktu Selesai <span class="text-rose-500">*</span></label>
                        <input id="end_time" type="time" name="end_time" x-model="end" min="07:00" max="22:00" required
                               class="input @error('end_time') input-error @enderror">
                        @error('end_time') <p class="error-text">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <div class="flex gap-2 rounded-xl border border-emerald-600/15 bg-emerald-50/70 px-3.5 py-3 text-[11px] leading-relaxed text-emerald-900/80">
                            <x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0" />
                            <p>Jam operasional reservasi adalah <span class="font-bold">07.00 – 22.00 WITA</span>. Pastikan waktu selesai lebih besar dari waktu mulai.</p>
                        </div>
                    </div>
                </div>

                <div class="divider"></div>

                <div>
                    <label for="participants" class="label">Perkiraan Jumlah Peserta <span class="text-rose-500">*</span></label>
                    <input id="participants" type="number" name="participants" x-model.number="participants" min="1" required
                           :max="selectedRoom ? selectedRoom.capacity : 2000"
                           class="input @error('participants') input-error @enderror">
                    <p class="hint" x-show="selectedRoom">
                        Kapasitas maksimal ruangan ini adalah <span class="font-bold text-emerald-700" x-text="selectedRoom?.capacity"></span> orang.
                    </p>
                    <template x-if="selectedRoom && participants > selectedRoom.capacity">
                        <p class="mt-1.5 flex items-center gap-1 text-xs font-semibold text-rose-600">
                            <x-icon name="alert" class="h-3.5 w-3.5" /> Jumlah peserta melebihi kapasitas ruangan.
                        </p>
                    </template>
                    @error('participants') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="purpose" class="label">Keperluan Peminjaman <span class="text-rose-500">*</span></label>
                    <textarea id="purpose" name="purpose" rows="4" required minlength="10" maxlength="1000"
                              placeholder="Jelaskan kegiatan Anda secara singkat, contoh: Seminar proposal skripsi Program Studi Manajemen dengan 40 peserta."
                              class="input resize-none @error('purpose') input-error @enderror">{{ old('purpose') }}</textarea>
                    <p class="hint">Minimal 10 karakter. Informasi ini membantu admin meninjau pengajuan Anda.</p>
                    @error('purpose') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="rounded-xl border border-amber-400/30 bg-amber-50/60 px-4 py-3">
                    <div class="flex gap-2.5">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-400 text-emerald-950">
                            <x-icon name="shield" class="h-4 w-4" />
                        </span>
                        <div>
                            <p class="text-[11px] font-bold text-amber-900">Validasi otomatis sebelum dikirim</p>
                            <p class="mt-0.5 text-[10.5px] leading-relaxed text-amber-800/70">Sistem akan menolak pengajuan jika jadwal ruangan sudah terpakai, sehingga Anda tidak perlu menunggu lama untuk mengetahui bentrok jadwal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Summary --}}
        <div class="space-y-4">
            <div class="card sticky top-[88px] overflow-hidden">
                <div class="relative overflow-hidden bg-gradient-to-br from-emerald-900 to-emerald-950 px-5 py-4 text-white">
                    <div class="pointer-events-none absolute inset-0 bg-dots opacity-25"></div>
                    <div class="relative">
                        <p class="text-[9px] font-bold uppercase tracking-[0.18em] text-amber-300">Ringkasan reservasi</p>
                        <h3 class="mt-0.5 text-base font-extrabold">Periksa sebelum mengirim</h3>
                    </div>
                </div>

                <div class="p-5">
                    <template x-if="selectedRoom">
                        <div>
                            <div class="relative h-32 overflow-hidden rounded-xl bg-emerald-900">
                                <img :src="selectedRoom.photo" :alt="selectedRoom.name" class="h-full w-full object-cover" onerror="this.style.display='none'">
                                <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/80 to-transparent"></div>
                                <div class="absolute inset-x-3 bottom-2.5">
                                    <p class="text-[9px] font-bold uppercase tracking-wide text-amber-300" x-text="selectedRoom.code"></p>
                                    <p class="text-sm font-extrabold text-white" x-text="selectedRoom.name"></p>
                                </div>
                            </div>
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                <span class="chip"><x-icon name="users" class="h-3 w-3" /> <span x-text="selectedRoom.capacity"></span> orang</span>
                                <span class="chip"><x-icon name="map-pin" class="h-3 w-3" /> <span x-text="selectedRoom.location"></span></span>
                            </div>
                        </div>
                    </template>

                    <template x-if="! selectedRoom">
                        <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-emerald-900/15 bg-emerald-50/40 px-4 py-8 text-center">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-emerald-700 shadow-sm">
                                <x-icon name="building" class="h-5 w-5" />
                            </span>
                            <p class="mt-3 text-xs font-bold text-slate-600">Belum ada ruangan dipilih</p>
                            <p class="mt-1 text-[10px] leading-relaxed text-slate-400">Pilih ruangan untuk melihat ringkasan kapasitas dan lokasinya.</p>
                        </div>
                    </template>

                    <div class="mt-4 space-y-2.5 rounded-xl border border-emerald-950/6 bg-[#f7f7f8] p-3.5">
                        <div class="flex items-start justify-between gap-3">
                            <span class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-400"><x-icon name="calendar" class="h-3.5 w-3.5" /> Tanggal</span>
                            <span class="text-right text-[10.5px] font-bold text-ink-900" x-text="formattedDate"></span>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-400"><x-icon name="clock" class="h-3.5 w-3.5" /> Waktu</span>
                            <span class="text-right text-[10.5px] font-bold text-ink-900" x-text="start && end ? start + ' – ' + end + ' WITA' : 'Belum diatur'"></span>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-400"><x-icon name="users" class="h-3.5 w-3.5" /> Peserta</span>
                            <span class="text-right text-[10.5px] font-bold text-ink-900" x-text="participants + ' orang'"></span>
                        </div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="flex items-center gap-1.5 text-[10px] font-semibold text-slate-400"><x-icon name="clock" class="h-3.5 w-3.5" /> Durasi</span>
                            <span class="text-right text-[10.5px] font-bold text-ink-900" x-text="duration"></span>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary mt-4 w-full py-3" :disabled="! selectedRoom">
                        Kirim Pengajuan <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                    <p class="mt-2 text-center text-[10px] leading-relaxed text-slate-400">Status awal pengajuan adalah <span class="font-bold text-amber-600">menunggu persetujuan admin</span>.</p>
                </div>
            </div>

            <div class="card p-5">
                <h3 class="flex items-center gap-2 text-sm font-extrabold text-ink-900">
                    <x-icon name="info" class="h-4 w-4 text-emerald-700" /> Yang perlu diketahui
                </h3>
                <ul class="mt-3 space-y-2.5 text-[11px] leading-relaxed text-slate-500">
                    <li class="flex gap-2"><span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-emerald-600"></span> Pengajuan diperiksa admin, biasanya dalam 1×24 jam kerja.</li>
                    <li class="flex gap-2"><span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-emerald-600"></span> Reservasi yang disetujui dapat dibatalkan sebelum waktu penggunaan.</li>
                    <li class="flex gap-2"><span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-emerald-600"></span> Gunakan ruangan sesuai jadwal dan jaga kebersihan fasilitas.</li>
                </ul>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            function reservationForm(config) {
                return {
                    roomId: config.roomId ? String(config.roomId) : '',
                    date: config.date || '',
                    start: config.start || '',
                    end: config.end || '',
                    participants: Number(config.participants) || 20,
                    rooms: config.rooms || [],
                    get selectedRoom() {
                        return this.rooms.find((room) => String(room.id) === String(this.roomId)) || null;
                    },
                    get formattedDate() {
                        if (! this.date) return 'Belum dipilih';
                        const parsed = new Date(this.date + 'T00:00:00');
                        return parsed.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                    },
                    get duration() {
                        if (! this.start || ! this.end) return 'Belum diatur';
                        const [sh, sm] = this.start.split(':').map(Number);
                        const [eh, em] = this.end.split(':').map(Number);
                        const minutes = (eh * 60 + em) - (sh * 60 + sm);
                        if (minutes <= 0) return 'Waktu belum valid';
                        const hours = Math.floor(minutes / 60);
                        const rest = minutes % 60;
                        return (hours ? hours + ' jam ' : '') + (rest ? rest + ' menit' : (hours ? '' : '0 menit'));
                    },
                };
            }
        </script>
    @endpush
</x-app-layout>
