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
