<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_registration_is_unavailable(): void
    {
        $this->get('/register')->assertViewIs('admin.error.error');
        $this->post('/register')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_staff_can_create_an_account_without_switching_sessions(): void
    {
        $staff = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($staff)->post('/register', [
            'name' => 'New employee',
            'email' => 'new@example.org',
            'password' => 'password',
            'password_confirmation' => 'password',
            'officer_id' => 'A100',
            'address' => 'Dhaka',
            'department_id' => 1,
            'designation_id' => 1,
            'role' => 'viewer',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'new@example.org']);
        $this->assertAuthenticatedAs($staff);
    }
}
