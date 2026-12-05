<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('reservations');

        if ($search = $request->string('q')->toString()) {
            $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('nim_nip', 'like', "%{$search}%"));
        }

        if (in_array($role = $request->string('role')->toString(), ['admin', 'user'], true)) {
            $query->where('role', $role);
        }

        if (in_array($status = $request->string('status')->toString(), ['aktif', 'nonaktif'], true)) {
            $query->where('is_active', $status === 'aktif');
        }

        if ($programStudi = $request->string('program_studi')->toString()) {
            $query->where('program_studi', $programStudi);
        }

        return view('admin.users.index', [
            'users' => $query->latest()->paginate(10)->withQueryString(),
            'totalUsers' => User::where('role', 'user')->count(),
            'totalAdmins' => User::where('role', 'admin')->count(),
            'totalInactive' => User::where('is_active', false)->count(),
            'totalRequesters' => User::whereHas('reservations')->count(),
            'programStudiOptions' => User::query()
                ->whereNotNull('program_studi')
                ->where('program_studi', '!=', '')
                ->distinct()
                ->orderBy('program_studi')
                ->pluck('program_studi'),
        ]);
    }

    public function show(User $user)
    {
        $user->loadCount('reservations');

        $statusCounts = $user->reservations()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total);

        $completed = $user->reservations()
            ->where('status', 'approved')
            ->where(fn ($q) => $q
                ->whereDate('date', '<', today())
                ->orWhere(fn ($sub) => $sub
                    ->whereDate('date', today())
                    ->where('end_time', '<=', now()->format('H:i:s'))))
            ->count();

        $approvedUpcoming = max(0, ($statusCounts['approved'] ?? 0) - $completed);

        $reservations = $user->reservations()
            ->with('room')
            ->orderByDesc('date')
            ->orderByDesc('start_time')
            ->paginate(8, ['*'], 'riwayat')
            ->withQueryString();

        $favoriteRooms = $user->reservations()
            ->selectRaw('room_id, count(*) as total')
            ->with('room')
            ->groupBy('room_id')
            ->orderByDesc('total')
            ->take(3)
            ->get();

        $lastReservation = $user->reservations()->orderByDesc('date')->first();

        return view('admin.users.show', [
            'user' => $user,
            'statusCounts' => $statusCounts,
            'completed' => $completed,
            'approvedUpcoming' => $approvedUpcoming,
            'reservations' => $reservations,
            'favoriteRooms' => $favoriteRooms,
            'lastReservation' => $lastReservation,
        ]);
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user' => $user,
            'programStudi' => config('ruangan.program_studi'),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'nim_nip' => ['nullable', 'string', 'min:5', 'max:30', Rule::unique('users', 'nim_nip')->ignore($user->id)],
            'program_studi' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'min:9', 'max:20'],
            'role' => ['required', 'in:user,admin'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'nama',
            'email' => 'email',
            'nim_nip' => 'NIM/NIP',
            'program_studi' => 'program studi',
            'phone' => 'nomor WhatsApp',
            'role' => 'peran',
            'is_active' => 'status akun',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($user->is(auth()->user())) {
            $validated['role'] = 'admin';
            $validated['is_active'] = true;
        }

        $this->guardLastAdmin($user, $validated['role'], $validated['is_active']);

        $user->update($validated);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Data pengguna '.$user->name.' berhasil diperbarui.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [], ['password' => 'kata sandi baru']);

        $user->update(['password' => $validated['password']]);

        return back()->with('success', 'Kata sandi '.$user->name.' berhasil diatur ulang.');
    }

    public function toggleActive(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403, 'Anda tidak dapat menonaktifkan akun sendiri.');

        if ($user->is_active && $user->isAdmin()) {
            $this->guardActiveAdmin($user);
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Status akun '.$user->name.' berhasil diubah menjadi '.($user->is_active ? 'aktif' : 'nonaktif').'.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($user->is($request->user()), 403, 'Anda tidak dapat menghapus akun sendiri.');

        if ($user->isAdmin() && User::where('role', 'admin')->whereKeyNot($user->id)->doesntExist()) {
            return back()->with('error', 'Tidak dapat menghapus administrator terakhir.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun '.$name.' berhasil dihapus.');
    }

    private function guardLastAdmin(User $user, string $role, bool $isActive): void
    {
        if (! $user->isAdmin()) {
            return;
        }

        $willBeAdmin = $role === 'admin';
        $otherAdmins = User::where('role', 'admin')->whereKeyNot($user->id)->count();
        $otherActiveAdmins = User::where('role', 'admin')
            ->where('is_active', true)
            ->whereKeyNot($user->id)
            ->count();

        if (! $willBeAdmin && $otherAdmins === 0) {
            throw ValidationException::withMessages([
                'role' => 'Tidak dapat mengubah peran administrator terakhir.',
            ]);
        }

        if ($user->is_active && (! $willBeAdmin || ! $isActive) && $otherActiveAdmins === 0) {
            throw ValidationException::withMessages([
                'is_active' => 'Sistem harus memiliki setidaknya satu administrator aktif.',
            ]);
        }
    }

    private function guardActiveAdmin(User $user): void
    {
        if (User::where('role', 'admin')->where('is_active', true)->whereKeyNot($user->id)->doesntExist()) {
            throw ValidationException::withMessages([
                'user' => 'Tidak dapat menonaktifkan administrator aktif terakhir.',
            ]);
        }
    }
}
