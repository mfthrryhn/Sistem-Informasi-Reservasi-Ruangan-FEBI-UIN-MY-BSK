<x-app-layout title="Profil Saya">
    @php
        $user = auth()->user();
        $totalReservations = $user->reservations()->count();
        $approved = $user->reservations()->where('status', 'approved')->count();
    @endphp

    <div>
        <span class="section-eyebrow"><x-icon name="settings" class="h-3.5 w-3.5" /> Pengaturan Akun</span>
        <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Profil saya</h2>
        <p class="mt-1 max-w-xl text-sm text-slate-500">Perbarui data diri dan keamanan akun Anda. Pastikan informasi tetap akurat agar proses reservasi berjalan lancar.</p>
    </div>

    <div class="mt-6 grid gap-5 xl:grid-cols-[0.85fr,1.5fr]">
        {{-- Profile card --}}
        <div class="space-y-4">
            <div class="card relative overflow-hidden p-6 text-center">
                <div class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-br from-emerald-900 to-emerald-950">
                    <div class="absolute inset-0 bg-dots opacity-30"></div>
                </div>
                <div class="relative mx-auto flex h-20 w-20 items-center justify-center rounded-2xl border-4 border-white bg-gradient-to-br from-emerald-700 to-emerald-950 text-xl font-extrabold text-white shadow-lg shadow-emerald-950/20">
                    {{ $user->initials }}
                </div>
                <h3 class="relative mt-3 text-base font-extrabold text-ink-900">{{ $user->name }}</h3>
                <p class="relative text-[11px] text-slate-400">{{ $user->email }}</p>
                <span class="relative mt-2 inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[9px] font-bold uppercase tracking-wider text-emerald-800 ring-1 ring-inset ring-emerald-600/10">
                    <x-icon :name="$user->isAdmin() ? 'shield' : 'graduation'" class="h-3 w-3" />
                    {{ $user->isAdmin() ? 'Administrator' : 'Mahasiswa / Dosen' }}
                </span>

                <div class="relative mt-5 grid grid-cols-2 divide-x divide-emerald-950/5 border-t border-emerald-950/5 pt-4">
                    <div>
                        <p class="text-lg font-extrabold text-ink-900">{{ $totalReservations }}</p>
                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Reservasi</p>
                    </div>
                    <div>
                        <p class="text-lg font-extrabold text-emerald-700">{{ $approved }}</p>
                        <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Disetujui</p>
                    </div>
                </div>
            </div>

            <div class="card p-5">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Informasi akun</h3>
                <div class="mt-3 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700"><x-icon name="graduation" class="h-4 w-4" /></span>
                        <div class="min-w-0">
                            <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">NIM / NIP</p>
                            <p class="truncate text-xs font-bold text-ink-900">{{ $user->nim_nip }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700"><x-icon name="building" class="h-4 w-4" /></span>
                        <div class="min-w-0">
                            <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">Program studi / unit</p>
                            <p class="truncate text-xs font-bold text-ink-900">{{ $user->program_studi ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700"><x-icon name="phone" class="h-4 w-4" /></span>
                        <div class="min-w-0">
                            <p class="text-[9px] font-bold uppercase tracking-wide text-slate-400">WhatsApp</p>
                            <p class="truncate text-xs font-bold text-ink-900">{{ $user->phone ?? 'Belum diisi' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Forms --}}
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="card overflow-hidden">
                <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                        <x-icon name="user" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-ink-900">Data diri</h3>
                        <p class="text-[10px] text-slate-400">Informasi yang digunakan pada reservasi</p>
                    </div>
                </div>

                <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                    <div class="sm:col-span-2">
                        <label for="name" class="label">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="input @error('name') input-error @enderror">
                        @error('name') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nim_nip" class="label">NIM / NIP</label>
                        <input id="nim_nip" name="nim_nip" type="text" value="{{ old('nim_nip', $user->nim_nip) }}" required class="input @error('nim_nip') input-error @enderror">
                        @error('nim_nip') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="program_studi" class="label">Program studi / unit</label>
                        <select id="program_studi" name="program_studi" required class="input @error('program_studi') input-error @enderror">
                            @foreach ($programStudi as $prodi)
                                <option value="{{ $prodi }}" @selected(old('program_studi', $user->program_studi) === $prodi)>{{ $prodi }}</option>
                            @endforeach
                        </select>
                        @error('program_studi') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="input @error('email') input-error @enderror">
                        @error('email') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="label">Nomor WhatsApp</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="input @error('phone') input-error @enderror">
                        @error('phone') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="card overflow-hidden" x-data="{ show: false }">
                <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <x-icon name="lock" class="h-4.5 w-4.5" />
                    </span>
                    <div class="flex-1">
                        <h3 class="text-sm font-extrabold text-ink-900">Keamanan akun</h3>
                        <p class="text-[10px] text-slate-400">Kosongkan jika tidak ingin mengubah kata sandi</p>
                    </div>
                    <button type="button" @click="show = ! show" class="text-[10px] font-bold text-emerald-700">{{ 'Ubah kata sandi' }}</button>
                </div>

                <div x-show="show" x-cloak x-transition class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                    <div class="sm:col-span-2">
                        <label for="current_password" class="label">Kata sandi saat ini</label>
                        <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="input @error('current_password') input-error @enderror">
                        @error('current_password') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="label">Kata sandi baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" class="input @error('password') input-error @enderror">
                        <p class="hint">Minimal 8 karakter, kombinasi huruf dan angka.</p>
                        @error('password') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password_confirmation" class="label">Konfirmasi kata sandi baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input">
                    </div>
                </div>

                <div x-show="! show" x-cloak class="flex items-center gap-2 px-5 py-4 text-[11px] text-slate-400 sm:px-6">
                    <x-icon name="shield" class="h-4 w-4 text-emerald-600" /> Kata sandi Anda tersimpan dengan aman dan terenkripsi.
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-primary px-6">
                    <x-icon name="check" class="h-4 w-4" /> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
