<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function __invoke(Request $request)
    {
        try {
            $date = $request->filled('date')
                ? Carbon::parse($request->string('date'))->toDateString()
                : today()->toDateString();
        } catch (\Throwable $e) {
            $date = today()->toDateString();
        }

        $rooms = Room::query()
            ->active()
            ->with(['reservations' => fn ($q) => $q
                ->with('user')
                ->whereDate('date', $date)
                ->whereIn('status', ['pending', 'approved'])
                ->orderBy('start_time')])
            ->orderBy('name')
            ->get();

        $hours = range(7, 21);
        $schedule = $rooms->map(function (Room $room) use ($hours) {
            $slots = collect($hours)->map(function (int $hour) use ($room) {
                $slotStart = sprintf('%02d:00', $hour);
                $slotEnd = sprintf('%02d:00', $hour + 1);

                return [
                    'hour' => $hour,
                    'reservation' => $room->reservations->first(
                        fn ($r) => $r->start_time < $slotEnd && $r->end_time > $slotStart
                    ),
                ];
            });

            return ['room' => $room, 'slots' => $slots];
        });

        return view('schedule.index', [
            'date' => $date,
            'dateCarbon' => Carbon::parse($date),
            'hours' => $hours,
            'schedule' => $schedule,
            'totalBookings' => $rooms->sum(fn (Room $room) => $room->reservations->count()),
        ]);
    }
}
