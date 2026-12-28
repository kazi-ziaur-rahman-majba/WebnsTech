<?php

namespace Tests\Feature;

use App\Models\Admin\Industry\IndustryClient;
use App\Models\Admin\Industry\IndustryFaq;
use App\Models\Admin\Industry\IndustryGroup;
use App\Models\Admin\Industry\IndustryPageSetting;
use App\Models\Admin\Industry\IndustrySolution;
use App\Models\User;
use Database\Seeders\IndustryPageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IndustryPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(IndustryPageSeeder::class);
    }

    public function test_public_industries_page_renders_seeded_content(): void
    {
        $response = $this->get(route('home.industries'));

        $response->assertOk()
            ->assertSee('Trusted by 51 organisations')
            ->assertSee('UniMed UniHealth Pharmaceuticals Ltd.')
            ->assertSee('Orion Group')
            ->assertSee('Steps eTender')
            ->assertSee('What kind of companies use Steps ERP?')
            ->assertSee('application/ld+json', false);
    }

    public function test_public_demo_request_form_saves_to_database(): void
    {
        $response = $this->postJson(route('home.industries.demo.store'), [
            'name' => 'Tanvir Ahmed',
            'phone' => '01712345678',
            'company' => 'Acme Pharma Ltd.',
            'industry' => 'Pharmaceuticals',
            'wants_reference' => 'yes',
            'message' => 'Need ERP demo for production and inventory.',
        ]);

        $response->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('demo_requests', [
            'full_name' => 'Tanvir Ahmed',
            'company_name' => 'Acme Pharma Ltd.',
            'number' => '01712345678',
            'choose_product' => 'Industry Page — Pharmaceuticals',
        ]);
    }

    public function test_admin_can_update_settings_and_crud_all_industry_entities(): void
    {
        $user = User::factory()->create();

        // 1. Settings update
        $this->actingAs($user)
            ->put(route('admin.industry.settings.update'), [
                'eyebrow' => 'Updated Eyebrow',
                'hero_title' => 'Updated Hero Title',
                'hero_subtitle' => 'Updated Hero Subtitle',
                'hero_primary_cta_label' => 'Explore Clients',
                'hero_primary_cta_url' => '#featured',
                'hero_secondary_cta_label' => 'Book Demo',
                'hero_secondary_cta_url' => '#demo',
                'featured_title' => 'Trusted Partners',
                'directory_title' => 'Client Directory',
                'groups_title' => 'Enterprise Groups',
                'solutions_title' => 'Sector Solutions',
                'faq_title' => 'FAQs',
                'cta_title' => 'Start Today',
                'stats' => [
                    ['number' => '55+', 'label' => 'organisations'],
                ],
            ])
            ->assertRedirect(route('admin.industry.index', ['tab' => 'settings']));

        $this->assertDatabaseHas('industry_page_settings', [
            'eyebrow' => 'Updated Eyebrow',
            'hero_title' => 'Updated Hero Title',
        ]);

        // 2. Client CRUD
        $this->actingAs($user)
            ->post(route('admin.industry.clients.store'), [
                'name' => 'Test Bio Pharma Ltd.',
                'short_name' => 'Test Bio',
                'sector_slug' => 'pharma',
                'website_url' => 'https://example.com',
                'is_featured' => '1',
                'is_hero_showcase' => '0',
                'sort_order' => 99,
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.industry.index', ['tab' => 'clients']));

        $client = IndustryClient::where('name', 'Test Bio Pharma Ltd.')->firstOrFail();
        $this->assertTrue($client->is_featured);

        $this->actingAs($user)
            ->put(route('admin.industry.clients.update', $client), [
                'name' => 'Test Bio Pharma Updated',
                'sector_slug' => 'hosp',
                'status' => 'active',
                'sort_order' => 100,
            ])
            ->assertRedirect(route('admin.industry.index', ['tab' => 'clients']));

        $this->assertDatabaseHas('industry_clients', [
            'id' => $client->id,
            'name' => 'Test Bio Pharma Updated',
            'sector_slug' => 'hosp',
        ]);

        $this->actingAs($user)
            ->patch(route('admin.industry.clients.toggle', $client))
            ->assertRedirect(route('admin.industry.index', ['tab' => 'clients']));
        $this->assertDatabaseHas('industry_clients', ['id' => $client->id, 'status' => 'inactive']);

        $this->actingAs($user)
            ->delete(route('admin.industry.clients.destroy', $client))
            ->assertRedirect(route('admin.industry.index', ['tab' => 'clients']));
        $this->assertDatabaseMissing('industry_clients', ['id' => $client->id]);

        // 3. Group CRUD
        $this->actingAs($user)
            ->post(route('admin.industry.groups.store'), [
                'name' => 'Test Holding Group',
                'entities_text' => "Entity One\nEntity Two",
                'sort_order' => 10,
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.industry.index', ['tab' => 'groups']));

        $group = IndustryGroup::where('name', 'Test Holding Group')->firstOrFail();
        $this->assertSame(['Entity One', 'Entity Two'], $group->entities);

        $this->actingAs($user)
            ->delete(route('admin.industry.groups.destroy', $group))
            ->assertRedirect(route('admin.industry.index', ['tab' => 'groups']));
        $this->assertDatabaseMissing('industry_groups', ['id' => $group->id]);

        // 4. Solution CRUD
        $this->actingAs($user)
            ->post(route('admin.industry.solutions.store'), [
                'badge' => 'Healthcare',
                'title' => 'Hospital ERP',
                'description' => 'Complete hospital management.',
                'url' => '/hospital-erp',
                'sort_order' => 10,
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.industry.index', ['tab' => 'solutions']));

        $solution = IndustrySolution::where('title', 'Hospital ERP')->firstOrFail();
        $this->actingAs($user)
            ->delete(route('admin.industry.solutions.destroy', $solution))
            ->assertRedirect(route('admin.industry.index', ['tab' => 'solutions']));
        $this->assertDatabaseMissing('industry_solutions', ['id' => $solution->id]);

        // 5. FAQ CRUD
        $this->actingAs($user)
            ->post(route('admin.industry.faqs.store'), [
                'question' => 'Is data migrated?',
                'answer' => 'Yes, our onboarding team handles migration.',
                'sort_order' => 10,
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.industry.index', ['tab' => 'faqs']));

        $faq = IndustryFaq::where('question', 'Is data migrated?')->firstOrFail();
        $this->actingAs($user)
            ->delete(route('admin.industry.faqs.destroy', $faq))
            ->assertRedirect(route('admin.industry.index', ['tab' => 'faqs']));
        $this->assertDatabaseMissing('industry_faqs', ['id' => $faq->id]);

        // Verify live page reflects updated settings immediately after cache clear
        $this->get(route('home.industries'))
            ->assertOk()
            ->assertSee('Updated Hero Title');

        IndustryPageSetting::query()->delete();
    }
}
