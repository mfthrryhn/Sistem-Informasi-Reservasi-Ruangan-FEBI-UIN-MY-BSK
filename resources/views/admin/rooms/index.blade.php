<x-app-layout title="Data Ruangan">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="building" class="h-3.5 w-3.5" /> Manajemen Ruangan</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Data ruangan FEBI</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Kelola katalog ruangan, kapasitas, fasilitas, dan status ketersediaan yang tampil kepada pengguna.</p>
        </div>
        <a href="{{ route('admin.rooms.create') }}" class="btn-primary btn-sm shrink-0">
            <x-icon name="plus" class="h-4 w-4" /> Tambah Ruangan
        </a>
    </div>

    <div class="mt-6 grid grid-cols-3 gap-3 sm:gap-4">
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                    <x-icon name="building" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Total</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $stats['total'] }}</p>
            <p class="text-[11px] font-bold text-slate-500">Ruangan terdaftar</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-50 text-teal-700 ring-1 ring-inset ring-teal-600/10">
                    <x-icon name="check-circle" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Aktif</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $stats['active'] }}</p>
            <p class="text-[11px] font-bold text-slate-500">Dapat dipesan</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-500/15">
                    <x-icon name="users" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Total</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ number_format($stats['capacity'], 0, ',', '.') }}</p>
            <p class="text-[11px] font-bold text-slate-500">Kapasitas keseluruhan</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.rooms.index') }}" class="card mt-5 flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:p-5">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, kode, atau lokasi ruangan..."
                   class="input h-11 py-2 pl-10 text-sm">
        </div>
        <select name="status" class="input h-11 sm:w-44">
            <option value="">Semua status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="btn-primary h-11 px-5"><x-icon name="filter" class="h-4 w-4" /> Terapkan</button>
        @if (request()->hasAny(['q', 'status']))
            <a href="{{ route('admin.rooms.index') }}" class="btn-ghost h-11">Reset</a>
        @endif
    </form>

    <div class="card mt-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[940px]">
                <thead class="table-head">
                    <tr>
                        <th>Ruangan</th>
                        <th>Lokasi</th>
                        <th>Kapasitas</th>
                        <th>Fasilitas</th>
                        <th>Reservasi</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-body divide-y divide-emerald-950/5">
                    @forelse ($rooms as $room)
                        <tr class="transition hover:bg-emerald-50/30">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="relative h-11 w-14 shrink-0 overflow-hidden rounded-lg bg-gradient-to-br from-emerald-800 to-emerald-950">
                                        <img src="{{ $room->photo_url }}" alt="{{ $room->name }}" loading="lazy"
                                             class="h-full w-full object-cover" onerror="this.style.display='none'">
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-extrabold text-ink-900">{{ $room->name }}</p>
                                        <p class="mt-0.5 font-mono text-[9.5px] font-bold uppercase tracking-wider text-emerald-700/70">{{ $room->code }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="text-xs font-semibold text-slate-600">{{ $room->location }}</p>
                            </td>
                            <td>
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-slate-600">
                                    <x-icon name="users" class="h-3.5 w-3.5 text-slate-400" /> {{ $room->capacity }}
                                </span>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @foreach (array_slice($room->facility_icons, 0, 2) as $facility)
                                        <span class="chip px-1.5 py-0.5 text-[9.5px]"><x-icon :name="$facility['icon']" class="h-3 w-3" /> {{ $facility['name'] }}</span>
                                    @endforeach
                                    @if (count($room->facility_icons) > 2)
                                        <span class="chip bg-emerald-50 px-1.5 py-0.5 text-[9.5px] text-emerald-700">+{{ count($room->facility_icons) - 2 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge-slate">{{ $room->reservations_count }}×</span>
                            </td>
                            <td>
                                @if ($room->is_active)
                                    <span class="badge-emerald"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif</span>
                                @else
                                    <span class="badge-slate"><span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('rooms.show', $room) }}" title="Lihat halaman publik"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-emerald-50 hover:text-emerald-700">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </a>
                                    <a href="{{ route('admin.rooms.edit', $room) }}" title="Edit ruangan"
                                       class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-emerald-50 hover:text-emerald-700">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.rooms.toggle', $room) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" title="{{ $room->is_active ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-amber-50 hover:text-amber-600">
                                            <x-icon :name="$room->is_active ? 'ban' : 'check-circle'" class="h-4 w-4" />
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}"
                                          onsubmit="return confirm('Hapus ruangan {{ $room->name }}? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus ruangan"
                                                class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-rose-50 hover:text-rose-600">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-14">
                                <div class="flex flex-col items-center text-center">
                                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><x-icon name="building" class="h-6 w-6" /></span>
                                    <p class="mt-3 text-sm font-extrabold text-ink-900">Belum ada ruangan</p>
                                    <p class="mt-1 text-xs text-slate-400">Tambahkan ruangan baru atau ubah kata kunci pencarian Anda.</p>
                                    <a href="{{ route('admin.rooms.create') }}" class="btn-primary btn-sm mt-4"><x-icon name="plus" class="h-4 w-4" /> Tambah Ruangan</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $rooms->links() }}
    </div>
</x-app-layout>
