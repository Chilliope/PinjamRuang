<?php

namespace Tests\Feature;

use App\Models\RoomSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPinjamRuangData;
use Tests\TestCase;

class AdminRoomRequestTest extends TestCase
{
    use RefreshDatabase;
    use CreatesPinjamRuangData;

    public function test_admin_can_approve_request_in_an_assigned_building(): void
    {
        $admin = $this->makeUser('admin');
        $student = $this->makeUser('student');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $request = $this->makeRoomRequest($student, $this->makeRoom($building));

        $this->actingAs($admin)->patch(route('admin.requests.update-status', $request), [
            'status' => 'approved',
        ])->assertRedirect(route('admin.requests.show', $request))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('room_requests', [
            'id' => $request->id,
            'status' => 'approved',
            'reviewed_by' => $admin->id,
        ]);
    }

    public function test_admin_can_reject_request_with_feedback(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $request = $this->makeRoomRequest(
            $this->makeUser('student'),
            $this->makeRoom($building)
        );

        $this->actingAs($admin)->patch(route('admin.requests.update-status', $request), [
            'status' => 'rejected',
            'admin_feedback' => 'Jadwal kegiatan tidak dapat disetujui.',
        ])->assertRedirect(route('admin.requests.show', $request));

        $this->assertDatabaseHas('room_requests', [
            'id' => $request->id,
            'status' => 'rejected',
            'admin_feedback' => 'Jadwal kegiatan tidak dapat disetujui.',
            'reviewed_by' => $admin->id,
        ]);
    }

    public function test_rejection_requires_feedback(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $request = $this->makeRoomRequest(
            $this->makeUser('student'),
            $this->makeRoom($building)
        );

        $this->actingAs($admin)
            ->from(route('admin.requests.show', $request))
            ->patch(route('admin.requests.update-status', $request), [
                'status' => 'rejected',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('admin_feedback');

        $this->assertDatabaseHas('room_requests', [
            'id' => $request->id,
            'status' => 'pending',
        ]);
    }

    public function test_admin_cannot_review_request_from_unassigned_building(): void
    {
        $admin = $this->makeUser('admin');
        $request = $this->makeRoomRequest(
            $this->makeUser('student'),
            $this->makeRoom($this->makeBuilding())
        );

        $this->actingAs($admin)
            ->patch(route('admin.requests.update-status', $request), [
                'status' => 'approved',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('room_requests', [
            'id' => $request->id,
            'status' => 'pending',
        ]);
    }

    public function test_admin_cannot_approve_request_that_conflicts_with_academic_schedule(): void
    {
        $admin = $this->makeUser('admin');
        $student = $this->makeUser('student');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $room = $this->makeRoom($building);
        $request = $this->makeRoomRequest($student, $room, [
            'start_time' => '09:00',
            'end_time' => '10:30',
        ]);

        $this->makeRoomSchedule($room, $this->makeSchoolClass(), [
            'start_date' => $request->date->toDateString(),
            'end_date' => $request->date->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.requests.update-status', $request), [
                'status' => 'approved',
            ])
            ->assertRedirect(route('admin.requests.show', $request))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('room_requests', [
            'id' => $request->id,
            'status' => 'pending',
        ]);
    }

    public function test_admin_cannot_approve_request_that_overlaps_another_approved_request(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $room = $this->makeRoom($building);
        $date = now()->addDays(7)->toDateString();

        $this->makeRoomRequest($this->makeUser('student'), $room, [
            'date' => $date,
            'start_time' => '09:00',
            'end_time' => '10:30',
            'status' => 'approved',
        ]);

        $requestToApprove = $this->makeRoomRequest($this->makeUser('student'), $room, [
            'date' => $date,
            'start_time' => '10:00',
            'end_time' => '11:00',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.requests.update-status', $requestToApprove), [
                'status' => 'approved',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('room_requests', [
            'id' => $requestToApprove->id,
            'status' => 'pending',
        ]);
    }

    public function test_admin_cannot_process_a_request_twice(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $request = $this->makeRoomRequest(
            $this->makeUser('student'),
            $this->makeRoom($building),
            ['status' => 'rejected']
        );

        $this->actingAs($admin)
            ->patch(route('admin.requests.update-status', $request), [
                'status' => 'approved',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('room_requests', [
            'id' => $request->id,
            'status' => 'rejected',
        ]);
    }

    public function test_admin_request_list_only_contains_assigned_buildings(): void
    {
        $admin = $this->makeUser('admin');
        $assigned = $this->makeBuilding(['building' => 'Gedung Ditugaskan']);
        $unassigned = $this->makeBuilding(['building' => 'Gedung Rahasia']);
        $this->assignBuilding($admin, $assigned);

        $this->makeRoomRequest($this->makeUser('student'), $this->makeRoom($assigned), [
            'reason' => 'REQUEST_DARI_GEDUNG_ADMIN',
        ]);
        $this->makeRoomRequest($this->makeUser('student'), $this->makeRoom($unassigned), [
            'reason' => 'REQUEST_DARI_GEDUNG_LAIN',
        ]);

        $this->actingAs($admin)->get(route('admin.requests.index'))
            ->assertOk()
            ->assertSee('REQUEST_DARI_GEDUNG_ADMIN')
            ->assertDontSee('REQUEST_DARI_GEDUNG_LAIN');
    }
}
