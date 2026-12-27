<?php

namespace Tests\Feature;

use App\Models\Admin\Team\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamMemberPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_previews_and_public_team_cards_share_the_webns_backdrop(): void
    {
        $member = TeamMember::create([
            'name' => 'Sample Member',
            'designation' => 'Executive',
            'department' => 'Digital Marketing',
            'status' => 'active',
            'image' => 'company/images/section/team/portrait.png',
        ]);

        $background = 'company/images/footer/icons/favicon.png';
        $this->assertFileExists(public_path($background));
        $this->actingAs(User::factory()->create());
        $this->get(route('team-members.create'))->assertOk()
            ->assertSee('memberImagePreview')->assertSee($background);

        foreach ([route('team-members.edit', $member), route('team-members.index'), route('about')] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $document = new \DOMDocument;
            $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
            $photo = (new \DOMXPath($document))->query('//img[contains(@src,"portrait.png")]')->item(0);
            $this->assertNotNull($photo);
            $this->assertStringContainsString($background, $photo->getAttribute('style'));
        }
    }
}
