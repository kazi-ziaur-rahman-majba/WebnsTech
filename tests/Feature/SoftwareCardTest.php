<?php

namespace Tests\Feature;

use App\Models\Admin\PageSeo;
use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\Software;
use App\Models\Admin\Software\SoftwareCard;
use App\Models\User;
use Database\Seeders\SoftwareCardSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SoftwareCardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $user = User::factory()->create();
        $user->permission = json_encode(['software_all' => ['softwares' => [
            'software_manage' => 'software_manage',
            'software_create' => 'software_create', 'software_edit' => 'software_edit',
        ]]]);
        $this->actingAs($user);
        $this->seed(SoftwareCardSeeder::class);
    }

    public function test_duplicate_software_does_not_replace_the_original_or_bypass_its_status(): void
    {
        $vat = Software::where('short_name', 'VATBangla')->sole();
        $vat->description = '<p>Original VAT details</p>';
        $vat->image = 'test-original-cover.png';
        $vat->logo = 'test-original-logo.png';
        $vat->save();
        $copy = $vat->replicate();
        $copy->name = 'Copy of VAT Management System';
        $copy->description = '<p>Duplicate VAT details</p>';
        $copy->save();

        $slug = $vat->software_slug;
        $catalog = $this->get(route('home.product'))->assertOk()->assertDontSee($copy->name);
        $this->assertSame(1, substr_count($catalog->getContent(), 'id="'.$slug.'"'));
        $this->assertSame(1, substr_count($catalog->getContent(), 'class="product-name">VATBangla<'));
        $this->assertSame(1, substr_count($this->get('/')->assertOk()->getContent(), 'data-name="VATBangla '));
        $this->get('/software/'.$slug)->assertOk()->assertSee('Original VAT details')->assertDontSee('Duplicate VAT details');

        $edit = route('software.edit', [$slug, 'record' => $copy->id]);
        $this->get(route('software.index'))->assertOk()->assertSee('Hidden duplicate of #'.$vat->id)->assertSee($edit);
        $this->get($edit)->assertOk()->assertSee('ID '.$copy->id)->assertSee($copy->name);
        $this->get(route('change.status.software', $vat->id))->assertRedirect();
        $this->get('/')->assertDontSee('data-name="VATBangla ', false);
        $this->get(route('home.product'))->assertDontSee($slug);
        $this->get('/software/'.$slug)->assertNotFound();
        $this->get('/'.$slug)->assertNotFound();

        $this->get(route('change.status.software', $vat->id))->assertRedirect();
        $landing = ProductLandingPage::create(['software_id' => $vat->id, 'is_active' => false]);
        $this->get(route('home.product'))->assertDontSee($slug);
        $this->get('/'.$slug)->assertNotFound();
        $landing->update(['is_active' => true]);
        $this->get('/'.$slug)->assertOk();

        $this->delete(route('software.destroy', $vat))->assertRedirect();
        $this->assertDatabaseMissing('product_landing_pages', ['id' => $landing->id]);
        $this->assertSame('inActive', $copy->refresh()->status);
        $this->get(route('home.product'))->assertDontSee($slug);
    }

    public function test_disabling_or_removing_a_duplicate_preserves_original_details_and_seo(): void
    {
        $vat = Software::where('short_name', 'VATBangla')->sole();
        $copy = $vat->replicate();
        $copy->name = 'Duplicate VAT record';
        $copy->description = null;
        $copy->save();
        $key = PageSeo::softwareKey($vat->software_slug);
        PageSeo::saveFor($key, $vat->name, 'Original VAT title', 'Original description');
        $this->get(route('change.status.software', $copy->id))->assertRedirect();
        $this->assertSame('inActive', $copy->refresh()->status);
        $this->get('/software/'.$vat->software_slug)->assertOk()->assertSee('Original VAT title');
        $this->delete(route('software.destroy', $copy))->assertRedirect();
        $this->assertDatabaseMissing('software', ['id' => $copy->id]);
        $this->get('/software/'.$vat->software_slug)->assertOk()->assertSee('Original VAT title');
        $this->assertSame('active', $vat->refresh()->status);
    }

    public function test_create_rejects_reusing_a_software_name_or_url_before_uploading_files(): void
    {
        $vat = Software::where('short_name', 'VATBangla')->sole();
        $this->post(route('software.store'), ['short_name' => 'VATBangla', 'name' => $vat->name])
            ->assertSessionHasErrors(['short_name', 'name']);
        $this->post(route('software.store'), ['short_name' => 'VAT duplicate', 'name' => 'VAT Management System VATBangla'])
            ->assertSessionHasErrors('name');
        $this->assertDatabaseCount('software', 14);
    }

    public function test_top_software_names_and_previews_link_to_the_current_details_slug(): void
    {
        $hrms = Software::where('short_name', 'Steps HRMS')->sole();
        $hrms->software_slug = 'custom-hrms';
        $hrms->description = '<p>HRMS payroll details</p>';
        $hrms->save();
        $url = route('home.software.single', 'custom-hrms');

        $this->get(route('home.product'))->assertOk()->assertSeeInOrder([
            'class="menuFilter"', 'href="'.$url.'"', 'STEPS HRMS',
            'id="software-previews"', 'read-more-btn" href="'.$url.'"',
        ], false);
        $this->get($url)->assertOk()->assertSee('HRMS payroll details');
        $hrms->status = 'inActive';
        $hrms->save();
        $this->get(route('home.product'))->assertOk()->assertDontSee($url);
        $this->get($url)->assertNotFound();
    }

    public function test_seeded_cards_keep_their_art_and_preserve_admin_edits_on_reseed(): void
    {
        $this->assertDatabaseCount('software', 14);
        $product = Software::where('short_name', 'Steps HRMS')->firstOrFail();
        $this->assertSame('Users', $product->home_card['icon']);
        $this->get('/')->assertOk()->assertSee('Enterprise Resource Planning')->assertSee('data-products aria-controls="wn-products"', false);
        $this->get(route('home.product'))->assertOk();
        $this->get(route('software.create'))->assertOk()->assertSee('Homepage software card');
        $this->get(route('software.edit', $product->software_slug))->assertOk()->assertSee('Live preview')
            ->assertSee('Upload icon')->assertSee('Upload title image');

        $card = ['title' => 'HR toolkit', 'icon' => 'Warehouse', 'title_type' => 'text',
            'button_text' => 'Explore HR', 'description' => 'For growing teams', 'order' => 20];
        $this->patch(route('software.update', $product), ['card' => $card] + $product->getAttributes())
            ->assertSessionHasNoErrors()->assertRedirect(route('software.index'));
        $this->get(route('software.index'))->assertOk()
            ->assertSee('class="app-toast app-toast-success"', false)
            ->assertSee('Software updated successfully.')
            ->assertSee('aria-label="Dismiss notification"', false);
        $this->get(route('software.index'))->assertDontSee('id="app-toasts"', false);
        $this->seed(SoftwareCardSeeder::class);
        $this->assertDatabaseCount('software', 14);
        $this->assertSame('Warehouse', $product->refresh()->home_card['icon']);
        $this->get('/')->assertOk()->assertSeeInOrder(['id="wn-products"', 'VATBangla', 'HR toolkit', 'For growing teams', 'Explore HR'], false);
        $product->status = 'inActive';
        $product->save();
        $this->get('/')->assertOk()->assertDontSee('HR toolkit');
    }

    public function test_seed_restores_missing_details_without_replacing_existing_content(): void
    {
        $this->assertDatabaseHas('home_sections', ['section_key' => 'software_header', 'title' => 'Software for every team']);
        $this->assertSame(14, Software::whereNotNull('description')->count());
        $erp = Software::where('short_name', 'Steps ERP')->firstOrFail();
        $this->assertStringContainsString('data:image/png;base64,', $erp->description);
        $original = hash('sha256', $erp->description);
        $erp->description = null;
        $erp->status = 'inActive';
        $erp->save();
        $hr = Software::where('short_name', 'Steps HRMS')->firstOrFail();
        $hr->description = '<p>Custom content</p>';
        $hr->home_card = null;
        $hr->save();

        $this->seed(SoftwareCardSeeder::class);
        $this->assertSame($original, hash('sha256', $erp->refresh()->description));
        $this->assertSame('inActive', $erp->status);
        $this->assertSame('<p>Custom content</p>', $hr->refresh()->description);
        $this->assertSame('Users', $hr->home_card['icon']);
        $this->assertDatabaseCount('software', 14);
    }

    public function test_new_software_shows_its_card_and_links_to_its_own_detail_page(): void
    {
        $fields = Software::firstOrFail()->only(['logo_alt', 'alt', 'short_description', 'feature_one', 'feature_two', 'feature_three']);
        $suffix = uniqid().'.png';
        try {
            $this->post(route('software.store'), [
                'name' => 'Workshop Manager', 'short_name' => 'Workshop',
                'logo' => UploadedFile::fake()->image('logo-'.$suffix),
                'image' => UploadedFile::fake()->image('cover-'.$suffix),
                'card' => ['icon' => 'Factory', 'title_type' => 'text', 'title' => 'Workshop tools'],
            ] + $fields)->assertSessionHasNoErrors();
            $product = Software::where('short_name', 'Workshop')->firstOrFail();
            $this->assertSame('Factory', $product->home_card['icon']);
            $this->get('/')->assertOk()->assertSee('Workshop tools')
                ->assertSee(route('home.software.single', $product->software_slug));
        } finally {
            foreach (glob(base_path('admin/images/software/*-'.$suffix)) as $path) {
                unlink($path);
            }
        }
    }

    public function test_icon_and_title_uploads_survive_editing_and_can_switch_back_to_logo_or_text(): void
    {
        $product = Software::firstOrFail();
        $product->home_card = ['icon' => 'Truck', 'title_type' => 'logo'];
        $product->save();
        $url = route('software.update', $product);
        $fields = $product->getAttributes();
        $card = [
            'icon' => 'LayoutGrid', 'title_type' => 'logo', 'title' => 'ERP wordmark',
            'icon_image' => UploadedFile::fake()->image('icon.png', 120, 120),
            'title_image' => UploadedFile::fake()->image('wordmark.jpg', 200, 50),
        ];
        $this->patch($url, ['card' => $card] + $fields)->assertSessionHasNoErrors();
        $saved = $product->refresh()->home_card;
        try {
            $this->assertSame('upload', $saved['icon']);
            $this->assertSame('Truck', $saved['preset_icon']);
            $this->assertSame('upload', $saved['title_type']);
            $this->assertSame('logo', $saved['preset_title_type']);
            $this->assertFileExists(public_path($saved['icon_image']));
            $this->assertFileExists(public_path($saved['title_image']));
            $card = ['icon' => 'upload', 'title_type' => 'upload', 'title' => 'ERP wordmark',
                'icon_image' => null, 'title_image' => null];
            $this->patch($url, ['card' => $card] + $fields)->assertSessionHasNoErrors();
            $this->get('/')->assertOk()->assertSee(asset($saved['icon_image']))->assertSee(asset($saved['title_image']))
                ->assertSee('alt="ERP wordmark"', false)->assertSee('data-name="Steps ERP ERP wordmark"', false);
            $this->get(route('software.edit', $product->software_slug))->assertOk()
                ->assertSee('id="sc-remove-icon"', false)->assertSee('data-preset="Truck"', false)
                ->assertSee('id="sc-remove-title"', false)->assertSee('data-preset="logo"', false);
            $card['icon'] = 'Truck';
            $this->patch($url, ['card' => $card] + $fields)->assertSessionHasNoErrors();
            $restored = $product->refresh()->home_card;
            $this->assertSame('Truck', $restored['icon']);
            $this->assertArrayNotHasKey('icon_image', $restored);
            $this->assertFileDoesNotExist(public_path($saved['icon_image']));
            $this->assertSame($saved['title_image'], $restored['title_image']);
            $this->assertSame('logo', $restored['preset_title_type']);
            $this->assertFileExists(public_path($saved['title_image']));
            $this->get('/')->assertOk()->assertDontSee(asset($saved['icon_image']))->assertSee(asset($saved['title_image']));
            $this->patch($url, ['card' => ['icon' => 'Truck', 'title_type' => 'logo']] + $fields)->assertSessionHasNoErrors();
            $this->get('/')->assertOk()->assertSee('class="wn-product-title" src="'.asset($product->logo).'"', false);
            $this->assertFileDoesNotExist(public_path($saved['title_image']));
        } finally {
            SoftwareCard::removeImages(SoftwareCard::images($saved));
        }
    }

    public function test_removing_a_title_image_restores_text_without_removing_the_card_icon_or_software_logo(): void
    {
        $product = Software::where('short_name', 'Steps ERP')->firstOrFail();
        $url = route('software.update', $product);
        $fields = $product->getAttributes();
        $card = ['icon' => 'upload', 'title_type' => 'upload', 'title' => 'ERP suite'];
        $this->patch($url, ['card' => $card + [
            'icon_image' => UploadedFile::fake()->image('icon.png'),
            'title_image' => UploadedFile::fake()->image('title.png'),
        ]] + $fields)->assertSessionHasNoErrors();
        $saved = $product->refresh()->home_card;
        try {
            $this->assertSame('text', $saved['preset_title_type']);
            $card['title_type'] = 'text';
            $this->patch($url, ['card' => $card] + $fields)->assertSessionHasNoErrors();
            $restored = $product->refresh()->home_card;
            $this->assertArrayNotHasKey('title_image', $restored);
            $this->assertFileDoesNotExist(public_path($saved['title_image']));
            $this->assertSame($saved['icon_image'], $restored['icon_image']);
            $this->assertFileExists(public_path($saved['icon_image']));
            $this->assertSame($fields['logo'], $product->logo);
            $this->get('/')->assertOk()->assertSee('ERP suite')->assertSee(asset($saved['icon_image']))
                ->assertDontSee(asset($saved['title_image']));
        } finally {
            $product->home_card = null;
            $product->save();
            SoftwareCard::removeImages(SoftwareCard::images($saved));
        }
    }

    public function test_existing_upload_without_a_saved_preset_restores_the_product_icon(): void
    {
        $product = Software::where('short_name', 'Steps HRMS')->firstOrFail();
        $product->home_card = ['icon' => 'upload', 'icon_image' => 'legacy.png', 'title_type' => 'logo'];
        $product->save();

        $this->get(route('software.edit', $product->software_slug))->assertOk()
            ->assertSee('data-preset="Users"', false);
    }

    public function test_missing_or_invalid_images_cannot_replace_the_saved_card(): void
    {
        $product = Software::firstOrFail();
        $saved = $product->home_card;
        $this->patch(route('software.update', $product), ['card' => [
            'icon' => 'upload', 'title_type' => 'upload', 'icon_image' => UploadedFile::fake()->create('bad.txt', 2),
        ]])->assertSessionHasErrors(['card.icon_image', 'card.title_image']);
        $this->assertSame($saved, $product->refresh()->home_card);
    }
}
