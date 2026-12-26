<?php

namespace Tests\Feature;

use App\Models\Admin\Team\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamMemberDeletionTest extends TestCase
{
    use RefreshDatabase;

    private function member(string $name): TeamMember
    {
        return TeamMember::create([
            'name' => $name,
            'designation' => 'Software Engineer',
            'department' => 'Software Development',
        ]);
    }

    public function test_confirmation_deletes_only_the_selected_member_and_handles_a_stale_list(): void
    {
        $this->actingAs(User::factory()->create());
        $selected = $this->member('Selected');
        $other = $this->member('Other');
        $url = route('team-members.delete', $selected, false);

        $this->get(route('team-members.index'))->assertOk()
            ->assertSee('data-delete-url="'.$url.'"', false)
            ->assertSee('data-delete-method="POST"', false);

        $this->post($url)->assertRedirect(route('team-members.index'))->assertSessionHas('message');
        $this->assertModelMissing($selected);
        $this->post($url)->assertRedirect(route('team-members.index'))->assertSessionHas('error');
        $this->assertModelExists($other);
    }

    public function test_guests_and_get_requests_cannot_delete_members(): void
    {
        $member = $this->member('Selected');
        $url = route('team-members.delete', $member, false);

        $this->post($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get($url)->assertStatus(405);
        $this->assertModelExists($member);
    }

    public function test_existing_delete_form_can_be_retried_after_the_member_is_gone(): void
    {
        $this->actingAs(User::factory()->create());
        $member = $this->member('Selected');
        $url = route('team-members.destroy', $member);

        $this->post($url, ['_method' => 'DELETE'])
            ->assertRedirect(route('team-members.index'))
            ->assertSessionHas('message');
        $this->assertModelMissing($member);

        $this->post($url, ['_method' => 'DELETE'])
            ->assertRedirect(route('team-members.index'))
            ->assertSessionHas('error');
    }
}
