<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomRequest;
use App\Models\RoomSchedule;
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

        $scheduleConflict = $this->hasAcademicScheduleConflict($room, $validated);
        $requestConflict = $this->hasRequestConflict($room, $validated);
        $available = !$scheduleConflict && !$requestConflict;

        return response()->json([
            'available' => $available,
            'message' => $scheduleConflict
                ? 'Ruangan sedang digunakan untuk jadwal akademik kelas pada waktu tersebut.'
                : ($requestConflict
                    ? 'Ruangan tidak tersedia karena sudah memiliki pengajuan peminjaman aktif.'
                    : 'Ruangan tersedia pada jadwal yang dipilih.'),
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
            Room::whereKey($room->id)->lockForUpdate()->firstOrFail();

            if (
                $this->hasAcademicScheduleConflict($room, $validated)
                || $this->hasRequestConflict($room, $validated)
            ) {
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
                    'date' => 'Ruangan sudah memiliki jadwal akademik atau peminjaman aktif pada waktu tersebut. Silakan pilih waktu lain.',
                ]);
        }

        return redirect()
            ->route('student.rooms.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan sedang menunggu persetujuan Admin.');
    }

    private function hasAcademicScheduleConflict(Room $room, array $time): bool
    {
        return RoomSchedule::query()
            ->where('room_id', $room->id)
            ->whereDate('start_date', '<=', $time['date'])
            ->whereDate('end_date', '>=', $time['date'])
            ->where('day_of_week', (int) date('N', strtotime($time['date'])))
            ->where('start_time', '<', $time['end_time'])
            ->where('end_time', '>', $time['start_time'])
            ->exists();
    }

    private function hasRequestConflict(Room $room, array $time): bool
    {
        return RoomRequest::where('room_id', $room->id)
            ->whereDate('date', $time['date'])
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $time['end_time'])
            ->where('end_time', '>', $time['start_time'])
            ->exists();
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

            $request->update(['status' => 'canceled']);
        });

        return redirect()
            ->route('student.requests.index')
            ->with('success', 'Pengajuan peminjaman berhasil dibatalkan.');
    }
}