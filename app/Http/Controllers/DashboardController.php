<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $query = $user->reservations();

        $approvedThisMonth = (clone $query)
            ->with('room')
            ->where('status', 'approved')
            ->whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])
            ->get();

        $minutesThisMonth = $approvedThisMonth->sum(fn (Reservation $r) => Carbon::parse($r->start_time)->diffInMinutes(Carbon::parse($r->end_time)));

        $stats = [
            'total' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'hours' => round($minutesThisMonth / 60, 1),
        ];

        $nextReservation = (clone $query)
            ->with('room')
            ->where('status', 'approved')
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->orderBy('start_time')
            ->first();

        $upcoming = (clone $query)
            ->with('room')
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->orderBy('start_time')
            ->take(4)
            ->get();

        $recent = (clone $query)->with('room')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'nextReservation', 'upcoming', 'recent'));
    }
}
