<x-app-layout title="Tambah Ruangan">
    <div class="mb-4">
        <a href="{{ route('admin.rooms.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 transition hover:text-emerald-800">
            <x-icon name="arrow-left" class="h-3.5 w-3.5" /> Kembali ke data ruangan
        </a>
    </div>

    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="plus" class="h-3.5 w-3.5" /> Ruangan Baru</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Tambahkan ruangan</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Lengkapi informasi ruangan agar pengguna dapat menemukan dan mengajukan reservasi dengan tepat.</p>
        </div>
    </div>

    <div class="mt-6">
        @include('admin.rooms._form')
    </div>
</x-app-layout>
