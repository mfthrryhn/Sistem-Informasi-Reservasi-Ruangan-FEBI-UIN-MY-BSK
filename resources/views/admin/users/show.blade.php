<x-app-layout title="Detail Pengguna">
    @php
        $isSelf = $user->is(auth()->user());
        $totalReservations = $user->reservations_count;
        $pending = $statusCounts['pending'] ?? 0;
        $rejected = $statusCounts['rejected'] ?? 0;
        $cancelled = $statusCounts['cancelled'] ?? 0;
    @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="user" class="h-3.5 w-3.5" /> Detail Pendaftar</span>
            <div class="mt-3 flex items-center gap-3">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-700 to-emerald-950 text-lg font-extrabold text-white shadow-lg shadow-emerald-950/15">
                    {{ $user->initials }}
                </span>
                <div class="min-w-0">
                    <h2 class="truncate text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">{{ $user->name }}</h2>
                    <p class="truncate text-sm text-slate-500">{{ $user->email }}</p>
                    <div class="mt-2 flex flex-wrap items-center gap-1.5">
                        @if ($user->isAdmin())
                            <span class="badge-amber"><x-icon name="shield" class="h-3 w-3" /> Administrator</span>
                        @else
                            <span class="badge-sky"><x-icon name="graduation" class="h-3 w-3" /> Mahasiswa / Dosen</span>
                        @endif
                        @if ($user->is_active)
                            <span class="badge-emerald"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif</span>
                        @else
                            <span class="badge-rose"><span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Nonaktif</span>
                        @endif
                        @if ($isSelf)
                            <span class="badge-slate">Akun Anda</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn-ghost btn-sm">
                <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
            </a>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn-primary btn-sm">
                <x-icon name="edit" class="h-4 w-4" /> Edit Data
            </a>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 xl:grid-cols-5">
        <div class="card p-4">
            <p class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Total reservasi</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-ink-900">{{ $totalReservations }}</p>
            <p class="text-[10.5px] font-semibold text-slate-500">Seluruh pengajuan</p>
        </div>
        <div class="card p-4">
            <p class="text-[9px] font-bold uppercase tracking-wider text-amber-600/70">Menunggu</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-amber-700">{{ $pending }}</p>
            <p class="text-[10.5px] font-semibold text-slate-500">Perlu ditinjau</p>
        </div>
        <div class="card p-4">
            <p class="text-[9px] font-bold uppercase tracking-wider text-emerald-700/70">Disetujui</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-emerald-700">{{ $approvedUpcoming }}</p>
            <p class="text-[10.5px] font-semibold text-slate-500">Akan datang</p>
        </div>
        <div class="card p-4">
            <p class="text-[9px] font-bold uppercase tracking-wider text-sky-700/70">Selesai</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-sky-700">{{ $completed }}</p>
            <p class="text-[10.5px] font-semibold text-slate-500">Sudah terlaksana</p>
        </div>
        <div class="card p-4">
            <p class="text-[9px] font-bold uppercase tracking-wider text-rose-600/70">Tidak aktif</p>
            <p class="mt-2 text-2xl font-extrabold tracking-tight text-rose-600">{{ $rejected + $cancelled }}</p>
            <p class="text-[10.5px] font-semibold text-slate-500">{{ $rejected }} ditolak · {{ $cancelled }} batal</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.6fr,1fr]">
        <div class="space-y-6">
            <div class="card overflow-hidden">
                <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                        <x-icon name="user" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-ink-900">Informasi pendaftar</h3>
                        <p class="text-[10px] text-slate-400">Data akun yang terdaftar pada sistem reservasi</p>
                    </div>
                </div>

                <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">NIM / NIP</p>
                        <p class="mt-1 font-mono text-sm font-bold text-ink-900">{{ $user->nim_nip ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Program studi / unit</p>
                        <p class="mt-1 text-sm font-bold text-ink-900">{{ $user->program_studi ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Nomor WhatsApp</p>
                        <p class="mt-1 text-sm font-bold text-ink-900">{{ $user->phone ?? 'Belum diisi' }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Email</p>
                        <p class="mt-1 truncate text-sm font-bold text-ink-900">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Terdaftar sejak</p>
                        <p class="mt-1 text-sm font-bold text-ink-900">{{ $user->created_at->translatedFormat('d F Y') }}</p>
                        <p class="text-[10px] text-slate-400">{{ $user->created_at->diffForHumans() }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Reservasi terakhir</p>
                        @if ($lastReservation)
                            <p class="mt-1 text-sm font-bold text-ink-900">{{ $lastReservation->date->translatedFormat('d F Y') }}</p>
                            <p class="text-[10px] text-slate-400">{{ $lastReservation->room?->name }}</p>
                        @else
                            <p class="mt-1 text-sm font-bold text-slate-400">Belum pernah reservasi</p>
                        @endif
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Ruangan favorit</p>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @forelse ($favoriteRooms as $favorite)
                                <span class="chip">
                                    <x-icon name="building" class="h-3.5 w-3.5 text-emerald-700" />
                                    {{ $favorite->room?->name ?? 'Ruangan dihapus' }}
                                    <span class="text-emerald-700">· {{ $favorite->total }}×</span>
                                </span>
                            @empty
                                <span class="text-xs text-slate-400">Belum ada ruangan yang pernah dipesan.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-emerald-950/5 px-5 py-4">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                            <x-icon name="clipboard" class="h-4.5 w-4.5" />
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-ink-900">Riwayat reservasi</h3>
                            <p class="text-[10px] text-slate-400">{{ $totalReservations }} pengajuan tercatat</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.reservations.index', ['user_id' => $user->id]) }}" class="btn-outline btn-sm">
                        Lihat semua <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px]">
                        <thead class="table-head">
                            <tr>
                                <th>Kode</th>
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
                                        <p class="mt-0.5 text-[9px] text-slate-400">{{ $reservation->created_at->translatedFormat('d M Y') }}</p>
                                    </td>
                                    <td>
                                        <p class="text-xs font-bold text-slate-700">{{ $reservation->room?->name ?? 'Ruangan dihapus' }}</p>
                                        <p class="text-[9.5px] text-slate-400">{{ $reservation->room?->code }}</p>
                                    </td>
                                    <td>
                                        <p class="text-[11px] font-semibold text-slate-600">{{ $reservation->date->translatedFormat('d M Y') }}</p>
                                        <p class="text-[9.5px] text-slate-400">{{ $reservation->start_label }} – {{ $reservation->end_label }} WITA</p>
                                    </td>
                                    <td><x-status-badge :reservation="$reservation" /></td>
                                    <td class="text-right">
                                        <a href="{{ route('admin.reservations.show', $reservation) }}" class="btn-outline btn-sm">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-12">
                                        <div class="flex flex-col items-center text-center">
                                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><x-icon name="clipboard" class="h-5 w-5" /></span>
                                            <p class="mt-3 text-sm font-extrabold text-ink-900">Belum ada reservasi</p>
                                            <p class="mt-1 text-xs text-slate-400">Pengguna ini belum pernah mengajukan reservasi ruangan.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($reservations->hasPages())
                    <div class="border-t border-emerald-950/5 px-5 py-4">
                        {{ $reservations->links() }}
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-5">
            <div class="card overflow-hidden">
                <div class="border-b border-emerald-950/5 px-5 py-4">
                    <h3 class="text-sm font-extrabold text-ink-900">Status akun</h3>
                    <p class="text-[10px] text-slate-400">Kontrol akses pengguna ke sistem</p>
                </div>
                <div class="space-y-4 p-5">
                    <div class="flex items-center justify-between rounded-xl bg-[#f7f7f8] px-3.5 py-3 ring-1 ring-inset ring-emerald-950/5">
                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Peran</p>
                            <p class="text-xs font-extrabold text-ink-900">{{ $user->isAdmin() ? 'Administrator' : 'Mahasiswa / Dosen' }}</p>
                        </div>
                        <span class="{{ $user->isAdmin() ? 'badge-amber' : 'badge-sky' }}">
                            <x-icon :name="$user->isAdmin() ? 'shield' : 'graduation'" class="h-3 w-3" />
                            {{ $user->isAdmin() ? 'Admin' : 'Pengguna' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between rounded-xl bg-[#f7f7f8] px-3.5 py-3 ring-1 ring-inset ring-emerald-950/5">
                        <div>
                            <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Akses</p>
                            <p class="text-xs font-extrabold text-ink-900">{{ $user->is_active ? 'Dapat masuk' : 'Diblokir sementara' }}</p>
                        </div>
                        @if ($user->is_active)
                            <span class="badge-emerald">Aktif</span>
                        @else
                            <span class="badge-rose">Nonaktif</span>
                        @endif
                    </div>

                    @if ($isSelf)
                        <p class="flex items-start gap-2 rounded-xl bg-amber-50 px-3.5 py-3 text-[11px] leading-relaxed text-amber-800 ring-1 ring-inset ring-amber-500/15">
                            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
                            Anda tidak dapat menonaktifkan atau menghapus akun sendiri.
                        </p>
                    @else
                        <form method="POST" action="{{ route('admin.users.toggle', $user) }}"
                              onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $user->name }}?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-sm inline-flex w-full items-center justify-center gap-2 rounded-lg px-3 py-2.5 text-xs font-bold transition {{ $user->is_active ? 'bg-rose-50 text-rose-600 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                <x-icon :name="$user->is_active ? 'ban' : 'check-circle'" class="h-4 w-4" />
                                {{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card overflow-hidden" x-data="{ show: {{ $errors->has('password') ? 'true' : 'false' }} }">
                <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <x-icon name="lock" class="h-4.5 w-4.5" />
                    </span>
                    <div class="flex-1">
                        <h3 class="text-sm font-extrabold text-ink-900">Atur ulang kata sandi</h3>
                        <p class="text-[10px] text-slate-400">Bantu pengguna yang lupa kata sandi</p>
                    </div>
                    <button type="button" @click="show = ! show" class="text-[10px] font-bold text-emerald-700">
                        {{ 'Atur' }}
                    </button>
                </div>

                <div x-show="show" x-cloak x-transition class="border-b border-emerald-950/5 p-5">
                    <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="password" class="label">Kata sandi baru</label>
                            <input id="password" name="password" type="password" autocomplete="new-password"
                                   class="input @error('password') input-error @enderror" required>
                            <p class="hint">Minimal 8 karakter.</p>
                            @error('password') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="label">Konfirmasi kata sandi</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input" required>
                        </div>
                        <button type="submit" class="btn-primary btn-sm w-full">
                            <x-icon name="check" class="h-4 w-4" /> Simpan Kata Sandi
                        </button>
                    </form>
                </div>

                <p x-show="! show" x-cloak class="flex items-center gap-2 px-5 py-4 text-[11px] text-slate-400">
                    <x-icon name="shield" class="h-4 w-4 text-emerald-600" /> Kata sandi tersimpan terenkripsi.
                </p>
            </div>

            <div class="card overflow-hidden border-rose-200/70">
                <div class="border-b border-rose-100 bg-rose-50/50 px-5 py-4">
                    <h3 class="text-sm font-extrabold text-rose-700">Area berbahaya</h3>
                    <p class="text-[10px] text-rose-500/80">Tindakan permanen dan tidak dapat dibatalkan</p>
                </div>
                <div class="p-5">
                    @if ($isSelf)
                        <p class="text-[11px] leading-relaxed text-slate-400">Akun Anda sendiri tidak dapat dihapus dari halaman ini.</p>
                    @else
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('Hapus akun {{ $user->name }}? Seluruh reservasi milik pengguna ini juga akan dihapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger btn-sm w-full">
                                <x-icon name="trash" class="h-4 w-4" /> Hapus Akun
                            </button>
                        </form>
                        <p class="mt-2 text-[10px] leading-relaxed text-slate-400">Reservasi milik pengguna akan ikut terhapus permanen.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
