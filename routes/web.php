<?php

use App\Http\Controllers\Admin\About\AboutDetailController;
use App\Http\Controllers\Admin\Blogs\BlogController;
use App\Http\Controllers\Admin\Blogs\CategoryController;
use App\Http\Controllers\Admin\Blogs\TagController;
use App\Http\Controllers\Admin\Career\CareerDepartmentController;
use App\Http\Controllers\Admin\Career\CareerDesignationController;
use App\Http\Controllers\Admin\Career\CareerJobApplicationController;
use App\Http\Controllers\Admin\Career\CareerJobPostController;
use App\Http\Controllers\Admin\Client\ClientCategoryController;
use App\Http\Controllers\Admin\Client\ClientController;
use App\Http\Controllers\Admin\Contact\ContactMessageController;
use App\Http\Controllers\Admin\DemoRequest\DemoRequestController;
use App\Http\Controllers\Admin\Event\EventCategoryController;
use App\Http\Controllers\Admin\Event\EventController;
use App\Http\Controllers\Admin\Event\EventGalleryController;
use App\Http\Controllers\Admin\FAQ\FaqCategoryController;
use App\Http\Controllers\Admin\FAQ\FaqController;
use App\Http\Controllers\Admin\Gallery\GalleryCategoryController;
use App\Http\Controllers\Admin\Gallery\GalleryController;
use App\Http\Controllers\Admin\HeaderFooterCmsController;
use App\Http\Controllers\Admin\PopUp\PopUpCategoryController;
use App\Http\Controllers\Admin\PopUp\PopUpController;
use App\Http\Controllers\Admin\PopUp\PopUpMultipleController;
use App\Http\Controllers\Admin\Software\SoftwareController;
use App\Http\Controllers\Admin\SubscribeEmail\SubscribeEmailController;
use App\Http\Controllers\Admin\Support\SupportMessageController;
use App\Http\Controllers\Admin\Users\DepartmentController;
use App\Http\Controllers\Admin\Users\DesignationController;
use App\Http\Controllers\Admin\Users\DropdownController;
use App\Http\Controllers\Admin\Users\PermissionController;
use App\Http\Controllers\Admin\Users\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OutsideUsers\Users\OutsideUserCoachController;
use App\Http\Controllers\OutsideUsers\Users\OutsideUserDashboardController;
use App\Http\Controllers\OutsideUsers\Users\OutsideUserPlayerController;
use App\Http\Controllers\OutsideUsers\Users\OutsideUsersController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\Webns\Blog\HomeBlogController;
use App\Http\Controllers\Webns\Career\HomeCareerController;
use App\Http\Controllers\Webns\Event\HomeEventController;
use App\Http\Controllers\Webns\Faq\HomeFaqController;
use App\Http\Controllers\Webns\Gallery\HomeGalleryController;
use App\Http\Controllers\Webns\HomeController;
use App\Http\Controllers\Webns\Industries\HomeIndustriesController;
use App\Http\Controllers\Webns\Product\HomeProductController;
use App\Http\Controllers\Webns\Service\HomeServiceController;
use Illuminate\Support\Facades\Route;

//Main Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/'.\App\Models\Admin\PageSlug::getSlug('about', 'about-webns-technology-ltd'), [HomeController::class, 'about'])->name('about');
Route::get('/about/team/detail', [HomeController::class, 'aboutSingleTeam'])->name('home.about.team.single');

//Contact
Route::get('/'.\App\Models\Admin\PageSlug::getSlug('contact', 'contact'), [HomeController::class, 'contact'])->name('contact');
Route::post('/contact-message', [ContactMessageController::class, 'store'])->name('contact.store');

//Demo Request
Route::get('/'.\App\Models\Admin\PageSlug::getSlug('demo.request', 'demo-request'), [HomeController::class, 'demoRequest'])->name('demo.request');
Route::post('/demo-request-message', [DemoRequestController::class, 'store'])->name('demo.request.store');

//Subscribe Email
Route::post('/subscribe-email', [SubscribeEmailController::class, 'store'])->name('subscribe.email.store');

//Others Pages
Route::get('/terms-of-use', [HomeController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/cookies-policy', [HomeController::class, 'cookies'])->name('cookies');
Route::get('/press-release', [HomeController::class, 'pressRelease'])->name('press.release');
Route::get('/press-release/detail', [HomeController::class, 'pressReleaseSingle'])->name('press.release.single');
Route::get('/support-ticket', [HomeController::class, 'support'])->name('home.support');

//Home Event Page
Route::get('/events', [HomeEventController::class, 'events'])->name('events');
Route::get('/events/cricket-form', [HomeEventController::class, 'eventsCricketForm'])->name('events.cricket.form');
Route::get('/events/filter/{event_cat}', [HomeEventController::class, 'eventsCategory'])->name('home.events.category');
Route::get('/events/detail/{event_slug}', fn ($event_slug) => redirect()->route('events.detail', $event_slug, 301));
Route::get('/events/{event_slug}', [HomeEventController::class, 'eventsDetail'])->name('events.detail');

//Home Career Page
Route::get('/'.\App\Models\Admin\PageSlug::getSlug('career', 'career'), [HomeCareerController::class, 'career'])->name('career');
Route::get('/career/detail/{slug_job_title}', fn ($slug_job_title) => redirect()->route('career.detail', $slug_job_title, 301));
Route::get('/career/{slug_job_title}', [HomeCareerController::class, 'jobPostDetail'])->name('career.detail');
Route::get('/career/job/application/{slug_job_title}', [CareerJobApplicationController::class, 'create'])->name('career.job.application');
Route::post('/career/job/application', [CareerJobApplicationController::class, 'store'])->name('career.job.application.store');

//Home All Software Page
Route::get('/'.\App\Models\Admin\PageSlug::getSlug('home.product', 'softwares'), [HomeProductController::class, 'index'])->name('home.product');

//Home Service Page
Route::get('/'.\App\Models\Admin\PageSlug::getSlug('home.service', 'service'), [HomeServiceController::class, 'index'])->name('home.service');
Route::get('/service/detail', [HomeServiceController::class, 'serviceSingle'])->name('home.service.single');

//Home Industries Page
Route::get('/'.\App\Models\Admin\PageSlug::getSlug('home.industries', 'industries'), [HomeIndustriesController::class, 'index'])->name('home.industries');
Route::get('/industries/detail', [HomeIndustriesController::class, 'industriesSingle'])->name('home.industries.single');
Route::post('/industries/demo-request', [HomeIndustriesController::class, 'storeDemoRequest'])->name('home.industries.demo.store');

//Home Blog Page
Route::get('/'.\App\Models\Admin\PageSlug::getSlug('home.blog', 'blog'), [HomeBlogController::class, 'blog'])->name('home.blog');
Route::get('/blog/{slug_title}', [HomeBlogController::class, 'blogSingle'])->name('blog.single');

//Home Faq Pages
Route::get('/faq', [HomeFaqController::class, 'faq'])->name('faq');
Route::get('/faq/search/result', [HomeFaqController::class, 'FaqSearchResult'])->name('faq.search.result');

//Home Gallery Page
Route::get('/gallery', [HomeGalleryController::class, 'gallery'])->name('gallery');
Route::get('/gallery/filter/{gallery_cat}', [HomeGalleryController::class, 'galleryFilter'])->name('gallery.filter');

//Error
Route::get('/404', [HomeController::class, 'error'])->name('home.error');

//Sitemap
Route::get('/sitemap', [HomeController::class, 'sitemap'])->name('home.sitemap');

//Outside Users
Route::get('/company/login', [OutsideUsersController::class, 'login'])->name('outsider.login');
Route::post('/company/login', [OutsideUsersController::class, 'loginCheck'])->name('outsider.login.submit');
Route::get('/company/register', [OutsideUsersController::class, 'register'])->name('outsider.register');
Route::post('/company/register', [OutsideUsersController::class, 'store'])->name('outsider.user.store');

Route::middleware(['outsideUser'])->group(function () {

    Route::post('/company/logout', [OutsideUsersController::class, 'logout'])->name('outsider.user.logout');
    Route::get('/company/user/edit/{id}', [OutsideUsersController::class, 'edit'])->name('outsider.user.edit');
    Route::post('/company/user/update/{id}', [OutsideUsersController::class, 'update'])->name('outsider.user.update');

    Route::get('/company/dashboard/{id}', [OutsideUserDashboardController::class, 'dashboard'])->name('outsider.user.dashboard');

    //    Player
    Route::get('/company/player/create', [OutsideUserPlayerController::class, 'create'])->name('outsider.user.player.create');
    Route::post('/company/player/store/{id}', [OutsideUserPlayerController::class, 'store'])->name('outsider.user.player.store');
    Route::get('/company/player/edit/{id}', [OutsideUserPlayerController::class, 'edit'])->name('outsider.user.player.edit');
    Route::post('/company/player/update/{id}', [OutsideUserPlayerController::class, 'update'])->name('outsider.user.player.update');

    //    Coach
    Route::get('/company/coach/create', [OutsideUserCoachController::class, 'create'])->name('outsider.user.coach.create');
    Route::post('/company/coach/store/{id}', [OutsideUserCoachController::class, 'store'])->name('outsider.user.coach.store');
    Route::get('/company/coach/edit/{id}', [OutsideUserCoachController::class, 'edit'])->name('outsider.user.coach.edit');
    Route::post('/company/coach/update/{id}', [OutsideUserCoachController::class, 'update'])->name('outsider.user.coach.update');

});

Route::middleware(['userBan'])->group(function () {

    Route::middleware(['auth', 'verified'])->group(function () {

        // Header & Footer CMS
        Route::get('/admin/header-footer-cms', [HeaderFooterCmsController::class, 'index'])->name('admin.header-footer-cms.index');
        Route::put('/admin/header-footer-cms', [HeaderFooterCmsController::class, 'update'])->name('admin.header-footer-cms.update');
        Route::get('/admin/page-slugs', [\App\Http\Controllers\Admin\PageSlugController::class, 'index'])->name('admin.page.slugs.index');
        Route::post('/admin/page-slugs', [\App\Http\Controllers\Admin\PageSlugController::class, 'update'])->name('admin.page.slugs.update');

        //    Admin Middleware
        Route::middleware(['super_admin', 'admin', 'hr', 'content_manager', 'viewer'])->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            // Home Page Sections
            Route::get('/admin/home-sections', [\App\Http\Controllers\Admin\Home\HomeSectionController::class, 'index'])->name('admin.home-sections.index');
            Route::get('/admin/home-sections/seo/edit', [\App\Http\Controllers\Admin\Home\HomeSectionController::class, 'editSeo'])->name('admin.home-sections.seo.edit');
            Route::put('/admin/home-sections/seo', [\App\Http\Controllers\Admin\Home\HomeSectionController::class, 'updateSeo'])->name('admin.home-sections.seo');
            Route::get('/admin/home-sections/{id}/edit', [\App\Http\Controllers\Admin\Home\HomeSectionController::class, 'edit'])->name('admin.home-sections.edit');
            Route::put('/admin/home-sections/{id}', [\App\Http\Controllers\Admin\Home\HomeSectionController::class, 'update'])->name('admin.home-sections.update');

            //   Users
            Route::get('/users', [UserController::class, 'users'])->name('users');
            Route::get('/users/manual-registration', [UserController::class, 'usersRegistration'])->name('users.registration');
            Route::get('/users/profile/{id}', [UserController::class, 'profile'])->name('user.profile');
            Route::get('/users/profile/edit/{id}', [UserController::class, 'profileEdit'])->name('profile.user.edit');
            Route::get('/user/change-password/{id}', [UserController::class, 'password'])->name('users.password');
            Route::patch('/user/change-password/{id}', [UserController::class, 'passwordChange'])->name('users.password.update');
            Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
            Route::patch('/user/update/{id}', [UserController::class, 'update'])->name('users.update');
            Route::get('/user/detail/{id}', [UserController::class, 'usersDetail'])->name('users.detail');
            Route::delete('/delete/user/{id}', [UserController::class, 'deleteUser'])->name('delete.user');
            Route::get('/change-role/{id}', [UserController::class, 'changeRole'])->name('change.role');
            Route::get('/change-ban-status/{id}', [UserController::class, 'changeBanStatus'])->name('change.ban.status');
            Route::get('/admin/404', [UserController::class, 'dashboardError'])->name('error');

            //            Outside Users
            Route::get('/admin/company/user', [OutsideUsersController::class, 'index'])->name('outsider.user.index');
            Route::get('/admin/company/user/detail/{id}', [OutsideUsersController::class, 'show'])->name('outsider.user.show');
            Route::get('/admin/company/user/edit/{id}', [OutsideUsersController::class, 'adminEdit'])->name('outsider.user.admin.edit');
            Route::post('/admin/company/user/update/{id}', [OutsideUsersController::class, 'adminUpdate'])->name('outsider.user.admin.update');
            Route::get('/admin/company/change-ban-status/{id}', [OutsideUsersController::class, 'adminChangeBanStatus'])->name('outsider.change.ban.status');
            Route::get('/admin/company/change-approve-status/{id}', [OutsideUsersController::class, 'adminChangeApproveStatus'])->name('outsider.change.approve.status');
            Route::post('/admin/company/user/delete/{id}', [OutsideUsersController::class, 'delete'])->name('outsider.user.delete');

            //            Outside Player
            Route::get('/admin/company/player/edit/{id}', [OutsideUserPlayerController::class, 'adminEdit'])->name('admin.outsider.user.player.edit');
            Route::post('/admin/company/player/update/{id}', [OutsideUserPlayerController::class, 'adminUpdate'])->name('admin.outsider.user.player.update');
            Route::get('/admin/company/player/detail/{id}', [OutsideUserPlayerController::class, 'show'])->name('admin.outsider.user.player.show');
            Route::get('/admin/company/player/status/{id}', [OutsideUserPlayerController::class, 'status'])->name('admin.outsider.user.player.status');
            Route::post('/admin/company/player/delete/{id}', [OutsideUserPlayerController::class, 'destroy'])->name('admin.outsider.user.player.delete');

            //            Outside Coach
            Route::get('/admin/company/coach/edit{id}', [OutsideUserCoachController::class, 'adminEdit'])->name('admin.outsider.user.coach.edit');
            Route::post('/admin/company/coach/update/{id}', [OutsideUserCoachController::class, 'adminUpdate'])->name('admin.outsider.user.coach.update');
            Route::get('/admin/company/coach/detail/{id}', [OutsideUserCoachController::class, 'show'])->name('admin.outsider.user.coach.show');
            Route::get('/admin/company/coach/status/{id}', [OutsideUserCoachController::class, 'status'])->name('admin.outsider.user.coach.status');
            Route::post('/admin/company/coach/delete/{id}', [OutsideUserCoachController::class, 'destroy'])->name('admin.outsider.user.coach.delete');

            //             Department
            Route::resource('/department', DepartmentController::class);
            Route::resource('/team-members', \App\Http\Controllers\Admin\Team\TeamMemberController::class)->except('show');
            Route::post('/team-members/{team_member}/delete', [\App\Http\Controllers\Admin\Team\TeamMemberController::class, 'destroy'])
                ->whereNumber('team_member')->name('team-members.delete');
            Route::patch('/team-members/{teamMember}/toggle-status', [\App\Http\Controllers\Admin\Team\TeamMemberController::class, 'toggleStatus'])->name('team-members.toggle-status');
            Route::resource('/team-departments', \App\Http\Controllers\Admin\Team\TeamDepartmentController::class)->except(['show', 'create', 'edit']);
            Route::patch('/team-departments/{teamDepartment}/toggle-status', [\App\Http\Controllers\Admin\Team\TeamDepartmentController::class, 'toggleStatus'])->name('team-departments.toggle-status');
            Route::get('/department/change-status/{id}', [DepartmentController::class, 'changeStatusDepartment'])->name('status.department');

            //             Designation
            Route::resource('/designation', DesignationController::class);
            Route::get('/designation/change-status/{id}', [DesignationController::class, 'changeStatusDesignation'])->name('status.designation');

            //  Permission
            Route::resource('/user/permission', PermissionController::class)->only(['edit', 'update']);

            //            Dropdown
            Route::get('/getDesignationsByDepartment', [DropdownController::class, 'getDesignationsByDepartment']);

            //            Blog Categories
            Route::resource('/admin/blog/category', CategoryController::class);
            Route::get('/admin/blog/category/status/{id}', [CategoryController::class, 'changeCategoryStatus'])->name('change.status.category');

            //            Blog Tags
            Route::resource('/admin/blog/tag', TagController::class);
            Route::get('/admin/blog/tag/status/{id}', [TagController::class, 'changeTagStatus'])->name('change.status.tag');

            //             Blogs
            Route::resource('/admin-blog', BlogController::class);
            Route::get('/blog/preview/{id}', [BlogController::class, 'preview'])->name('blog.preview');
            Route::get('/blog/status/{id}', [BlogController::class, 'changeBlogStatus'])->name('change.status.blog');
            Route::get('/change-popular-blog-status/{id}', [BlogController::class, 'changePopularBlogStatus'])->name('change.status.popular.blog');

            //            FAQ Category
            Route::resource('/faq-category', FaqCategoryController::class);
            Route::get('/faq-category/status/{id}', [FaqCategoryController::class, 'changeFaqCategoryStatus'])->name('change.status.faq.category');

            //            FAQ
            Route::resource('/admin-faq', FaqController::class);
            Route::get('/faq/status/{id}', [FaqController::class, 'changeFaqStatus'])->name('change.status.faq');

            //            Software
            Route::resource('/admin/software', SoftwareController::class);
            Route::get('/admin/software/status/{id}', [SoftwareController::class, 'changeSoftwareStatus'])->name('change.status.software');
            Route::get('/admin/software/popular-status/{id}', [SoftwareController::class, 'changePopularSoftwareStatus'])->name('change.popular.status.software');

            //            Career Designation
            Route::resource('/admin/career-department', CareerDepartmentController::class);

            //            Career Designation
            Route::resource('/admin/career-designation', CareerDesignationController::class);

            //            Career Designation
            Route::resource('/admin/career-job', CareerJobPostController::class);
            Route::get('/admin/career-job/status/{id}', [CareerJobPostController::class, 'changeJobPostStatus'])->name('change.status.job');
            Route::get('/admin/career-job/preview/{id}', [CareerJobPostController::class, 'jobPreview'])->name('career-job.preview');

            //           Career Dropdown
            Route::get('/getCareerDesignationsByDepartment', [CareerJobPostController::class, 'getCareerDesignationsByDepartment']);
            Route::get('/getPrefixIdByDesignation', [CareerJobPostController::class, 'getPrefixIdByDesignation']);

            //            Career Job Applications
            Route::get('/admin/career/job/application', [CareerJobApplicationController::class, 'index'])->name('career-job-application.index');
            Route::get('/admin/career-job-application/checked/{id}', [CareerJobApplicationController::class, 'changeStatusJobApplicationChecked'])->name('change.status.job.application.checked');
            Route::get('/admin/career-job-application/shortlisted/{id}', [CareerJobApplicationController::class, 'changeStatusJobApplicationShortlisted'])->name('change.status.job.application.shortlisted');
            Route::get('/admin/career-job-application/interview_call/{id}', [CareerJobApplicationController::class, 'changeStatusJobApplicationInterviewCall'])->name('change.status.job.application.interview-call');
            Route::get('/admin/career-job-application/rejected/{id}', [CareerJobApplicationController::class, 'changeStatusJobApplicationRejected'])->name('change.status.job.application.rejected');
            Route::get('/admin/career-job-application/hired/{id}', [CareerJobApplicationController::class, 'changeStatusJobApplicationHired'])->name('change.status.job.application.hired');
            Route::get('/admin/career/job/application/{application}/resume', [CareerJobApplicationController::class, 'resume'])->name('career-job-application.resume');
            Route::get('/admin/career/job/application/{id}', [CareerJobApplicationController::class, 'show'])->name('career-job-application.show');
            Route::post('/admin/career/job/application/{id}', [CareerJobApplicationController::class, 'destroy'])->name('career-job-application.destroy');

            //            Contact message
            Route::get('/admin/contact-message', [ContactMessageController::class, 'index'])->name('contact-message.index');
            Route::get('/admin/contact/message/{id}', [ContactMessageController::class, 'show'])->name('contact-message.show');
            Route::post('/admin/contact/message/{id}', [ContactMessageController::class, 'update'])->name('contact-message.update');
            Route::get('/admin/contact-message/{id}', [ContactMessageController::class, 'changeContactMessageStatus'])->name('contact-message.change.status');
            Route::post('/admin/contact-message/{id}', [ContactMessageController::class, 'destroy'])->name('contact-message.destroy');

            //            Demo Request
            Route::get('/admin/demo-request', [DemoRequestController::class, 'index'])->name('demo-request.index');
            Route::get('/admin/demo/request/{id}', [DemoRequestController::class, 'show'])->name('demo-request.show');
            Route::post('/admin/demo/request/{id}', [DemoRequestController::class, 'update'])->name('demo-request.update');
            Route::get('/admin/demo-request/{id}', [DemoRequestController::class, 'changeDemoRequestStatus'])->name('demo-request.change.status');
            Route::post('/admin/demo-request/{id}', [DemoRequestController::class, 'destroy'])->name('demo-request.destroy');

            //            Subscribe Email
            Route::get('/admin/subscribe-email', [SubscribeEmailController::class, 'index'])->name('subscribe.email.index');
            Route::post('/admin/subscribe-email/{id}', [SubscribeEmailController::class, 'destroy'])->name('subscribe.email.destroy');

            //            Support Category
            Route::resource('/admin/support', SupportMessageController::class)->except(['create', 'edit']);
            Route::get('/admin/support/status/{id}', [SupportMessageController::class, 'changeSupportStatus'])->name('change.status.support');

            //            Gallery Category
            Route::resource('/admin/gallery-category', GalleryCategoryController::class);
            Route::get('/admin/gallery-category/status/{id}', [GalleryCategoryController::class, 'changeGalleryCategoryStatus'])->name('change.status.gallery.category');

            //            Gallery
            Route::resource('/admin/gallery', GalleryController::class);
            Route::get('/admin/gallery/status/{id}', [GalleryController::class, 'changeGalleryStatus'])->name('change.status.gallery');

            //            Event Category
            Route::resource('/admin/event-category', EventCategoryController::class);
            Route::get('/admin/event-category/status/{id}', [EventCategoryController::class, 'changeEventCategoryStatus'])->name('change.status.event.category');

            //            Event
            Route::resource('/admin/event', EventController::class);
            Route::get('/admin/event/status/{id}', [EventController::class, 'changeEventStatus'])->name('change.status.event');
            Route::get('/admin/event/popular-status/{id}', [EventController::class, 'changePopularEventStatus'])->name('change.status.popular.event');

            //            Event Gallery Image
            Route::resource('/admin/event-gallery', EventGalleryController::class);
            Route::get('/admin/event-gallery/status/{id}', [EventGalleryController::class, 'changeEventGalleryStatus'])->name('change.status.event.gallery');
            Route::get('/getEventsByEventCategory', [EventGalleryController::class, 'getEventsByEventCategory']);

            //            Client Category
            Route::resource('/admin/client-category', ClientCategoryController::class);
            Route::get('/admin/client-category/status/{id}', [ClientCategoryController::class, 'changeClientCategoryStatus'])->name('change.status.client.category');

            //            Client
            Route::resource('/admin/client', ClientController::class);
            Route::patch('/admin/client/status/{client}', [ClientController::class, 'changeClientStatus'])->name('change.status.client');

            //            Pop up Category
            Route::resource('/admin/pop-up-category', PopUpCategoryController::class);
            Route::get('/admin/pop-up-category/status/{id}', [PopUpCategoryController::class, 'changePopCategoryStatus'])->name('change.status.pop.category');

            //            Single Pop up
            Route::resource('/admin/pop-up', PopUpController::class);
            Route::get('/admin/pop-up/status/{id}', [PopUpController::class, 'changePopUpStatus'])->name('change.status.pop-up');

            //            Multiple Pop up
            Route::resource('/admin/multiple-pop-up', PopUpMultipleController::class);
            Route::get('/admin/multiple-pop-up/status/{id}', [PopUpMultipleController::class, 'changePopUpStatus'])->name('change.status.pop-up.multiple');
            Route::get('/admin/multiple-pop-up-first/status/{id}', [PopUpMultipleController::class, 'changePopUpFirstStatus'])->name('change.status.pop-up.first.multiple');

            //            About Page
            Route::resource('/admin/about', AboutDetailController::class);
            Route::get('/admin/about/status/{id}', [AboutDetailController::class, 'changeAboutDetailStatus'])->name('change.status.about.status');

        });

    });

    Route::middleware('auth')->group(function () {

        //    Profile Show

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        //    Profile Photo manage

        Route::resource('/photo', ProfilePhotoController::class)->except('show');

        // Product Landing Pages (per-product dynamic sections)
        Route::prefix('admin/product-landing-pages')->name('admin.product-landing.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Software\ProductLandingPageController::class, 'index'])->name('index');
            Route::get('/{software}/edit', [\App\Http\Controllers\Admin\Software\ProductLandingPageController::class, 'edit'])->name('edit');
            Route::post('/{software}', [\App\Http\Controllers\Admin\Software\ProductLandingPageController::class, 'update'])->name('update');
        });

        // Industry Page CMS (settings, clients, groups, solutions, FAQs)
        Route::prefix('admin/industry-page')->name('admin.industry.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'index'])->name('index');
            Route::put('/settings', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'updateSettings'])->name('settings.update');

            Route::post('/clients', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'storeClient'])->name('clients.store');
            Route::put('/clients/{client}', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'updateClient'])->name('clients.update');
            Route::patch('/clients/{client}/toggle', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'toggleClientStatus'])->name('clients.toggle');
            Route::delete('/clients/{client}', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'destroyClient'])->name('clients.destroy');

            Route::post('/groups', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'storeGroup'])->name('groups.store');
            Route::put('/groups/{group}', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'updateGroup'])->name('groups.update');
            Route::delete('/groups/{group}', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'destroyGroup'])->name('groups.destroy');

            Route::post('/solutions', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'storeSolution'])->name('solutions.store');
            Route::put('/solutions/{solution}', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'updateSolution'])->name('solutions.update');
            Route::delete('/solutions/{solution}', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'destroySolution'])->name('solutions.destroy');

            Route::post('/faqs', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'storeFaq'])->name('faqs.store');
            Route::put('/faqs/{faq}', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'updateFaq'])->name('faqs.update');
            Route::delete('/faqs/{faq}', [\App\Http\Controllers\Admin\Industry\IndustryPageController::class, 'destroyFaq'])->name('faqs.destroy');
        });

        // CashBoi Header & Footer CMS
        Route::get('admin/cashboi/layout', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'editLayout'])->name('admin.cashboi.layout.edit');
        Route::put('admin/cashboi/layout', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'updateLayout'])->name('admin.cashboi.layout.update');

        // CashBoi Home Dynamic Sections
        Route::prefix('admin/cashboi/home')->name('admin.cashboi.home.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'index'])->name('index');
            Route::post('/hero/slides', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'storeSlide'])->name('slides.store');
            Route::put('/hero/slides/{index}', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'updateSlide'])->name('slides.update');
            Route::delete('/hero/slides/{index}', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'destroySlide'])->name('slides.destroy');
            Route::post('/testimonials/items', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'storeTestimonial'])->name('testimonials.store');
            Route::put('/testimonials/items/{index}', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'updateTestimonial'])->name('testimonials.update');
            Route::delete('/testimonials/items/{index}', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'destroyTestimonial'])->name('testimonials.destroy');
            Route::get('/{sectionKey}/edit', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'edit'])->name('edit');
            Route::put('/{sectionKey}', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'update'])->name('update');
            Route::post('/{sectionKey}/toggle', [\App\Http\Controllers\Admin\CashboiHomeController::class, 'toggleStatus'])->name('toggle');
        });

        // CashBoi Blog CRUD
        Route::prefix('admin/cashboi/blog')->name('admin.cashboi.blog.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\CashboiBlogController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Admin\CashboiBlogController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Admin\CashboiBlogController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [\App\Http\Controllers\Admin\CashboiBlogController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\Admin\CashboiBlogController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\Admin\CashboiBlogController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/toggle', [\App\Http\Controllers\Admin\CashboiBlogController::class, 'toggleStatus'])->name('toggle');

            Route::post('/categories', [\App\Http\Controllers\Admin\CashboiBlogController::class, 'storeCategory'])->name('categories.store');
            Route::put('/categories/{id}', [\App\Http\Controllers\Admin\CashboiBlogController::class, 'updateCategory'])->name('categories.update');
            Route::delete('/categories/{id}', [\App\Http\Controllers\Admin\CashboiBlogController::class, 'destroyCategory'])->name('categories.destroy');
        });

    });

});

Route::prefix(\App\Models\Admin\PageSlug::getSlug('cashboi.home', 'cashBoi'))->name('cashboi.')->group(function () {
    Route::get('/', fn () => to_route('cashboi.home'))->name('index');
    Route::get('/home', function () {
        $sections = \App\Models\CashboiHomeSection::where('section_key', '!=', 'layout')
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section_key')
            ->map(fn ($s) => [
                'is_active' => $s->is_active,
                'content' => $s->content ?? [],
            ]);

        return \Inertia\Inertia::render('CashBoi/Home', ['sections' => $sections]);
    })->name('home');
    Route::get('/personal', fn () => \Inertia\Inertia::render('CashBoi/Personal'))->name('personal');
    Route::get('/business', fn () => \Inertia\Inertia::render('CashBoi/Business'))->name('business');
    Route::get('/pricing', fn () => \Inertia\Inertia::render('CashBoi/PricingPage'))->name('pricing');
    Route::get('/packages', fn () => \Inertia\Inertia::render('CashBoi/PricingPage'))->name('packages');
    Route::get('/blog', function () {
        $blogs = \App\Models\CashboiBlog::with('category')
            ->where('status', 'Publish')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get();
        $categories = \App\Models\CashboiBlogCategory::where('status', 'active')
            ->orderBy('name')
            ->get();

        return \Inertia\Inertia::render('CashBoi/Blog', [
            'blogs' => $blogs,
            'categories' => $categories,
        ]);
    })->name('blog');

    Route::get('/blog/{slug}', function (string $slug) {
        $blog = \App\Models\CashboiBlog::with('category')
            ->where('status', 'Publish')
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug);
                if (is_numeric($slug)) {
                    $q->orWhere('id', (int) $slug);
                }
            })
            ->firstOrFail();

        $relatedBlogs = \App\Models\CashboiBlog::with('category')
            ->where('status', 'Publish')
            ->where('id', '!=', $blog->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return \Inertia\Inertia::render('CashBoi/BlogPost', [
            'blog' => $blog,
            'relatedBlogs' => $relatedBlogs,
        ]);
    })->name('blog.post');
    Route::get('/contact', fn () => \Inertia\Inertia::render('CashBoi/Contact'))->name('contact');
});

Route::any('/cashboi-cms/cms/api/public/{any}', function (\Illuminate\Http\Request $request, string $any) {
    $url = 'https://apps-cashboi.stepserp.com/cashboi-cms/cms/api/public/'.$any;
    $response = \Illuminate\Support\Facades\Http::withoutVerifying()
        ->withHeaders([
            'Accept' => 'application/json',
        ])->send($request->method(), $url, [
            'query' => $request->query(),
            'json' => $request->isMethod('GET') ? null : $request->all(),
        ]);

    return response($response->body(), $response->status())
        ->header('Content-Type', $response->header('Content-Type', 'application/json'));
})->where('any', '.*');

require __DIR__.'/auth.php';

Route::get('/software/{software_slug}', [HomeProductController::class, 'softwareSingle'])->name('home.software.single');
Route::get('/{software_slug}', [HomeProductController::class, 'productLanding'])->name('home.product.landing');
