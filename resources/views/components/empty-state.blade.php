@props(['icon' => 'search', 'title' => 'Tidak ada data', 'description' => null])

<div class="card flex flex-col items-center justify-center px-6 py-16 text-center">
    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
        <x-icon :name="$icon" class="h-7 w-7" />
    </span>
    <h3 class="mt-5 text-base font-extrabold text-ink-900">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1.5 max-w-sm text-sm leading-relaxed text-slate-500">{{ $description }}</p>
    @endif
    @if (trim($slot))
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
