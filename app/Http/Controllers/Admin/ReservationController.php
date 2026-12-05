<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use App\Services\ReservationNotifier;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(
        private ReservationService $service,
        private ReservationNotifier $notifier,
    ) {}

    public function index(Request $request)
    {
        $query = Reservation::with(['user', 'room', 'reviewer']);

        $counts = [
            'all' => Reservation::count(),
            'pending' => Reservation::where('status', 'pending')->count(),
            'approved' => Reservation::where('status', 'approved')->count(),
            'rejected' => Reservation::where('status', 'rejected')->count(),
            'cancelled' => Reservation::where('status', 'cancelled')->count(),
        ];

        $status = $request->string('status')->toString();
        if (in_array($status, ['pending', 'approved', 'rejected', 'cancelled'])) {
            $query->where('status', $status);
        }

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('nim_nip', 'like', "%{$search}%"))
                    ->orWhereHas('room', fn ($r) => $r->where('name', 'like', "%{$search}%"));
            });
        }

        if ($roomId = $request->integer('room_id')) {
            $query->where('room_id', $roomId);
        }

        $userId = $request->integer('user_id');
        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date('date'));
        }

        return view('admin.reservations.index', [
            'reservations' => $query->latest()->paginate(10)->withQueryString(),
            'counts' => $counts,
            'status' => $status,
            'rooms' => Room::orderBy('name')->get(),
            'filteredUser' => $userId ? User::find($userId) : null,
        ]);
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'room', 'reviewer']);

        return view('admin.reservations.show', compact('reservation'));
    }

    public function approve(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ], [], ['admin_note' => 'catatan admin']);

        $reservation = $this->service->approve($reservation, $request->user(), $validated['admin_note'] ?? null);
        $this->notifier->send($reservation, 'approved');

        return back()->with('success', "Reservasi {$reservation->code} berhasil disetujui.");
    }

    public function reject(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'min:5', 'max:500'],
        ], [], ['admin_note' => 'alasan penolakan']);

        $reservation = $this->service->reject($reservation, $request->user(), $validated['admin_note']);
        $this->notifier->send($reservation, 'rejected');

        return back()->with('success', "Reservasi {$reservation->code} telah ditolak.");
    }
}
