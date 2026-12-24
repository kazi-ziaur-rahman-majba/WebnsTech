<?php

namespace Tests\Feature;

use App\Models\Admin\Career\CareerDepartment;
use App\Models\Admin\Career\CareerJobApplication;
use App\Models\Admin\Client\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CareerAndClientTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_job_accepts_a_private_resume_and_preserves_the_phone_number(): void
    {
        Storage::fake('resumes');
        $department = CareerDepartment::createCareerDepartment((object) ['name' => 'Product Team']);
        $this->assertSame('product-team', $department->slug);
        $role = DB::table('career_designations')->insertGetId([
            'career_department_id' => $department->id, 'prefix_id' => 'DEV', 'name' => 'Developer',
        ]);
        $job = [
            'career_department_id' => $department->id, 'career_designation_id' => $role,
            'prefix_id' => 'DEV', 'job_title' => 'Developer', 'slug_job_title' => 'developer',
            'job_type' => 'Full time', 'experience' => '2 years', 'vacancy' => '2',
            'location' => 'Dhaka', 'salary' => 'Negotiable',
            'job_description' => '<p><b>About the Role:</b></p><p>Develop <strong>apps</strong> for clients.</p>',
            'deadline' => today()->addMonth(), 'created_at' => now(),
        ];
        $id = DB::table('career_job_posts')->insertGetId($job);
        foreach (range(0, 9) as $number) {
            DB::table('career_job_posts')->insert(array_replace($job, [
                'status' => 'Draft', 'slug_job_title' => $number ? 'draft-'.$number : 'draft', 'created_at' => now()->addDay(),
            ]));
        }
        $this->get('/career')->assertOk()->assertViewHas('jobs', fn ($jobs) => $jobs->total() === 1);
        $this->get('/career/detail/draft')->assertNotFound();
        $this->get('/career/detail/developer')->assertOk()
            ->assertSee('Product Team')
            ->assertSee('2 years')
            ->assertSee('<h2>About the Role</h2>', false)
            ->assertSee('<p>Develop <strong>apps</strong> for clients.</p>', false)
            ->assertSee(route('career.job.application', 'developer'));
        $this->get('/career/job/application/draft')->assertNotFound();
        $this->get('/career/job/application/developer')->assertOk();
        $fields = [
            'career_job_post_id' => $id, 'full_name' => 'Sample Applicant', 'number' => '01700000000',
            'email' => 'applicant@example.org', 'expected_salary' => '40000',
        ];
        $this->post(route('career.job.application.store'), $fields)->assertSessionHasErrors('resume');
        $this->post(route('career.job.application.store'), $fields + [
            'resume' => UploadedFile::fake()->create('sample.pdf', 25, 'application/pdf'),
        ])->assertSessionHasNoErrors()->assertRedirect();

        $application = CareerJobApplication::sole();
        $this->assertSame('DEV', $application->prefix_id);
        $this->assertSame('01700000000', $application->number);
        Storage::disk('resumes')->assertExists($application->resume);
        $url = route('career-job-application.resume', ['application' => $application, 'download' => 1]);
        $staff = User::factory()->create();
        $this->actingAs($staff)->get($url)->assertForbidden();
        $staff->permission = json_encode(['career_all' => ['job_application_all' => ['job_application_detail' => 'job_application_detail']]]);
        $this->actingAs($staff)->get($url)->assertDownload('resume-'.$application->id.'.pdf');
        $application->delete();
        Storage::disk('resumes')->assertMissing($application->resume);
    }

    public function test_legacy_copy_requires_explicit_apply_and_keeps_original(): void
    {
        $disk = Storage::fake('resumes');
        $this->app->usePublicPath($disk->path('test-public'));
        $source = 'admin/pdf/career/example.pdf';
        $disk->put('test-public/'.$source, "%PDF-1.4\n%%EOF\n");
        $application = CareerJobApplication::create([
            'career_job_post_id' => 1, 'prefix_id' => 'A', 'full_name' => 'Sample',
            'email' => 'example@example.org', 'number' => '01700000000', 'expected_salary' => 'Test',
            'cover_letter' => '', 'resume' => $source,
        ]);
        $this->artisan('career:copy-resumes')->assertSuccessful();
        $this->assertSame($source, $application->refresh()->resume);
        $this->artisan('career:copy-resumes --apply')->assertSuccessful();
        $this->assertStringStartsWith('applications/', $application->refresh()->resume);
        $this->assertSame($disk->get('test-public/'.$source), $disk->get($application->resume));
        $this->artisan('career:copy-resumes --apply')->assertSuccessful();
        $this->assertCount(1, $disk->files('applications'));
    }

    public function test_client_forms_persist_update_and_remove_a_logo(): void
    {
        Storage::fake('public');
        $staff = User::factory()->create();
        $this->actingAs($staff)->get(route('client.index'))->assertForbidden();
        $admin = User::factory()->create([
            'permission' => json_encode(['users_all' => ['employ_all' => ['employ_permission' => 'employ_permission']]]),
        ]);
        $this->actingAs($admin)->patch(route('permission.update', $staff), [
            'permission' => ['clients_all' => ['client_manage' => 'client_manage']],
        ])->assertSessionHasNoErrors();
        $this->actingAs($staff->refresh());
        $category = DB::table('client_categories')->insertGetId(['name' => 'IT', 'client_cat' => 'it']);
        $this->get(route('client.create'))->assertOk()->assertSee('Add client');
        $fields = [
            'client_category_id' => $category, 'company_name' => 'Example Client',
            'website_url' => 'https://example.org', 'company_logo_alt' => 'Company logo',
            'description' => 'Test company', 'status' => 'Draft',
        ];
        $this->post(route('client.store'), $fields + ['company_logo' => UploadedFile::fake()->image('logo.png')])
            ->assertSessionHasNoErrors()->assertRedirect(route('client.index'));
        $client = Client::sole();
        $logo = $client->company_logo;
        Storage::disk('public')->assertExists($logo);
        $this->assertSame('IT', $client->category->name);
        $this->get(route('client.index'))->assertOk()->assertSee('Example Client');
        $this->get(route('client.show', $client))->assertOk()->assertSee('Example Client');
        $this->get(route('client.edit', $client))->assertOk();
        $fields['company_name'] = 'Updated client';
        $this->put(route('client.update', $client), $fields)->assertSessionHasNoErrors();
        $this->assertSame('Updated client', $client->refresh()->company_name);
        $this->assertSame($logo, $client->company_logo);
        $this->patch(route('change.status.client', $client))->assertRedirect();
        $this->assertSame('Publish', $client->refresh()->status);
        $this->delete(route('client.destroy', $client))->assertRedirect();
        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
        Storage::disk('public')->assertMissing($logo);
    }
}
