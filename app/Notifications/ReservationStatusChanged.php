<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationStatusChanged extends Notification
{
    use Queueable;

    /**
     * @param  array<int, string>  $channels
     */
    public function __construct(
        public Reservation $reservation,
        public string $status,
        public array $channels = ['database', 'mail'],
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return $this->channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $this->reservation->loadMissing(['room', 'user']);

        return (new MailMessage)
            ->subject('['.$this->reservation->code.'] Reservasi '.$this->statusLabel().' — Reservasi Ruangan FEBI')
            ->view('emails.reservation-status', [
                'reservation' => $this->reservation,
                'recipient' => $notifiable,
                'status' => $this->status,
                'statusLabel' => $this->statusLabel(),
                'url' => route('reservations.show', $this->reservation),
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $this->reservation->loadMissing(['room', 'user']);

        return [
            'reservation_id' => $this->reservation->id,
            'code' => $this->reservation->code,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'title' => $this->title(),
            'message' => $this->message(),
            'url' => route('reservations.show', $this->reservation),
            'room' => $this->reservation->room?->name,
            'date' => $this->reservation->date?->toDateString(),
            'start_time' => $this->reservation->start_label,
            'end_time' => $this->reservation->end_label,
        ];
    }

    private function statusLabel(): string
    {
        return match ($this->status) {
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'pending' => 'Menunggu Persetujuan',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    private function title(): string
    {
        return match ($this->status) {
            'approved' => 'Reservasi Disetujui',
            'rejected' => 'Reservasi Ditolak',
            'pending' => 'Pengajuan Reservasi Diterima',
            'cancelled' => 'Reservasi Dibatalkan',
            default => 'Pembaruan Reservasi',
        };
    }

    private function message(): string
    {
        $room = $this->reservation->room?->name ?? 'ruangan';
        $date = $this->reservation->date?->translatedFormat('d F Y') ?? '-';
        $time = $this->reservation->start_label.'–'.$this->reservation->end_label.' WITA';

        return match ($this->status) {
            'approved' => "Reservasi {$this->reservation->code} di {$room} pada {$date}, {$time} telah disetujui. Ruangan siap digunakan.",
            'rejected' => "Reservasi {$this->reservation->code} di {$room} pada {$date}, {$time} ditolak. Silakan periksa catatan admin.",
            'pending' => "Pengajuan {$this->reservation->code} di {$room} pada {$date}, {$time} diterima dan sedang menunggu persetujuan admin.",
            'cancelled' => "Reservasi {$this->reservation->code} di {$room} pada {$date}, {$time} telah dibatalkan.",
            default => "Status reservasi {$this->reservation->code} diperbarui menjadi {$this->statusLabel()}.",
        };
    }
}
