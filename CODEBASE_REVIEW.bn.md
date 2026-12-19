# WEBNS কোড রিভিউ

১৯ ডিসেম্বর ২০২৬ · `dev-majba` · পর্যালোচনার শুরুর commit `b8f1118`

## সংশোধনের পর বর্তমান অবস্থা

স্থানীয় যাচাইয়ে ৩৪টি PHPUnit টেস্টের ৫২৯টি assertion এবং ২টি JavaScript টেস্ট পাস করেছে। Pint, Composer validation, Vite production build, route cache ও Blade cache পাস করেছে। [সেটআপ ও ডিপ্লয়মেন্ট নির্দেশনা](README.md) এবং [CI workflow](.github/workflows/quality.yml) যোগ করা হয়েছে। GitHub-এ workflow চালানো হয়নি।

| ক্ষেত্র | পরিবর্তন ও যাচাই |
|---|---|
| টেস্ট ও ডেটাবেস | PHPUnit আলাদা SQLite ব্যবহার করে। ভুল DB সেটিং দিয়ে পরীক্ষা করা হয়েছে। ৪৬টি migration ও fresh schema rollback পাস করেছে। পুরোনো নমুনা রেকর্ডে `post_id` রেখে job থেকে `prefix_id` নেওয়া হয়েছে। নতুন migration একা rollback করলে তথ্য রক্ষার জন্য নতুন column ও string phone type রেখে দেয়। |
| Career | প্রকাশিত চাকরি চয়ন, ফোনের শূন্য সংরক্ষণ, PDF validation, private storage, অনুমোদিত ডাউনলোড ও পুরোনো PDF কপির পরীক্ষা পাস করেছে। নতুন PDF-এর সীমা ১০ MB। |
| Client ও permission | মডেল, ফর্ম, তালিকা, লোগো, status ও মুছে ফেলার কাজ সংশোধন করা হয়েছে। অনুমোদিত কর্মীকে **Manage client records** দিন। |
| Routing ও CMS | অ্যাডমিনের category/tag URL এখন `/admin/blog/`-এর অধীনে। স্লাগ বদল, ব্যর্থ পরিবর্তন বাতিল, CashBoi prefix, SEO, banner ও নিষ্ক্রিয় landing page যাচাই করা হয়েছে। Linked page-কে breadcrumb-এর parent হিসেবে দেখানো হয়। |
| ব্লগ ও গতি | ক্যাটেগরি ও সার্চের পরে প্রতি পেজে ১২টি পোস্ট ও sidebar-এ সর্বোচ্চ ছয়টি পোস্ট আসে। ছবি বদল ব্যর্থ হলেও আগের ফাইল থাকে। একই খালি SQLite সেটআপে হোমপেজের query ১২৫ থেকে ১২, ব্লগের ৭৭ থেকে ১১ ও CashBoi pricing-এর ৩৮ থেকে ২ হয়েছে। |

**ডিপ্লয়ের আগে বাকি কাজ।** লাইভ সার্ভারে কোনো পরিবর্তন করা হয়নি। স্টেজিংয়ে MySQL migration, web root, media storage, কর্মীদের অনুমতি ও browser flow পরীক্ষা করতে হবে। পুরোনো ৯২৩টি ফাইল এখনও Git-এ ট্র্যাক হচ্ছে। আসল CV কপি, মুছে ফেলা বা history পরিবর্তন করা হয়নি। `career:copy-resumes`-এর পরীক্ষা শুধু কৃত্রিম PDF দিয়ে হয়েছে। নতুন ফাইলের ignore rule পুরোনো কপি সরায় না।

---

## মূল রিভিউ ও সমস্যার প্রমাণ

নিচের পরিসংখ্যান, ফাইল ও লাইন নম্বর সংশোধনের আগের commit-এর জন্য প্রযোজ্য।

**রিলিজের আগে প্রথম কাজ** টেস্ট ডেটাবেস আলাদা করা এবং আবেদনপত্র সংরক্ষণের ব্যবস্থা পর্যালোচনা করা। এরপর নতুন ডেটাবেসে Career ও Client-এর কাজ চালু করা, অ্যাডমিনের ব্লগ লিংক এবং রুট ক্যাশ ঠিক করা। শুধু ব্রাউজারে প্রথম পেজ খুলে দেখা বা build পাস করা দিয়ে এই ত্রুটিগুলো ধরা যায় না।

## কী যাচাই করেছি

| পরীক্ষা | ফলাফল |
|---|---|
| প্রজেক্টের গঠন | Git-এ ৩,৮৬৭টি ফাইল। অ্যাপ, রুট, কনফিগ, মাইগ্রেশন, মডেল, Blade, React/Inertia, টেস্ট ও build configuration পর্যালোচনা করেছি। |
| Syntax | PHP 8.3.37 দিয়ে ২২০টি PHP ফাইল ও ৩০০টি Blade টেমপ্লেট কম্পাইল করে PHP parsing-এ কোনো ত্রুটি পাইনি। |
| ডেটাবেস | আলাদা SQLite `:memory:` ডেটাবেসে ৪৫টি migration এবং rollback পাস করেছে। কিছু মডেলে ডেটা লেখার সময় schema-র অমিল ধরা পড়েছে। |
| PHPUnit 10.5.13 | ২৫টির মধ্যে ২৩টি পাস, ২টি ব্যর্থ। মোট ৫৭টি assertion। |
| রাউটিং | স্থানীয় রানটাইমে প্যাকেজসহ ৩৮৫টি রুট। রুটের নাম, controller method, URL matching ও cache compilation পরীক্ষা করেছি। |
| পেজ ও ফর্ম | migration-এর পরে ৩১টি GET অনুরোধে HTTP 200। কিছু response-এ error page ছিল। নমুনা ডেটায় Contact, Demo Request ও Subscribe প্রতিটিতে একটি করে রেকর্ড সেভ হয়েছে। |
| Frontend | `composer validate`, `npm ls --depth=0` ও অস্থায়ী ফোল্ডারে Vite production build পাস। একটি SVG নিয়ে warning এসেছে। ফাইলটি `public/assets/cashboi web blog-03.svg`-তে আছে। |
| কোড স্টাইল | `pint --test` ১৩৮টি ফাইলে পরিবর্তন চেয়েছে। এগুলো formatting ও code style-এর ফল। |

পরীক্ষায় স্থানীয় অ্যাপের ডেটাবেস ও production ব্যবহার করিনি। লাইভ MySQL-এর schema, সব role দিয়ে browser interaction, বাহ্যিক API, আসল CV বা অন্য আপলোডের বিষয়বস্তু যাচাই করিনি। তৃতীয় পক্ষের লাইব্রেরি, তৈরি করা bundle ও প্রতিটি JavaScript ফাইল লাইন ধরে পড়িনি। নিচের ফাইল ও লাইন নম্বর এই commit-এর জন্য প্রযোজ্য।

## আগে যেগুলো সামলানো দরকার

### ১. টেস্ট চালালে ভুল ডেটাবেসের টেবিল মুছে যেতে পারে

**কোডে দেখা গেছে।** `phpunit.xml:24–25`-এ SQLite সেটিং মন্তব্যের মধ্যে। সাতটি টেস্ট ক্লাসে `RefreshDatabase` আছে। ইনস্টল করা Laravel-এর এই trait প্রথমবার `migrate:fresh` চালায়। আলাদা testing connection না থাকলে অ্যাপের স্বাভাবিক connection ব্যবহৃত হতে পারে। এখানে ক্ষতি ঘটেছে এমন প্রমাণ নেই।

**করণীয়।** টেস্টে connection ও database স্পষ্টভাবে সেট করুন। `config/database.php:40`-এর `DATABASE_URL` এবং cached configuration-ও পরীক্ষা করুন। টেস্ট bootstrap-এ প্রকৃত connection অনুমোদিত অস্থায়ী DB কি না যাচাই করে নিন। ভুল connection-এ প্রথম migration-এর আগেই প্রক্রিয়া থামতে হবে।

### ২. চাকরির আবেদন ফোল্ডারে ৯২৩টি ফাইল Git-এ রয়েছে

**Git তালিকায় যাচাই করা।** `app/Models/Admin/Career/CareerJobApplication.php:19–28` রেজুমে `admin/pdf/career/`-এ রাখে। এই ফোল্ডারের ৯২৩টি ফাইল Git ট্র্যাক করছে। ফাইল খুলিনি। কতগুলো প্রকৃত আবেদনপত্র বা কারা দেখতে পারেন তা নির্ধারণ করিনি।

**করণীয়।** নতুন আপলোড private storage-এ রাখুন। প্রয়োজন অনুযায়ী অনুমোদিত ডাউনলোড ও retention ব্যবস্থা দিন। বিদ্যমান ফাইল ও DB reference মিলিয়ে ব্যাকআপ এবং স্থানান্তর যাচাই করুন। তারপর tracking বন্ধ করে ignore rule দিন। আগের commit-এর কপি নিয়ে রিপোজিটরি মালিকের সঙ্গে আলাদা সিদ্ধান্ত প্রয়োজন। কোনো ফাইল বা Git history এই রিভিউতে সরাইনি।

### ৩. নতুন ডেটাবেসে Career বিভাগ ও আবেদন সেভ হয় না

**দুটি SQL error পুনরায় তৈরি করেছি।**

| কাজ | সমস্যার প্রমাণ |
|---|---|
| বিভাগ তৈরি | `app/Models/Admin/Career/CareerDepartment.php:43,46`-এ `slug` লেখা হয়। `database/migrations/2024_02_11_054401_create_career_departments_table.php:16–18`-এ কলামটি নেই। |
| আবেদন তৈরি | `app/Models/Admin/Career/CareerJobApplication.php:65–70` লেখে `prefix_id`। `database/migrations/2024_02_14_063654_create_career_job_applications_table.php:17–21`-এ প্রয়োজনীয় কলাম `post_id` এবং `prefix_id` নেই। ফোন নম্বরও integer হওয়ায় শুরুর শূন্য হারাতে পারে। |

**করণীয়।** চালু ডেটাবেসে কলাম ও পুরোনো মানের অর্থ মিলিয়ে নতুন migration দিন। `post_id` এবং `prefix_id` একই তথ্য কি না যাচাই করে পুরোনো রেকর্ড স্থানান্তর করুন। ফোন string হিসেবে রাখুন। ফাইল সরানোর পর DB write ব্যর্থ হলে সেই ফাইল পরিষ্কার করার ব্যবস্থা রাখুন। নতুন ও পুরোনো schema থেকে upgrade করে বিভাগ, চাকরি ও আবেদন তৈরির টেস্ট চালান।

### ৪. Client তৈরি, সম্পাদনা ও মুছে ফেলার method নেই

**সরাসরি যাচাই করা।** `app/Http/Controllers/Admin/Client/ClientController.php:53,120,156` থেকে `createClient`, `updateClient` ও `deleteClient` কল হয়। `app/Models/Admin/Client/Client.php:16–67`-এ category পরিচালনার কোড আছে। নমুনা create-এ undefined method এসেছে। সম্পর্কেও অনুপস্থিত `Clientt` ক্লাস ব্যবহার হয়েছে।

**করণীয়।** `clients.client_category_id` অনুযায়ী Client থেকে category-তে `belongsTo`, বিপরীত দিকে `hasMany` দিন। Client-এর নিজস্ব field দিয়ে create, update ও delete লিখে প্রত্যেকটি DB assertion দিয়ে যাচাই করুন।

### ৫. ব্লগের অ্যাডমিন লিংক ভুল পেজে যায়, রুট ক্যাশও ব্যর্থ

**রাউটারে যাচাই করা।** `routes/web.php:104`-এর `/blog/{slug_title}` আগে মিলে যায়। ফলে ২২৬ ও ২৩০ লাইনের `category.index` এবং `tag.index` দুটোই `blog.single`-এ যায়। লিংক আছে `resources/views/admin/include/left-side-menu.blade.php:162,167`-এ। একই রুট ফাইলের ১২১–১২২ লাইনে GET ও POST উভয়ের নাম `outsider.login`। রুট collection compile করতে গিয়ে duplicate name error এসেছে।

**করণীয়।** Blog management-এর URL আলাদা admin prefix-এ রাখুন। দরকার হলে বর্তমান route name রাখুন যাতে Blade link না ভাঙে। Login submit-এর জন্য আলাদা নাম দিন। CI-তে URL তৈরি করে পুনরায় match করলে একই named route পাওয়া যায় কি না এবং রুট ক্যাশ তৈরি হয় কি না পরীক্ষা করুন।

## CMS, URL ও SEO

| সমস্যা ও পরীক্ষার ফল | কোথায় এবং কীভাবে ঠিক করবেন |
|---|---|
| একই ফর্মে page ও product-এর একই slug দিলে validation error আসে, কিন্তু page-এর slug বদলে যায়। | `app/Http/Controllers/Admin/PageSlugController.php:58–93` প্রথমে page আপডেট করে পরে product যাচাই করে। সব slug, অপরিবর্তিত URL ও স্থির route একসঙ্গে যাচাই করে একটি transaction-এ লিখুন। commit-এর পর cache clear করুন। ব্যর্থতায় কোনো row বদলাবে না। |
| শুধু description সম্পাদনায় নমুনা পণ্যের `my-product` বদলে `sample-product` হয়েছে। | `app/Models/Admin/Software/Software.php:100–107` প্রতিটি model update-এ নাম থেকে slug বানায়। তৈরির সময় slug খালি থাকলে generate করুন। আলাদা slug edit ছাড়া URL স্থির রাখুন। |
| CashBoi prefix `cash-book` করার পর `/cash-book` থেকে 302 হয়ে `/cashBoi/home`-এ 404 আসে। `/cash-book/home` সরাসরি 200 দেয়। | `routes/web.php:411–414`, `app/Http/Middleware/HandleInertiaRequests.php:44`, `resources/js/cashboi/components/Navbar.jsx:8–10` ও `resources/js/Pages/CashBoi/Blog.jsx:350`। named route থেকে redirect ও React URL তৈরি করুন। Layout নির্বাচন করুন route name দিয়ে। |
| Admin-এ About ও Blog-এর default যথাক্রমে `about` ও `blogs`। প্রকৃত URL `about-webns-technology-ltd` ও `blog`। | `app/Models/Admin/PageSlug.php:60,63` ও `routes/web.php:56,103`। default এক জায়গায় রাখুন। বিদ্যমান DB row-ও মিলিয়ে নিন। |
| Landing Page Active বন্ধ করার পরেও নমুনা URL-এ 200 ও hero section এসেছে। | `app/Http/Controllers/Admin/Software/ProductLandingPageController.php:106–107` মানটি সেভ করে। `app/Http/Controllers/Webns/Product/HomeProductController.php:28–45` শুধু software-এর status দেখে। inactive হলে 404 বা নির্ধারিত বিকল্প পেজ দিন। কোনো landing record না থাকলে default দেখানোর আচরণ আলাদা করে test করুন। |
| Landing page-এর slug selector-এ ভুল property দেখানো হয়। নির্বাচিত `page_slug_id` public URL নির্ধারণে ব্যবহৃত হয় না। | `resources/views/admin/product_landing/edit.blade.php:57–63` ও `index.blade.php:62–63`-এ `page_name`, `slug` আছে। টেবিলের field হলো `page_label`, `custom_slug`, `default_slug`। সংযোগের উদ্দেশ্য অনুযায়ী URL generation বা UI সংশোধন করুন। |
| Home ও Software-এ নমুনা SEO title ও description সেভ করে HTML-এ পাইনি। | `resources/views/webns/master.blade.php:16–22,48`-এ Blade section আগে আসে। `pages/home/index.blade.php:3–12` ও `pages/all_product/detail.blade.php:3–12` খালি metadata দেয়। `app/Models/Admin/PageSeo.php:62–64`-এর `/software/detail/{slug}`-ও `routes/web.php:486`-এর `/software/{slug}` থেকে আলাদা। CMS-এ মান থাকলে সেটি এবং অন্যথায় page-specific fallback দেখান। Rendered HTML দিয়ে test করুন। |

## পেজের আচরণ ও পারফরম্যান্স

**সবচেয়ে বেশি লাভ হবে global view composer ঠিক করলে।** `app/Providers/AppServiceProvider.php:29–40`-এ চারটি `View::composer('*')` প্রতিটি partial render-এ পুরো টেবিল পড়ে। নিচের সংখ্যা migration শেষ করে SQLite query log থেকে পাওয়া। production latency মাপা হয়নি।

| পেজ | মোট SQL | চারটি টেবিল পড়ার সংখ্যা |
|---|---:|---:|
| হোম | ১২৫ | ২৯ × ৪ = ১১৬ |
| ব্লগ তালিকা | ৭৭ | ১৭ × ৪ = ৬৮ |
| CashBoi pricing | ৩৮ | ৯ × ৪ = ৩৬ |

শুধু যে view-তে ডেটা দরকার সেখানে composer দিন। একই request-এ একই ডেটা একবার পড়ুন। নির্বাচিত column ও প্রয়োজনীয় row ফেরান। পরিবর্তনের পরে একই fixture-এ query log তুলনা করুন।

- **ব্লগ।** `app/Http/Controllers/Webns/Blog/HomeBlogController.php:19–21,40–46` সব পোস্ট লোড করে। `resources/views/webns/pages/blog/detail.blade.php:129` ছয়টি sidebar পোস্ট বেছে নেয়। SQL-এ প্রকাশিত পোস্ট filter, বর্তমান ID বাদ, order ও limit দিন। তালিকায় server-side pagination দিলে category filter-ও একই query-তে রাখুন।
- **হেডার।** `resources/views/webns/include/header.blade.php:228–241`-এ CashBoi link প্রথম active software-এর loop-এর ভেতরে। সক্রিয় সফটওয়্যার না থাকলে লিংকটি আসে না। স্বাধীন menu item হলে loop-এর বাইরে রাখুন। query-টিও view থেকে সরান।
- **চাকরির তালিকা।** `app/Http/Controllers/Webns/Career/HomeCareerController.php:17` ও `resources/views/webns/pages/career/index.blade.php:49,63,95`-এ pagination-এর পরে draft বাদ পড়ে। আগে published filter দিন। প্রথম দশটি draft ও পরের একটি published রেখে প্রথম পেজ পরীক্ষা করুন।
- **ভুল URL।** অনুপস্থিত ব্লগ ও চাকরির detail-এ 200, অনুপস্থিত চাকরির application-এ 500 এসেছে। `HomeBlogController.php:65–66`, `HomeCareerController.php:51–52` এবং `app/Http/Controllers/Admin/Career/CareerJobApplicationController.php:62–64` দেখুন। `firstOrFail()`-এর 404 বজায় রাখুন। `resources/views/webns/pages/career/application.blade.php:44`-এ null job পাঠাবেন না।
- **CashBoi।** খালি DB-তে প্রথম home GET-এর সময় ১৮টি insert হয়েছে। `routes/web.php:414` ও `app/Models/CashboiHomeSection.php:329–339` থেকে default তৈরির কাজ idempotent seeder বা deploy step-এ নিন।

## টিমের জন্য পরবর্তী কাজ

১. **টেস্টের দুই ব্যর্থতা আলাদা করুন।** `tests/Feature/ExampleTest.php:5,13–17`-এ `RefreshDatabase` বন্ধ। নতুন DB-তে `home_sections` নেই বলে 500, migration-এর পরে 200। `tests/Feature/Auth/RegistrationTest.php:20–30` guest registration ও auto-login ধরে নিচ্ছে। `routes/auth.php:38–42` এবং `RegisteredUserController.php:25–32,40–76` অনুযায়ী বর্তমানে লগইন করা ব্যবহারকারী account তৈরি করেন। এই flow-ই উদ্দেশ্য হলে guest redirect ও কর্মীর account creation আলাদা test করুন। GET test-এ 200 ছাড়াও সঠিক view পরীক্ষা করুন।

২. **রুট ও model-এর অপ্রয়োজনীয় অংশ কমান।** controller method পাওয়া যায়নি এমন ছয়টি named route হলো `team-members.show`, `permission.show`, `support.create`, `support.edit`, `photo.show`, `profile.show`। `routes/web.php:212,220,296,362–363`-এ resource সীমিত করুন বা method লিখুন। `ProfilePhotoController.php:70`-এর `admin.dashboard.settings` view-ও নেই। `app/Models/Admin/Blog/Category.php:67,72`, `Event/EventCategory.php:87`, `Faq/FaqCategory.php:79` ও `Gallery/GalleryCategory.php:85`-এর সম্পর্ক চালালে এমন pivot table চায় যা migration-এ নেই। ব্যবহৃত সম্পর্কগুলো আগে ঠিক করুন।

৩. **ডেটা লেখা ও ফাইল সংরক্ষণের দায়িত্ব আলাদা করুন।** Form Request-এ validation, Eloquent-এ relationship ও query, একাধিক write-এর জন্য transaction এবং ফাইলের জন্য Storage ব্যবহার করুন। উদাহরণ হিসেবে `app/Models/Admin/Blog/Blog.php:45–59` পুরোনো ছবি আগে সরায়। নতুন ছবি ও DB save সফল হলে পুরোনোটি সরান। মাঝপথে ব্যর্থ হলে আগের ছবি যেন থাকে তার test দিন।

৪. **CI ও সেটআপ লিখুন।** `README.md`-তে স্থানীয় setup, PHP ও Node সংস্করণ, DB, seeder, upload disk, web root ও deploy ধাপ লিখুন। root এবং `public/`-এ আলাদা entry point ও asset আছে। কোনটি deploy হয় তা নিশ্চিত করে একই build artifact ব্যবহার করুন। CI-তে isolated migration, PHPUnit, route compilation, Pint ও Vite build চালান। বড় formatting পরিবর্তন আলাদা PR-এ রাখুন।

৫. **রিলিজের আগে কার্যকরী পরীক্ষা করুন।** একটি সম্পূর্ণ চাকরির আবেদন ও CV পুনরায় খোলা, Client CRUD, admin category/tag navigation, slug বদলের পর পুরোনো ও নতুন URL, inactive landing page, SEO HTML এবং হোমপেজের query count যাচাই করুন। চালু ডেটাবেসের একটি পরিচয়মুক্ত পরীক্ষামূলক কপিতেও migration যাচাই করুন।
