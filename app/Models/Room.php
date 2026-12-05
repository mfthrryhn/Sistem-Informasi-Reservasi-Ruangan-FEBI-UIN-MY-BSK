<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'code',
        'location',
        'capacity',
        'facilities',
        'description',
        'photo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Room $room) {
            if (blank($room->slug) || $room->isDirty('name') || $room->isDirty('code')) {
                $room->slug = Str::slug($room->name).'-'.Str::lower($room->code);
            }
        });
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['q'] ?? null, function (Builder $q, string $search) {
                $q->where(function (Builder $q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($filters['capacity'] ?? null, fn (Builder $q, $capacity) => $q->where('capacity', '>=', (int) $capacity))
            ->when($filters['facility'] ?? null, fn (Builder $q, $facility) => $q->whereJsonContains('facilities', $facility))
            ->when($filters['date'] ?? null, function (Builder $q, $date) use ($filters) {
                $start = $filters['start_time'] ?? null;
                $end = $filters['end_time'] ?? null;

                if ($start && $end && $end > $start) {
                    $q->whereDoesntHave('reservations', function (Builder $r) use ($date, $start, $end) {
                        $r->whereDate('date', $date)
                            ->whereIn('status', ['pending', 'approved'])
                            ->where('start_time', '<', $end)
                            ->where('end_time', '>', $start);
                    });
                }
            });
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && Str::startsWith($this->photo, ['http://', 'https://'])) {
            return $this->photo;
        }

        return $this->photo ? asset($this->photo) : asset('images/rooms/placeholder.jpg');
    }

    public function getFacilityIconsAttribute(): array
    {
        $map = config('ruangan.facilities', []);

        return collect($this->facilities ?? [])
            ->map(fn (string $facility) => [
                'name' => $facility,
                'icon' => $map[$facility] ?? 'sparkles',
            ])
            ->values()
            ->all();
    }

    public function reservationsForDate(string $date)
    {
        return $this->reservations()
            ->with('user')
            ->whereDate('date', $date)
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('start_time')
            ->get();
    }
}
