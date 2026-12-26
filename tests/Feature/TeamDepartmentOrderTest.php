<?php

namespace Tests\Feature;

use App\Models\Admin\Team\TeamDepartment;
use App\Models\Admin\Team\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamDepartmentOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_about_page_share_department_order(): void
    {
        $departments = ['Business Development', 'Software Development', 'Digital Marketing'];
        foreach ($departments as $index => $department) {
            $member = TeamMember::create([
                'name' => 'Member '.$index,
                'department' => $department,
                'designation' => 'Engineer',
                'sort_order' => 3 - $index,
            ]);
        }

        $this->actingAs(User::factory()->create());
        $this->get(route('team-members.create'))->assertOk()->assertSeeInOrder($departments);
        $this->get(route('team-members.edit', $member))->assertOk()->assertSeeInOrder($departments);
        $this->get(route('team-members.index'))->assertOk()
            ->assertViewHas('departments', fn ($rows) => $rows->pluck('name')->slice(2, 3)->values()->all() === $departments)
            ->assertSeeInOrder(['Member 0', 'Member 1', 'Member 2']);

        $this->get(route('about'))->assertOk()->assertSeeInOrder(['Member 0', 'Member 1', 'Member 2']);
        TeamDepartment::where('slug', 'digital-marketing')->update(['sort_order' => 0]);
        $this->get(route('about'))->assertOk()->assertSeeInOrder(['Member 2', 'Member 0', 'Member 1']);
    }
}
