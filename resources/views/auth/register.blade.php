<x-auth-layout title="Daftar Akun" :wide="true">
    <div>
        <span class="section-eyebrow">
            <x-icon name="graduation" class="h-3.5 w-3.5" /> Pendaftaran Akun
        </span>
        <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-ink-900">Buat akun reservasi Anda</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Khusus mahasiswa dan dosen FEBI UIN MY BSK. Isi data dengan benar agar reservasi dapat diverifikasi admin.
        </p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
            @csrf

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="name" class="label">Nama Lengkap</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <x-icon name="user" class="h-4.5 w-4.5" />
                        </span>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                               placeholder="Contoh: Ahmad Fathir"
                               class="input pl-11 @error('name') input-error @enderror">
                    </div>
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nim_nip" class="label">NIM / NIP</label>
                    <input id="nim_nip" name="nim_nip" type="text" value="{{ old('nim_nip') }}" required
                           placeholder="220101010001"
                           class="input @error('nim_nip') input-error @enderror">
                    @error('nim_nip') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="program_studi" class="label">Program Studi / Unit</label>
                    <select id="program_studi" name="program_studi" required class="input @error('program_studi') input-error @enderror">
                        <option value="" disabled {{ old('program_studi') ? '' : 'selected' }}>Pilih program studi</option>
                        @foreach ($programStudi as $prodi)
                            <option value="{{ $prodi }}" @selected(old('program_studi') === $prodi)>{{ $prodi }}</option>
                        @endforeach
                    </select>
                    @error('program_studi') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="label">Email</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <x-icon name="mail" class="h-4.5 w-4.5" />
                        </span>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                               placeholder="nama@email.com"
                               class="input pl-11 @error('email') input-error @enderror">
                    </div>
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone" class="label">Nomor WhatsApp <span class="font-medium normal-case tracking-normal text-slate-400">(opsional)</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <x-icon name="phone" class="h-4.5 w-4.5" />
                        </span>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                               placeholder="0812xxxxxxxx"
                               class="input pl-11 @error('phone') input-error @enderror">
                    </div>
                    @error('phone') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="label">Kata Sandi</label>
                    <div class="relative" x-data="{ show: false }">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <x-icon name="lock" class="h-4.5 w-4.5" />
                        </span>
                        <input id="password" name="password" :type="show ? 'text' : 'password'" required autocomplete="new-password"
                               placeholder="Min. 8 karakter"
                               class="input px-11 @error('password') input-error @enderror">
                        <button type="button" @click="show = ! show" tabindex="-1"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-emerald-700">
                            <x-icon name="eye" class="h-4.5 w-4.5" />
                        </button>
                    </div>
                    <p class="hint">Kombinasi huruf dan angka, minimal 8 karakter.</p>
                    @error('password') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="label">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <x-icon name="lock" class="h-4.5 w-4.5" />
                        </span>
                        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                               placeholder="Ulangi kata sandi"
                               class="input pl-11">
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-emerald-700/15 bg-emerald-50/70 px-4 py-3 text-[11px] leading-relaxed text-emerald-900/80">
                <div class="flex gap-2">
                    <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
                    <p>Dengan mendaftar, Anda menyetujui bahwa data yang diisi benar dan reservasi yang diajukan akan diverifikasi oleh administrator fakultas.</p>
                </div>
            </div>

            <button type="submit" class="btn-primary w-full py-3">
                Buat Akun Sekarang <x-icon name="arrow-right" class="h-4 w-4" />
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-emerald-800 transition hover:text-emerald-950 hover:underline">Masuk di sini</a>
        </p>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 transition hover:text-emerald-800">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke beranda
            </a>
        </div>
    </div>
</x-auth-layout>
