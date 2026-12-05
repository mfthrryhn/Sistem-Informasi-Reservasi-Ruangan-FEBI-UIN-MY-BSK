@php
    $room = $room ?? null;
    $isEdit = (bool) $room;
    $selectedFacilities = old('facilities', $isEdit ? ($room->facilities ?? []) : []);
    $selectedFacilities = is_array($selectedFacilities) ? $selectedFacilities : [];
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}"
      x-data="{ preview: @js(old('photo', $isEdit ? ($room->photo ?? '') : '')) }"
      class="grid gap-5 xl:grid-cols-[1.5fr,1fr]">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="space-y-5">
        {{-- Identitas --}}
        <div class="card overflow-hidden">
            <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4 sm:px-6">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-900 text-amber-300">
                    <x-icon name="building" class="h-4.5 w-4.5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-ink-900">Identitas ruangan</h3>
                    <p class="text-[10px] text-slate-400">Informasi dasar yang tampil pada katalog</p>
                </div>
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                <div class="sm:col-span-2">
                    <label for="name" class="label">Nama ruangan <span class="text-rose-500">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name', $room->name ?? '') }}" required minlength="3" maxlength="100"
                           placeholder="Contoh: Ruang Seminar FEBI" class="input @error('name') input-error @enderror">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="code" class="label">Kode ruangan <span class="text-rose-500">*</span></label>
                    <input id="code" name="code" type="text" value="{{ old('code', $room->code ?? '') }}" required maxlength="20"
                           placeholder="Contoh: SEM-01" class="input font-mono uppercase @error('code') input-error @enderror">
                    <p class="hint">Kode unik, digunakan sebagai identitas singkat ruangan.</p>
                    @error('code') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="capacity" class="label">Kapasitas <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input id="capacity" name="capacity" type="number" min="1" max="2000" value="{{ old('capacity', $room->capacity ?? '') }}" required
                               placeholder="40" class="input pr-16 @error('capacity') input-error @enderror">
                        <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-xs font-semibold text-slate-400">orang</span>
                    </div>
                    @error('capacity') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="location" class="label">Lokasi <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <x-icon name="map-pin" class="h-4 w-4" />
                        </span>
                        <input id="location" name="location" type="text" value="{{ old('location', $room->location ?? '') }}" required maxlength="150"
                               placeholder="Contoh: Gedung B · Lantai 1" class="input pl-10 @error('location') input-error @enderror">
                    </div>
                    @error('location') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="description" class="label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" maxlength="1000"
                              placeholder="Jelaskan suasana, peruntukan, dan keunggulan ruangan ini..."
                              class="input resize-none @error('description') input-error @enderror">{{ old('description', $room->description ?? '') }}</textarea>
                    <div class="flex items-center justify-between">
                        <p class="hint">Opsional, maksimal 1.000 karakter.</p>
                        @error('description') <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Fasilitas --}}
        <div class="card overflow-hidden">
            <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4 sm:px-6">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-inset ring-amber-500/10">
                    <x-icon name="sparkles" class="h-4.5 w-4.5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-ink-900">Fasilitas ruangan</h3>
                    <p class="text-[10px] text-slate-400">Pilih fasilitas yang tersedia di ruangan ini</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2 p-5 sm:grid-cols-3 sm:p-6">
                @foreach ($facilities as $index => $facility)
                    @php $icon = config('ruangan.facilities')[$facility] ?? 'sparkles'; @endphp
                    <label class="group flex cursor-pointer items-center gap-2.5 rounded-xl border border-emerald-950/8 bg-white px-3 py-2.5 text-xs font-semibold text-slate-600 transition has-[:checked]:border-emerald-700 has-[:checked]:bg-emerald-50 has-[:checked]:text-emerald-900 has-[:checked]:ring-1 has-[:checked]:ring-emerald-700/20 hover:border-emerald-900/20">
                        <input type="checkbox" name="facilities[]" value="{{ $facility }}" @checked(in_array($facility, $selectedFacilities))
                               class="h-4 w-4 shrink-0 rounded border-emerald-950/20 text-emerald-800 focus:ring-emerald-600">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-slate-500 transition group-has-[:checked]:bg-emerald-900 group-has-[:checked]:text-amber-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span class="min-w-0 truncate">{{ $facility }}</span>
                    </label>
                @endforeach
            </div>
            @error('facilities') <p class="px-5 pb-4 text-xs font-medium text-rose-600 sm:px-6">{{ $message }}</p> @enderror
            @error('facilities.*') <p class="px-5 pb-4 text-xs font-medium text-rose-600 sm:px-6">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="space-y-5">
        {{-- Foto --}}
        <div class="card overflow-hidden">
            <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sky-50 text-sky-600 ring-1 ring-inset ring-sky-500/10">
                    <x-icon name="eye" class="h-4.5 w-4.5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-ink-900">Foto ruangan</h3>
                    <p class="text-[10px] text-slate-400">Pratinjau dan URL foto</p>
                </div>
            </div>

            <div class="p-5">
                <div class="relative h-44 overflow-hidden rounded-xl border border-emerald-950/8 bg-gradient-to-br from-emerald-800 via-emerald-900 to-emerald-950">
                    <img x-show="preview" :src="preview" alt="Pratinjau foto ruangan" class="h-full w-full object-cover"
                         x-on:error="preview = ''">
                    <div x-show="! preview" class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-emerald-100 ring-1 ring-inset ring-white/15">
                            <x-icon name="building" class="h-6 w-6" />
                        </span>
                        <p class="mt-2 text-[11px] font-bold text-emerald-100/80">Belum ada foto dipilih</p>
                        <p class="text-[9.5px] text-emerald-100/40">Pilih contoh di bawah atau tempel URL foto.</p>
                    </div>
                    <div x-show="preview" class="pointer-events-none absolute inset-0 bg-gradient-to-t from-emerald-950/70 to-transparent"></div>
                </div>

                <div class="mt-4">
                    <label for="photo" class="label">URL foto</label>
                    <input id="photo" name="photo" type="url" x-model="preview" value="{{ old('photo', $room->photo ?? '') }}"
                           placeholder="https://images.unsplash.com/..." class="input text-xs @error('photo') input-error @enderror">
                    @error('photo') <p class="error-text">{{ $message }}</p> @enderror
                    <p class="hint">Gunakan tautan gambar publik berformat JPG/PNG/WebP.</p>
                </div>

                <div class="mt-4">
                    <p class="label">Contoh foto</p>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ($photos as $photo)
                            <button type="button" @click="preview = '{{ $photo }}'"
                                    class="group relative h-14 overflow-hidden rounded-lg ring-2 ring-transparent transition hover:ring-emerald-500/50"
                                    :class="preview === '{{ $photo }}' ? '!ring-emerald-600' : ''"
                                    title="Gunakan foto ini">
                                <img src="{{ $photo }}" alt="Contoh foto {{ $loop->iteration }}" loading="lazy" class="h-full w-full object-cover transition group-hover:scale-105">
                                <span x-show="preview === '{{ $photo }}'" class="absolute inset-0 flex items-center justify-center bg-emerald-950/50 text-white">
                                    <x-icon name="check" class="h-4 w-4" />
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Status --}}
        <div class="card overflow-hidden">
            <div class="flex items-center gap-2.5 border-b border-emerald-950/5 px-5 py-4">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                    <x-icon name="check-circle" class="h-4.5 w-4.5" />
                </span>
                <div>
                    <h3 class="text-sm font-extrabold text-ink-900">Publikasi</h3>
                    <p class="text-[10px] text-slate-400">Atur ketersediaan ruangan</p>
                </div>
            </div>

            <div class="p-5">
                <input type="hidden" name="is_active" value="0">
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-emerald-950/8 bg-[#fafafa] p-3.5 transition hover:border-emerald-900/20">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $isEdit ? $room->is_active : true))
                           class="mt-0.5 h-4 w-4 rounded border-emerald-950/20 text-emerald-800 focus:ring-emerald-600">
                    <div>
                        <p class="text-xs font-extrabold text-ink-900">Tampilkan & izinkan reservasi</p>
                        <p class="mt-0.5 text-[10px] leading-relaxed text-slate-400">Jika dinonaktifkan, ruangan tidak muncul pada katalog pengguna dan tidak dapat dipesan.</p>
                    </div>
                </label>
            </div>
        </div>

        <div class="card p-4">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-400 text-emerald-950"><x-icon name="info" class="h-4 w-4" /></span>
                <p class="text-[10.5px] leading-relaxed text-slate-500">Perubahan data ruangan tidak menghapus riwayat reservasi yang sudah ada.</p>
            </div>
        </div>

        <div class="flex flex-col gap-2.5 sm:flex-row">
            <button type="submit" class="btn-primary flex-1">
                <x-icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Ruangan' }}
            </button>
            <a href="{{ route('admin.rooms.index') }}" class="btn-outline">Batal</a>
        </div>
    </div>
</form>
