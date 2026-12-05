<x-app-layout title="Persetujuan Reservasi">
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
            <span class="section-eyebrow"><x-icon name="clipboard" class="h-3.5 w-3.5" /> Manajemen Reservasi</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Persetujuan reservasi</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Tinjau pengajuan mahasiswa dan dosen, lalu setujui atau tolak dengan catatan yang jelas.</p>
        </div>
        <div class="flex items-center gap-2 rounded-xl border border-amber-400/30 bg-amber-50 px-4 py-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-400 text-emerald-950"><x-icon name="clock" class="h-4 w-4" /></span>
            <div>
                <p class="text-sm font-extrabold text-amber-950">{{ $counts['pending'] }} menunggu</p>
                <p class="text-[9px] font-semibold uppercase tracking-wide text-amber-700/60">Perlu tindakan Anda</p>
            </div>
        </div>
    </div>

    @if ($filteredUser)
    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-emerald-600/15 bg-emerald-50 px-4 py-3">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-900 text-amber-300"><x-icon name="user" class="h-4 w-4" /></span>
            <div>
                <p class="text-xs font-extrabold text-emerald-950">Menampilkan reservasi milik {{ $filteredUser->name }}</p>
                <p class="text-[10px] text-emerald-700/70">{{ $filteredUser->email }} · {{ $filteredUser->nim_nip ?? 'Tanpa NIM/NIP' }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.users.show', $filteredUser) }}" class="btn-outline btn-sm">Detail Pendaftar</a>
            <a href="{{ route('admin.reservations.index', array_filter(['status' => $status])) }}" class="btn-ghost btn-sm">Hapus filter</a>
        </div>
    </div>
    @endif

    <div class="mt-6 flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
        <div class="no-scrollbar -mx-1 flex gap-1.5 overflow-x-auto px-1 pb-1">
            @foreach ($tabs as $tab)
                <a href="{{ route('admin.reservations.index', array_filter(['status' => $tab['key'], 'q' => request('q'), 'room_id' => request('room_id'), 'date' => request('date'), 'user_id' => request('user_id')])) }}"
                   class="tab {{ $status === $tab['key'] ? 'tab-active' : '' }}">
                    {{ $tab['label'] }}
                    <span class="rounded-md px-1.5 py-0.5 text-[10px] font-extrabold {{ $status === $tab['key'] ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.reservations.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
            @if (request('user_id')) <input type="hidden" name="user_id" value="{{ request('user_id') }}"> @endif
            <div class="relative flex-1 sm:w-56">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400"><x-icon name="search" class="h-4 w-4" /></span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode / pemohon..." class="input h-10 py-2 pl-9 text-xs">
            </div>
            <select name="room_id" class="input h-10 w-auto py-2 text-xs">
                <option value="">Semua ruangan</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected((string) request('room_id') === (string) $room->id)>{{ $room->name }}</option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ request('date') }}" class="input h-10 w-auto py-2 text-xs" title="Filter tanggal">
            <button type="submit" class="btn-primary btn-sm h-10"><x-icon name="filter" class="h-4 w-4" /> Filter</button>
            @if (request()->hasAny(['q', 'room_id', 'date']))
                <a href="{{ route('admin.reservations.index', array_filter(['status' => $status])) }}" class="btn-ghost btn-sm h-10">Reset</a>
            @endif
        </form>
    </div>

    <div class="card mt-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px]">
                <thead class="table-head">
                    <tr>
                        <th>Reservasi</th>
                        <th>Pemohon</th>
                        <th>Ruangan</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-body divide-y divide-emerald-950/5">
                    @forelse ($reservations as $reservation)
                        <tr class="transition hover:bg-emerald-50/30">
                            <td>
                                <p class="font-mono text-[10px] font-bold text-emerald-700">{{ $reservation->code }}</p>
                                <p class="mt-0.5 text-[9.5px] text-slate-400">{{ $reservation->created_at->translatedFormat('d M Y · H:i') }}</p>
                            </td>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-700 to-emerald-950 text-[9px] font-extrabold text-white">{{ $reservation->user->initials }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-bold text-ink-900">{{ $reservation->user->name }}</p>
                                        <p class="truncate text-[9.5px] text-slate-400">{{ $reservation->user->nim_nip ?? $reservation->user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="text-xs font-bold text-slate-700">{{ $reservation->room->name }}</p>
                                <p class="text-[9.5px] text-slate-400">{{ $reservation->room->code }}</p>
                            </td>
                            <td>
                                <p class="text-xs font-semibold text-slate-600">{{ $reservation->date->translatedFormat('d M Y') }}</p>
                                <p class="text-[9.5px] text-slate-400">{{ $reservation->start_label }} – {{ $reservation->end_label }} WITA</p>
                            </td>
                            <td><x-status-badge :reservation="$reservation" /></td>
                            <td class="text-right">
                                <a href="{{ route('admin.reservations.show', $reservation) }}" class="btn-outline btn-sm {{ $reservation->status === 'pending' ? '!border-amber-400/50 !bg-amber-50 !text-amber-800' : '' }}">
                                    {{ $reservation->status === 'pending' ? 'Tinjau' : 'Detail' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-14">
                                <div class="flex flex-col items-center text-center">
                                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><x-icon name="clipboard" class="h-6 w-6" /></span>
                                    <p class="mt-3 text-sm font-extrabold text-ink-900">Tidak ada reservasi</p>
                                    <p class="mt-1 text-xs text-slate-400">Tidak ditemukan data sesuai filter yang dipilih.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $reservations->links() }}
    </div>
</x-app-layout>
