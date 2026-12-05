<x-app-layout title="Edit Pengguna">
    @php
        $isSelf = $user->is(auth()->user());
    @endphp

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="edit" class="h-3.5 w-3.5" /> Edit Pendaftar</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Perbarui data pengguna</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Ubah identitas, program studi, peran, dan status akses akun {{ $user->name }}.</p>
        </div>
        <a href="{{ route('admin.users.show', $user) }}" class="btn-ghost btn-sm">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke detail
        </a>
    </div>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-6 grid gap-5 xl:grid-cols-[1.5fr,0.9fr]">
        @csrf
        @method('PUT')

        <div class="card overflow-hidden">
            <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                    <x-icon name="user" class="h-4.5 w-4.5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-ink-900">Data identitas</h3>
                    <p class="text-[10px] text-slate-400">Informasi yang tampil pada setiap reservasi</p>
                </div>
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                <div class="sm:col-span-2">
                    <label for="name" class="label">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                           class="input @error('name') input-error @enderror">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nim_nip" class="label">NIM / NIP</label>
                    <input id="nim_nip" name="nim_nip" type="text" value="{{ old('nim_nip', $user->nim_nip) }}"
                           class="input @error('nim_nip') input-error @enderror">
                    @error('nim_nip') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="program_studi" class="label">Program studi / unit</label>
                    <select id="program_studi" name="program_studi" class="input @error('program_studi') input-error @enderror">
                        <option value="">Pilih program studi</option>
                        @if ($user->program_studi && ! in_array($user->program_studi, $programStudi, true))
                            <option value="{{ $user->program_studi }}" @selected(old('program_studi', $user->program_studi) === $user->program_studi)>
                                {{ $user->program_studi }}
                            </option>
                        @endif
                        @foreach ($programStudi as $prodi)
                            <option value="{{ $prodi }}" @selected(old('program_studi', $user->program_studi) === $prodi)>{{ $prodi }}</option>
                        @endforeach
                    </select>
                    @error('program_studi') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="label">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                           class="input @error('email') input-error @enderror">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone" class="label">Nomor WhatsApp</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}"
                           class="input @error('phone') input-error @enderror">
                    @error('phone') <p class="error-text">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="card overflow-hidden">
                <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <x-icon name="shield" class="h-4.5 w-4.5" />
                    </span>
                    <div>
                        <h3 class="text-sm font-extrabold text-ink-900">Peran & akses</h3>
                        <p class="text-[10px] text-slate-400">Kontrol hak akses pengguna</p>
                    </div>
                </div>

                <div class="space-y-4 p-5">
                    @if ($isSelf)
                        <input type="hidden" name="role" value="admin">
                        <input type="hidden" name="is_active" value="1">
                        <div>
                            <p class="label">Peran</p>
                            <div class="flex items-center justify-between rounded-xl bg-[#f7f7f8] px-3.5 py-3 ring-1 ring-inset ring-emerald-950/5">
                                <span class="text-xs font-extrabold text-ink-900">Administrator</span>
                                <span class="badge-amber"><x-icon name="shield" class="h-3 w-3" /> Admin</span>
                            </div>
                            <p class="hint">Peran akun Anda sendiri tidak dapat diubah.</p>
                        </div>

                        <div>
                            <p class="label">Status akun</p>
                            <div class="flex items-center justify-between rounded-xl bg-[#f7f7f8] px-3.5 py-3 ring-1 ring-inset ring-emerald-950/5">
                                <span class="text-xs font-extrabold text-ink-900">Aktif</span>
                                <span class="badge-emerald">Aktif</span>
                            </div>
                            <p class="hint">Status akun Anda sendiri selalu aktif.</p>
                        </div>
                    @else
                        <div>
                            <label for="role" class="label">Peran</label>
                            <select id="role" name="role" class="input @error('role') input-error @enderror">
                                <option value="user" @selected(old('role', $user->role) === 'user')>Mahasiswa / Dosen</option>
                                <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
                            </select>
                            @error('role') <p class="error-text">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="is_active" class="flex cursor-pointer items-center justify-between gap-3 rounded-xl bg-[#f7f7f8] px-3.5 py-3 ring-1 ring-inset ring-emerald-950/5">
                                <span>
                                    <span class="block text-xs font-extrabold text-ink-900">Akun aktif</span>
                                    <span class="block text-[10px] text-slate-400">Pengguna dapat masuk dan mengajukan reservasi</span>
                                </span>
                                <input type="hidden" name="is_active" value="0">
                                <input id="is_active" name="is_active" type="checkbox" value="1"
                                       class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600"
                                       @checked((bool) old('is_active', $user->is_active))>
                            </label>
                            @error('is_active') <p class="error-text">{{ $message }}</p> @enderror
                        </div>
                    @endif
                </div>
            </div>

            <div class="card p-5">
                <div class="flex items-start gap-2.5 rounded-xl bg-amber-50 px-3.5 py-3 text-[11px] leading-relaxed text-amber-800 ring-1 ring-inset ring-amber-500/15">
                    <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
                    Perubahan data akan langsung terlihat pada riwayat reservasi pengguna. Pastikan email dan NIM/NIP tidak digunakan akun lain.
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-2">
                <a href="{{ route('admin.users.show', $user) }}" class="btn-ghost">Batal</a>
                <button type="submit" class="btn-primary">
                    <x-icon name="check" class="h-4 w-4" /> Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</x-app-layout>
