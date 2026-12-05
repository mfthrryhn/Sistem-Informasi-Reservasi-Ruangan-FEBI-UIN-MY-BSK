<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'pending' => Reservation::where('status', 'pending')->count(),
            'approved' => Reservation::where('status', 'approved')->count(),
            'today' => Reservation::whereDate('date', today())->whereIn('status', ['pending', 'approved'])->count(),
            'users' => User::where('role', 'user')->count(),
            'rooms' => Room::where('is_active', true)->count(),
            'total' => Reservation::count(),
        ];

        $pendingReservations = Reservation::with(['user', 'room'])
            ->where('status', 'pending')
            ->oldest()
            ->take(5)
            ->get();

        $todayReservations = Reservation::with(['user', 'room'])
            ->whereDate('date', today())
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('start_time')
            ->get();

        $chartMonths = collect(range(5, 0))->map(function (int $i) {
            $month = now()->subMonths($i);
            $count = Reservation::whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])->count();

            return [
                'label' => $month->translatedFormat('M'),
                'full' => $month->translatedFormat('F Y'),
                'count' => $count,
            ];
        });

        $topRooms = Room::query()
            ->withCount(['reservations as approved_count' => fn ($q) => $q->where('status', 'approved')])
            ->orderByDesc('approved_count')
            ->take(4)
            ->get();

        $maxChart = max(1, $chartMonths->max('count'));
        $maxRoom = max(1, $topRooms->max('approved_count'));

        return view('admin.dashboard', compact(
            'stats',
            'pendingReservations',
            'todayReservations',
            'chartMonths',
            'maxChart',
            'topRooms',
            'maxRoom'
        ));
    }
}
