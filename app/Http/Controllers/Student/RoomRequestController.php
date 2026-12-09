<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RoomRequestController extends Controller
{

    public function index(Request $request)
    {
        $requests = RoomRequest::with(['room.building'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('student.requests.index', compact('requests'));
    }

    public function create(Room $room)
    {
        $room->load('building.major');

        return view('student.requests.create', compact('room'));
    }

    public function checkAvailability(Request $request, Room $room)
    {
        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $hasConflict = RoomRequest::where('room_id', $room->id)
            ->whereDate('date', $validated['date'])
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $validated['end_time'])
            ->where('end_time', '>', $validated['start_time'])
            ->exists();

        return response()->json([
            'available' => !$hasConflict,
            'message' => $hasConflict
                ? 'Ruangan tidak tersedia pada jadwal tersebut karena sudah memiliki pengajuan aktif.'
                : 'Ruangan tersedia pada jadwal yang dipilih.',
        ]);
    }

    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'reason' => ['required', 'string', 'max:1000'],
        ], [
            'date.required' => 'Tanggal peminjaman wajib diisi.',
            'date.after_or_equal' => 'Tanggal peminjaman tidak boleh sebelum hari ini.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
            'reason.required' => 'Alasan peminjaman wajib diisi.',
            'reason.max' => 'Alasan maksimal 1000 karakter.',
        ]);

        $result = DB::transaction(function () use ($room, $request, $validated) {
            // Mengunci ruangan agar pengecekan jadwal lebih aman dari request bersamaan.
            Room::whereKey($room->id)->lockForUpdate()->firstOrFail();

            $hasConflict = RoomRequest::where('room_id', $room->id)
                ->whereDate('date', $validated['date'])
                ->whereIn('status', ['pending', 'approved'])
                ->where('start_time', '<', $validated['end_time'])
                ->where('end_time', '>', $validated['start_time'])
                ->exists();

            if ($hasConflict) {
                return false;
            }

            RoomRequest::create([
                'user_id' => $request->user()->id,
                'room_id' => $room->id,
                'reason' => $validated['reason'],
                'date' => $validated['date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'status' => 'pending',
            ]);

            return true;
        });

        if (!$result) {
            return back()
                ->withInput()
                ->withErrors([
                    'date' => 'Jadwal ruangan sudah memiliki peminjaman yang disetujui. Silakan pilih waktu lain.',
                ]);
        }

        return redirect()
            ->route('student.rooms.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan sedang menunggu persetujuan Admin.');
    }

    public function cancel(RoomRequest $roomRequest)
    {
        if ($roomRequest->user_id !== Auth::id()) {
            abort(403, 'Kamu tidak memiliki akses untuk membatalkan pengajuan ini.');
        }

        DB::transaction(function () use ($roomRequest) {
            $request = RoomRequest::whereKey($roomRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan ini tidak dapat dibatalkan karena sudah diproses.',
                ]);
            }

            $request->update([
                'status' => 'canceled',
            ]);
        });

        return redirect()
            ->route('student.requests.index')
            ->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }
}
