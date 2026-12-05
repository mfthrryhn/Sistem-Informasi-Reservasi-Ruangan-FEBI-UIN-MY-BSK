<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;

class RequesterController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->whereHas('reservations')
            ->withCount([
                'reservations',
                'reservations as pending_count' => fn ($q) => $q->where('status', 'pending'),
                'reservations as approved_count' => fn ($q) => $q->where('status', 'approved'),
                'reservations as rejected_count' => fn ($q) => $q->where('status', 'rejected'),
                'reservations as cancelled_count' => fn ($q) => $q->where('status', 'cancelled'),
            ])
            ->withMax('reservations as last_reservation_date', 'date');

        if ($search = $request->string('q')->toString()) {
            $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('nim_nip', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%"));
        }

        $status = $request->string('status')->toString();
        if (in_array($status, ['pending', 'approved', 'rejected', 'cancelled'], true)) {
            $query->whereHas('reservations', fn ($q) => $q->where('status', $status));
        }

        if ($programStudi = $request->string('program_studi')->toString()) {
            $query->where('program_studi', $programStudi);
        }

        $sort = $request->string('sort')->toString();

        $query->when(
            $sort === 'terbanyak',
            fn ($q) => $q->orderByDesc('reservations_count'),
            fn ($q) => $q->orderByDesc('last_reservation_date')
        );

        return view('admin.requesters.index', [
            'requesters' => $query->paginate(10)->withQueryString(),
            'stats' => [
                'requesters' => User::whereHas('reservations')->count(),
                'total' => Reservation::count(),
                'monthly' => Reservation::whereYear('created_at', now()->year)
                    ->whereMonth('created_at', now()->month)
                    ->count(),
                'pending' => Reservation::where('status', 'pending')->count(),
            ],
            'status' => $status,
            'sort' => $sort,
            'statusCounts' => [
                'all' => User::whereHas('reservations')->count(),
                'pending' => User::whereHas('reservations', fn ($q) => $q->where('status', 'pending'))->count(),
                'approved' => User::whereHas('reservations', fn ($q) => $q->where('status', 'approved'))->count(),
                'rejected' => User::whereHas('reservations', fn ($q) => $q->where('status', 'rejected'))->count(),
                'cancelled' => User::whereHas('reservations', fn ($q) => $q->where('status', 'cancelled'))->count(),
            ],
            'programStudiOptions' => User::query()
                ->whereHas('reservations')
                ->whereNotNull('program_studi')
                ->where('program_studi', '!=', '')
                ->distinct()
                ->orderBy('program_studi')
                ->pluck('program_studi'),
        ]);
    }
}
