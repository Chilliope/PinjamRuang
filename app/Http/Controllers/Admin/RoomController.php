<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    private function getBuildingIds(Request $request)
    {
        return $request->user()
            ->buildings()
            ->pluck('buildings.id');
    }

    private function ensureRoomAccess(Request $request, Room $room): void
    {
        $hasAccess = $request->user()
            ->buildings()
            ->where('buildings.id', $room->building_id)
            ->exists();

        abort_unless(
            $hasAccess,
            403,
            'Anda tidak memiliki akses ke ruangan ini.'
        );
    }


    public function index(Request $request)
    {
        $user = Auth::user();

        // Gedung yang menjadi tanggung jawab admin
        $buildings = $user->buildings()
            ->with('major')
            ->orderBy('building')
            ->get();

        $buildingIds = $buildings->pluck('id');

        // Query ruangan hanya dari gedung yang ditugaskan
        $rooms = Room::with(['building.major'])
            ->whereIn('building_id', $buildingIds)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($query) use ($search) {
                    $query->where('room', 'like', "%{$search}%")
                        ->orWhereHas('building', function ($buildingQuery) use ($search) {
                            $buildingQuery->where('building', 'like', "%{$search}%");
                        })
                        ->orWhereHas('building.major', function ($majorQuery) use ($search) {
                            $majorQuery->where('major', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->filled('building_id'), function ($query) use ($request, $buildingIds) {
                $query->whereIn('building_id', $buildingIds)
                    ->where('building_id', $request->building_id);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('admin.rooms.index', compact('rooms', 'buildings'));
    }


    public function create(Request $request)
    {
        $buildingIds = $this->getBuildingIds($request);

        $buildings = Building::with('major')
            ->whereIn('id', $buildingIds)
            ->orderBy('building')
            ->get();

        return view('admin.rooms.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $buildingIds = $this->getBuildingIds($request);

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
                'integer',
                Rule::in($buildingIds->all()),
            ],
        ], [
            'building_id.in' => 'Anda tidak memiliki akses ke gedung tersebut.',
        ]);

        Room::create($validated);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Request $request, Room $room)
    {
        $this->ensureRoomAccess($request, $room);

        $buildingIds = $this->getBuildingIds($request);

        $buildings = Building::with('major')
            ->whereIn('id', $buildingIds)
            ->orderBy('building')
            ->get();

        return view('admin.rooms.edit', compact('room', 'buildings'));
    }

    public function update(Request $request, Room $room)
    {
        $this->ensureRoomAccess($request, $room);

        $buildingIds = $this->getBuildingIds($request);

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
                'integer',
                Rule::in($buildingIds->all()),
            ],
        ], [
            'building_id.in' => 'Anda tidak memiliki akses ke gedung tersebut.',
        ]);

        if (
            (int) $room->building_id !== (int) $validated['building_id']
            && DB::table('room_requests')
            ->where('room_id', $room->id)
            ->exists()
        ) {
            return back()
                ->withInput()
                ->with('error', 'Gedung tidak dapat diubah karena ruangan sudah memiliki riwayat pengajuan.');
        }

        $room->update($validated);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Request $request, Room $room)
    {
        $this->ensureRoomAccess($request, $room);

        $hasRequests = DB::table('room_requests')
            ->where('room_id', $room->id)
            ->exists();

        if ($hasRequests) {
            return back()->with(
                'error',
                'Ruangan tidak dapat dihapus karena memiliki riwayat pengajuan.'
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
            ->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }
}
