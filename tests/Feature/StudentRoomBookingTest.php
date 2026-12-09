<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPinjamRuangData;
use Tests\TestCase;

class StudentRoomBookingTest extends TestCase
{
    use RefreshDatabase;
    use CreatesPinjamRuangData;

    public function test_student_can_submit_a_room_request(): void
    {
        $student = $this->makeUser('student');
        $room = $this->makeRoom($this->makeBuilding());
        $date = now()->addDays(7)->toDateString();

        $this->actingAs($student)->post(route('student.requests.store', $room), [
            'date' => $date,
            'start_time' => '10:00',
            'end_time' => '11:00',
            'reason' => 'Rapat kelompok',
        ])->assertRedirect(route('student.rooms.index'))->assertSessionHas('success');

        $this->assertDatabaseHas('room_requests', [
            'user_id' => $student->id,
            'room_id' => $room->id,
            'date' => $date,
            'status' => 'pending',
        ]);
    }

    public function test_student_cannot_book_a_room_during_an_academic_schedule(): void
    {
        $student = $this->makeUser('student');
        $room = $this->makeRoom($this->makeBuilding());
        $class = $this->makeSchoolClass();
        $date = now()->addDays(7)->toDateString();

        $this->makeRoomSchedule($room, $class, [
            'start_date' => $date,
            'end_date' => $date,
            'start_time' => '09:00',
            'end_time' => '11:00',
        ]);

        $this->actingAs($student)->from(route('student.requests.create', $room))
            ->post(route('student.requests.store', $room), [
                'date' => $date,
                'start_time' => '10:00',
                'end_time' => '12:00',
                'reason' => 'Rapat kelompok',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('date');

        $this->assertDatabaseCount('room_requests', 0);
    }

    public function test_student_cannot_submit_overlapping_pending_or_approved_request(): void
    {
        foreach (['pending', 'approved'] as $status) {
            $student = $this->makeUser('student');
            $room = $this->makeRoom($this->makeBuilding());
            $date = now()->addDays(7)->toDateString();

            $this->makeRoomRequest($this->makeUser('student'), $room, [
                'date' => $date,
                'start_time' => '09:00',
                'end_time' => '10:30',
                'status' => $status,
            ]);

            $this->actingAs($student)->from(route('student.requests.create', $room))
                ->post(route('student.requests.store', $room), [
                    'date' => $date,
                    'start_time' => '10:00',
                    'end_time' => '11:00',
                    'reason' => 'Kegiatan lain',
                ])
                ->assertRedirect()
                ->assertSessionHasErrors('date');
        }

        $this->assertDatabaseCount('room_requests', 2);
    }

    public function test_student_can_book_adjacent_non_overlapping_time_slot(): void
    {
        $student = $this->makeUser('student');
        $room = $this->makeRoom($this->makeBuilding());
        $date = now()->addDays(7)->toDateString();

        $this->makeRoomRequest($this->makeUser('student'), $room, [
            'date' => $date,
            'start_time' => '09:00',
            'end_time' => '10:00',
        ]);

        $this->actingAs($student)->post(route('student.requests.store', $room), [
            'date' => $date,
            'start_time' => '10:00',
            'end_time' => '11:00',
            'reason' => 'Kegiatan setelahnya',
        ])->assertRedirect(route('student.rooms.index'));

        $this->assertDatabaseCount('room_requests', 2);
    }

    public function test_student_booking_requires_valid_date_and_time_range(): void
    {
        $student = $this->makeUser('student');
        $room = $this->makeRoom($this->makeBuilding());

        $this->actingAs($student)->from(route('student.requests.create', $room))
            ->post(route('student.requests.store', $room), [
                'date' => now()->subDay()->toDateString(),
                'start_time' => '11:00',
                'end_time' => '10:00',
                'reason' => '',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors(['date', 'end_time', 'reason']);

        $this->assertDatabaseCount('room_requests', 0);
    }

    public function test_rejected_and_canceled_requests_do_not_block_a_new_booking(): void
    {
        foreach (['rejected', 'canceled'] as $status) {
            $student = $this->makeUser('student');
            $room = $this->makeRoom($this->makeBuilding());
            $date = now()->addDays(7)->toDateString();

            $this->makeRoomRequest($this->makeUser('student'), $room, [
                'date' => $date,
                'start_time' => '09:00',
                'end_time' => '10:00',
                'status' => $status,
            ]);

            $this->actingAs($student)->post(route('student.requests.store', $room), [
                'date' => $date,
                'start_time' => '09:30',
                'end_time' => '10:30',
                'reason' => 'Pengajuan pengganti',
            ])->assertRedirect(route('student.rooms.index'));
        }

        $this->assertDatabaseCount('room_requests', 4);
    }

    public function test_rejected_and_canceled_requests_do_not_block_a_new_booking(): void
    {
        foreach (['rejected', 'canceled'] as $status) {
            $student = $this->makeUser('student');
            $room = $this->makeRoom($this->makeBuilding());
            $date = now()->addDays(7)->toDateString();

            $this->makeRoomRequest($this->makeUser('student'), $room, [
                'date' => $date,
                'start_time' => '09:00',
                'end_time' => '10:00',
                'status' => $status,
            ]);

            $this->actingAs($student)->post(route('student.requests.store', $room), [
                'date' => $date,
                'start_time' => '09:30',
                'end_time' => '10:30',
                'reason' => 'Pengajuan pengganti',
            ])->assertRedirect(route('student.rooms.index'));
        }

        $this->assertDatabaseCount('room_requests', 4);
    }

    public function test_student_can_check_room_availability(): void
    {
        $student = $this->makeUser('student');
        $room = $this->makeRoom($this->makeBuilding());
        $date = now()->addDays(7)->toDateString();

        $this->actingAs($student)
            ->getJson(route('student.requests.availability', [
                'room' => $room->id,
                'date' => $date,
                'start_time' => '10:00',
                'end_time' => '11:00',
            ]))
            ->assertOk()
            ->assertJson(['available' => true]);

        $this->makeRoomRequest($this->makeUser('student'), $room, [
            'date' => $date,
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]);

        $this->actingAs($student)
            ->getJson(route('student.requests.availability', [
                'room' => $room->id,
                'date' => $date,
                'start_time' => '10:30',
                'end_time' => '11:30',
            ]))
            ->assertOk()
            ->assertJson(['available' => false]);
    }

    public function test_availability_reports_academic_schedule_conflict(): void
    {
        $student = $this->makeUser('student');
        $room = $this->makeRoom($this->makeBuilding());
        $date = now()->addDays(7)->toDateString();

        $this->makeRoomSchedule($room, $this->makeSchoolClass(), [
            'start_date' => $date,
            'end_date' => $date,
            'start_time' => '09:00',
            'end_time' => '11:00',
        ]);

        $this->actingAs($student)->getJson(route('student.requests.availability', [
            'room' => $room->id,
            'date' => $date,
            'start_time' => '10:00',
            'end_time' => '10:30',
        ]))->assertOk()->assertJson(['available' => false]);
    }

    public function test_student_can_cancel_own_pending_request(): void
    {
        $student = $this->makeUser('student');
        $request = $this->makeRoomRequest($student, $this->makeRoom($this->makeBuilding()));

        $this->actingAs($student)
            ->patch(route('student.requests.cancel', $request))
            ->assertRedirect(route('student.requests.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('room_requests', [
            'id' => $request->id,
            'status' => 'canceled',
        ]);
    }

    public function test_student_cannot_cancel_another_students_request(): void
    {
        $owner = $this->makeUser('student');
        $otherStudent = $this->makeUser('student');
        $request = $this->makeRoomRequest($owner, $this->makeRoom($this->makeBuilding()));

        $this->actingAs($otherStudent)
            ->patch(route('student.requests.cancel', $request))
            ->assertForbidden();

        $this->assertDatabaseHas('room_requests', [
            'id' => $request->id,
            'status' => 'pending',
        ]);
    }

    public function test_student_cannot_cancel_a_processed_request(): void
    {
        $student = $this->makeUser('student');
        $request = $this->makeRoomRequest($student, $this->makeRoom($this->makeBuilding()), [
            'status' => 'approved',
        ]);

        $this->actingAs($student)
            ->patch(route('student.requests.cancel', $request))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('room_requests', [
            'id' => $request->id,
            'status' => 'approved',
        ]);
    }

    public function test_student_request_list_is_limited_to_the_authenticated_student(): void
    {
        $student = $this->makeUser('student');
        $other = $this->makeUser('student');
        $myRoom = $this->makeRoom($this->makeBuilding(), ['room' => 'RUANG_MILIK_SAYA']);
        $otherRoom = $this->makeRoom($this->makeBuilding(), ['room' => 'RUANG_MILIK_ORANG_LAIN']);

        $this->makeRoomRequest($student, $myRoom);
        $this->makeRoomRequest($other, $otherRoom);

        $this->actingAs($student)->get(route('student.requests.index'))
            ->assertOk()
            ->assertSee('RUANG_MILIK_SAYA')
            ->assertDontSee('RUANG_MILIK_ORANG_LAIN');
    }
}
