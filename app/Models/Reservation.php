<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'user_id',
        'room_id',
        'date',
        'start_time',
        'end_time',
        'participants',
        'purpose',
        'status',
        'admin_note',
        'reviewed_by',
        'reviewed_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'participants' => 'integer',
            'reviewed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeForDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('date', $date);
    }

    public function scopeOverlapping(Builder $query, int $roomId, string $date, string $start, string $end): Builder
    {
        return $query
            ->where('room_id', $roomId)
            ->whereDate('date', $date)
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('date', '>=', today());
    }

    public function getStartLabelAttribute(): string
    {
        return substr($this->start_time, 0, 5);
    }

    public function getEndLabelAttribute(): string
    {
        return substr($this->end_time, 0, 5);
    }

    public function getDurationAttribute(): string
    {
        $minutes = Carbon::parse($this->start_time)->diffInMinutes(Carbon::parse($this->end_time));
        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        if ($hours && $rest) {
            return "{$hours} jam {$rest} menit";
        }

        return $hours ? "{$hours} jam" : "{$rest} menit";
    }

    public function getIsPastAttribute(): bool
    {
        return Carbon::parse($this->date->format('Y-m-d').' '.$this->end_time)->isPast();
    }

    public function getCanCancelAttribute(): bool
    {
        return in_array($this->status, ['pending', 'approved']) && ! $this->is_past;
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->status === 'approved' && $this->is_past) {
            return 'Selesai';
        }

        return match ($this->status) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusToneAttribute(): string
    {
        if ($this->status === 'approved' && $this->is_past) {
            return 'sky';
        }

        return match ($this->status) {
            'pending' => 'amber',
            'approved' => 'emerald',
            'rejected' => 'rose',
            'cancelled' => 'slate',
            default => 'slate',
        };
    }
}
