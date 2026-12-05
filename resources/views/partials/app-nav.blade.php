@php
    $navItems = $isAdminArea ? [
        ['label' => 'Ringkasan', 'url' => route('admin.dashboard'), 'icon' => 'chart-pie', 'active' => 'admin.dashboard'],
        ['label' => 'Persetujuan', 'url' => route('admin.reservations.index'), 'icon' => 'clipboard', 'active' => 'admin.reservations.*', 'badge' => $pendingCount ?: null],
        ['label' => 'Pendaftar Reservasi', 'url' => route('admin.requesters.index'), 'icon' => 'user', 'active' => 'admin.requesters.*'],
        ['label' => 'Data Ruangan', 'url' => route('admin.rooms.index'), 'icon' => 'building', 'active' => 'admin.rooms.*'],
        ['label' => 'Pengguna', 'url' => route('admin.users.index'), 'icon' => 'users', 'active' => 'admin.users.*'],
    ] : [
        ['label' => 'Dashboard', 'url' => route('dashboard'), 'icon' => 'home', 'active' => 'dashboard'],
        ['label' => 'Daftar Ruangan', 'url' => route('rooms.index'), 'icon' => 'building', 'active' => 'rooms.*'],
        ['label' => 'Jadwal Ruangan', 'url' => route('schedule'), 'icon' => 'calendar', 'active' => 'schedule'],
        ['label' => 'Reservasi Saya', 'url' => route('reservations.index'), 'icon' => 'clipboard', 'active' => 'reservations.*'],
    ];
@endphp

<nav class="space-y-1.5">
    <p class="px-3.5 pb-2 text-[9.5px] font-bold uppercase tracking-[0.22em] text-emerald-200/35">
        {{ $isAdminArea ? 'Panel Administrator' : 'Menu Utama' }}
    </p>

    @foreach ($navItems as $item)
        <a href="{{ $item['url'] }}" class="nav-link {{ request()->routeIs($item['active']) ? 'nav-link-active' : '' }}">
            <span class="nav-icon">
                <x-icon :name="$item['icon']" class="h-[18px] w-[18px]" />
            </span>
            <span class="flex-1">{{ $item['label'] }}</span>
            @if (! empty($item['badge']))
                <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-amber-400 px-1.5 py-0.5 text-[10px] font-extrabold text-emerald-950">{{ $item['badge'] }}</span>
            @endif
        </a>
    @endforeach
</nav>

<div class="mt-6 space-y-1.5 border-t border-white/8 pt-5">
    <p class="px-3.5 pb-2 text-[9.5px] font-bold uppercase tracking-[0.22em] text-emerald-200/35">Lainnya</p>

    @if ($isAdminArea)
        <a href="{{ route('dashboard') }}" class="nav-link">
            <span class="nav-icon"><x-icon name="external" class="h-[18px] w-[18px]" /></span>
            <span class="flex-1">Tampilan Pengguna</span>
        </a>
    @elseif (auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <span class="nav-icon"><x-icon name="shield" class="h-[18px] w-[18px]" /></span>
            <span class="flex-1">Panel Admin</span>
        </a>
    @endif

    <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'nav-link-active' : '' }}">
        <span class="nav-icon"><x-icon name="settings" class="h-[18px] w-[18px]" /></span>
        <span class="flex-1">Pengaturan Profil</span>
    </a>
</div>
