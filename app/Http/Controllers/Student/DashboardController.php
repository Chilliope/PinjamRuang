<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\RoomRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $requests = RoomRequest::where('user_id', $user->id);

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

        $latestRequests = (clone $requests)
            ->with(['room.building'])
            ->latest()
            ->take(5)
            ->get();

        return view('student.index', compact(
            'user',
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests',
            'latestRequests'
        ));
    }
}
