<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\Support\CreatesPinjamRuangData;
use Tests\TestCase;

class AuthenticationAndAccessTest extends TestCase
{
    use RefreshDatabase;
    use CreatesPinjamRuangData;

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        $this->get(route('student.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('super-admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_student_can_only_access_student_area(): void
    {
        $student = $this->makeUser('student');

        $this->actingAs($student)->get(route('student.dashboard'))->assertOk();
        $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($student)->get(route('super-admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_only_access_admin_area(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('student.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('super-admin.dashboard'))->assertForbidden();
    }

    public function test_super_admin_can_only_access_super_admin_area(): void
    {
        $superAdmin = $this->makeUser('super_admin');

        $this->actingAs($superAdmin)->get(route('super-admin.dashboard'))->assertOk();
        $this->actingAs($superAdmin)->get(route('student.dashboard'))->assertForbidden();
        $this->actingAs($superAdmin)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_student_login_redirects_to_student_dashboard(): void
    {
        $this->makeUser('student', [
            'email' => 'student-login@example.test',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.authenticate'), [
            'email' => 'student-login@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_invalid_login_is_rejected(): void
    {
        $this->makeUser('student', ['email' => 'invalid-login@example.test']);

        $this->from(route('login'))->post(route('login.authenticate'), [
            'email' => 'invalid-login@example.test',
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_database_session_driver_can_persist_authenticated_sessions(): void
    {
        config(['session.driver' => 'database']);

        $user = $this->makeUser('student', [
            'email' => 'database-session@example.test',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.authenticate'), [
            'email' => 'database-session@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertDatabaseHas('sessions', [
            'user_id' => $user->id,
        ]);
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        $this->makeUser('student', ['email' => 'rate-limit@example.test']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))->post(route('login.authenticate'), [
                'email' => 'rate-limit@example.test',
                'password' => 'incorrect-password',
            ])->assertRedirect(route('login'));
        }

        $this->post(route('login.authenticate'), [
            'email' => 'rate-limit@example.test',
            'password' => 'incorrect-password',
        ])->assertTooManyRequests();

        $this->assertGuest();
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $this->actingAs($this->makeUser('student'))
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
