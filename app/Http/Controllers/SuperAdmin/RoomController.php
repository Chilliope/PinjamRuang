<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $rooms = Room::with(['building.major'])
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('room', 'like', "%{$search}%")
                        ->orWhereHas('building', function ($buildingQuery) use ($search) {
                            $buildingQuery->where('building', 'like', "%{$search}%")
                                ->orWhereHas('major', function ($majorQuery) use ($search) {
                                    $majorQuery->where('major', 'like', "%{$search}%");
                                });
                        });
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('super_admin.rooms.index', compact('rooms'));
    }
    
    public function create()
    {
        $buildings = Building::with('major')
            ->orderBy('building')
            ->get();

        return view('super_admin.rooms.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room' => [
                'required',
                'string',
                'max:100',
                Rule::unique('rooms', 'room')
                    ->where('building_id', $request->building_id),
            ],
            'building_id' => [
                'required',
                'exists:buildings,id',
            ],
        ]);

        Room::create($validated);

        return redirect()
            ->route('super-admin.rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        $buildings = Building::with('major')
            ->orderBy('building')
            ->get();

        return view(
            'super_admin.rooms.edit',
            compact('room', 'buildings')
        );
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room' => [
                'required',
                'string',
                'max:100',
                Rule::unique('rooms', 'room')
                    ->where('building_id', $request->building_id)
                    ->ignore($room->id),
            ],
            'building_id' => [
                'required',
                'exists:buildings,id',
            ],
        ]);

        $room->update($validated);

        return redirect()
            ->route('super-admin.rooms.index')
            ->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        $hasRequests = DB::table('room_requests')
            ->where('room_id', $room->id)
            ->exists();

        if ($hasRequests) {
            return back()->with(
                'error',
                'Ruangan tidak dapat dihapus karena sudah memiliki pengajuan peminjaman.'
            );
        }

        if ($room->schedules()->exists()) {
            return back()->with(
                'error',
                'Ruangan tidak dapat dihapus karena masih memiliki jadwal akademik.'
            );
        }

        $room->delete();

        return redirect()
            ->route('super-admin.rooms.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }
}
