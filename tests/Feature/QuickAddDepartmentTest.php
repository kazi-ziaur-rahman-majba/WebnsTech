<?php

namespace Tests\Feature;

use App\Models\Admin\Team\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickAddDepartmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_forms_can_add_a_department_without_submitting_member_details(): void
    {
        $this->actingAs(User::factory()->create());
        $member = TeamMember::create([
            'name' => 'Sample Member',
            'designation' => 'Software Engineer',
            'department' => 'Software Development',
        ]);

        foreach ([route('team-members.create'), route('team-members.edit', $member)] as $page) {
            $this->get($page)->assertOk()
                ->assertSee('aria-controls="quickAddDeptModal"', false)
                ->assertSee('<dialog id="quickAddDeptModal"', false)
                ->assertSee('action="'.route('team-departments.store', [], false).'"', false);
        }

        $url = route('team-departments.store');
        $fields = ['name' => 'Customer Support', 'subtitle' => 'Support team'];
        $this->post($url, $fields, ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('department.name', $fields['name'])
            ->assertJsonPath('department.status', 'active');
        $this->assertDatabaseHas('team_departments', $fields);
        $this->post($url, $fields, ['Accept' => 'application/json'])
            ->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->assertDatabaseCount('team_members', 1);
        $this->assertSame('Software Development', $member->refresh()->department);
    }

    public function test_quick_added_departments_are_saved_when_creating_and_editing_a_member(): void
    {
        $this->actingAs(User::factory()->create());
        $details = ['name' => 'Sample Member', 'designation' => 'Engineer'];

        $first = $this->post(route('team-departments.store'), ['name' => 'Support'], ['Accept' => 'application/json'])
            ->assertCreated()->json('department.name');
        $this->post(route('team-members.store'), $details + ['department' => $first])
            ->assertRedirect(route('team-members.index'));
        $member = TeamMember::sole();
        $this->assertSame('Support', $member->department);

        $second = $this->post(route('team-departments.store'), ['name' => 'QA'], ['Accept' => 'application/json'])
            ->assertCreated()->json('department.name');
        $this->put(route('team-members.update', $member), $details + ['department' => $second])
            ->assertRedirect(route('team-members.index'));
        $this->assertSame('QA', $member->refresh()->department);
        $this->get(route('team-members.edit', $member))->assertOk()
            ->assertSee('value="QA" selected', false);
    }
}
