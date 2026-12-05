<x-app-layout title="Pendaftar Reservasi">
    @php
        $tabs = [
            ['key' => '', 'label' => 'Semua', 'count' => $statusCounts['all']],
            ['key' => 'pending', 'label' => 'Menunggu', 'count' => $statusCounts['pending']],
            ['key' => 'approved', 'label' => 'Disetujui', 'count' => $statusCounts['approved']],
            ['key' => 'rejected', 'label' => 'Ditolak', 'count' => $statusCounts['rejected']],
            ['key' => 'cancelled', 'label' => 'Dibatalkan', 'count' => $statusCounts['cancelled']],
        ];
    @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="user" class="h-3.5 w-3.5" /> Pendaftar Reservasi</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Rekap pemohon reservasi</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Daftar pengguna yang pernah mengajukan reservasi, lengkap dengan jumlah pengajuan, status, dan kontak yang bisa dihubungi.</p>
        </div>
        <div class="flex items-center gap-2 rounded-xl border border-emerald-600/15 bg-emerald-50 px-4 py-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-900 text-amber-300"><x-icon name="user" class="h-4 w-4" /></span>
            <div>
                <p class="text-sm font-extrabold text-emerald-950">{{ $stats['requesters'] }} pendaftar</p>
                <p class="text-[9px] font-semibold uppercase tracking-wide text-emerald-700/60">Pernah mengajukan</p>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                    <x-icon name="users" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Pendaftar</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $stats['requesters'] }}</p>
            <p class="text-[11px] font-bold text-slate-500">Pengguna unik</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-600 ring-1 ring-inset ring-sky-500/15">
                    <x-icon name="clipboard" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Pengajuan</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $stats['total'] }}</p>
            <p class="text-[11px] font-bold text-slate-500">Sepanjang waktu</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                    <x-icon name="calendar" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Bulan ini</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $stats['monthly'] }}</p>
            <p class="text-[11px] font-bold text-slate-500">{{ now()->translatedFormat('F Y') }}</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-500/15">
                    <x-icon name="clock" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Menunggu</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $stats['pending'] }}</p>
            <p class="text-[11px] font-bold text-slate-500">Perlu keputusan</p>
        </div>
    </div>

    <div class="mt-6 flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
        <div class="no-scrollbar -mx-1 flex gap-1.5 overflow-x-auto px-1 pb-1">
            @foreach ($tabs as $tab)
                <a href="{{ route('admin.requesters.index', array_filter(['status' => $tab['key'], 'q' => request('q'), 'program_studi' => request('program_studi'), 'sort' => $sort])) }}"
                   class="tab {{ $status === $tab['key'] ? 'tab-active' : '' }}">
                    {{ $tab['label'] }}
                    <span class="rounded-md px-1.5 py-0.5 text-[10px] font-extrabold {{ $status === $tab['key'] ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.requesters.index') }}" class="flex flex-wrap items-center gap-2">
            @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
            <div class="relative flex-1 sm:w-56">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, NIM, telepon..."
                       class="input h-10 py-2 pl-9 text-xs">
            </div>
            <select name="program_studi" class="input h-10 w-auto py-2 text-xs">
                <option value="">Semua prodi</option>
                @foreach ($programStudiOptions as $prodi)
                    <option value="{{ $prodi }}" @selected(request('program_studi') === $prodi)>{{ $prodi }}</option>
                @endforeach
            </select>
            <select name="sort" class="input h-10 w-auto py-2 text-xs">
                <option value="" @selected($sort === '')>Terbaru</option>
                <option value="terbanyak" @selected($sort === 'terbanyak')>Pengajuan terbanyak</option>
            </select>
            <button type="submit" class="btn-primary btn-sm h-10 px-4"><x-icon name="filter" class="h-4 w-4" /> Filter</button>
            @if (request()->hasAny(['q', 'status', 'program_studi', 'sort']))
                <a href="{{ route('admin.requesters.index') }}" class="btn-ghost btn-sm h-10">Reset</a>
            @endif
        </form>
    </div>

    <div class="card mt-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[920px]">
                <thead class="table-head">
                    <tr>
                        <th>Pendaftar</th>
                        <th>Kontak</th>
                        <th>Program Studi</th>
                        <th>Pengajuan</th>
                        <th>Reservasi Terakhir</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-body divide-y divide-emerald-950/5">
                    @forelse ($requesters as $requester)
                        <tr class="transition hover:bg-emerald-50/30">
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-700 to-emerald-950 text-[10px] font-extrabold text-white">
                                        {{ $requester->initials }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-xs font-extrabold text-ink-900">{{ $requester->name }}</p>
                                        <p class="truncate text-[10px] text-slate-400">{{ $requester->email }}</p>
                                        <p class="truncate font-mono text-[9.5px] text-slate-400">{{ $requester->nim_nip ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="text-[11px] font-semibold text-slate-600">{{ $requester->phone ?? 'Belum diisi' }}</p>
                                <p class="text-[9.5px] text-slate-400">{{ $requester->is_active ? 'Akun aktif' : 'Akun nonaktif' }}</p>
                            </td>
                            <td>
                                <p class="text-[11px] font-semibold text-slate-600">{{ $requester->program_studi ?? '-' }}</p>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    <span class="badge-slate">{{ $requester->reservations_count }} total</span>
                                    @if ($requester->pending_count)
                                        <span class="badge-amber">{{ $requester->pending_count }} menunggu</span>
                                    @endif
                                    @if ($requester->approved_count)
                                        <span class="badge-emerald">{{ $requester->approved_count }} disetujui</span>
                                    @endif
                                    @if ($requester->rejected_count)
                                        <span class="badge-rose">{{ $requester->rejected_count }} ditolak</span>
                                    @endif
                                    @if ($requester->cancelled_count)
                                        <span class="badge-slate">{{ $requester->cancelled_count }} batal</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if ($requester->last_reservation_date)
                                    <p class="text-[11px] font-semibold text-slate-600">{{ \Carbon\Carbon::parse($requester->last_reservation_date)->translatedFormat('d M Y') }}</p>
                                    <p class="text-[9.5px] text-slate-400">{{ \Carbon\Carbon::parse($requester->last_reservation_date)->diffForHumans() }}</p>
                                @else
                                    <span class="text-[11px] text-slate-400">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.users.show', $requester) }}" class="btn-outline btn-sm h-8 px-2.5">Detail</a>
                                    <a href="{{ route('admin.reservations.index', ['user_id' => $requester->id]) }}" class="btn-ghost btn-sm h-8 px-2.5" title="Lihat reservasi pengguna">
                                        <x-icon name="clipboard" class="h-3.5 w-3.5" />
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-14">
                                <div class="flex flex-col items-center text-center">
                                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><x-icon name="user" class="h-6 w-6" /></span>
                                    <p class="mt-3 text-sm font-extrabold text-ink-900">Belum ada pendaftar reservasi</p>
                                    <p class="mt-1 text-xs text-slate-400">Tidak ditemukan pengguna yang pernah mengajukan reservasi sesuai filter.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $requesters->links() }}
    </div>
</x-app-layout>
