<?php

namespace Tests\Feature;

use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\Software;
use App\Models\User;
use Database\Seeders\ProductShowcaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProductShowcaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProductShowcaseSeeder::class);
    }

    public function test_products_have_independent_content_and_admin_controls(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.product-landing.index'))->assertOk()->assertSee('10 / 10')->assertSee('9 / 9');
        foreach (Software::all() as $software) {
            $vat = $software->short_name === 'VATBangla';
            $url = route('home.product.landing', $software->software_slug);
            $this->get(route('home.software.single', $software->software_slug))->assertRedirect($url);
            $this->get($url)->assertOk()->assertSee($vat ? 'vatbangla/hero.png' : 'orion-group.png')
                ->assertDontSee($vat ? 'orion-group.png' : 'vatbangla/hero.png')->assertDontSee('Management Dashboard');
            $this->get(route('admin.product-landing.edit', $software))->assertOk()
                ->assertSee('name="hero_icon_image"', false)
                ->assertDontSee('sections[demo]', false)->assertDontSee('Demo form')
                ->assertDontSee('sections[dashboard]', false)
                ->assertSee($vat ? 'hero_banner_image' : 'uploads[clients][0]', false);
        }
    }

    public function test_rendered_editor_fields_round_trip_for_both_products(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (Software::all() as $product) {
            $html = $this->get(route('admin.product-landing.edit', $product))->assertOk()->getContent();
            $document = new \DOMDocument;
            $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new \DOMXPath($document);
            $pairs = [];
            foreach ($xpath->query('//*[starts-with(@name,"sections[") and not(ancestor::template)]') as $input) {
                $value = $input->tagName === 'textarea' ? $input->textContent : $input->getAttribute('value');
                $pairs[] = urlencode($input->getAttribute('name')).'='.urlencode($value);
            }
            parse_str(implode('&', $pairs), $form);
            $form['is_active'] = 1;
            $form['sections']['hero']['title'] = 'New heading for '.$product->short_name;
            $this->post(route('admin.product-landing.update', $product), $form)->assertSessionHasNoErrors();
            $this->get('/'.$product->software_slug)->assertOk()->assertSee('New heading for '.$product->short_name)
                ->assertSee($product->short_name === 'VATBangla' ? 'vatbangla/hero.png' : 'orion-group.png');
        }
    }

    public function test_existing_vat_page_uses_one_replaceable_hero_image(): void
    {
        $this->actingAs(User::factory()->create());
        $software = Software::where('short_name', 'VATBangla')->sole();
        $landing = ProductLandingPage::where('software_id', $software->id)->sole();
        $legacy = $landing->sections;
        $legacy['hero']['banner_image'] = null;
        $legacy['dashboard'] = ['is_active' => true, 'title' => 'VAT dashboard'];
        $landing->update(['sections' => $legacy]);

        $public = route('home.product.landing', $software->software_slug);
        $save = route('admin.product-landing.update', $software);
        $this->get($public)->assertOk()->assertSee('vatbangla/hero.png')->assertDontSee('VAT dashboard');
        $this->get(route('admin.product-landing.edit', $software))->assertOk()
            ->assertSee('vatbangla/hero.png')->assertDontSee('sections[dashboard]', false);
        $sections = $this->formData($landing);
        unset($sections['dashboard'], $sections['hero']['banner_image']);
        $sections['hero']['title'] = 'Custom VAT title';
        $form = ['is_active' => 1, 'sections' => $sections];
        $this->post($save, $form + ['hero_banner_image' => UploadedFile::fake()->image('hero.png')])
            ->assertSessionHasNoErrors();
        $saved = $landing->refresh()->sections;
        $this->assertArrayNotHasKey('dashboard', $saved);
        $image = $saved['hero']['banner_image'];
        $this->assertFileExists(public_path($image));
        $this->get($public)->assertOk()->assertSee('Custom VAT title')->assertSee($image)->assertDontSee('vatbangla/hero.png');
        $this->post($save, $form + ['remove_hero_banner_image' => 1])->assertSessionHasNoErrors();
        $this->assertFileDoesNotExist(public_path($image));
        $this->assertFileExists(public_path('company/images/vatbangla/hero.png'));
        $this->get($public)->assertOk()->assertSee('Custom VAT title')->assertDontSee('pl-hero-banner')
            ->assertDontSee('Management Dashboard');
    }

    public function test_uploaded_hero_icon_can_be_replaced_and_removed_without_changing_the_banner(): void
    {
        $this->actingAs(User::factory()->create());
        $software = Software::where('short_name', 'VATBangla')->sole();
        $landing = ProductLandingPage::where('software_id', $software->id)->sole();
        $save = route('admin.product-landing.update', $software);
        $public = route('home.product.landing', $software->software_slug);
        $form = ['is_active' => 1, 'sections' => $this->formData($landing)];
        $form['sections']['hero']['icon'] = 'fa-solid fa-star';

        $this->post($save, $form + ['hero_icon_image' => UploadedFile::fake()->image('icon.png', 64, 64)])
            ->assertSessionHasNoErrors();
        $icon = $landing->refresh()->sections['hero']['icon_image'];
        $this->assertFileExists(public_path($icon));
        $this->get(route('admin.product-landing.edit', $software))->assertOk()
            ->assertSee($icon)->assertSee('remove_hero_icon_image')->assertSee('fa-solid fa-star');
        $this->get($public)->assertOk()->assertSee($icon)->assertDontSee('fa-solid fa-star')
            ->assertSee('vatbangla/hero.png');

        $this->post($save, $form)->assertSessionHasNoErrors();
        $this->assertSame($icon, $landing->refresh()->sections['hero']['icon_image']);
        foreach ([UploadedFile::fake()->create('invalid.txt'), UploadedFile::fake()->image('large.png')->size(2049)] as $invalid) {
            $this->post($save, $form + ['hero_icon_image' => $invalid])->assertSessionHasErrors('hero_icon_image');
        }
        $this->assertFileExists(public_path($icon));

        $this->post($save, $form + ['hero_icon_image' => UploadedFile::fake()->image('new.jpg')])
            ->assertSessionHasNoErrors();
        $replacement = $landing->refresh()->sections['hero']['icon_image'];
        $this->assertFileDoesNotExist(public_path($icon));
        $this->assertFileExists(public_path($replacement));
        $this->post($save, $form + ['remove_hero_icon_image' => 1])->assertSessionHasNoErrors();
        $this->assertFileDoesNotExist(public_path($replacement));
        $this->get($public)->assertOk()->assertDontSee($replacement)->assertSee('fa-solid fa-star')
            ->assertSee('vatbangla/hero.png');
    }

    public function test_hero_edits_and_visibility_survive_reseeding(): void
    {
        $this->actingAs(User::factory()->create());
        $software = Software::where('short_name', 'VATBangla')->firstOrFail();
        $landing = ProductLandingPage::where('software_id', $software->id)->firstOrFail();
        $sections = $this->formData($landing);
        $sections['hero']['title'] = 'Updated heading';
        $sections['deployment']['is_active'] = '0';
        $sections['modules']['items'][0]['cat'] = 'Rates';
        $url = route('admin.product-landing.update', $software);
        $this->post($url, ['is_active' => 1, 'sections' => $sections])->assertSessionHasNoErrors();
        $this->seed(ProductShowcaseSeeder::class);
        $this->assertDatabaseCount('product_landing_pages', 2);
        $this->get('/'.$software->software_slug)->assertOk()->assertSee('Updated heading')->assertSee('data-filter="Rates"', false)
            ->assertDontSee('Choose where to host VATBangla');
        $this->post($url, ['sections' => $sections])->assertSessionHasNoErrors();
        $this->get('/'.$software->software_slug)->assertNotFound();
        $this->get('/')->assertOk()->assertDontSee('data-name="VATBangla', false);
        $this->get(route('home.product'))->assertOk()->assertDontSee('id="vat-management-system-vatbangla"', false)
            ->assertSee('href="'.route('home.product.landing', 'steps-etender').'" aria-label="Read more about Steps eTender"', false);
    }

    public function test_software_menu_links_directly_to_the_full_catalog(): void
    {
        $catalog = route('home.product');
        $this->get('/')->assertOk()->assertSeeInOrder([
            'class="software-menu1"', 'href="'.$catalog.'#catalog"',
            'id="software-menu"', 'view-more-btn" href="'.$catalog.'#catalog"', 'View More',
        ], false);

        $this->get($catalog)->assertOk()->assertSeeInOrder([
            'id="catalog"', 'class="pl-catalog-grid"',
        ], false)->assertSee('id="vat-management-system-vatbangla"', false)
            ->assertSee('id="steps-etender"', false);
    }

    public function test_software_details_stay_available_alongside_a_product_landing_page(): void
    {
        $vat = Software::where('short_name', 'VATBangla')->sole();
        $vat->description = '<p>VAT reporting and filing details</p>';
        $vat->save();
        $details = route('home.software.single', $vat->software_slug);
        $landing = route('home.product.landing', $vat->software_slug);

        $this->get('/')->assertOk()->assertSee('href="'.$details.'"', false);
        $this->get(route('home.product'))->assertOk()
            ->assertSee('href="'.$details.'" aria-label="Read more about VATBangla"', false)
            ->assertSee('href="'.$landing.'"', false);
        $this->get($details)->assertOk()->assertSee('<p>VAT reporting and filing details</p>', false);
        $this->get($landing)->assertOk()->assertSee('vatbangla/hero.png');

        $vat->showcase()->update(['is_active' => false]);
        $this->get($details)->assertNotFound();
    }

    public function test_products_menu_formats_etender_like_the_other_steps_products(): void
    {
        $this->get('/steps-etender')->assertOk()->assertSeeInOrder([
            'id="product-panel"',
            'href="'.route('home.product.landing', 'steps-etender').'"',
            'aria-current="page"',
            '<span class="product-name">stepseTender</span>',
        ], false);
    }

    public function test_etender_marquee_uses_the_products_client_logos_in_admin_order(): void
    {
        $software = Software::where('short_name', 'Steps eTender')->sole();
        $clients = ProductLandingPage::where('software_id', $software->id)->sole()->sections['clients'];
        $this->assertCount(17, $clients['items']);
        $this->get('/steps-etender')->assertOk()->assertSeeInOrder([
            e($clients['title']), e($clients['subtitle']), 'class="wn-clients"',
            'aria-label="Previous clients"', 'aria-label="Next clients"', 'class="wn-logos"',
            ...array_column($clients['items'], 'image'),
        ], false);
    }

    public function test_media_rows_can_be_reordered_replaced_and_removed_without_deleting_supplied_assets(): void
    {
        $this->actingAs(User::factory()->create());
        $software = Software::where('short_name', 'Steps eTender')->firstOrFail();
        $landing = ProductLandingPage::where('software_id', $software->id)->firstOrFail();
        $url = route('admin.product-landing.update', $software);
        $sections = $this->formData($landing);
        $clients = $sections['clients']['items'];
        $sections['clients']['items'] = [1 => $clients[1], 0 => $clients[0], 100 => ['name' => 'New client']];
        $sections['screens']['items'][0]['image'] = 'invalid.png';
        $this->post($url, ['sections' => $sections, 'is_active' => 1])->assertSessionHasErrors('clients');
        $this->post($url, [
            'sections' => $sections, 'is_active' => 1,
            'uploads' => ['clients' => [0 => UploadedFile::fake()->image('replacement.png'), 100 => UploadedFile::fake()->image('new.png')]],
        ])->assertSessionHasNoErrors();
        $saved = $landing->refresh()->sections;
        $this->assertSame($clients[1]['image'], $saved['clients']['items'][0]['image']);
        $this->assertStringEndsWith('available-tenders.jpg', $saved['screens']['items'][0]['image']);
        $paths = array_column(array_slice($saved['clients']['items'], 1), 'image');
        $this->assertCount(2, $paths);
        foreach ($paths as $path) {
            $this->assertFileExists(public_path($path));
            $this->assertFileExists(base_path($path));
        }
        unset($sections['clients']['items']);
        $this->post($url, ['is_active' => 1, 'sections' => $sections])->assertSessionHasNoErrors();
        foreach ($paths as $path) {
            $this->assertFileDoesNotExist(public_path($path));
            $this->assertFileDoesNotExist(base_path($path));
        }
        $this->assertFileExists(public_path($clients[0]['image']));
        $this->get('/steps-etender')->assertOk()->assertDontSee('orion-group.png')->assertDontSee('class="wn-clients"', false);
    }

    public function test_demo_buttons_open_the_shared_form_with_the_product_selected(): void
    {
        $this->assertFalse(app('router')->has('home.product.demo'));
        foreach (Software::all() as $product) {
            $url = route('demo.request', ['product' => $product->short_name]);
            $this->get('/'.$product->software_slug)->assertOk()
                ->assertDontSee('id="demo"', false)->assertDontSee('href="#demo"', false)
                ->assertSee('href="'.$url.'"', false);
            $this->get($url)->assertOk()->assertSee('value="'.$product->short_name.'" selected', false);
        }
    }

    public function test_reseeding_removes_only_the_discontinued_form_settings(): void
    {
        $page = ProductLandingPage::firstOrFail();
        $sections = $page->sections;
        $sections['hero']['title'] = 'Custom title';
        $page->update(['sections' => $sections + ['demo' => ['is_active' => true]]]);
        $this->seed(ProductShowcaseSeeder::class);
        $this->assertSame($sections, $page->refresh()->sections);
    }

    private function formData(ProductLandingPage $landing): array
    {
        $sections = $landing->sections;
        array_walk_recursive($sections, function (&$value) {
            $value = (string) $value;
        });

        return $sections;
    }
}
