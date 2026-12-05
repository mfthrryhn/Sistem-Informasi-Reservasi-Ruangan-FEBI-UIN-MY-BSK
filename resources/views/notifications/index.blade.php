<x-app-layout title="Notifikasi">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <span class="section-eyebrow"><x-icon name="bell" class="h-3.5 w-3.5" /> Pusat Notifikasi</span>
            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900 sm:text-[28px]">Notifikasi saya</h2>
            <p class="mt-1 max-w-xl text-sm text-slate-500">Pantau pembaruan status reservasi Anda. Setiap persetujuan, penolakan, dan pengajuan baru juga dikirim ke email terdaftar.</p>
        </div>
        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn-outline btn-sm">
                    <x-icon name="check" class="h-4 w-4" /> Tandai semua dibaca
                </button>
            </form>
        @endif
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:max-w-md sm:gap-4">
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-rose-600 ring-1 ring-inset ring-rose-500/10">
                    <x-icon name="bell" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Belum dibaca</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $unreadCount }}</p>
            <p class="text-[11px] font-bold text-slate-500">Perlu diperiksa</p>
        </div>
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/10">
                    <x-icon name="mail" class="h-4.5 w-4.5" />
                </span>
                <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Total</span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-tight text-ink-900">{{ $totalCount }}</p>
            <p class="text-[11px] font-bold text-slate-500">Seluruh notifikasi</p>
        </div>
    </div>

    <div class="no-scrollbar mt-6 -mx-1 flex gap-1.5 overflow-x-auto px-1 pb-1">
        <a href="{{ route('notifications.index') }}" class="tab {{ $filter === '' ? 'tab-active' : '' }}">
            Semua
            <span class="rounded-md px-1.5 py-0.5 text-[10px] font-extrabold {{ $filter === '' ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $totalCount }}</span>
        </a>
        <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="tab {{ $filter === 'unread' ? 'tab-active' : '' }}">
            Belum dibaca
            <span class="rounded-md px-1.5 py-0.5 text-[10px] font-extrabold {{ $filter === 'unread' ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $unreadCount }}</span>
        </a>
    </div>

    <div class="mt-4 space-y-3">
        @forelse ($notifications as $notification)
            @php
                $data = $notification->data;
                $status = $data['status'] ?? '';
                $isUnread = ! $notification->read_at;
                $tone = $status === 'rejected' ? 'rose' : ($status === 'approved' ? 'emerald' : ($status === 'cancelled' ? 'slate' : 'amber'));
                $icon = $status === 'rejected' ? 'x-circle' : ($status === 'approved' ? 'check-circle' : ($status === 'cancelled' ? 'ban' : 'clock'));
                $iconClass = match ($tone) {
                    'rose' => 'bg-rose-50 text-rose-600 ring-rose-500/10',
                    'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/10',
                    'slate' => 'bg-slate-100 text-slate-500 ring-slate-400/10',
                    default => 'bg-amber-50 text-amber-600 ring-amber-500/15',
                };
            @endphp

            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                @csrf
                <button type="submit"
                        class="card card-hover flex w-full items-start gap-4 p-4 text-left sm:p-5 {{ $isUnread ? 'ring-1 ring-inset ring-emerald-600/15' : '' }}">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl ring-1 ring-inset {{ $iconClass }}">
                        <x-icon :name="$icon" class="h-5 w-5" />
                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-extrabold text-ink-900">{{ $data['title'] ?? 'Notifikasi' }}</span>
                            @if ($isUnread)
                                <span class="badge-emerald">Baru</span>
                            @endif
                            @if (! empty($data['status_label']))
                                <span class="{{ $tone === 'rose' ? 'badge-rose' : ($tone === 'emerald' ? 'badge-emerald' : ($tone === 'slate' ? 'badge-slate' : 'badge-amber')) }}">
                                    {{ $data['status_label'] }}
                                </span>
                            @endif
                        </span>

                        <span class="mt-1 block text-xs leading-relaxed text-slate-500">{{ $data['message'] ?? '' }}</span>

                        <span class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[10px] font-semibold text-slate-400">
                            @if (! empty($data['code']))
                                <span class="font-mono text-emerald-700/70">{{ $data['code'] }}</span>
                            @endif
                            @if (! empty($data['room']))
                                <span class="flex items-center gap-1"><x-icon name="building" class="h-3 w-3" /> {{ $data['room'] }}</span>
                            @endif
                            <span class="flex items-center gap-1"><x-icon name="clock" class="h-3 w-3" /> {{ $notification->created_at->diffForHumans() }}</span>
                        </span>
                    </span>

                    <span class="mt-1 hidden h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-300 transition group-hover:text-emerald-700 sm:flex">
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </span>
                </button>
            </form>
        @empty
            <x-empty-state icon="bell" title="Belum ada notifikasi" description="Pembaruan status reservasi Anda akan muncul di sini dan dikirim ke email terdaftar.">
                <a href="{{ route('reservations.index') }}" class="btn-primary btn-sm">
                    <x-icon name="clipboard" class="h-4 w-4" /> Lihat Reservasi Saya
                </a>
            </x-empty-state>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
</x-app-layout>
