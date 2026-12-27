<?php

namespace Tests\Feature;

use App\Models\Admin\Software\Software;
use App\Models\User;
use Database\Seeders\VatBanglaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VatBanglaSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_add_missing_vatbangla_to_the_thirteen_existing_rows_once(): void
    {
        $user = User::factory()->create();
        $user->permission = json_encode(['software_all' => ['softwares' => [
            'software_manage' => 'software_manage', 'software_create' => 'software_create',
            'software_edit' => 'software_edit', 'software_status' => 'software_status',
        ]]]);
        $cards = json_decode(file_get_contents(database_path('seeders/software-cards.json')), true, flags: JSON_THROW_ON_ERROR);
        foreach ($cards as $card) {
            if ($card['short_name'] !== 'VATBangla') {
                Software::forceCreate($card);
            }
        }
        $this->actingAs($user)->get(route('software.index'))->assertOk()
            ->assertSee('Manage Software (13)')->assertSee('Add VATBangla');
        $this->assertDatabaseCount('software', 13);

        $url = route('software.index', ['q' => 'VATBangla']);
        $this->post(route('software.store'), ['restore_default' => 'vatbangla'])->assertRedirect($url);
        $vat = Software::where('short_name', 'VATBangla')->sole();
        $this->assertStringContainsString('VATBangla', $vat->description);
        $this->get($url)->assertOk()->assertSee('Manage Software (14)')->assertDontSee('Add VATBangla')
            ->assertSee('id="software-'.$vat->id.'"', false)
            ->assertSee(route('software.edit', [$vat->software_slug, 'record' => $vat->id]))
            ->assertSee(route('change.status.software', $vat->id));

        $vat->status = 'inActive';
        $vat->description = 'Edited details';
        $vat->save();
        $this->post(route('software.store'), ['restore_default' => 'vatbangla'])->assertRedirect($url);
        $this->assertDatabaseCount('software', 14);
        $this->assertSame('inActive', $vat->refresh()->status);
        $this->assertSame('Edited details', $vat->description);
        $this->get(route('software.index'))->assertOk()->assertSee('VATBangla')->assertSee('InActive')->assertDontSee('Add VATBangla');
    }

    public function test_manage_only_users_cannot_restore_a_product(): void
    {
        $user = User::factory()->create();
        $user->permission = json_encode(['software_all' => ['softwares' => ['software_manage' => 'software_manage']]]);
        $this->actingAs($user)->get(route('software.index'))->assertOk()->assertDontSee('Add VATBangla');
        $this->post(route('software.store'), ['restore_default' => 'vatbangla'])->assertForbidden();
        $this->assertDatabaseCount('software', 0);
    }

    public function test_vatbangla_alone_is_seeded_and_editable_in_manage_software(): void
    {
        $this->seed(VatBanglaSeeder::class);
        $this->seed(VatBanglaSeeder::class);
        $vat = Software::sole();
        $this->assertSame('VATBangla', $vat->short_name);
        $this->assertStringContainsString('VATBangla', $vat->description);
        $this->assertSame('ReceiptText', $vat->home_card['icon']);
        $this->assertDatabaseCount('product_landing_pages', 1);
        $this->assertSame('company/images/vatbangla/hero.png', $vat->landingPage->sections['hero']['banner_image']);

        $user = User::factory()->create();
        $user->permission = json_encode(['software_all' => ['softwares' => [
            'software_manage' => 'software_manage', 'software_edit' => 'software_edit',
        ]]]);
        $edit = route('software.edit', [$vat->software_slug, 'record' => $vat->id]);
        $this->actingAs($user)->get(route('software.index'))->assertOk()
            ->assertSee('VAT Management System (VATBangla)')->assertSee($edit)->assertSee('pageLength: 25');
        $this->get($edit)->assertOk()->assertSee('VATBangla')->assertSee($vat->feature_one);
    }

    public function test_reseeding_repairs_missing_details_and_preserves_the_original_and_admin_edits(): void
    {
        $vat = Software::forceCreate(array_replace(VatBanglaSeeder::fields(), [
            'software_slug' => 'custom-vat', 'description' => null, 'home_card' => null,
            'short_description' => 'Edited summary', 'status' => 'inActive',
        ]));
        $this->seed(VatBanglaSeeder::class);
        $vat->refresh();
        $this->assertStringContainsString('VATBangla', $vat->description);
        $this->assertSame('ReceiptText', $vat->home_card['icon']);
        $vat->description = '<p>Edited details</p>';
        $vat->home_card = ['title' => 'Edited title'];
        $vat->save();
        $vat->landingPage->update(['is_active' => false, 'sections' => ['hero' => ['title' => 'Edited hero']]]);

        $this->seed(VatBanglaSeeder::class);
        $this->assertSame($vat->id, Software::sole()->id);
        $this->assertSame('custom-vat', $vat->refresh()->software_slug);
        $this->assertSame('inActive', $vat->status);
        $this->assertSame('Edited summary', $vat->short_description);
        $this->assertSame('<p>Edited details</p>', $vat->description);
        $this->assertSame('Edited title', $vat->home_card['title']);
        $this->assertFalse($vat->landingPage->is_active);
        $this->assertSame('Edited hero', $vat->landingPage->sections['hero']['title']);
    }
}
