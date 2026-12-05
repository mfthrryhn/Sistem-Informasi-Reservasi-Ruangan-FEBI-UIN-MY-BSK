<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'featuredRooms' => Room::active()->orderByDesc('capacity')->take(3)->get(),
            'stats' => [
                'rooms' => Room::active()->count(),
                'reservations' => Reservation::where('status', 'approved')->count(),
                'users' => User::count(),
                'facilities' => count(config('ruangan.facilities')),
            ],
        ]);
    }
}
