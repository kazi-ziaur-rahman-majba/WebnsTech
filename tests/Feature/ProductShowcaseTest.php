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
        $this->get(route('admin.product-landing.index'))->assertOk()->assertSee('11 / 11')->assertSee('9 / 9');
        foreach (Software::all() as $software) {
            $vat = $software->short_name === 'VATBangla';
            $url = route('home.product.landing', $software->software_slug);
            $this->get(route('home.software.single', $software->software_slug))->assertRedirect($url);
            $this->get($url)->assertOk()->assertSee($vat ? 'Output VAT' : 'orion-group.png')
                ->assertDontSee($vat ? 'orion-group.png' : 'Output VAT')->assertDontSee('Management Dashboard');
            $this->get(route('admin.product-landing.edit', $software))->assertOk()
                ->assertDontSee('sections[demo]', false)->assertDontSee('Demo form')
                ->assertSee($vat ? 'sections[dashboard][chart][0][value]' : 'uploads[clients][0]', false);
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
                ->assertSee($product->short_name === 'VATBangla' ? '18.4 L' : 'orion-group.png');
        }
    }

    public function test_dashboard_edits_and_visibility_survive_reseeding(): void
    {
        $this->actingAs(User::factory()->create());
        $software = Software::where('short_name', 'VATBangla')->firstOrFail();
        $landing = ProductLandingPage::where('software_id', $software->id)->firstOrFail();
        $sections = $this->formData($landing);
        $sections['dashboard']['items'][0]['value'] = 'Updated amount';
        $sections['deployment']['is_active'] = '0';
        $sections['modules']['items'][0]['cat'] = 'Rates';
        $url = route('admin.product-landing.update', $software);
        $this->post($url, ['is_active' => 1, 'sections' => $sections])->assertSessionHasNoErrors();
        $this->seed(ProductShowcaseSeeder::class);
        $this->assertDatabaseCount('product_landing_pages', 2);
        $this->get('/'.$software->software_slug)->assertOk()->assertSee('Updated amount')->assertSee('data-filter="Rates"', false)
            ->assertDontSee('Choose where to host VATBangla');
        $this->post($url, ['sections' => $sections])->assertSessionHasNoErrors();
        $this->get('/'.$software->software_slug)->assertNotFound();
        $this->get('/')->assertOk()->assertDontSee('data-name="VATBangla', false);
        $this->get(route('home.product'))->assertOk()->assertDontSee('id="vat-management-system-vatbangla"', false)
            ->assertSee('href="'.route('home.product.landing', 'steps-etender').'" aria-label="Read more about Steps eTender"', false);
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
        $this->get('/steps-etender')->assertOk()->assertDontSee('orion-group.png');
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
