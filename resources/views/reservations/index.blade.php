<x-app-layout title="Reservasi Saya">
    @php
        $tabs = [
            ['key' => '', 'label' => 'Semua', 'count' => $counts['all']],
            ['key' => 'pending', 'label' => 'Menunggu', 'count' => $counts['pending']],
            ['key' => 'approved', 'label' => 'Disetujui', 'count' => $counts['approved']],
            ['key' => 'rejected', 'label' => 'Ditolak', 'count' => $counts['rejected']],
            ['key' => 'cancelled', 'label' => 'Dibatalkan', 'count' => $counts['cancelled']],
        ];
    @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="clipboard" class="h-3.5 w-3.5" /> Riwayat & Status</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Reservasi saya</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Pantau status pengajuan, lihat detail, atau batalkan reservasi yang tidak jadi digunakan.</p>
        </div>
        <a href="{{ route('reservations.create') }}" class="btn-primary btn-sm shrink-0">
            <x-icon name="plus" class="h-4 w-4" /> Ajukan Reservasi
        </a>
    </div>

    <div class="mt-6 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="no-scrollbar -mx-1 flex gap-1.5 overflow-x-auto px-1 pb-1">
            @foreach ($tabs as $tab)
                <a href="{{ route('reservations.index', array_filter(['status' => $tab['key'], 'q' => request('q')])) }}"
                   class="tab {{ $status === $tab['key'] ? 'tab-active' : '' }}">
                    {{ $tab['label'] }}
                    <span class="rounded-md px-1.5 py-0.5 text-[10px] font-extrabold {{ $status === $tab['key'] ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('reservations.index') }}" class="relative w-full lg:w-72">
            @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode atau ruangan..."
                   class="input h-10 py-2 pl-10 text-xs">
        </form>
    </div>

    <div class="mt-4 space-y-3">
        @forelse ($reservations as $reservation)
            @php
                $tone = $reservation->status_tone;
                $dateTone = match ($tone) {
                    'amber' => 'bg-amber-50 text-amber-700 border-amber-500/10',
                    'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-600/10',
                    'rose' => 'bg-rose-50 text-rose-600 border-rose-500/10',
                    'sky' => 'bg-sky-50 text-sky-700 border-sky-500/10',
                    default => 'bg-slate-50 text-slate-500 border-slate-400/10',
                };
            @endphp
            <div class="card card-hover overflow-hidden">
                <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:p-5">
                    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-2xl border {{ $dateTone }}">
                        <span class="text-xl font-extrabold leading-none">{{ $reservation->date->format('d') }}</span>
                        <span class="mt-0.5 text-[9px] font-bold uppercase tracking-wider opacity-70">{{ $reservation->date->translatedFormat('M Y') }}</span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-[10px] font-bold text-emerald-700/70">{{ $reservation->code }}</span>
                            <x-status-badge :reservation="$reservation" />
                        </div>
                        <h3 class="mt-1.5 text-base font-extrabold text-ink-900">{{ $reservation->room->name }}</h3>
                        <div class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-slate-400">
                            <span class="flex items-center gap-1"><x-icon name="clock" class="h-3.5 w-3.5" /> {{ $reservation->start_label }} – {{ $reservation->end_label }} WITA</span>
                            <span class="flex items-center gap-1"><x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $reservation->room->location }}</span>
                            <span class="flex items-center gap-1"><x-icon name="users" class="h-3.5 w-3.5" /> {{ $reservation->participants }} peserta</span>
                        </div>
                        <p class="mt-2 line-clamp-1 text-xs text-slate-500">{{ $reservation->purpose }}</p>
                    </div>

                    <div class="flex shrink-0 items-center gap-2 border-t border-emerald-950/5 pt-3 sm:border-0 sm:pt-0">
                        <a href="{{ route('reservations.show', $reservation) }}" class="btn-outline btn-sm flex-1 sm:flex-none">Detail</a>
                        @if ($reservation->can_cancel)
                            <form method="POST" action="{{ route('reservations.cancel', $reservation) }}"
                                  onsubmit="return confirm('Yakin ingin membatalkan reservasi ini? Jadwal akan kembali tersedia untuk pengguna lain.')">
                                @csrf
                                <button type="submit" class="btn-ghost btn-sm text-rose-600 hover:bg-rose-50 hover:text-rose-700">
                                    Batalkan
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <x-empty-state icon="calendar" title="Belum ada reservasi" description="Anda belum memiliki reservasi pada kategori ini. Mulai ajukan peminjaman ruangan sesuai kebutuhan kegiatan Anda.">
                <a href="{{ route('reservations.create') }}" class="btn-primary btn-sm"><x-icon name="plus" class="h-4 w-4" /> Ajukan Reservasi</a>
            </x-empty-state>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $reservations->links() }}
    </div>
</x-app-layout>
