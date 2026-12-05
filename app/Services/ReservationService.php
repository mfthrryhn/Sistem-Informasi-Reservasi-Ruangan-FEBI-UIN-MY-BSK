<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    /**
     * Cek apakah jadwal ruangan sudah dipakai reservasi lain.
     */
    public function hasConflict(int $roomId, string $date, string $start, string $end, ?int $ignoreId = null, array $statuses = ['pending', 'approved']): bool
    {
        return Reservation::query()
            ->where('room_id', $roomId)
            ->whereDate('date', $date)
            ->whereIn('status', $statuses)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();
    }

    public function assertNoConflict(int $roomId, string $date, string $start, string $end, ?int $ignoreId = null): void
    {
        if ($this->hasConflict($roomId, $date, $start, $end, $ignoreId)) {
            throw ValidationException::withMessages([
                'start_time' => 'Jadwal bentrok dengan reservasi lain. Silakan pilih tanggal atau waktu yang berbeda.',
            ]);
        }
    }

    public function create(User $user, array $data): Reservation
    {
        $room = Room::findOrFail($data['room_id']);

        if (! $room->is_active) {
            throw ValidationException::withMessages([
                'room_id' => 'Ruangan ini sedang tidak tersedia untuk reservasi.',
            ]);
        }

        if ((int) $data['participants'] > $room->capacity) {
            throw ValidationException::withMessages([
                'participants' => "Jumlah peserta melebihi kapasitas ruangan ({$room->capacity} orang).",
            ]);
        }

        $this->assertNoConflict($room->id, $data['date'], $data['start_time'], $data['end_time']);

        return DB::transaction(function () use ($user, $data) {
            return Reservation::create([
                'code' => $this->generateCode(),
                'user_id' => $user->id,
                'room_id' => $data['room_id'],
                'date' => $data['date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'participants' => $data['participants'],
                'purpose' => $data['purpose'],
                'status' => 'pending',
            ]);
        });
    }

    public function approve(Reservation $reservation, User $admin, ?string $note = null): Reservation
    {
        return DB::transaction(function () use ($reservation, $admin, $note) {
            $locked = Reservation::query()->lockForUpdate()->findOrFail($reservation->id);

            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Reservasi ini sudah diproses sebelumnya.',
                ]);
            }

            $conflict = Reservation::query()
                ->where('room_id', $locked->room_id)
                ->whereDate('date', $locked->date)
                ->where('status', 'approved')
                ->where('id', '!=', $locked->id)
                ->where('start_time', '<', $locked->end_time)
                ->where('end_time', '>', $locked->start_time)
                ->lockForUpdate()
                ->exists();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'status' => 'Tidak dapat menyetujui reservasi karena sudah ada jadwal lain yang disetujui pada waktu tersebut.',
                ]);
            }

            $locked->update([
                'status' => 'approved',
                'admin_note' => $note ?: null,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            return $locked;
        });
    }

    public function reject(Reservation $reservation, User $admin, string $note): Reservation
    {
        if ($reservation->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'Reservasi ini sudah diproses sebelumnya.',
            ]);
        }

        $reservation->update([
            'status' => 'rejected',
            'admin_note' => $note,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);

        return $reservation;
    }

    public function cancel(Reservation $reservation): Reservation
    {
        if (! $reservation->can_cancel) {
            throw ValidationException::withMessages([
                'status' => 'Reservasi ini tidak dapat dibatalkan.',
            ]);
        }

        $reservation->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return $reservation;
    }

    public function generateCode(): string
    {
        do {
            $code = 'RSV-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (Reservation::where('code', $code)->exists());

        return $code;
    }
}
