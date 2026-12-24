<?php

namespace Tests\Feature;

use App\Models\Admin\Career\CareerDepartment;
use App\Models\Admin\Career\CareerJobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CareerPostingTest extends TestCase
{
    use RefreshDatabase;

    private array $fields;

    protected function setUp(): void
    {
        parent::setUp();
        $staff = User::factory()->create();
        $staff->permission = json_encode(['career_all' => ['job_post_all' => [
            'job_post_create' => 'job_post_create', 'job_post_edit' => 'job_post_edit',
            'job_post_manage' => 'job_post_manage', 'job_post_status' => 'job_post_status',
        ]]]);
        $this->actingAs($staff);
        $department = CareerDepartment::createCareerDepartment((object) ['name' => 'Engineering']);
        $designation = DB::table('career_designations')->insertGetId([
            'career_department_id' => $department->id, 'name' => 'Engineer', 'prefix_id' => 'ENG',
        ]);
        $this->fields = [
            'career_department_id' => $department->id, 'career_designation_id' => $designation,
            'job_title' => 'Software Engineer', 'job_type' => 'Full Time', 'experience' => '3',
            'vacancy' => '1', 'salary' => 'Negotiable', 'location' => 'Dhaka',
            'job_description' => '<p>Develop software.</p>',
            'deadline' => now('Asia/Dhaka')->addWeek()->toDateString(),
        ];
    }

    private function postJob(array $overrides = []): CareerJobPost
    {
        $this->post(route('career-job.store'), $overrides + $this->fields)
            ->assertSessionHasNoErrors()->assertRedirect()->assertSessionHas('message');

        return CareerJobPost::latest('id')->firstOrFail();
    }

    public function test_admin_can_publish_and_edit_two_posts_with_the_same_title(): void
    {
        $this->get(route('career-job.create'))->assertOk()->assertSee(route('career-job.store'));
        $first = $this->postJob();
        $second = $this->postJob(['location' => 'Khulna']);
        $this->assertSame('ENG', $second->prefix_id);
        $this->assertSame('software-engineer', $first->slug_job_title);
        $this->assertSame('software-engineer-2', $second->slug_job_title);

        $update = route('career-job.update', $second->id);
        $this->get(route('career-job.edit', Crypt::encryptString($second->id)))->assertOk()->assertSee($update);
        $this->patch($update, ['location' => 'Sylhet', 'salary' => '60000'] + $this->fields)
            ->assertSessionHasNoErrors()->assertRedirect(route('career-job.index'));
        $this->assertSame('software-engineer-2', $second->refresh()->slug_job_title);
        $this->assertSame('60000', $second->salary);
        $this->get('/career')->assertOk()->assertSee('/career/detail/software-engineer-2');
        $this->get('/career/detail/software-engineer')->assertOk()->assertSee('Dhaka')->assertDontSee('Sylhet')
            ->assertDontSee('class="cr-media"', false);
        $this->get('/career/detail/software-engineer-2')->assertOk()->assertSee('Sylhet')->assertSee('60000');
        $this->get('/career/job/application/software-engineer-2')->assertOk()
            ->assertViewHas('career_job_post', fn ($job) => $job->is($second));

        $third = $this->postJob(['job_title' => 'New Job']);
        $this->patch(route('career-job.update', $third->id), $this->fields)->assertSessionHasNoErrors();
        $this->assertSame('software-engineer-3', $third->refresh()->slug_job_title);
    }

    public function test_invalid_dates_show_validation_errors_and_do_not_change_the_job(): void
    {
        $this->from(route('career-job.create'))->post(route('career-job.store'), ['deadline' => ''] + $this->fields)
            ->assertRedirect(route('career-job.create'))->assertSessionHasErrors('deadline');
        $this->assertDatabaseCount('career_job_posts', 0);
        $this->get(route('career-job.create'))->assertSee('Please select an application deadline.')->assertSee('Software Engineer');
        $post = $this->postJob();
        $this->patch(route('career-job.update', $post->id), ['deadline' => '2027-02-30'] + $this->fields)
            ->assertSessionHasErrors('deadline');
        $this->assertSame($this->fields['deadline'], $post->refresh()->deadline);
    }

    public function test_deadline_is_inclusive_in_dhaka_and_stale_submissions_are_rejected(): void
    {
        Storage::fake('resumes');
        $this->travelTo(Carbon::parse('2026-12-24 17:59:59', 'UTC'));
        $job = $this->postJob(['deadline' => '2026-12-24']);
        $this->get('/career')->assertOk()->assertSee($job->job_title);
        $this->get('/career/detail/software-engineer')->assertOk();
        $this->get('/career/job/application/software-engineer')->assertOk();

        $this->travel(1)->second();
        $this->get('/career')->assertDontSee($job->job_title);
        $this->get('/career/detail/software-engineer')->assertNotFound();
        $this->get('/career/job/application/software-engineer')->assertNotFound();
        $this->post(route('career.job.application.store'), [
            'career_job_post_id' => $job->id, 'full_name' => 'Sample Applicant',
            'email' => 'applicant@example.org', 'number' => '01700000000', 'expected_salary' => '50000',
            'resume' => UploadedFile::fake()->create('resume.pdf', 12, 'application/pdf'),
        ])->assertSessionHasErrors('career_job_post_id');
        $this->assertDatabaseCount('career_job_applications', 0);
        $this->assertEmpty(Storage::disk('resumes')->allFiles());
    }

    public function test_changing_the_deadline_in_admin_updates_public_visibility_only_for_that_post(): void
    {
        $job = $this->postJob();
        $other = $this->postJob(['job_title' => 'Technical Lead']);
        $update = route('career-job.update', $job->id);
        $yesterday = now('Asia/Dhaka')->subDay()->toDateString();
        $this->patch($update, ['deadline' => $yesterday] + $this->fields)->assertSessionHasNoErrors();

        $this->get(route('career-job.index'))->assertOk()->assertSee($job->job_title)->assertSee('Expired');
        foreach (['/career', '/career?department=engineering'] as $url) {
            $this->get($url)->assertOk()->assertDontSee($job->job_title)->assertSee($other->job_title)
                ->assertViewHas('jobs', fn ($jobs) => $jobs->total() === 1);
        }
        $this->get(route('career.detail', $job->slug_job_title))->assertNotFound();
        $this->patch($update, $this->fields)->assertSessionHasNoErrors();
        $this->get('/career')->assertOk()->assertSee($job->job_title)->assertSee($other->job_title);
        $this->get(route('career.detail', $job->slug_job_title))->assertOk();
    }

    public function test_media_upload_display_replacement_and_removal(): void
    {
        $this->app->usePublicPath(Storage::fake('job-posters')->path(''));
        $video = ['video_url' => 'https://www.youtube.com/watch?v=6wilewRV3xQ'];
        $job = $this->postJob(['image' => UploadedFile::fake()->image('poster.jpg')] + $video);
        $original = public_path($job->image);
        $this->assertFileExists($original);
        $this->get('/career/detail/software-engineer')->assertOk()
            ->assertSeeInOrder(['id="job-title"', 'class="cr-video-cover"', asset($job->image), 'class="cr-copy"', 'class="cr-summary"'], false)
            ->assertSee($video['video_url'])
            ->assertSee('https://www.youtube-nocookie.com/embed/6wilewRV3xQ');
        $url = route('career-job.update', $job->id);
        $this->patch($url, $video + $this->fields)->assertSessionHasNoErrors();
        $this->assertFileExists($original);
        $this->patch($url, ['image' => UploadedFile::fake()->image('new.png'), 'video_url' => null] + $this->fields)
            ->assertSessionHasNoErrors();
        $this->assertFileDoesNotExist($original);
        $replacement = public_path($job->refresh()->image);
        $this->assertFileExists($replacement);
        $this->get('/career/detail/software-engineer')
            ->assertSeeInOrder(['id="job-title"', 'class="cr-poster"', asset($job->image), 'class="cr-copy"', 'class="cr-summary"'], false)
            ->assertDontSee('Watch job video');
        $this->patch($url, ['remove_image' => '1'] + $this->fields)->assertSessionHasNoErrors();
        $this->assertNull($job->refresh()->image);
        $this->assertFileDoesNotExist($replacement);
    }

    public function test_draft_can_be_published_and_hidden_again(): void
    {
        $job = $this->postJob(['status' => 'Draft']);
        $this->get('/career/detail/software-engineer')->assertNotFound();
        $this->get(route('change.status.job', $job->id))->assertRedirect();
        $this->get('/career/detail/software-engineer')->assertOk();
        $this->get(route('change.status.job', $job->id))->assertRedirect();
        $this->get('/career/job/application/software-engineer')->assertNotFound();
    }

    public function test_video_only_job_shows_the_youtube_preview_before_the_summary(): void
    {
        $video = 'https://youtu.be/6wilewRV3xQ';
        $job = $this->postJob(['video_url' => $video]);
        $this->patch(route('career-job.update', $job->id), ['video_url' => $video] + $this->fields)
            ->assertSessionHasNoErrors();
        $this->get('/career/detail/software-engineer')->assertOk()->assertSee($video)
            ->assertSeeInOrder(['id="job-title"', 'class="cr-video-cover"', 'https://i.ytimg.com/vi/6wilewRV3xQ/hqdefault.jpg', 'class="cr-summary"'], false)
            ->assertSee('https://www.youtube-nocookie.com/embed/6wilewRV3xQ')->assertDontSee('View full poster');
    }

    public function test_direct_video_uses_an_inline_player(): void
    {
        $this->postJob(['video_url' => 'https://example.org/job.mp4?version=2']);
        $this->get('/career/detail/software-engineer')->assertOk()
            ->assertSeeInOrder(['id="job-title"', '<video controls', 'https://example.org/job.mp4?version=2', 'class="cr-summary"'], false);
    }

    public function test_staff_without_posting_permissions_cannot_modify_jobs(): void
    {
        $job = $this->postJob();
        $this->actingAs(User::factory()->create());
        $this->post(route('career-job.store'), $this->fields)->assertForbidden();
        $this->patch(route('career-job.update', $job->id), $this->fields)->assertForbidden();
        $this->get(route('change.status.job', $job->id))->assertForbidden();
        $this->assertDatabaseCount('career_job_posts', 1);
        $this->assertSame('Publish', $job->refresh()->status);
    }
}
