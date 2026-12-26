<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ToastNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_errors_render_once_as_escaped_notifications(): void
    {
        $message = 'Cannot delete <Team> & "Support".';
        $response = $this->actingAs(User::factory()->create())
            ->withSession(['error' => $message])
            ->get(route('team-members.index'));

        $response->assertOk()->assertSee('class="app-toast app-toast-error" role="alert"', false)
            ->assertDontSee($message, false);
        $this->assertSame(1, substr_count($response->getContent(), e($message)));
    }

    public function test_public_success_messages_are_not_duplicated(): void
    {
        $text = 'Thank you for contacting us.';
        $response = $this->withSession(['message' => $text, 'success' => $text])->get(route('contact'));
        $response->assertOk()->assertSee('class="app-toast app-toast-success" role="status"', false);
        $this->assertSame(1, substr_count($response->getContent(), $text));
    }

    public function test_password_status_is_translated_for_the_profile_settings_page(): void
    {
        $user = User::factory()->create();
        $user->permission = json_encode(['user_profile' => ['profile_setting' => 'profile_setting']]);
        $this->actingAs($user)
            ->withSession(['status' => 'password-updated'])
            ->get(route('profile.edit'))->assertOk()->assertSee('Password updated successfully.')
            ->assertDontSee('password-updated');
    }

    public function test_quick_add_supports_dynamic_toasts(): void
    {
        $this->actingAs(User::factory()->create())->get(route('team-members.create'))->assertOk()
            ->assertSee('id="app-toast-success"', false)
            ->assertSee("new CustomEvent('app:toast'", false);
    }
}
