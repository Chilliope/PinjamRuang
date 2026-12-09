<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CreatesPinjamRuangData;
use Tests\TestCase;

class AdminRoomManagementTest extends TestCase
{
    use RefreshDatabase;
    use CreatesPinjamRuangData;

    public function test_admin_can_create_room_in_assigned_building(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);

        $this->actingAs($admin)->post(route('admin.rooms.store'), [
            'room' => 'Lab Komputer 1',
            'building_id' => $building->id,
        ])->assertRedirect(route('admin.rooms.index'));

        $this->assertDatabaseHas('rooms', [
            'room' => 'Lab Komputer 1',
            'building_id' => $building->id,
        ]);
    }

    public function test_admin_cannot_create_room_in_unassigned_building(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();

        $this->actingAs($admin)
            ->from(route('admin.rooms.create'))
            ->post(route('admin.rooms.store'), [
                'room' => 'Ruang Terlarang',
                'building_id' => $building->id,
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('building_id');

        $this->assertDatabaseMissing('rooms', ['room' => 'Ruang Terlarang']);
    }

    public function test_admin_cannot_open_room_from_unassigned_building(): void
    {
        $admin = $this->makeUser('admin');
        $room = $this->makeRoom($this->makeBuilding());

        $this->actingAs($admin)->get(route('admin.rooms.edit', $room))->assertForbidden();
    }

    public function test_admin_cannot_delete_room_with_request_history(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $room = $this->makeRoom($building);
        $this->makeRoomRequest($this->makeUser('student'), $room);

        $this->actingAs($admin)
            ->delete(route('admin.rooms.destroy', $room))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('rooms', ['id' => $room->id]);
    }

    public function test_admin_cannot_delete_room_with_academic_schedule(): void
    {
        $admin = $this->makeUser('admin');
        $building = $this->makeBuilding();
        $this->assignBuilding($admin, $building);
        $room = $this->makeRoom($building);
        $this->makeRoomSchedule($room, $this->makeSchoolClass());

        $this->actingAs($admin)
            ->delete(route('admin.rooms.destroy', $room))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('rooms', ['id' => $room->id]);
    }

    public function test_admin_cannot_delete_room_from_unassigned_building(): void
    {
        $admin = $this->makeUser('admin');
        $room = $this->makeRoom($this->makeBuilding());

        $this->actingAs($admin)->delete(route('admin.rooms.destroy', $room))->assertForbidden();
        $this->assertDatabaseHas('rooms', ['id' => $room->id]);
    }
}
