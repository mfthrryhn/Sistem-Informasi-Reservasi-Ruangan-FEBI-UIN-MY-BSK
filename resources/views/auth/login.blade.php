<x-auth-layout title="Masuk">
    <div>
        <span class="section-eyebrow">
            <x-icon name="lock" class="h-3.5 w-3.5" /> Portal Masuk
        </span>
        <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-ink-900">Selamat datang kembali</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Masuk dengan akun FEBI Anda untuk melihat ketersediaan ruangan dan mengajukan reservasi.
        </p>

        <form method="POST" action="{{ route('login.store') }}" x-data="{ showPassword: false, email: '{{ old('email') }}', password: '' }" class="mt-8 space-y-5">
            @csrf

            <div>
                <label for="email" class="label">Alamat Email</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="mail" class="h-4.5 w-4.5" />
                    </span>
                    <input id="email" name="email" type="email" x-model="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                           placeholder="nama@febi.uinmybsk.ac.id"
                           class="input pl-11 @error('email') input-error @enderror">
                </div>
                @error('email')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="label">Kata Sandi</label>
                    <span class="mb-1.5 text-[10px] font-semibold text-slate-400">Minimal 8 karakter</span>
                </div>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="lock" class="h-4.5 w-4.5" />
                    </span>
                    <input id="password" name="password" :type="showPassword ? 'text' : 'password'" x-model="password" required autocomplete="current-password"
                           placeholder="Masukkan kata sandi" class="input px-11 @error('password') input-error @enderror">
                    <button type="button" @click="showPassword = ! showPassword" tabindex="-1"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-emerald-700">
                        <x-icon name="eye" class="h-4.5 w-4.5" />
                    </button>
                </div>
                @error('password')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex cursor-pointer items-center gap-2.5 text-xs font-medium text-slate-500">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-emerald-950/20 text-emerald-800 focus:ring-emerald-700/20">
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="btn-primary w-full py-3">
                Masuk ke Sistem <x-icon name="arrow-right" class="h-4 w-4" />
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-emerald-800 transition hover:text-emerald-950 hover:underline">Daftar sekarang</a>
        </p>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400 transition hover:text-emerald-800">
                <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke beranda
            </a>
        </div>
    </div>
</x-auth-layout>
