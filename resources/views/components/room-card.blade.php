@props(['room'])

<article class="card card-hover group overflow-hidden">
    <a href="{{ route('rooms.show', $room) }}" class="relative block aspect-[16/10] overflow-hidden bg-gradient-to-br from-emerald-800 via-emerald-900 to-emerald-950">
        <span class="absolute inset-0 flex items-center justify-center opacity-25">
            <x-icon name="building" class="h-24 w-24 text-white" />
        </span>
        <img src="{{ $room->photo_url }}" alt="Foto {{ $room->name }}" loading="lazy"
             class="relative h-full w-full object-cover transition duration-700 group-hover:scale-105"
             onerror="this.style.display='none'">
        <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/90 via-emerald-950/20 to-transparent"></div>

        <div class="absolute left-3 top-3 flex flex-wrap gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-emerald-950 shadow-sm backdrop-blur">
                <x-icon name="users" class="h-3.5 w-3.5" /> {{ $room->capacity }} orang
            </span>
        </div>
        <div class="absolute right-3 top-3">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/95 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-white shadow-sm">
                <span class="h-1.5 w-1.5 rounded-full bg-white"></span> Tersedia
            </span>
        </div>

        <div class="absolute inset-x-4 bottom-4">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-amber-300">{{ $room->code }}</p>
            <h3 class="mt-0.5 text-lg font-extrabold leading-snug text-white">{{ $room->name }}</h3>
            <p class="mt-1 flex items-center gap-1.5 text-xs text-emerald-100/80">
                <x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $room->location }}
            </p>
        </div>
    </a>

    <div class="p-4">
        <div class="flex flex-wrap gap-1.5">
            @foreach (array_slice($room->facility_icons, 0, 3) as $facility)
                <span class="chip">
                    <x-icon :name="$facility['icon']" class="h-3.5 w-3.5 text-emerald-700" />
                    {{ $facility['name'] }}
                </span>
            @endforeach
            @if (count($room->facility_icons) > 3)
                <span class="chip">+{{ count($room->facility_icons) - 3 }} lainnya</span>
            @endif
        </div>

        <div class="mt-4 flex items-center justify-between border-t border-emerald-950/5 pt-3">
            <span class="text-[11px] font-semibold text-slate-400">Kapasitas {{ $room->capacity }} orang</span>
            <a href="{{ route('rooms.show', $room) }}" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-800 transition hover:gap-2">
                Lihat detail <x-icon name="arrow-right" class="h-3.5 w-3.5" />
            </a>
        </div>
    </div>
</article>
