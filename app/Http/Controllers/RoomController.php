<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'capacity', 'facility', 'date', 'start_time', 'end_time']);

        $rooms = Room::query()
            ->active()
            ->filter($filters)
            ->orderBy('capacity')
            ->paginate(9)
            ->withQueryString();

        return view('rooms.index', [
            'rooms' => $rooms,
            'filters' => $filters,
            'facilities' => array_keys(config('ruangan.facilities')),
        ]);
    }

    public function show(Request $request, Room $room)
    {
        abort_unless($room->is_active, 404);

        try {
            $date = $request->filled('date')
                ? Carbon::parse($request->string('date'))->toDateString()
                : today()->toDateString();
        } catch (\Throwable $e) {
            $date = today()->toDateString();
        }

        $reservations = $room->reservationsForDate($date);

        $slots = collect(range(7, 21))->map(function (int $hour) use ($reservations) {
            $slotStart = sprintf('%02d:00', $hour);
            $slotEnd = sprintf('%02d:00', $hour + 1);

            return [
                'hour' => $hour,
                'start' => $slotStart,
                'end' => $slotEnd,
                'reservation' => $reservations->first(
                    fn ($r) => $r->start_time < $slotEnd && $r->end_time > $slotStart
                ),
            ];
        });

        $upcoming = $room->reservations()
            ->with('user')
            ->whereIn('status', ['approved', 'pending'])
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->orderBy('start_time')
            ->take(6)
            ->get();

        $dateOptions = collect(range(0, 6))->map(fn (int $day) => today()->addDays($day));

        return view('rooms.show', compact('room', 'date', 'slots', 'upcoming', 'dateOptions'));
    }
}
