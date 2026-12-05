@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-transition.opacity
         class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-600/15 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-900 shadow-sm">
        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white">
            <x-icon name="check" class="h-3.5 w-3.5" />
        </span>
        <p class="flex-1 font-medium leading-relaxed">{{ session('success') }}</p>
        <button type="button" @click="show = false" class="rounded-lg p-1 text-emerald-700/50 transition hover:bg-emerald-600/10 hover:text-emerald-800">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-transition.opacity
         class="mb-5 flex items-start gap-3 rounded-2xl border border-rose-600/15 bg-rose-50 px-4 py-3.5 text-sm text-rose-800 shadow-sm">
        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-rose-500 text-white">
            <x-icon name="alert" class="h-3.5 w-3.5" />
        </span>
        <p class="flex-1 font-medium leading-relaxed">{{ session('error') }}</p>
        <button type="button" @click="show = false" class="rounded-lg p-1 text-rose-500/60 transition hover:bg-rose-500/10 hover:text-rose-700">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>
@endif

@if ($errors->any())
    <div x-data="{ show: true }" x-show="show" x-transition.opacity
         class="mb-5 rounded-2xl border border-rose-600/15 bg-rose-50 px-4 py-3.5 text-sm text-rose-800 shadow-sm">
        <div class="flex items-start gap-3">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-rose-500 text-white">
                <x-icon name="alert" class="h-3.5 w-3.5" />
            </span>
            <div class="flex-1">
                <p class="font-bold">Terdapat beberapa hal yang perlu diperbaiki:</p>
                <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-[13px] leading-relaxed">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" @click="show = false" class="rounded-lg p-1 text-rose-500/60 transition hover:bg-rose-500/10 hover:text-rose-700">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>
    </div>
@endif
