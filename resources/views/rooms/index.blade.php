<x-app-layout title="Daftar Ruangan">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="building" class="h-3.5 w-3.5" /> Katalog Ruangan</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Temukan ruangan yang tepat</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Cari berdasarkan nama, kapasitas, fasilitas, atau ketersediaan jadwal pada waktu tertentu.</p>
        </div>
        <a href="{{ route('reservations.create') }}" class="btn-primary btn-sm shrink-0">
            <x-icon name="plus" class="h-4 w-4" /> Ajukan Reservasi
        </a>
    </div>

    @php
        $hasFilters = collect($filters)->filter()->isNotEmpty();
    @endphp

    <form method="GET" action="{{ route('rooms.index') }}" x-data="{ advanced: {{ ! empty($filters['date']) && ! empty($filters['start_time']) ? 'true' : 'false' }} }" class="card mt-6 p-4 sm:p-5">
        <div class="grid gap-3 md:grid-cols-[1.6fr,0.8fr,0.9fr,auto]">
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <x-icon name="search" class="h-4.5 w-4.5" />
                </span>
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama ruangan, kode, atau lokasi..."
                       class="input pl-11">
            </div>

            <select name="capacity" class="input">
                <option value="">Semua kapasitas</option>
                @foreach ([10, 20, 30, 50, 100, 150] as $capacity)
                    <option value="{{ $capacity }}" @selected((string) ($filters['capacity'] ?? '') === (string) $capacity)>&ge; {{ $capacity }} orang</option>
                @endforeach
            </select>

            <select name="facility" class="input">
                <option value="">Semua fasilitas</option>
                @foreach ($facilities as $facility)
                    <option value="{{ $facility }}" @selected(($filters['facility'] ?? '') === $facility)>{{ $facility }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn-primary h-[46px] px-5">
                <x-icon name="search" class="h-4 w-4" /> Cari
            </button>
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
            <button type="button" @click="advanced = ! advanced"
                    class="inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-800/70 transition hover:text-emerald-900">
                <x-icon name="calendar" class="h-3.5 w-3.5" />
                Filter ketersediaan tanggal & jam
                <x-icon name="chevron-down" class="h-3.5 w-3.5 transition" x-bind:class="advanced ? 'rotate-180' : ''" />
            </button>

            @if ($hasFilters)
                <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-500 transition hover:bg-rose-50 hover:text-rose-600">
                    <x-icon name="x" class="h-3 w-3" /> Reset filter
                </a>
            @endif
        </div>

        <div x-cloak x-show="advanced" x-transition class="mt-3 grid gap-3 rounded-xl border border-emerald-950/5 bg-[#f7f7f8] p-3 sm:grid-cols-3">
            <div>
                <label class="label">Tanggal</label>
                <input type="date" name="date" value="{{ $filters['date'] ?? '' }}" min="{{ today()->toDateString() }}" class="input">
            </div>
            <div>
                <label class="label">Waktu Mulai</label>
                <input type="time" name="start_time" value="{{ $filters['start_time'] ?? '' }}" class="input">
            </div>
            <div>
                <label class="label">Waktu Selesai</label>
                <input type="time" name="end_time" value="{{ $filters['end_time'] ?? '' }}" class="input">
            </div>
            <p class="text-[10px] leading-relaxed text-slate-400 sm:col-span-3">
                <x-icon name="info" class="mr-1 inline h-3 w-3" /> Isi tanggal beserta jam mulai dan selesai untuk menampilkan ruangan yang benar-benar kosong pada waktu tersebut.
            </p>
        </div>
    </form>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-xs font-semibold text-slate-500">
            Menampilkan <span class="font-extrabold text-emerald-900">{{ $rooms->total() }}</span> ruangan
            @if ($hasFilters) sesuai filter Anda @endif
        </p>
        @if (! empty($filters['date']) && ! empty($filters['start_time']) && ! empty($filters['end_time']))
            <span class="badge-emerald">
                <x-icon name="check-circle" class="h-3.5 w-3.5" />
                Tersedia {{ \Carbon\Carbon::parse($filters['date'])->translatedFormat('d M') }}, {{ $filters['start_time'] }}–{{ $filters['end_time'] }}
            </span>
        @endif
    </div>

    <div class="mt-4 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($rooms as $room)
            <x-room-card :room="$room" />
        @empty
            <div class="sm:col-span-2 xl:col-span-3">
                <x-empty-state icon="search" title="Ruangan tidak ditemukan" description="Coba ubah kata kunci, kapasitas, fasilitas, atau filter jadwal yang Anda gunakan.">
                    <a href="{{ route('rooms.index') }}" class="btn-outline btn-sm">Reset pencarian</a>
                </x-empty-state>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $rooms->links() }}
    </div>
</x-app-layout>
