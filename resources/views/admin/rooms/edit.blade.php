<x-app-layout title="Edit Ruangan">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.rooms.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 transition hover:text-emerald-800">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke data ruangan
        </a>
        <a href="{{ route('rooms.show', $room) }}" class="btn-outline btn-sm">
            <x-icon name="eye" class="h-4 w-4" /> Lihat halaman ruangan
        </a>
    </div>

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="edit" class="h-3.5 w-3.5" /> Edit Ruangan</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">{{ $room->name }}</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Perbarui identitas, fasilitas, foto, atau status publikasi ruangan. Perubahan langsung diterapkan pada katalog.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="badge-slate"><x-icon name="clipboard" class="h-3.5 w-3.5" /> {{ $room->reservations()->count() }} reservasi</span>
            @if ($room->is_active)
                <span class="badge-emerald"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif</span>
            @else
                <span class="badge-slate"><span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span> Nonaktif</span>
            @endif
        </div>
    </div>

    <div class="mt-6">
        @include('admin.rooms._form')
    </div>
</x-app-layout>
