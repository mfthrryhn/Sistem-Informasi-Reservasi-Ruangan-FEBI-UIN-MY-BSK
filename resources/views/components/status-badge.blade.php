@props(['reservation'])

@php
    $tone = $reservation->status_tone;
    $icon = match ($tone) {
        'amber' => 'clock',
        'emerald' => 'check-circle',
        'rose' => 'x-circle',
        'sky' => 'check',
        default => 'ban',
    };
@endphp

<span class="badge-{{ $tone }} py-1.5">
    <x-icon :name="$icon" class="h-3.5 w-3.5" />
    {{ $reservation->status_label }}
</span>
