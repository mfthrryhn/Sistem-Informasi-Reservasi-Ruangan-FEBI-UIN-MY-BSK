<?php

namespace App\Services;

use App\Models\Reservation;
use App\Notifications\ReservationStatusChanged;
use Illuminate\Support\Facades\Log;
use Throwable;

class ReservationNotifier
{
    /**
     * Kirim notifikasi in-app dan email secara terpisah agar kegagalan
     * salah satu kanal tidak menggagalkan proses persetujuan reservasi.
     */
    public function send(Reservation $reservation, string $status): void
    {
        $user = $reservation->user;

        if (! $user) {
            return;
        }

        try {
            $user->notify(new ReservationStatusChanged($reservation, $status, ['database']));
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan notifikasi in-app reservasi '.$reservation->code.': '.$e->getMessage());
        }

        try {
            $user->notify(new ReservationStatusChanged($reservation, $status, ['mail']));
        } catch (Throwable $e) {
            Log::error('Gagal mengirim email notifikasi reservasi '.$reservation->code.': '.$e->getMessage());
        }
    }
}
