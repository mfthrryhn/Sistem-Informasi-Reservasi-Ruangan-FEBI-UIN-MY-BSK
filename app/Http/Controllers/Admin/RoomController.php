<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::withCount('reservations');

        if ($search = $request->string('q')->toString()) {
            $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%"));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->string('status')->toString() === 'aktif');
        }

        return view('admin.rooms.index', [
            'rooms' => $query->orderBy('name')->paginate(8)->withQueryString(),
            'stats' => [
                'total' => Room::count(),
                'active' => Room::where('is_active', true)->count(),
                'capacity' => (int) Room::sum('capacity'),
            ],
        ]);
    }

    public function create()
    {
        return view('admin.rooms.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Room::create($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Ruangan baru berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.edit', array_merge($this->formData(), compact('room')));
    }

    public function update(Request $request, Room $room)
    {
        $data = $this->validated($request, $room);
        $room->update($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function toggleActive(Room $room)
    {
        $room->update(['is_active' => ! $room->is_active]);

        return back()->with('success', 'Status ruangan '.$room->name.' berhasil diubah menjadi '.($room->is_active ? 'aktif' : 'nonaktif').'.');
    }

    public function destroy(Room $room)
    {
        if ($room->reservations()->exists()) {
            return back()->with('error', 'Ruangan memiliki riwayat reservasi sehingga tidak dapat dihapus. Nonaktifkan ruangan jika tidak digunakan.');
        }

        $room->delete();

        return back()->with('success', 'Ruangan berhasil dihapus.');
    }

    private function validated(Request $request, ?Room $room = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'code' => ['required', 'string', 'max:20', Rule::unique('rooms', 'code')->ignore($room?->id)],
            'location' => ['required', 'string', 'max:150'],
            'capacity' => ['required', 'integer', 'min:1', 'max:2000'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', Rule::in(array_keys(config('ruangan.facilities')))],
            'description' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'url', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'nama ruangan',
            'code' => 'kode ruangan',
            'location' => 'lokasi',
            'capacity' => 'kapasitas',
            'photo' => 'URL foto',
        ]);

        $data['code'] = Str::upper(trim($data['code']));
        $data['facilities'] = array_values($data['facilities'] ?? []);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function formData(): array
    {
        return [
            'facilities' => array_keys(config('ruangan.facilities')),
            'photos' => config('ruangan.room_photos'),
        ];
    }
}
