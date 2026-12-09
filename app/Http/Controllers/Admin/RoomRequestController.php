<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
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
            // Kunci ruangan terlebih dahulu agar persetujuan paralel untuk
            // ruangan yang sama tidak melewati pemeriksaan jadwal bersamaan.
            Room::whereKey($roomRequest->room_id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedRequest = RoomRequest::whereKey($roomRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status !== 'pending') {
                return 'processed';
            }

            if ($validated['status'] === 'approved') {
                $hasConflict = RoomRequest::where('room_id', $lockedRequest->room_id)
                    ->whereDate('date', $lockedRequest->date)
                    ->where('status', 'approved')
                    ->where('id', '!=', $lockedRequest->id)
                    ->where('start_time', '<', $lockedRequest->end_time)
                    ->where('end_time', '>', $lockedRequest->start_time)
                    ->exists();

                if ($hasConflict) {
                    return 'conflict';
                }
            }

            $lockedRequest->update([
                'status' => $validated['status'],
                'admin_feedback' => $validated['admin_feedback'] ?? null,
                'reviewed_by' => $request->user()->id,
            ]);

            return true;
        });

        if ($result === 'processed') {
            return redirect()
                ->route('admin.requests.show', $roomRequest)
                ->with('error', 'Pengajuan ini sudah pernah diproses.');
        }

        if ($result === 'conflict') {
            return redirect()
                ->route('admin.requests.show', $roomRequest)
                ->with('error', 'Ruangan sudah memiliki peminjaman lain yang disetujui pada waktu tersebut. Pengajuan ini tidak dapat disetujui.');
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
