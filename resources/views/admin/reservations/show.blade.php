<x-app-layout title="Tinjau Reservasi">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.reservations.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 transition hover:text-emerald-800">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke daftar pengajuan
        </a>
        <x-status-badge :reservation="$reservation" />
    </div>

    <div class="grid gap-5 xl:grid-cols-[1.55fr,1fr]">
        <div class="space-y-5">
            {{-- Header --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-900 via-emerald-950 to-[#141518] p-6 text-white shadow-xl shadow-emerald-950/10 sm:p-7">
                <div class="pointer-events-none absolute inset-0 bg-dots opacity-25"></div>
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-amber-400/10 blur-3xl"></div>

                <div class="relative flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-amber-400 px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-wider text-emerald-950">
                                {{ $reservation->status === 'pending' ? 'Perlu ditinjau' : 'Sudah diproses' }}
                            </span>
                            <span class="font-mono text-[10px] font-bold text-emerald-100/60">{{ $reservation->code }}</span>
                        </div>
                        <h2 class="mt-3 text-2xl font-extrabold tracking-tight">{{ $reservation->room->name }}</h2>
                        <p class="mt-1 text-xs text-emerald-100/60">{{ $reservation->room->location }} · {{ $reservation->room->capacity }} orang</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-right backdrop-blur">
                        <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-emerald-200/50">Jadwal yang diminta</p>
                        <p class="mt-1 text-lg font-extrabold text-amber-300">{{ $reservation->start_label }} – {{ $reservation->end_label }}</p>
                        <p class="text-[10px] text-emerald-100/50">{{ $reservation->date->translatedFormat('l, d F Y') }}</p>
                    </div>
                </div>

                <div class="relative mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div class="rounded-xl border border-white/8 bg-white/5 p-3">
                        <p class="text-[8.5px] font-bold uppercase tracking-wider text-emerald-200/40">Peserta</p>
                        <p class="mt-1 text-sm font-extrabold">{{ $reservation->participants }} orang</p>
                    </div>
                    <div class="rounded-xl border border-white/8 bg-white/5 p-3">
                        <p class="text-[8.5px] font-bold uppercase tracking-wider text-emerald-200/40">Durasi</p>
                        <p class="mt-1 text-sm font-extrabold">{{ $reservation->duration }}</p>
                    </div>
                    <div class="rounded-xl border border-white/8 bg-white/5 p-3">
                        <p class="text-[8.5px] font-bold uppercase tracking-wider text-emerald-200/40">Diajukan</p>
                        <p class="mt-1 text-sm font-extrabold">{{ $reservation->created_at->translatedFormat('d M Y') }}</p>
                    </div>
                    <div class="rounded-xl border border-white/8 bg-white/5 p-3">
                        <p class="text-[8.5px] font-bold uppercase tracking-wider text-emerald-200/40">Status</p>
                        <p class="mt-1 text-sm font-extrabold">{{ $reservation->status_label }}</p>
                    </div>
                </div>
            </div>

            {{-- Purpose --}}
            <div class="card p-5 sm:p-6">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                        <x-icon name="clipboard" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-ink-900">Keperluan kegiatan</h3>
                        <p class="text-[10px] text-slate-400">Detail yang diisi pemohon</p>
                    </div>
                </div>
                <p class="mt-4 rounded-xl border border-emerald-950/6 bg-[#fafafa] p-4 text-[13px] leading-relaxed text-slate-600">{{ $reservation->purpose }}</p>
            </div>

            {{-- Applicant --}}
            <div class="card p-5 sm:p-6">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-500/10">
                        <x-icon name="user" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-ink-900">Informasi pemohon</h3>
                        <p class="text-[10px] text-slate-400">Data akun yang mengajukan reservasi</p>
                    </div>
                </div>

                <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div class="flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-700 to-emerald-950 text-sm font-extrabold text-white">{{ $reservation->user->initials }}</span>
                        <div>
                            <p class="text-sm font-extrabold text-ink-900">{{ $reservation->user->name }}</p>
                            <p class="text-[10px] text-slate-400">{{ $reservation->user->nim_nip }} · {{ $reservation->user->program_studi ?? '-' }}</p>
                            <span class="mt-1 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[8.5px] font-bold uppercase tracking-wider text-emerald-700">{{ $reservation->user->role === 'admin' ? 'Administrator' : 'Mahasiswa / Dosen' }}</span>
                        </div>
                    </div>
                    <div class="grid flex-1 gap-2 sm:grid-cols-2">
                        <div class="rounded-lg border border-emerald-950/6 bg-[#fafafa] px-3 py-2">
                            <p class="text-[8.5px] font-bold uppercase tracking-wider text-slate-400">Email</p>
                            <p class="truncate text-[10.5px] font-bold text-slate-700">{{ $reservation->user->email }}</p>
                        </div>
                        <div class="rounded-lg border border-emerald-950/6 bg-[#fafafa] px-3 py-2">
                            <p class="text-[8.5px] font-bold uppercase tracking-wider text-slate-400">Telepon</p>
                            <p class="text-[10.5px] font-bold text-slate-700">{{ $reservation->user->phone ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Review result --}}
            @if ($reservation->reviewed_at)
                <div class="card p-5 sm:p-6">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $reservation->status === 'approved' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">
                            <x-icon :name="$reservation->status === 'approved' ? 'check-circle' : 'x-circle'" class="h-4.5 w-4.5" />
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-ink-900">Hasil peninjauan</h3>
                            <p class="text-[10px] text-slate-400">Oleh {{ $reservation->reviewer?->name ?? 'Administrator' }} · {{ $reservation->reviewed_at->translatedFormat('d M Y · H:i') }}</p>
                        </div>
                    </div>
                    @if ($reservation->admin_note)
                        <p class="mt-3 rounded-xl border px-4 py-3 text-xs leading-relaxed {{ $reservation->status === 'approved' ? 'border-emerald-600/15 bg-emerald-50 text-emerald-900/80' : 'border-rose-500/20 bg-rose-50 text-rose-700/80' }}">
                            {{ $reservation->admin_note }}
                        </p>
                    @else
                        <p class="mt-3 text-xs text-slate-400">Tidak ada catatan tambahan.</p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Action side --}}
        <div class="space-y-4">
            <div class="card overflow-hidden">
                <div class="relative h-36 bg-emerald-900">
                    <img src="{{ $reservation->room->photo_url }}" alt="{{ $reservation->room->name }}" class="h-full w-full object-cover" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/85 to-transparent"></div>
                    <div class="absolute inset-x-4 bottom-3">
                        <p class="text-sm font-extrabold text-white">{{ $reservation->room->name }}</p>
                        <p class="text-[10px] text-emerald-100/60">{{ $reservation->room->code }} · {{ $reservation->room->location }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-1.5 p-4">
                    @foreach (array_slice($reservation->room->facility_icons, 0, 4) as $facility)
                        <span class="chip"><x-icon :name="$facility['icon']" class="h-3 w-3" /> {{ $facility['name'] }}</span>
                    @endforeach
                </div>
            </div>

            @if ($reservation->status === 'pending')
                <div class="card overflow-hidden border-emerald-600/20">
                    <div class="border-b border-emerald-950/5 bg-emerald-50/60 px-5 py-4">
                        <h3 class="flex items-center gap-2 text-sm font-extrabold text-emerald-950">
                            <x-icon name="check-circle" class="h-4.5 w-4.5 text-emerald-700" /> Setujui reservasi
                        </h3>
                        <p class="mt-1 text-[10px] leading-relaxed text-emerald-900/50">Sistem akan memeriksa ulang bentrok jadwal sebelum menyetujui.</p>
                    </div>
                    <form method="POST" action="{{ route('admin.reservations.approve', $reservation) }}" class="space-y-3 p-5">
                        @csrf
                        <div>
                            <label class="label">Catatan untuk pemohon <span class="normal-case tracking-normal text-slate-400">(opsional)</span></label>
                            <textarea name="admin_note" rows="2" placeholder="Contoh: Silakan gunakan ruangan sesuai jadwal."
                                      class="input resize-none text-xs">{{ old('admin_note') }}</textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full" onclick="return confirm('Setujui reservasi ini?')">
                            <x-icon name="check" class="h-4 w-4" /> Setujui Reservasi
                        </button>
                    </form>
                </div>

                <div class="card overflow-hidden border-rose-500/20">
                    <div class="border-b border-emerald-950/5 bg-rose-50/60 px-5 py-4">
                        <h3 class="flex items-center gap-2 text-sm font-extrabold text-rose-800">
                            <x-icon name="x-circle" class="h-4.5 w-4.5" /> Tolak reservasi
                        </h3>
                        <p class="mt-1 text-[10px] leading-relaxed text-rose-700/60">Berikan alasan yang jelas agar pemohon dapat memperbaiki pengajuannya.</p>
                    </div>
                    <form method="POST" action="{{ route('admin.reservations.reject', $reservation) }}" class="space-y-3 p-5">
                        @csrf
                        <div>
                            <label class="label">Alasan penolakan <span class="text-rose-500">*</span></label>
                            <textarea name="admin_note" rows="3" required minlength="5" placeholder="Contoh: Jadwal bertabrakan dengan kegiatan fakultas."
                                      class="input resize-none text-xs @error('admin_note') input-error @enderror">{{ old('admin_note') }}</textarea>
                            @error('admin_note') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="btn bg-rose-600 text-white hover:bg-rose-700 w-full" onclick="return confirm('Tolak reservasi ini? Tindakan tidak dapat dibatalkan.')">
                            <x-icon name="x" class="h-4 w-4" /> Tolak Reservasi
                        </button>
                    </form>
                </div>
            @else
                <div class="rounded-2xl border border-emerald-600/15 bg-emerald-50/60 p-5">
                    <div class="flex gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-600 text-white"><x-icon name="check-circle" class="h-4 w-4" /></span>
                        <div>
                            <p class="text-xs font-bold text-emerald-900">Pengajuan telah diproses</p>
                            <p class="mt-1 text-[10.5px] leading-relaxed text-emerald-900/60">Status reservasi ini sudah final. Jika diperlukan perubahan, ajukan reservasi baru atau hubungi pemohon.</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="rounded-2xl border border-amber-400/30 bg-amber-50/70 p-4">
                <div class="flex gap-2.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-400 text-emerald-950"><x-icon name="info" class="h-4 w-4" /></span>
                    <p class="text-[10.5px] leading-relaxed text-amber-800/70">Pastikan ruangan benar-benar tersedia pada waktu tersebut. Sistem hanya mengizinkan satu reservasi disetujui untuk setiap slot waktu.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
