<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Room;
use App\Models\RoomRequest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil ID gedung yang ditugaskan kepada Admin.
        $buildingIds = $user->buildings()->pluck('buildings.id');

        // Total gedung yang dikelola.
        $totalBuildings = $buildingIds->count();

        // Total ruangan dari gedung yang dikelola.
        $totalRooms = Room::whereIn('building_id', $buildingIds)
            ->count();

        // Query dasar pengajuan berdasarkan gedung Admin.
        $requests = RoomRequest::whereHas('room', function ($query) use ($buildingIds) {
            $query->whereIn('building_id', $buildingIds);
        });

        // Statistik pengajuan.
        $totalRequests = (clone $requests)->count();

        $pendingRequests = (clone $requests)
            ->where('status', 'pending')
            ->count();

        $approvedRequests = (clone $requests)
            ->where('status', 'approved')
            ->count();

        $rejectedRequests = (clone $requests)
            ->where('status', 'rejected')
            ->count();

        // Pengajuan terbaru.
        $latestRequests = (clone $requests)
            ->with(['user', 'room.building'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.index', compact(
            'user',
            'totalBuildings',
            'totalRooms',
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests',
            'latestRequests'
        ));
    }
}
