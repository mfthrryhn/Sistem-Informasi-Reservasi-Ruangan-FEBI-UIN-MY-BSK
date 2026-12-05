@props(['light' => false, 'subtitle' => 'FEBI · UIN MY BSK'])

<a href="{{ route('home') }}" class="group flex items-center gap-3">
    <span class="relative flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-[14px] bg-gradient-to-br from-emerald-600 via-emerald-800 to-emerald-950 shadow-lg shadow-emerald-950/25 ring-1 ring-white/20 transition group-hover:scale-105">
        <svg viewBox="0 0 64 64" class="h-8 w-8" fill="none" aria-hidden="true">
            <path d="M32 11c-7.4 0-13.5 5.6-13.5 12.6V49c0 1.7 1.4 3 3.1 3h20.8c1.7 0 3.1-1.3 3.1-3V23.6C45.5 16.6 39.4 11 32 11Z" fill="white" fill-opacity=".14"/>
            <path d="M23 29.5c0-1.9 1.5-3.5 3.4-3.5h11.2c1.9 0 3.4 1.6 3.4 3.5V45H23V29.5Z" fill="white" fill-opacity=".95"/>
            <path d="M32 33.5c-2.4 0-4.4 1.9-4.4 4.3V45h8.8v-7.2c0-2.4-2-4.3-4.4-4.3Z" fill="#d4d4d8"/>
            <path d="M38.5 26.5 41 24l2 2 4.4-4.6" stroke="#d4d4d8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M27 21h10M23 49h18" stroke="#d4d4d8" stroke-width="3" stroke-linecap="round"/>
        </svg>
    </span>
    <span class="leading-tight">
        <span class="block text-[15px] font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-ink-900' }}">Reservasi Ruangan</span>
        <span class="block text-[9.5px] font-bold uppercase tracking-[0.2em] {{ $light ? 'text-emerald-200/70' : 'text-emerald-800/60' }}">{{ $subtitle }}</span>
    </span>
</a>
