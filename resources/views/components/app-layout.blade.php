@props(['title' => 'Dashboard'])

@php
    $user = auth()->user();
    $isAdminArea = request()->routeIs('admin.*');
    $pendingCount = $isAdminArea ? \App\Models\Reservation::where('status', 'pending')->count() : 0;
    $notificationPreview = $user->notifications()->latest()->take(6)->get();
    $unreadNotificationCount = $user->unreadNotifications()->count();
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · Reservasi Ruangan FEBI</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f5f7]" x-data="{ sidebarOpen: false, profileOpen: false }">

<div class="min-h-screen lg:pl-[280px] print:pl-0">
    {{-- Sidebar desktop --}}
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-[280px] flex-col overflow-hidden bg-gradient-to-b from-emerald-950 via-[#232529] to-[#141518] lg:flex print:hidden">
        <div class="pointer-events-none absolute inset-0 bg-dots opacity-40"></div>
        <div class="pointer-events-none absolute -right-24 top-24 h-64 w-64 rounded-full bg-emerald-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-16 bottom-24 h-48 w-48 rounded-full bg-amber-400/10 blur-3xl"></div>

        <div class="relative flex h-full flex-col">
            <div class="flex items-center justify-between px-6 pb-5 pt-6">
                <x-logo light subtitle="FEBI · UIN MY BSK" />
            </div>

            @if ($isAdminArea)
                <div class="mx-6 mb-5 flex items-center gap-2.5 rounded-xl border border-amber-300/20 bg-amber-400/10 px-3 py-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-400 text-emerald-950">
                        <x-icon name="shield" class="h-4 w-4" />
                    </span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-amber-200/80">Mode Administrator</p>
                        <p class="text-[11px] font-semibold text-white/90">Kelola reservasi kampus</p>
                    </div>
                </div>
            @endif

            <div class="relative flex-1 overflow-y-auto px-4 pb-4 thin-scrollbar">
                @include('partials.app-nav')
            </div>

            <div class="relative border-t border-white/8 p-4">
                <div class="flex items-center gap-3 rounded-2xl bg-white/6 p-3 ring-1 ring-inset ring-white/8">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-300 to-amber-500 text-xs font-extrabold text-emerald-950">
                        {{ $user->initials }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-bold text-white">{{ $user->name }}</p>
                        <p class="truncate text-[10px] text-emerald-100/50">{{ $user->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar" class="flex h-8 w-8 items-center justify-center rounded-lg text-emerald-100/50 transition hover:bg-rose-500/20 hover:text-rose-200">
                            <x-icon name="logout" class="h-4 w-4" />
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    {{-- Mobile overlay --}}
    <div x-cloak x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-emerald-950/50 backdrop-blur-sm lg:hidden print:hidden"></div>

    {{-- Sidebar mobile --}}
    <aside x-cloak x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full"
           class="fixed inset-y-0 left-0 z-50 flex w-[290px] flex-col overflow-hidden bg-gradient-to-b from-emerald-950 via-[#232529] to-[#141518] lg:hidden print:hidden">
        <div class="pointer-events-none absolute inset-0 bg-dots opacity-40"></div>
        <div class="relative flex h-full flex-col">
            <div class="flex items-center justify-between px-5 pb-4 pt-5">
                <x-logo light />
                <button type="button" @click="sidebarOpen = false" class="rounded-lg p-2 text-emerald-100/60 hover:bg-white/10 hover:text-white">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>
            <div class="relative flex-1 overflow-y-auto px-4 pb-4">
                @include('partials.app-nav')
            </div>
            <div class="relative border-t border-white/8 p-4">
                <div class="flex items-center gap-3 rounded-2xl bg-white/6 p-3 ring-1 ring-inset ring-white/8">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-amber-300 to-amber-500 text-xs font-extrabold text-emerald-950">{{ $user->initials }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-bold text-white">{{ $user->name }}</p>
                        <p class="truncate text-[10px] text-emerald-100/50">{{ $user->role === 'admin' ? 'Administrator' : 'Pengguna' }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-emerald-100/50 hover:bg-rose-500/20 hover:text-rose-200">
                            <x-icon name="logout" class="h-4 w-4" />
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <div class="flex min-h-screen flex-col">
        {{-- Topbar --}}
        <header class="sticky top-0 z-30 border-b border-emerald-950/5 bg-[#f4f5f7]/85 backdrop-blur-xl print:hidden">
            <div class="flex h-[68px] items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" @click="sidebarOpen = true"
                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-emerald-950/8 bg-white text-emerald-900 shadow-sm lg:hidden">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div class="min-w-0">
                        <p class="hidden text-[9.5px] font-bold uppercase tracking-[0.2em] text-emerald-800/45 sm:block">
                            {{ $isAdminArea ? 'Panel Administrator' : 'Sistem Informasi Reservasi' }}
                        </p>
                        <h1 class="truncate text-lg font-extrabold text-ink-900">{{ $title }}</h1>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="hidden items-center gap-2 rounded-full border border-emerald-950/8 bg-white px-3.5 py-2 text-[11px] font-semibold text-slate-500 shadow-sm md:flex">
                        <x-icon name="calendar" class="h-4 w-4 text-emerald-700" />
                        {{ now()->translatedFormat('l, d F Y') }}
                    </div>

                    @if (! $isAdminArea)
                        <a href="{{ route('reservations.create') }}" class="btn-primary btn-sm hidden sm:inline-flex">
                            <x-icon name="plus" class="h-4 w-4" /> Reservasi
                        </a>
                    @elseif ($user->isAdmin())
                        <a href="{{ route('dashboard') }}" class="btn-outline btn-sm hidden md:inline-flex">
                            <x-icon name="external" class="h-4 w-4" /> Mode Pengguna
                        </a>
                    @endif

                    <div class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false">
                        <button type="button" @click="notifOpen = ! notifOpen"
                                class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-emerald-950/8 bg-white text-emerald-900 shadow-sm transition hover:border-emerald-900/20"
                                x-bind:aria-expanded="notifOpen" aria-label="Notifikasi">
                            <x-icon name="bell" class="h-4.5 w-4.5" />
                            @if ($unreadNotificationCount > 0)
                                <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[9px] font-extrabold text-white ring-2 ring-[#f4f5f7]">
                                    {{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}
                                </span>
                            @endif
                        </button>

                        <div x-cloak x-show="notifOpen" x-transition.origin.top.right
                             class="absolute right-0 mt-2 w-[340px] max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl border border-emerald-950/8 bg-white shadow-xl shadow-emerald-950/10">
                            <div class="flex items-center justify-between gap-2 border-b border-emerald-950/5 bg-emerald-50/50 px-4 py-3">
                                <div>
                                    <p class="text-sm font-extrabold text-ink-900">Notifikasi</p>
                                    <p class="text-[10px] text-slate-400">{{ $unreadNotificationCount }} belum dibaca</p>
                                </div>
                                @if ($unreadNotificationCount > 0)
                                    <form method="POST" action="{{ route('notifications.read-all') }}">
                                        @csrf
                                        <button type="submit" class="text-[10px] font-bold text-emerald-700 transition hover:text-emerald-950">Tandai semua</button>
                                    </form>
                                @endif
                            </div>

                            <div class="thin-scrollbar max-h-[360px] overflow-y-auto">
                                @forelse ($notificationPreview as $notification)
                                    @php
                                        $data = $notification->data;
                                        $tone = ($data['status'] ?? '') === 'rejected' ? 'rose' : (($data['status'] ?? '') === 'approved' ? 'emerald' : 'amber');
                                    @endphp
                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                        @csrf
                                        <button type="submit" class="flex w-full items-start gap-3 px-4 py-3 text-left transition hover:bg-emerald-50/50 {{ $notification->read_at ? '' : 'bg-emerald-50/30' }}">
                                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $tone === 'rose' ? 'bg-rose-50 text-rose-600' : ($tone === 'emerald' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-600') }}">
                                                <x-icon :name="$tone === 'rose' ? 'x-circle' : ($tone === 'emerald' ? 'check-circle' : 'clock')" class="h-4 w-4" />
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="flex items-center gap-2">
                                                    <span class="truncate text-[11.5px] font-extrabold text-ink-900">{{ $data['title'] ?? 'Notifikasi' }}</span>
                                                    @if (! $notification->read_at)
                                                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-500"></span>
                                                    @endif
                                                </span>
                                                <span class="mt-0.5 line-clamp-2 block text-[10.5px] leading-relaxed text-slate-500">{{ $data['message'] ?? '' }}</span>
                                                <span class="mt-1 block text-[9px] font-semibold text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                                            </span>
                                        </button>
                                    </form>
                                @empty
                                    <div class="px-4 py-8 text-center">
                                        <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><x-icon name="bell" class="h-5 w-5" /></span>
                                        <p class="mt-2 text-xs font-extrabold text-ink-900">Belum ada notifikasi</p>
                                        <p class="mt-0.5 text-[10px] text-slate-400">Pembaruan status reservasi akan muncul di sini.</p>
                                    </div>
                                @endforelse
                            </div>

                            <a href="{{ route('notifications.index') }}" class="flex items-center justify-center gap-1.5 border-t border-emerald-950/5 px-4 py-3 text-[11px] font-bold text-emerald-700 transition hover:bg-emerald-50">
                                Lihat semua notifikasi <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </div>

                    <div class="relative" @click.outside="profileOpen = false">
                        <button type="button" @click="profileOpen = ! profileOpen"
                                class="flex items-center gap-2 rounded-xl border border-emerald-950/8 bg-white p-1.5 pr-2.5 shadow-sm transition hover:border-emerald-900/20">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-700 to-emerald-950 text-[11px] font-extrabold text-white">
                                {{ $user->initials }}
                            </span>
                            <span class="hidden max-w-[110px] truncate text-xs font-bold text-ink-900 sm:block">{{ $user->name }}</span>
                            <x-icon name="chevron-down" class="h-3.5 w-3.5 text-slate-400 transition" x-bind:class="profileOpen ? 'rotate-180' : ''" />
                        </button>

                        <div x-cloak x-show="profileOpen" x-transition.origin.top.right
                             class="absolute right-0 mt-2 w-64 overflow-hidden rounded-2xl border border-emerald-950/8 bg-white shadow-xl shadow-emerald-950/10">
                            <div class="border-b border-emerald-950/5 bg-emerald-50/50 px-4 py-3.5">
                                <p class="text-sm font-bold text-ink-900">{{ $user->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $user->email }}</p>
                                <span class="mt-2 inline-flex items-center gap-1 rounded-full bg-emerald-900 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-white">
                                    {{ $user->role === 'admin' ? 'Administrator' : 'Mahasiswa / Dosen' }}
                                </span>
                            </div>
                            <div class="p-1.5">
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-900">
                                    <x-icon name="user" class="h-4 w-4" /> Profil Saya
                                </a>
                                <a href="{{ route('notifications.index') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-900">
                                    <x-icon name="bell" class="h-4 w-4" /> Notifikasi
                                    @if ($unreadNotificationCount > 0)
                                        <span class="ml-auto inline-flex min-w-5 items-center justify-center rounded-full bg-rose-500 px-1.5 py-0.5 text-[9px] font-extrabold text-white">{{ $unreadNotificationCount }}</span>
                                    @endif
                                </a>
                                @if ($user->isAdmin())
                                    <a href="{{ $isAdminArea ? route('dashboard') : route('admin.dashboard') }}" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-900">
                                        <x-icon name="shield" class="h-4 w-4" /> {{ $isAdminArea ? 'Mode Pengguna' : 'Panel Admin' }}
                                    </a>
                                @endif
                                <div class="my-1 h-px bg-emerald-950/5"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2 text-sm font-medium text-rose-600 transition hover:bg-rose-50">
                                        <x-icon name="logout" class="h-4 w-4" /> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8 print:p-0">
            <div class="mx-auto w-full max-w-[1400px]">
                @include('partials.flash')
                {{ $slot }}
            </div>
        </main>

        <footer class="px-6 pb-6 print:hidden">
            <div class="mx-auto flex max-w-[1400px] flex-col items-center justify-between gap-2 border-t border-emerald-950/5 pt-4 text-[10.5px] text-slate-400 sm:flex-row">
                <p>&copy; {{ date('Y') }} FEBI UIN MY BSK · Sistem Informasi Reservasi Ruangan</p>
                <p class="flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Semua sistem berjalan normal</p>
            </div>
        </footer>
    </div>
</div>

@stack('scripts')
</body>
</html>
