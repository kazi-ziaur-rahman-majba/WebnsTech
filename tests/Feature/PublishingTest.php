<?php

namespace Tests\Feature;

use App\Actions\SaveBlog;
use App\Models\Admin\Blog\Blog;
use App\Models\Admin\Blog\Category;
use App\Models\Admin\PageSeo;
use App\Models\Admin\PageSlug;
use App\Models\Admin\Software\ProductLandingPage;
use App\Models\Admin\Software\Software;
use App\Models\CashboiBlog;
use App\Models\CashboiHomeSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublishingTest extends TestCase
{
    use RefreshDatabase;

    public function test_named_routes_compile_and_match_the_expected_actions(): void
    {
        $routes = Route::getRoutes();
        foreach (['category.index', 'tag.index', 'outsider.login', 'outsider.login.submit'] as $name) {
            $method = $name === 'outsider.login.submit' ? 'POST' : 'GET';
            $this->assertSame($name, $routes->match(Request::create(route($name), $method))->getName());
        }
        foreach ($routes as $route) {
            if (str_contains($route->getActionName(), '@')) {
                $this->assertTrue(method_exists($route->getControllerClass(), $route->getActionMethod()), $route->getActionName());
            }
        }
        $this->assertNotEmpty($routes->compile());
    }

    public function test_cms_and_home_query_count(): void
    {
        PageSeo::saveFor('home', 'Home', 'Home from CMS', 'Our description');
        DB::enableQueryLog();
        $this->get('/')->assertOk()->assertSee('Home from CMS')->assertSee('Our description')
            ->assertSee(route('cashboi.index'));
        $queries = collect(DB::getQueryLog())->pluck('query');
        $this->assertLessThan(20, $queries->count());
        $this->assertFalse($queries->contains(fn ($query) => str_contains($query, 'outside_users')));
    }

    public function test_slug_edits_are_atomic_and_preserve_software_seo(): void
    {
        $this->actingAs(User::factory()->create());
        PageSlug::syncDefaults();
        $about = PageSlug::where('route_name', 'about')->firstOrFail();
        $this->assertSame('/'.$about->default_slug, route('about', [], false));
        $product = $this->product();
        PageSeo::saveFor(PageSeo::softwareKey('my-product'), 'Product', 'Product title', 'Sample meta');
        $url = route('admin.page.slugs.update');
        $data = ['custom_slugs' => [$about->id => 'company-info'], 'software_slugs' => [$product->id => 'company-info']];
        $this->post($url, $data)->assertSessionHasErrors();
        $this->assertNull($about->refresh()->custom_slug);
        $data['software_slugs'][$product->id] = 'faq';
        $this->post($url, $data)->assertSessionHasErrors();
        $this->assertNull($about->refresh()->custom_slug);
        $data['software_slugs'][$product->id] = 'custom-product';
        $this->post($url, $data)->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('company-info', $about->refresh()->custom_slug);
        $product->refresh()->short_description = 'Edited description';
        $product->save();
        $this->assertSame('custom-product', $product->refresh()->software_slug);
        $this->get('/software/custom-product')->assertOk()->assertSee('Product title')->assertSee('Sample meta');
        $this->get('/custom-product')->assertOk()->assertSee('Product title');
        $landing = ProductLandingPage::create(['software_id' => $product->id, 'is_active' => false, 'page_slug_id' => $about->id]);
        $this->get('/custom-product')->assertNotFound();
        $this->get('/')->assertOk()->assertDontSee('href="'.url('custom-product').'"', false);
        $landing->update(['is_active' => true]);
        $this->get('/custom-product')->assertOk()->assertSee('company-info');
    }

    public function test_bangla_page_and_product_slugs_round_trip_through_the_admin_form(): void
    {
        $this->actingAs(User::factory()->create());
        PageSlug::syncDefaults();
        $about = PageSlug::where('route_name', 'about')->firstOrFail();
        $product = $this->product();
        PageSeo::saveFor(PageSeo::softwareKey('my-product'), 'Product', 'Product title', 'Sample meta');
        $data = [
            'custom_slugs' => [$about->id => 'আমাদের সম্পর্কে'],
            'software_slugs' => [$product->id => 'আমাদের-সম্পর্কে'],
        ];
        $this->post(route('admin.page.slugs.update'), $data)->assertSessionHasErrors('software_slugs.'.$product->id);
        $data['software_slugs'][$product->id] = 'হিসাব / ERP  ২০২৬!';
        $this->post(route('admin.page.slugs.update'), $data)->assertSessionHasNoErrors();
        $this->assertSame('আমাদের-সম্পর্কে', $about->refresh()->custom_slug);
        $this->assertSame('হিসাব-erp-২০২৬', $product->refresh()->software_slug);

        $this->reloadWebRoutes();
        $this->assertSame('/আমাদের-সম্পর্কে', rawurldecode(route('about', [], false)));
        PageSeo::saveFor('/আমাদের-সম্পর্কে', 'About', 'About title', 'Sample meta');
        $this->get(route('about'))->assertOk()->assertSee('About title');
        $this->get('/'.rawurlencode('হিসাব-erp-২০২৬'))->assertOk()->assertSee('Product title');
        $this->get(route('home.software.single', $product->software_slug))->assertOk()->assertSee('Product title');
    }

    public function test_bangla_blog_slug_is_opt_in_and_does_not_change_the_title(): void
    {
        $this->actingAs(User::factory()->create());
        Storage::fake('public');
        $category = Category::forceCreate(['name' => 'Guides']);
        $data = [
            'title' => 'ব্যবসার হিসাব ERP', 'language' => 'Bangla', 'category_id' => $category->id,
            'alt' => 'Picture', 'meta_title' => 'Article', 'meta_description' => 'Description',
            'short_description' => 'Summary', 'description' => 'Body', 'status' => 'Publish',
        ];
        foreach (['' => Str::slug($data['title']), 'নতুন-সফটওয়্যার' => 'নতুন-সফটওয়্যার'] as $input => $expected) {
            $this->post(route('admin-blog.store'), $data + [
                'slug' => $input, 'image' => UploadedFile::fake()->image('cover.png'),
            ])->assertSessionHasNoErrors();
            $this->get('/blog/'.rawurlencode($expected))->assertOk()
                ->assertViewHas('blog', fn ($blog) => $blog->slug === $expected && $blog->title === $data['title']);
        }
    }

    public function test_formatted_blog_content_survives_saving_editing_and_publishing(): void
    {
        $this->actingAs(User::factory()->create([
            'permission' => json_encode(['blogs_all' => ['blogs' => ['blog_edit' => 'blog_edit']]]),
        ]));
        Storage::fake('public');
        $html = '<h2 style="text-align: center;"><span style="font-size: 18pt; color: rgb(18, 52, 86);">বাংলা</span></h2>'
            .'<ol start="3"><li>Item</li></ol><table><tbody><tr><td colspan="2">Cell</td></tr></tbody></table>';
        $this->post(route('admin-blog.store'), [
            'title' => 'Formatted article', 'language' => 'Bangla', 'category_id' => Category::forceCreate(['name' => 'Guides'])->id,
            'image' => UploadedFile::fake()->image('cover.png'), 'alt' => 'Picture',
            'meta_title' => 'Article', 'meta_description' => 'Description',
            'short_description' => 'Summary', 'description' => $html, 'status' => 'Publish',
        ])->assertSessionHasNoErrors();

        $blog = Blog::sole();
        $this->assertSame($html, $blog->description);
        $this->get(route('admin-blog.edit', Crypt::encryptString($blog->id)))
            ->assertOk()->assertSee($html)->assertSee('admin/js/summernote.js');
        $this->get('/blog/'.$blog->slug)->assertOk()->assertSee($html, false);
    }

    public function test_cashboi_blog_works_under_a_bangla_prefix(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->create());
        PageSlug::syncDefaults();
        $cashboi = PageSlug::where('route_name', 'cashboi.home')->firstOrFail();
        $this->post(route('admin.page.slugs.update'), ['custom_slugs' => [$cashboi->id => 'ক্যাশ বই']])
            ->assertSessionHasNoErrors();
        $this->reloadWebRoutes();
        $data = [
            'title' => 'CashBoi হিসাব', 'author' => 'Team', 'alt' => 'Picture', 'status' => 'Publish',
            'description' => '<p style="text-align: center;"><strong>হিসাব</strong></p>',
        ];
        $this->get(route('admin.cashboi.blog.create'))->assertOk()->assertSee('admin/js/summernote.js');
        $this->post(route('admin.cashboi.blog.store'), $data)->assertSessionHasNoErrors();
        $post = CashboiBlog::sole();
        $this->get(route('admin.cashboi.blog.edit', $post->id))->assertOk()
            ->assertSee('admin/js/summernote.js')->assertSee($data['description']);
        $this->assertSame(Str::slug($data['title']), $post->slug);
        $this->put(route('admin.cashboi.blog.update', $post->id), $data + ['slug' => 'টাকার হিসাব'])
            ->assertSessionHasNoErrors();
        $this->get('/'.rawurlencode('ক্যাশ-বই').'/blog/'.rawurlencode('টাকার-হিসাব'), [
            'X-Inertia' => 'true', 'X-Inertia-Version' => (string) \Inertia\Inertia::getVersion(),
        ])->assertOk()->assertJsonPath('props.blog.slug', 'টাকার-হিসাব')
            ->assertJsonPath('props.blog.description', $data['description']);
    }

    private function reloadWebRoutes(): void
    {
        Route::setRoutes(new RouteCollection);
        Route::middleware('web')->group(base_path('routes/web.php'));
        Route::getRoutes()->refreshNameLookups();
        app('url')->setRoutes(Route::getRoutes());
    }

    public function test_custom_cashboi_links_and_read_only_home(): void
    {
        $this->withoutVite();
        PageSlug::syncDefaults();
        PageSlug::where('route_name', 'cashboi.home')->update(['custom_slug' => 'cash-book']);
        PageSlug::clearCache();
        $this->reloadWebRoutes();
        $this->get('/cash-book')->assertRedirect('/cash-book/home');
        $this->get('/cash-book/home', ['X-Inertia' => 'true', 'X-Inertia-Version' => (string) \Inertia\Inertia::getVersion()])
            ->assertOk()->assertJsonPath('props.cashboiBase', '/cash-book')->assertJsonPath('props.cashboiLayout', []);
        $this->assertSame(0, CashboiHomeSection::count());
        $this->seed();
        $this->seed();
        $this->assertSame(count(CashboiHomeSection::defaultSections()), CashboiHomeSection::count());
    }

    public function test_blog_search_pagination_and_sidebar(): void
    {
        $staff = User::factory()->create();
        $this->actingAs($staff);
        Storage::fake('public');
        $category = DB::table('categories')->insertGetId(['name' => 'Guides', 'category_slug' => 'guides']);
        $data = [
            'title' => 'Old article', 'language' => 'English', 'category_id' => $category,
            'alt' => 'Picture', 'meta_title' => 'Article', 'meta_description' => 'Description',
            'short_description' => 'Search me', 'description' => 'Body', 'status' => 'Publish',
        ];
        $this->post(route('admin-blog.store'), $data + ['image' => UploadedFile::fake()->image('cover.png')])
            ->assertSessionHasNoErrors()->assertRedirect();
        $blog = Blog::sole();
        $old = substr($blog->image, 8);
        $action = app(SaveBlog::class);
        try {
            $action->execute($blog, ['slug' => 'old-article', 'title' => null, 'image' => UploadedFile::fake()->image('new.png')], $staff->id);
            $this->fail('Expected a failed database write.');
        } catch (\Illuminate\Database\QueryException) {
            $this->assertSame([$old], Storage::disk('public')->allFiles('blogs'));
        }
        $blog->refresh();
        $action->execute($blog, ['slug' => 'old-article', 'image' => UploadedFile::fake()->image('new.png')], $staff->id);
        Storage::disk('public')->assertMissing($old);
        for ($i = 0; $i < 13; $i++) {
            DB::table('blogs')->insert(array_replace($data, [
                'user_id' => $staff->id, 'title' => "Article $i", 'slug' => "article-$i",
                'image' => 'example.png', 'created_at' => now()->addMinute(),
            ]));
        }
        $this->get('/blog')->assertOk()->assertViewHas('publishedBlogs', fn ($items) => $items->count() === 12 && $items->total() === 14);
        $this->get('/blog?category=guides&q=Old')->assertOk()->assertSee('Old article');
        $this->get('/blog/old-article')->assertOk()->assertViewHas('sidebarBlogs', fn ($items) => $items->count() === 6 && ! $items->contains($blog));
        foreach (['/blog/missing', '/career/detail/missing', '/career/job/application/missing', '/404'] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_landing_banner_can_be_uploaded_and_removed(): void
    {
        $this->actingAs(User::factory()->create());
        $product = $this->product();
        $url = route('admin.product-landing.update', $product);
        $data = ['sections' => ['hero' => ['is_active' => '1']], 'is_active' => '1'];
        $this->post($url, $data + ['hero_banner_image' => UploadedFile::fake()->image('banner.jpg')])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.product-landing.edit', $product));
        $landing = ProductLandingPage::sole();
        $banner = $landing->sections['hero']['banner_image'];
        $this->assertStringStartsWith('company/images/product_landing/', $banner);
        $this->assertFileExists(public_path($banner));
        if (is_dir(base_path('company/images'))) {
            $this->assertFileExists(base_path($banner));
        }
        $this->get('/my-product')->assertOk()->assertSee($banner);
        $this->post($url, $data + ['remove_hero_banner_image' => 1])->assertSessionHasNoErrors();
        $this->assertNull($landing->refresh()->sections['hero']['banner_image']);
        $this->assertFileDoesNotExist(public_path($banner));
        $this->assertFileDoesNotExist(base_path($banner));
    }

    private function product(): Software
    {
        return Software::forceCreate([
            'name' => 'Example Product', 'short_name' => 'Example', 'software_slug' => 'my-product',
            'logo' => 'logo.png', 'image' => 'image.png', 'alt' => 'image', 'logo_alt' => 'logo',
            'short_description' => 'Product', 'feature_one' => 'A', 'feature_two' => 'B', 'feature_three' => 'C',
        ]);
    }
}
