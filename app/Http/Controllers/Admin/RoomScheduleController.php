<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomSchedule;
use App\Models\RoomRequest;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\DB;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RoomScheduleController extends Controller
{
    private const MAX_SCHEDULE_DAYS = 370;
    private const DAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    private function buildingIds(Request $request)
    {
        return $request->user()->buildings()->pluck('buildings.id');
    }

    private function ensureRoomAccess(Request $request, Room $room): void
    {
        abort_unless(
            $request->user()->buildings()->where('buildings.id', $room->building_id)->exists(),
            403,
            'Anda tidak memiliki akses ke ruangan ini.'
        );
    }

    public function index(Request $request)
    {
        $buildingIds = $this->buildingIds($request);
        $rooms = Room::with('building')
            ->whereIn('building_id', $buildingIds)
            ->orderBy('room')
            ->get();

        $schedules = RoomSchedule::with(['room.building', 'schoolClass.studyProgram'])
            ->whereHas('room', fn ($query) => $query->whereIn('building_id', $buildingIds))
            ->when($request->filled('room_id'), fn ($query) => $query->where('room_id', $request->room_id))
            ->when($request->filled('semester'), fn ($query) => $query->where('semester', $request->semester))
            ->when($request->filled('academic_year'), fn ($query) => $query->where('academic_year', $request->academic_year))
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(15)
            ->withQueryString();

        return view('admin.schedules.index', [
            'rooms' => $rooms,
            'schedules' => $schedules,
            'days' => self::DAYS,
        ]);
    }

    public function create(Request $request)
    {
        $buildingIds = $this->buildingIds($request);
        $rooms = Room::with('building')
            ->whereIn('building_id', $buildingIds)
            ->orderBy('room')
            ->get();
        $classes = SchoolClass::with('studyProgram')->orderBy('name')->get();

        return view('admin.schedules.create', compact('rooms', 'classes'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateSchedule($request);

        DB::transaction(function () use ($request, $validated) {
            Room::whereKey($validated['room_id'])->lockForUpdate()->firstOrFail();
            SchoolClass::whereKey($validated['class_id'])->lockForUpdate()->firstOrFail();

            $this->ensureRoomAccess($request, Room::findOrFail($validated['room_id']));
            $this->ensureNoConflict($validated);
            RoomSchedule::create($validated);
        });

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal kelas berhasil ditambahkan.');
    }

    public function edit(Request $request, RoomSchedule $schedule)
    {
        $this->ensureRoomAccess($request, $schedule->room);
        $rooms = Room::with('building')
            ->whereIn('building_id', $this->buildingIds($request))
            ->orderBy('room')
            ->get();
        $classes = SchoolClass::with('studyProgram')->orderBy('name')->get();

        return view('admin.schedules.edit', compact('schedule', 'rooms', 'classes'));
    }

    public function update(Request $request, RoomSchedule $schedule)
    {
        $this->ensureRoomAccess($request, $schedule->room);
        $validated = $this->validateSchedule($request);

        DB::transaction(function () use ($request, $schedule, $validated) {
            Room::whereKey($validated['room_id'])->lockForUpdate()->firstOrFail();
            SchoolClass::whereKey($validated['class_id'])->lockForUpdate()->firstOrFail();

            $this->ensureRoomAccess($request, Room::findOrFail($validated['room_id']));
            $this->ensureNoConflict($validated, $schedule->id);
            $schedule->update($validated);
        });

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal kelas berhasil diperbarui.');
    }

    public function destroy(Request $request, RoomSchedule $schedule)
    {
        $this->ensureRoomAccess($request, $schedule->room);
        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal kelas berhasil dihapus.');
    }

    private function validateSchedule(Request $request): array
    {
        $validated = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'class_id' => ['required', 'integer', 'exists:classes,id'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
            'academic_year' => ['required', 'regex:/^\\d{4}\\/\\d{4}$/'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'subject' => ['nullable', 'string', 'max:150'],
        ], [
            'academic_year.regex' => 'Tahun akademik harus menggunakan format YYYY/YYYY, contoh 2026/2027.',
            'end_date.after_or_equal' => 'Tanggal akhir semester tidak boleh sebelum tanggal mulai.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $startDate = CarbonImmutable::parse($validated['start_date']);
        $endDate = CarbonImmutable::parse($validated['end_date']);

        if ($startDate->diff($endDate)->days > self::MAX_SCHEDULE_DAYS) {
            throw ValidationException::withMessages([
                'end_date' => 'Rentang jadwal maksimal 370 hari.',
            ]);
        }

        $weekdayOffset = ((int) $validated['day_of_week'] - $startDate->dayOfWeekIso + 7) % 7;

        if ($startDate->addDays($weekdayOffset)->gt($endDate)) {
            throw ValidationException::withMessages([
                'day_of_week' => 'Rentang tanggal tidak mencakup hari pertemuan yang dipilih.',
            ]);
        }

        return $validated;
    }

    private function ensureNoConflict(array $data, ?int $ignoreId = null): void
    {
        $hasConflict = function (string $column) use ($data, $ignoreId): bool {
            $candidates = RoomSchedule::query()
                ->where($column, $data[$column])
                ->where('day_of_week', $data['day_of_week'])
                ->whereDate('start_date', '<=', $data['end_date'])
                ->whereDate('end_date', '>=', $data['start_date'])
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->get(['start_date', 'end_date']);

            $newStart = CarbonImmutable::parse($data['start_date']);
            $newEnd = CarbonImmutable::parse($data['end_date']);

            return $candidates->contains(function (RoomSchedule $existing) use ($data, $newStart, $newEnd): bool {
                $existingStart = CarbonImmutable::parse($existing->start_date);
                $existingEnd = CarbonImmutable::parse($existing->end_date);

                $overlapStart = $existingStart->gt($newStart) ? $existingStart : $newStart;
                $overlapEnd = $existingEnd->lt($newEnd) ? $existingEnd : $newEnd;
                $weekdayOffset = ((int) $data['day_of_week'] - $overlapStart->dayOfWeekIso + 7) % 7;

                return $overlapStart->addDays($weekdayOffset)->lte($overlapEnd);
            });
        };

        $roomConflict = $hasConflict('room_id');
        $classConflict = $hasConflict('class_id');

        if ($roomConflict || $classConflict) {
            throw ValidationException::withMessages([
                'start_time' => $roomConflict
                    ? 'Ruangan sudah digunakan kelas lain pada hari dan rentang semester tersebut.'
                    : 'Kelas sudah memiliki jadwal lain pada hari dan waktu tersebut.',
            ]);
        }

        // Jadwal akademik tidak boleh dibuat di atas pengajuan aktif yang sudah ada.
        $matchingDates = [];
        $firstDate = CarbonImmutable::parse($data['start_date']);
        $lastDate = CarbonImmutable::parse($data['end_date']);
        $weekdayOffset = ((int) $data['day_of_week'] - $firstDate->dayOfWeekIso + 7) % 7;
        $date = $firstDate->addDays($weekdayOffset);

        while ($date->lte($lastDate)) {
            $matchingDates[] = $date->toDateString();
            $date = $date->addWeek();
        }

        $requestConflict = RoomRequest::query()
            ->where('room_id', $data['room_id'])
            ->where(function ($query) use ($matchingDates) {
                if ($matchingDates === []) {
                    $query->whereRaw('1 = 0');
                    return;
                }

                foreach ($matchingDates as $matchingDate) {
                    $query->orWhereDate('date', $matchingDate);
                }
            })
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time'])
            ->exists();

        if ($requestConflict) {
            throw ValidationException::withMessages([
                'start_time' => 'Jadwal bertabrakan dengan pengajuan peminjaman aktif pada ruangan ini.',
            ]);
        }
    }
}