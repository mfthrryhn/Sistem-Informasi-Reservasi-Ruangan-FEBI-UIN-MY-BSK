<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Services\ReservationNotifier;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function __construct(
        private ReservationService $service,
        private ReservationNotifier $notifier,
    ) {}

    public function index(Request $request)
    {
        $query = $request->user()->reservations()->with('room');

        $counts = [
            'all' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'rejected' => (clone $query)->where('status', 'rejected')->count(),
            'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
        ];

        $status = $request->string('status')->toString();
        if (in_array($status, ['pending', 'approved', 'rejected', 'cancelled'])) {
            $query->where('status', $status);
        }

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%")
                    ->orWhereHas('room', fn ($r) => $r->where('name', 'like', "%{$search}%"));
            });
        }

        return view('reservations.index', [
            'reservations' => $query->latest()->paginate(8)->withQueryString(),
            'counts' => $counts,
            'status' => $status,
        ]);
    }

    public function create(Request $request)
    {
        $rooms = Room::active()->orderBy('name')->get();
        $selectedRoom = $request->filled('room_id') ? $rooms->firstWhere('id', (int) $request->room_id) : null;

        return view('reservations.create', [
            'rooms' => $rooms,
            'selectedRoom' => $selectedRoom,
            'prefill' => [
                'date' => $request->input('date', today()->toDateString()),
                'start_time' => $request->input('start_time'),
                'end_time' => $request->input('end_time'),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.today()->addDays(config('ruangan.max_booking_days'))->toDateString()],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'participants' => ['required', 'integer', 'min:1', 'max:2000'],
            'purpose' => ['required', 'string', 'min:10', 'max:1000'],
        ], [], [
            'room_id' => 'ruangan',
            'date' => 'tanggal',
            'start_time' => 'waktu mulai',
            'end_time' => 'waktu selesai',
            'participants' => 'jumlah peserta',
            'purpose' => 'keperluan',
        ]);

        $this->validateOperatingHours($data['start_time'], $data['end_time']);

        $reservation = $this->service->create($request->user(), $data);
        $this->notifier->send($reservation, 'pending');

        return redirect()
            ->route('reservations.show', $reservation)
            ->with('success', 'Pengajuan reservasi berhasil dikirim dan sedang menunggu persetujuan admin.');
    }

    public function show(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);

        $reservation->load(['room', 'reviewer']);

        return view('reservations.show', compact('reservation'));
    }

    public function cancel(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);

        $this->service->cancel($reservation);

        return back()->with('success', 'Reservasi berhasil dibatalkan. Jadwal ruangan kembali tersedia.');
    }

    private function validateOperatingHours(string $start, string $end): void
    {
        $open = config('ruangan.hours.start');
        $close = config('ruangan.hours.end');

        if ($start < $open || $end > $close) {
            throw ValidationException::withMessages([
                'start_time' => "Reservasi hanya dapat dilakukan pada jam operasional {$open} – {$close} WITA.",
            ]);
        }

        if ($start === $end) {
            throw ValidationException::withMessages([
                'end_time' => 'Waktu selesai harus lebih lama dari waktu mulai.',
            ]);
        }
    }
}
