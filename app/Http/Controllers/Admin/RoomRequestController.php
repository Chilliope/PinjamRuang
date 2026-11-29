<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RoomRequestController extends Controller
{
    public function index(Request $request)
    {
        $buildingIds = $request->user()
            ->buildings()
            ->pluck('buildings.id');

        $requests = RoomRequest::with([
                'user',
                'room.building',
                'reviewer',
            ])
            ->whereHas('room', function ($query) use ($buildingIds) {
                $query->whereIn('building_id', $buildingIds);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.requests.index', compact('requests'));
    }

    public function show(Request $request, RoomRequest $roomRequest)
    {
        $this->ensureRequestBelongsToAdmin($request, $roomRequest);

        $roomRequest->load([
            'user.schoolClass.studyProgram',
            'room.building.major',
            'reviewer',
        ]);

        return view('admin.requests.show', compact('roomRequest'));
    }

    public function updateStatus(Request $request, RoomRequest $roomRequest)
    {
        $this->ensureRequestBelongsToAdmin($request, $roomRequest);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
            'admin_feedback' => [
                'nullable',
                'string',
                'max:500',
                'required_if:status,rejected',
            ],
        ], [
            'admin_feedback.required_if' => 'Alasan penolakan wajib diisi.',
            'admin_feedback.max' => 'Feedback maksimal 500 karakter.',
        ]);

        $result = DB::transaction(function () use (
            $request,
            $roomRequest,
            $validated
        ) {
            $lockedRequest = RoomRequest::whereKey($roomRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                return false;
            }

            $lockedRequest->update([
                'status' => $validated['status'],
                'admin_feedback' => $validated['admin_feedback'] ?? null,
                'reviewed_by' => $request->user()->id,
            ]);

            return true;
        });

        if (!$result) {
            return redirect()
                ->route('admin.requests.show', $roomRequest)
                ->with('error', 'Pengajuan ini sudah pernah diproses.');
        }

        return redirect()
            ->route('admin.requests.show', $roomRequest)
            ->with(
                'success',
                $validated['status'] === 'approved'
                    ? 'Pengajuan berhasil disetujui.'
                    : 'Pengajuan berhasil ditolak.'
            );
    }

    private function ensureRequestBelongsToAdmin(
        Request $request,
        RoomRequest $roomRequest
    ): void {
        $hasAccess = $request->user()
            ->buildings()
            ->where('buildings.id', $roomRequest->room->building_id)
            ->exists();

        abort_unless($hasAccess, 403, 'Anda tidak memiliki akses ke pengajuan ini.');
    }
}
