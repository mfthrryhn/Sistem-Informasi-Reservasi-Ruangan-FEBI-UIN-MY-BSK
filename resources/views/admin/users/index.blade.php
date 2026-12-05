<x-app-layout title="Data Pengguna">
    @php
        $roleTabs = [
            ['key' => '', 'label' => 'Semua', 'count' => $totalUsers + $totalAdmins],
            ['key' => 'user', 'label' => 'Mahasiswa / Dosen', 'count' => $totalUsers],
            ['key' => 'admin', 'label' => 'Administrator', 'count' => $totalAdmins],
        ];
    @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="users" class="h-3.5 w-3.5" /> Manajemen Pengguna</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Pengguna terdaftar</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Kelola akun pendaftar: lihat riwayat reservasi, perbarui data, atur ulang kata sandi, atau nonaktifkan akun yang melanggar ketentuan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.requesters.index') }}" class="btn-outline btn-sm">
                <x-icon name="user" class="h-4 w-4" /> Pendaftar Reservasi
            </a>
            <div class="flex items-center gap-2 rounded-xl border border-emerald-600/15 bg-emerald-50 px-4 py-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-900 text-amber-300"><x-icon name="users" class="h-4 w-4" /></span>
                <div>
                    <p class="text-sm font-extrabold text-emerald-950">{{ $totalUsers + $totalAdmins }} akun</p>
                    <p class="text-[9px] font-semibold uppercase tracking-wide text-emerald-700/60">Terdaftar di sistem</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                    <x-icon name="graduation" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Pengguna</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $totalUsers }}</p>
            <p class="text-[11px] font-bold text-slate-500">Mahasiswa & dosen</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-500/15">
                    <x-icon name="shield" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Admin</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $totalAdmins }}</p>
            <p class="text-[11px] font-bold text-slate-500">Administrator</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-600 ring-1 ring-inset ring-sky-500/15">
                    <x-icon name="user" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Pendaftar</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $totalRequesters }}</p>
            <p class="text-[11px] font-bold text-slate-500">Pernah reservasi</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-rose-600 ring-1 ring-inset ring-rose-500/10">
                    <x-icon name="ban" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Nonaktif</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $totalInactive }}</p>
            <p class="text-[11px] font-bold text-slate-500">Akses dibatasi</p>
        </div>
    </div>

    <div class="mt-6 flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
        <div class="no-scrollbar -mx-1 flex gap-1.5 overflow-x-auto px-1 pb-1">
            @foreach ($roleTabs as $tab)
                <a href="{{ route('admin.users.index', array_filter(['role' => $tab['key'], 'q' => request('q'), 'status' => request('status'), 'program_studi' => request('program_studi')])) }}"
                   class="tab {{ request('role', '') === $tab['key'] ? 'tab-active' : '' }}">
                    {{ $tab['label'] }}
                    <span class="rounded-md px-1.5 py-0.5 text-[10px] font-extrabold {{ request('role', '') === $tab['key'] ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2">
            @if (request('role')) <input type="hidden" name="role" value="{{ request('role') }}"> @endif
            <div class="relative flex-1 sm:w-56">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau NIM/NIP..."
                       class="input h-10 py-2 pl-9 text-xs">
            </div>
            <select name="status" class="input h-10 w-auto py-2 text-xs">
                <option value="">Semua status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <select name="program_studi" class="input h-10 w-auto py-2 text-xs">
                <option value="">Semua prodi</option>
                @foreach ($programStudiOptions as $prodi)
                    <option value="{{ $prodi }}" @selected(request('program_studi') === $prodi)>{{ $prodi }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-primary btn-sm h-10 px-4"><x-icon name="search" class="h-4 w-4" /> Cari</button>
            @if (request()->hasAny(['q', 'role', 'status', 'program_studi']))
                <a href="{{ route('admin.users.index') }}" class="btn-ghost btn-sm h-10">Reset</a>
            @endif
        </form>
    </div>

    <div class="card mt-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px]">
                <thead class="table-head">
                    <tr>
                        <th>Pengguna</th>
                        <th>NIM / NIP</th>
                        <th>Program Studi / Unit</th>
                        <th>Reservasi</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Terdaftar</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-body divide-y divide-emerald-950/5">
                    @forelse ($users as $user)
                        <tr class="transition hover:bg-emerald-50/30">
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-700 to-emerald-950 text-[10px] font-extrabold text-white">
                                        {{ $user->initials }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="flex items-center gap-1.5 text-xs font-extrabold text-ink-900">
                                            <span class="truncate">{{ $user->name }}</span>
                                            @if ($user->id === auth()->id())
                                                <span class="rounded bg-emerald-100 px-1.5 py-0.5 text-[8px] font-bold uppercase tracking-wide text-emerald-700">Anda</span>
                                            @endif
                                        </p>
                                        <p class="truncate text-[10px] text-slate-400">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="font-mono text-[10.5px] font-bold text-slate-600">{{ $user->nim_nip }}</span>
                            </td>
                            <td>
                                <p class="text-[11px] font-semibold text-slate-600">{{ $user->program_studi ?? '-' }}</p>
                            </td>
                            <td>
                                <span class="badge-slate">{{ $user->reservations_count }}×</span>
                            </td>
                            <td>
                                @if ($user->isAdmin())
                                    <span class="badge-amber"><x-icon name="shield" class="h-3 w-3" /> Admin</span>
                                @else
                                    <span class="badge-sky"><x-icon name="graduation" class="h-3 w-3" /> Pengguna</span>
                                @endif
                            </td>
                            <td>
                                @if ($user->is_active)
                                    <span class="badge-emerald"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif</span>
                                @else
                                    <span class="badge-rose"><span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <p class="text-[11px] font-semibold text-slate-600">{{ $user->created_at->translatedFormat('d M Y') }}</p>
                                <p class="text-[9.5px] text-slate-400">{{ $user->created_at->diffForHumans() }}</p>
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                       class="btn-outline btn-sm h-8 px-2.5">Detail</a>
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="btn-ghost btn-sm h-8 px-2.5" title="Edit data pengguna">
                                        <x-icon name="edit" class="h-3.5 w-3.5" />
                                    </a>
                                    @if ($user->id === auth()->id())
                                        <span class="pl-1 text-[9.5px] italic text-slate-300">Akun sendiri</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                                              onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $user->name }}?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="btn-sm inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-[10px] font-bold transition {{ $user->is_active ? 'text-rose-600 hover:bg-rose-50' : 'text-emerald-700 hover:bg-emerald-50' }}">
                                                <x-icon :name="$user->is_active ? 'ban' : 'check-circle'" class="h-3.5 w-3.5" />
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-14">
                                <div class="flex flex-col items-center text-center">
                                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><x-icon name="users" class="h-6 w-6" /></span>
                                    <p class="mt-3 text-sm font-extrabold text-ink-900">Tidak ada pengguna</p>
                                    <p class="mt-1 text-xs text-slate-400">Tidak ditemukan akun sesuai kata kunci atau filter yang dipilih.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
</x-app-layout>
