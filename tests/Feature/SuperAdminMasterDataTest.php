<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Support\CreatesPinjamRuangData;
use Tests\TestCase;

class SuperAdminMasterDataTest extends TestCase
{
    use RefreshDatabase;
    use CreatesPinjamRuangData;

    public function test_super_admin_can_create_and_update_building(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $major = $this->makeMajor();

        $this->actingAs($superAdmin)->post(route('super-admin.buildings.store'), [
            'building' => 'Gedung Baru',
            'major_id' => $major->id,
        ])->assertRedirect(route('super-admin.buildings.index'));

        $this->assertDatabaseHas('buildings', [
            'building' => 'Gedung Baru',
            'major_id' => $major->id,
        ]);

        $building = \App\Models\Building::where('building', 'Gedung Baru')->firstOrFail();

        $this->actingAs($superAdmin)->put(route('super-admin.buildings.update', $building), [
            'building' => 'Gedung Diperbarui',
            'major_id' => $major->id,
        ])->assertRedirect(route('super-admin.buildings.index'));

        $this->assertDatabaseHas('buildings', [
            'id' => $building->id,
            'building' => 'Gedung Diperbarui',
        ]);
    }

    public function test_super_admin_cannot_delete_building_that_still_has_rooms(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $building = $this->makeBuilding();
        $this->makeRoom($building);

        $this->actingAs($superAdmin)
            ->delete(route('super-admin.buildings.destroy', $building))
            ->assertRedirect(route('super-admin.buildings.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('buildings', ['id' => $building->id]);
    }

    public function test_super_admin_can_delete_empty_building(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $building = $this->makeBuilding();

        $this->actingAs($superAdmin)
            ->delete(route('super-admin.buildings.destroy', $building))
            ->assertRedirect(route('super-admin.buildings.index'));

        $this->assertDatabaseMissing('buildings', ['id' => $building->id]);
    }

    public function test_super_admin_can_create_room(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $building = $this->makeBuilding();

        $this->actingAs($superAdmin)->post(route('super-admin.rooms.store'), [
            'room' => 'Ruang Super Admin',
            'building_id' => $building->id,
        ])->assertRedirect(route('super-admin.rooms.index'));

        $this->assertDatabaseHas('rooms', [
            'room' => 'Ruang Super Admin',
            'building_id' => $building->id,
        ]);
    }

    public function test_super_admin_cannot_delete_room_with_schedule(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $room = $this->makeRoom($this->makeBuilding());
        $this->makeRoomSchedule($room, $this->makeSchoolClass());

        $this->actingAs($superAdmin)
            ->delete(route('super-admin.rooms.destroy', $room))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('rooms', ['id' => $room->id]);
    }

    public function test_super_admin_cannot_delete_class_used_by_room_schedule(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $class = $this->makeSchoolClass();
        $room = $this->makeRoom($this->makeBuilding());
        $this->makeRoomSchedule($room, $class);

        $this->actingAs($superAdmin)
            ->delete(route('super-admin.classes.destroy', $class))
            ->assertRedirect(route('super-admin.classes.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('classes', ['id' => $class->id]);
    }

    public function test_super_admin_can_create_student_account_with_class(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $class = $this->makeSchoolClass();

        $this->actingAs($superAdmin)->post(route('super-admin.users.store'), [
            'fullname' => 'Mahasiswa Pengujian',
            'email' => 'mahasiswa@example.test',
            'password' => 'password123',
            'role' => 'student',
            'class_id' => $class->id,
        ])->assertRedirect(route('super-admin.users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'mahasiswa@example.test',
            'role' => 'student',
            'class_id' => $class->id,
        ]);

        $this->assertTrue(Hash::check(
            'password123',
            \App\Models\User::where('email', 'mahasiswa@example.test')->firstOrFail()->password
        ));
    }

    public function test_super_admin_can_create_admin_account_assigned_to_buildings(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $building = $this->makeBuilding();

        $this->actingAs($superAdmin)->post(route('super-admin.users.store'), [
            'fullname' => 'Admin Pengujian',
            'email' => 'admin-baru@example.test',
            'password' => 'password123',
            'role' => 'admin',
            'building_ids' => [$building->id],
        ])->assertRedirect(route('super-admin.users.index'));

        $admin = \App\Models\User::where('email', 'admin-baru@example.test')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue($admin->buildings()->whereKey($building->id)->exists());
    }

    public function test_super_admin_cannot_create_student_without_class(): void
    {
        $superAdmin = $this->makeUser('super_admin');

        $this->actingAs($superAdmin)
            ->from(route('super-admin.users.create'))
            ->post(route('super-admin.users.store'), [
                'fullname' => 'Tanpa Kelas',
                'email' => 'tanpa-kelas@example.test',
                'password' => 'password123',
                'role' => 'student',
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('class_id');

        $this->assertDatabaseMissing('users', ['email' => 'tanpa-kelas@example.test']);
    }

    public function test_super_admin_cannot_delete_user_with_room_request_history(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $student = $this->makeUser('student');
        $room = $this->makeRoom($this->makeBuilding());
        $this->makeRoomRequest($student, $room);

        $this->actingAs($superAdmin)
            ->delete(route('super-admin.users.destroy', $student))
            ->assertRedirect(route('super-admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $student->id]);
    }

    public function test_super_admin_cannot_delete_another_super_admin(): void
    {
        $superAdmin = $this->makeUser('super_admin');
        $protectedAccount = $this->makeUser('super_admin');

        $this->actingAs($superAdmin)
            ->delete(route('super-admin.users.destroy', $protectedAccount))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $protectedAccount->id]);
    }
}
