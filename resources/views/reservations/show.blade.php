<x-app-layout title="Detail Reservasi">
    @php
        $status = $reservation->status;
        $isPast = $reservation->is_past;
        $steps = [
            ['label' => 'Pengajuan dikirim', 'desc' => $reservation->created_at->translatedFormat('d M Y · H:i'), 'state' => 'done', 'icon' => 'check'],
            ['label' => 'Validasi jadwal', 'desc' => 'Tidak ada bentrok', 'state' => 'done', 'icon' => 'shield'],
            ['label' => 'Peninjauan admin', 'desc' => $reservation->reviewed_at ? $reservation->reviewed_at->translatedFormat('d M Y · H:i') : 'Menunggu antrean', 'state' => $status === 'pending' ? 'current' : ($status === 'cancelled' ? 'idle' : 'done'), 'icon' => 'clipboard'],
        ];

        if ($status === 'approved') {
            $steps[] = ['label' => $isPast ? 'Selesai digunakan' : 'Disetujui', 'desc' => $isPast ? 'Terima kasih telah menggunakan' : 'Ruangan siap digunakan', 'state' => 'done', 'icon' => 'check-circle'];
        } elseif ($status === 'rejected') {
            $steps[] = ['label' => 'Ditolak', 'desc' => 'Lihat catatan admin', 'state' => 'rejected', 'icon' => 'x-circle'];
        } elseif ($status === 'cancelled') {
            $steps[] = ['label' => 'Dibatalkan', 'desc' => $reservation->cancelled_at?->translatedFormat('d M Y · H:i') ?? 'Dibatalkan oleh pengguna', 'state' => 'rejected', 'icon' => 'ban'];
        } else {
            $steps[] = ['label' => 'Persetujuan', 'desc' => 'Menunggu keputusan', 'state' => 'idle', 'icon' => 'check-circle'];
        }
    @endphp

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('reservations.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 transition hover:text-emerald-800">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke reservasi saya
        </a>
        <div class="flex gap-2 print:hidden">
            <button type="button" onclick="window.print()" class="btn-outline btn-sm">
                <x-icon name="printer" class="h-4 w-4" /> Cetak
            </button>
            @if ($reservation->can_cancel)
                <form method="POST" action="{{ route('reservations.cancel', $reservation) }}"
                      onsubmit="return confirm('Yakin ingin membatalkan reservasi ini? Jadwal akan kembali tersedia untuk pengguna lain.')">
                    @csrf
                    <button type="submit" class="btn-danger btn-sm"><x-icon name="ban" class="h-4 w-4" /> Batalkan</button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-[1.55fr,1fr]">
        <div class="space-y-5">
            {{-- Ticket --}}
            <div class="overflow-hidden rounded-3xl border border-emerald-950/8 bg-white shadow-[0_24px_60px_-38px_rgba(15,23,42,.4)]">
                <div class="relative overflow-hidden bg-gradient-to-br from-emerald-900 via-emerald-950 to-[#141518] px-6 py-6 text-white sm:px-8">
                    <div class="pointer-events-none absolute inset-0 bg-dots opacity-25"></div>
                    <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-amber-400/10 blur-3xl"></div>

                    <div class="relative flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="rounded-full bg-white/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.16em] text-emerald-100/70 ring-1 ring-inset ring-white/15">Kode reservasi</span>
                                <span class="font-mono text-[11px] font-bold text-amber-300">{{ $reservation->code }}</span>
                            </div>
                            <h2 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $reservation->room->name }}</h2>
                            <p class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-emerald-100/60">
                                <span class="flex items-center gap-1.5"><x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $reservation->room->location }}</span>
                                <span class="flex items-center gap-1.5"><x-icon name="users" class="h-3.5 w-3.5" /> {{ $reservation->participants }} peserta</span>
                            </p>
                        </div>
                        <div class="flex flex-col items-start gap-2 sm:items-end">
                            <x-status-badge :reservation="$reservation" />
                            <p class="text-[10px] text-emerald-100/40">Diajukan {{ $reservation->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <div class="relative mt-6 grid grid-cols-2 gap-4 rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur sm:grid-cols-4">
                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-emerald-200/40">Tanggal</p>
                            <p class="mt-1 text-sm font-extrabold">{{ $reservation->date->translatedFormat('d M Y') }}</p>
                            <p class="text-[10px] text-emerald-100/40">{{ $reservation->date->translatedFormat('l') }}</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-emerald-200/40">Waktu</p>
                            <p class="mt-1 text-sm font-extrabold text-amber-300">{{ $reservation->start_label }} – {{ $reservation->end_label }}</p>
                            <p class="text-[10px] text-emerald-100/40">WITA</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-emerald-200/40">Durasi</p>
                            <p class="mt-1 text-sm font-extrabold">{{ $reservation->duration }}</p>
                            <p class="text-[10px] text-emerald-100/40">Pemakaian</p>
                        </div>
                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-emerald-200/40">Pemohon</p>
                            <p class="mt-1 truncate text-sm font-extrabold">{{ $reservation->user->name }}</p>
                            <p class="text-[10px] text-emerald-100/40">{{ $reservation->user->nim_nip }}</p>
                        </div>
                    </div>
                </div>

                {{-- Progress --}}
                <div class="border-b border-emerald-950/5 px-6 py-6 sm:px-8">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">Status pengajuan</p>
                    <div class="mt-4 grid gap-3 sm:grid-cols-4">
                        @foreach ($steps as $step)
                            @php
                                $state = $step['state'];
                                $circle = match ($state) {
                                    'done' => 'bg-emerald-600 text-white ring-emerald-600/20',
                                    'current' => 'bg-amber-400 text-emerald-950 ring-amber-400/30 animate-pulse-soft',
                                    'rejected' => 'bg-rose-500 text-white ring-rose-500/20',
                                    default => 'bg-slate-100 text-slate-400 ring-slate-300/30',
                                };
                                $text = match ($state) {
                                    'done' => 'text-ink-900',
                                    'current' => 'text-amber-700',
                                    'rejected' => 'text-rose-600',
                                    default => 'text-slate-400',
                                };
                            @endphp
                            <div class="relative flex gap-2.5">
                                <span class="z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-full ring-4 {{ $circle }}">
                                    <x-icon :name="$step['icon']" class="h-4 w-4" />
                                </span>
                                <div class="pt-0.5">
                                    <p class="text-[11px] font-bold {{ $text }}">{{ $step['label'] }}</p>
                                    <p class="mt-0.5 text-[9.5px] leading-relaxed text-slate-400">{{ $step['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Details --}}
                <div class="px-6 py-6 sm:px-8">
                    <div class="flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                            <x-icon name="info" class="h-4 w-4" />
                        </span>
                        <h3 class="text-sm font-extrabold text-ink-900">Informasi kegiatan</h3>
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-xl border border-emerald-950/6 bg-[#fafafa] p-4">
                            <p class="text-[9.5px] font-bold uppercase tracking-wider text-slate-400">Keperluan</p>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $reservation->purpose }}</p>
                        </div>
                        <div class="space-y-3 rounded-xl border border-emerald-950/6 bg-[#fafafa] p-4">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">Program studi</span>
                                <span class="font-bold text-slate-700">{{ $reservation->user->program_studi ?? '-' }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">Email</span>
                                <span class="font-bold text-slate-700">{{ $reservation->user->email }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">Telepon</span>
                                <span class="font-bold text-slate-700">{{ $reservation->user->phone ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    @if ($reservation->admin_note)
                        <div class="mt-4 rounded-xl border px-4 py-3.5 {{ $status === 'rejected' ? 'border-rose-500/20 bg-rose-50' : 'border-emerald-600/15 bg-emerald-50' }}">
                            <div class="flex gap-2.5">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg {{ $status === 'rejected' ? 'bg-rose-500 text-white' : 'bg-emerald-600 text-white' }}">
                                    <x-icon :name="$status === 'rejected' ? 'alert' : 'message'" class="h-3.5 w-3.5" />
                                </span>
                                <div>
                                    <p class="text-[10px] font-extrabold uppercase tracking-wide {{ $status === 'rejected' ? 'text-rose-700' : 'text-emerald-800' }}">Catatan admin</p>
                                    <p class="mt-1 text-xs leading-relaxed {{ $status === 'rejected' ? 'text-rose-700/80' : 'text-emerald-900/70' }}">{{ $reservation->admin_note }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-emerald-950/5 pt-4 text-[10px] text-slate-400">
                        <span class="flex items-center gap-1.5"><x-icon name="user" class="h-3.5 w-3.5" /> Diajukan oleh {{ $reservation->user->name }}</span>
                        @if ($reservation->reviewer)
                            <span class="flex items-center gap-1.5"><x-icon name="shield" class="h-3.5 w-3.5" /> Ditinjau oleh {{ $reservation->reviewer->name }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Side --}}
        <div class="space-y-4">
            <div class="card overflow-hidden">
                <div class="relative h-40 bg-emerald-900">
                    <img src="{{ $reservation->room->photo_url }}" alt="{{ $reservation->room->name }}" class="h-full w-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/80 to-transparent"></div>
                    <div class="absolute inset-x-4 bottom-3">
                        <p class="text-sm font-extrabold text-white">{{ $reservation->room->name }}</p>
                        <p class="text-[10px] text-emerald-100/70">{{ $reservation->room->code }} · {{ $reservation->room->capacity }} orang</p>
                    </div>
                </div>
                <div class="p-5">
                    <div class="flex flex-wrap gap-1.5">
                        @foreach (array_slice($reservation->room->facility_icons, 0, 4) as $facility)
                            <span class="chip"><x-icon :name="$facility['icon']" class="h-3 w-3" /> {{ $facility['name'] }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('rooms.show', $reservation->room) }}" class="btn-outline btn-sm mt-4 w-full">
                        Lihat detail ruangan <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>
            </div>

            <div class="card p-5">
                <h3 class="flex items-center gap-2 text-sm font-extrabold text-ink-900">
                    <x-icon name="info" class="h-4 w-4 text-emerald-700" /> Status saat ini
                </h3>
                <div class="mt-3">
                    <x-status-badge :reservation="$reservation" />
                </div>
                <p class="mt-3 text-[11px] leading-relaxed text-slate-500">
                    @if ($status === 'pending')
                        Pengajuan Anda sedang menunggu peninjauan admin. Anda akan melihat perubahan status pada halaman ini setelah admin memprosesnya.
                    @elseif ($status === 'approved' && ! $isPast)
                        Reservasi telah disetujui. Silakan gunakan ruangan sesuai tanggal dan waktu yang tertera, serta jaga fasilitas dengan baik.
                    @elseif ($status === 'approved' && $isPast)
                        Reservasi ini telah selesai digunakan. Terima kasih telah menggunakan fasilitas FEBI.
                    @elseif ($status === 'rejected')
                        Pengajuan ditolak oleh admin. Silakan periksa catatan admin dan ajukan kembali dengan jadwal atau detail kegiatan yang berbeda.
                    @else
                        Reservasi ini telah dibatalkan dan jadwal ruangan kembali tersedia untuk pengguna lain.
                    @endif
                </p>

                @if ($status === 'rejected' || $status === 'cancelled')
                    <a href="{{ route('reservations.create', ['room_id' => $reservation->room_id]) }}" class="btn-primary btn-sm mt-4 w-full">
                        <x-icon name="refresh" class="h-4 w-4" /> Ajukan Ulang
                    </a>
                @endif
            </div>

            <div class="rounded-2xl border border-amber-400/30 bg-amber-50/70 p-4">
                <div class="flex gap-2.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-400 text-emerald-950">
                        <x-icon name="alert" class="h-4 w-4" />
                    </span>
                    <div>
                        <p class="text-[11px] font-bold text-amber-900">Perubahan jadwal</p>
                        <p class="mt-1 text-[10.5px] leading-relaxed text-amber-800/70">Jika kegiatan dibatalkan, segera batalkan reservasi agar ruangan dapat digunakan pihak lain. Hubungi admin jika memerlukan perubahan jadwal.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
