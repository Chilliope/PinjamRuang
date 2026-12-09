<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPinjamRuangData;
use Tests\TestCase;

class AdminRoomScheduleTest extends TestCase
{
    use RefreshDatabase;
    use CreatesPinjamRuangData;

    private function validSchedulePayload($room, $schoolClass): array
    {
        $date = now()->addDays(7)->toDateString();

        return [
            'room_id' => $room->id,
            'class_id' => $schoolClass->id,
            'semester' => 'Ganjil',
            'academic_year' => '2026/2027',
            'start_date' => $date,
            'end_date' => now()->addDays(35)->toDateString(),
            'day_of_week' => (int) date('N', strtotime($date)),
            'start_time' => '07:30',
            'end_time' => '09:00',
            'subject' => 'Basis Data',
        ];
    }

    public function test_admin_can_create_schedule_for_assigned_building(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $room = $this->makeRoom($building);
        $class = $this->makeSchoolClass();

        $this->actingAs($admin)
            ->post(route('admin.schedules.store'), $this->validSchedulePayload($room, $class))
            ->assertRedirect(route('admin.schedules.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('room_schedules', [
            'room_id' => $room->id,
            'class_id' => $class->id,
            'subject' => 'Basis Data',
        ]);
    }

    public function test_admin_cannot_create_schedule_for_unassigned_building(): void
    {
        $admin = $this->makeUser('admin');
        $room = $this->makeRoom($this->makeBuilding());
        $payload = $this->validSchedulePayload($room, $this->makeSchoolClass());

        $this->actingAs($admin)
            ->post(route('admin.schedules.store'), $payload)
            ->assertForbidden();

        $this->assertDatabaseCount('room_schedules', 0);
    }

    public function test_schedule_rejects_overlapping_room_schedule(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $room = $this->makeRoom($building);
        $class = $this->makeSchoolClass();
        $payload = $this->validSchedulePayload($room, $class);

        $this->makeRoomSchedule($room, $this->makeSchoolClass(), [
            'start_date' => $payload['start_date'],
            'end_date' => $payload['end_date'],
            'day_of_week' => $payload['day_of_week'],
            'start_time' => '08:00',
            'end_time' => '09:30',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.schedules.create'))
            ->post(route('admin.schedules.store'), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('room_schedules', 1);
    }

    public function test_schedule_rejects_overlapping_class_schedule_in_another_room(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $roomA = $this->makeRoom($building);
        $roomB = $this->makeRoom($building);
        $class = $this->makeSchoolClass();
        $payload = $this->validSchedulePayload($roomB, $class);

        $this->makeRoomSchedule($roomA, $class, [
            'start_date' => $payload['start_date'],
            'end_date' => $payload['end_date'],
            'day_of_week' => $payload['day_of_week'],
            'start_time' => '08:00',
            'end_time' => '09:30',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.schedules.create'))
            ->post(route('admin.schedules.store'), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('room_schedules', 1);
    }

    public function test_schedule_rejects_conflict_with_active_room_request(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $room = $this->makeRoom($building);
        $class = $this->makeSchoolClass();
        $payload = $this->validSchedulePayload($room, $class);
        $requestDate = $payload['start_date'];

        $this->makeRoomRequest($this->makeUser('student'), $room, [
            'date' => $requestDate,
            'start_time' => '08:00',
            'end_time' => '08:30',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.schedules.create'))
            ->post(route('admin.schedules.store'), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors('start_time');

        $this->assertDatabaseCount('room_schedules', 0);
    }

    public function test_schedule_validation_rejects_invalid_semester_year_and_time(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $payload = $this->validSchedulePayload(
            $this->makeRoom($building),
            $this->makeSchoolClass()
        );
        $payload['semester'] = 'Semester 1';
        $payload['academic_year'] = '2026-2027';
        $payload['end_date'] = now()->addDays(6)->toDateString();
        $payload['end_time'] = '07:00';

        $this->actingAs($admin)
            ->from(route('admin.schedules.create'))
            ->post(route('admin.schedules.store'), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors(['semester', 'academic_year', 'end_date', 'end_time']);

        $this->assertDatabaseCount('room_schedules', 0);
    }

    public function test_admin_can_update_and_delete_schedule_in_assigned_building(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $room = $this->makeRoom($building);
        $class = $this->makeSchoolClass();
        $schedule = $this->makeRoomSchedule($room, $class);
        $payload = $this->validSchedulePayload($room, $class);
        $payload['subject'] = 'Rekayasa Perangkat Lunak';

        $this->actingAs($admin)
            ->put(route('admin.schedules.update', $schedule), $payload)
            ->assertRedirect(route('admin.schedules.index'));

        $this->assertDatabaseHas('room_schedules', [
            'id' => $schedule->id,
            'subject' => 'Rekayasa Perangkat Lunak',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.schedules.destroy', $schedule))
            ->assertRedirect(route('admin.schedules.index'));

        $this->assertDatabaseMissing('room_schedules', ['id' => $schedule->id]);
    }

    public function test_schedule_allows_intersecting_ranges_without_a_shared_weekday_occurrence(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $room = $this->makeRoom($building);
        $monday = \Carbon\CarbonImmutable::parse('next monday');

        $this->makeRoomSchedule($room, $this->makeSchoolClass(), [
            'start_date' => $monday->toDateString(),
            'end_date' => $monday->addDays(5)->toDateString(),
            'day_of_week' => 1,
            'start_time' => '08:30',
            'end_time' => '09:30',
        ]);

        $payload = $this->validSchedulePayload($room, $this->makeSchoolClass());
        $payload['start_date'] = $monday->addDay()->toDateString();
        $payload['end_date'] = $monday->addDays(7)->toDateString();
        $payload['day_of_week'] = 1;
        $payload['start_time'] = '09:00';
        $payload['end_time'] = '10:00';

        $this->actingAs($admin)
            ->post(route('admin.schedules.store'), $payload)
            ->assertRedirect(route('admin.schedules.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('room_schedules', 2);
    }

    public function test_schedule_rejects_date_ranges_longer_than_370_days(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $payload = $this->validSchedulePayload(
            $this->makeRoom($building),
            $this->makeSchoolClass()
        );
        $payload['end_date'] = \Carbon\CarbonImmutable::parse($payload['start_date'])
            ->addDays(371)
            ->toDateString();

        $this->actingAs($admin)
            ->from(route('admin.schedules.create'))
            ->post(route('admin.schedules.store'), $payload)
            ->assertRedirect()
            ->assertSessionHasErrors('end_date');

        $this->assertDatabaseCount('room_schedules', 0);
    }

}
