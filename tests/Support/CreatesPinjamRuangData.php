<?php

namespace Tests\Support;

use App\Models\Building;
use App\Models\Major;
use App\Models\Room;
use App\Models\RoomRequest;
use App\Models\RoomSchedule;
use App\Models\SchoolClass;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

trait CreatesPinjamRuangData
{
    protected function makeUser(string $role = 'student', array $attributes = []): User
    {
        static $sequence = 0;
        $sequence++;

        return User::create(array_merge([
            'fullname' => ucfirst($role) . ' Test ' . $sequence,
            'email' => $role . $sequence . '@example.test',
            'password' => Hash::make('password123'),
            'role' => $role,
        ], $attributes));
    }

    protected function makeMajor(array $attributes = []): Major
    {
        return Major::create(array_merge([
            'major' => 'Teknik Informatika',
        ], $attributes));
    }

    protected function makeBuilding(array $attributes = []): Building
    {
        $major = $attributes['major_id'] ?? $this->makeMajor()->id;

        return Building::create(array_merge([
            'building' => 'Gedung A',
            'major_id' => $major,
        ], $attributes));
    }

    protected function makeRoom(Building $building, array $attributes = []): Room
    {
        return Room::create(array_merge([
            'room' => 'Ruang ' . uniqid(),
            'building_id' => $building->id,
        ], $attributes));
    }

    protected function makeSchoolClass(array $attributes = []): SchoolClass
    {
        $program = StudyProgram::create([
            'study_program' => 'Sistem Informasi',
            'code' => 'SI' . strtoupper(substr(uniqid(), -5)),
        ]);

        return SchoolClass::create(array_merge([
            'semester' => 1,
            'study_program_id' => $program->id,
            'name' => 'SI-1A',
        ], $attributes));
    }

    protected function assignBuilding(User $admin, Building $building): void
    {
        $admin->buildings()->attach($building->id);
    }

    protected function makeRoomRequest(User $student, Room $room, array $attributes = []): RoomRequest
    {
        return RoomRequest::create(array_merge([
            'user_id' => $student->id,
            'room_id' => $room->id,
            'reason' => 'Kegiatan akademik mahasiswa',
            'date' => now()->addDays(7)->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'status' => 'pending',
        ], $attributes));
    }

    protected function makeRoomSchedule(Room $room, SchoolClass $schoolClass, array $attributes = []): RoomSchedule
    {
        $date = $attributes['start_date'] ?? now()->addDays(7)->toDateString();

        return RoomSchedule::create(array_merge([
            'room_id' => $room->id,
            'class_id' => $schoolClass->id,
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
            'start_date' => $date,
            'end_date' => $attributes['end_date'] ?? $date,
            'day_of_week' => (int) date('N', strtotime($date)),
            'start_time' => '07:30',
            'end_time' => '09:00',
            'subject' => 'Pemrograman Web',
        ], $attributes));
    }
}
