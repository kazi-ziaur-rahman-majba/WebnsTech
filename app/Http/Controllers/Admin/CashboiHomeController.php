<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashboiHomeSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CashboiHomeController extends Controller
{
    public function index()
    {
        CashboiHomeSection::ensureDefaults();
        $sections = CashboiHomeSection::where('section_key', '!=', 'layout')
            ->orderBy('sort_order')
            ->get();

        return view('admin.cashboi.home.index', compact('sections'));
    }

    public function edit(string $sectionKey)
    {
        CashboiHomeSection::ensureDefaults();
        $section = CashboiHomeSection::where('section_key', $sectionKey)->firstOrFail();

        return view('admin.cashboi.home.edit', compact('section'));
    }

    public function update(Request $request, string $sectionKey)
    {
        CashboiHomeSection::ensureDefaults();
        $section = CashboiHomeSection::where('section_key', $sectionKey)->firstOrFail();

        $content = $request->input('content', []);
        if (! is_array($content)) {
            $content = [];
        }

        // Normalize list inputs submitted as newline-separated textareas
        foreach (['notes', 'chips', 'selfSteps', 'teamSteps', 'items', 'questions', 'benefits', 'keywords'] as $listKey) {
            if (isset($content[$listKey]) && is_string($content[$listKey])) {
                $lines = preg_split('/\r\n|\r|\n/', $content[$listKey]);
                $content[$listKey] = array_values(array_filter(array_map('trim', $lines), fn ($v) => $v !== ''));
            }
        }

        if (in_array($sectionKey, ['audience', 'know'], true)) {
            $content = $this->validateCardSection($sectionKey, $content);
        } else {
            // Normalize array-of-objects fields (slides, stats, panelItems, points, items, etc.)
            foreach ($content as $key => $val) {
                if (is_array($val) && array_is_list($val) === false) {
                    // Check if it's an indexed array of objects submitted from form rows
                    $allNumericKeys = count($val) > 0 && collect(array_keys($val))->every(fn ($k) => is_numeric($k));
                    if ($allNumericKeys) {
                        $content[$key] = array_values(array_filter($val, function ($row) {
                            if (! is_array($row)) {
                                return trim((string) $row) !== '';
                            }

                            return collect($row)->some(fn ($v) => trim((string) $v) !== '');
                        }));
                    }
                }
            }
        }

        // Handle optional image upload
        if ($request->hasFile('image_file')) {
            $request->validate(['image_file' => 'image|mimes:jpg,jpeg,png,webp,gif']);
            $file = $request->file('image_file');
            $dir = public_path('uploads/cashboi');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = $sectionKey.'_'.$file->hashName();
            $file->move($dir, $filename);
            $imagePath = '/uploads/cashboi/'.$filename;

            if ($sectionKey === 'hero') {
                $content['heroImage'] = $imagePath;
            } else {
                $content['image'] = $imagePath;
            }
        }

        // Handle optional video upload
        if ($request->hasFile('video_file')) {
            $request->validate(['video_file' => 'file|mimes:mp4,webm,ogg,mov|max:51200']);
            $vFile = $request->file('video_file');
            $dir = public_path('uploads/cashboi');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $vFilename = $sectionKey.'_video_'.$vFile->hashName();
            $vFile->move($dir, $vFilename);
            $videoPath = '/uploads/cashboi/'.$vFilename;

            if ($sectionKey === 'hero') {
                $content['heroVideo'] = $videoPath;
            } else {
                $content['video'] = $videoPath;
            }
        }

        // Handle repeater item icon uploads
        if ($request->hasFile('repeater_icons')) {
            $iconDir = public_path('uploads/cashboi/icons');
            if (! is_dir($iconDir)) {
                mkdir($iconDir, 0755, true);
            }
            foreach ($request->file('repeater_icons') as $repKey => $files) {
                if (! is_array($files)) {
                    continue;
                }
                foreach ($files as $idx => $file) {
                    if ($file && $file->isValid() && isset($content[$repKey][$idx])) {
                        $filename = $sectionKey.'_'.$repKey.'_'.$idx.'_'.time().'.'.$file->getClientOriginalExtension();
                        $file->move($iconDir, $filename);
                        $content[$repKey][$idx]['iconImage'] = '/uploads/cashboi/icons/'.$filename;
                    }
                }
            }
        }

        if ($sectionKey === 'hero' && ! array_key_exists('slides', $content)) {
            $existingContent = $section->content ?? [];
            if (isset($existingContent['slides'])) {
                $content['slides'] = $existingContent['slides'];
            }
        }
        if ($sectionKey === 'testimonials' && ! array_key_exists('items', $content)) {
            $existingContent = $section->content ?? [];
            if (isset($existingContent['items'])) {
                $content['items'] = $existingContent['items'];
            }
        }

        $section->update([
            'title' => $request->input('title', $section->title),
            'is_active' => $request->boolean('is_active'),
            'content' => $content,
        ]);

        return redirect()
            ->route('admin.cashboi.home.edit', $sectionKey)
            ->with('success', $section->title.' updated successfully.');
    }

    private function validateCardSection(string $sectionKey, array $content): array
    {
        $isReport = $sectionKey === 'know';
        $field = $isReport ? 'questions' : 'items';
        $rows = $content[$field] ?? [];
        if (is_array($rows)) {
            $content[$field] = array_values(array_map(
                static fn ($row) => is_string($row) ? ['text' => $row] : $row,
                $rows
            ));
        }
        $icons = $isReport ? CashboiHomeSection::REPORT_ICONS : CashboiHomeSection::BUSINESS_ICONS;
        $rules = [
            'tag' => 'nullable|string', 'title' => 'nullable|string',
            $field => 'array',
            "$field.*" => 'array',
            "$field.*.text" => 'required|string',
            "$field.*.icon" => ['nullable', Rule::in($icons)],
        ];
        if ($isReport) {
            $content['benefits'] ??= [];
            $rules += [
                'intro' => 'nullable|string', 'highlight' => 'nullable|string',
                'benefits' => 'array', 'benefits.*' => 'required|string',
                "$field.*.color" => ['nullable', Rule::in(CashboiHomeSection::REPORT_COLORS)],
                'image' => 'nullable|string', 'imageAlt' => 'nullable|string',
            ];
        } else {
            $rules['lead'] = 'nullable|string';
        }

        return Validator::make($content, $rules)->validate();
    }

    public function toggleStatus(string $sectionKey)
    {
        $section = CashboiHomeSection::where('section_key', $sectionKey)->firstOrFail();
        $section->update(['is_active' => ! $section->is_active]);

        return back()->with('success', $section->title.' status updated.');
    }

    public function storeSlide(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
        ]);

        CashboiHomeSection::ensureDefaults();
        $section = CashboiHomeSection::where('section_key', 'hero')->firstOrFail();
        $content = $section->content ?? [];
        $slides = is_array($content['slides'] ?? null) ? $content['slides'] : [];

        $slides[] = [
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle', ''),
        ];

        $content['slides'] = array_values($slides);
        $section->update(['content' => $content]);

        return redirect()
            ->route('admin.cashboi.home.edit', 'hero')
            ->with('success', 'New slide added successfully.');
    }

    public function updateSlide(Request $request, int $index)
    {
        $request->validate([
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
        ]);

        $section = CashboiHomeSection::where('section_key', 'hero')->firstOrFail();
        $content = $section->content ?? [];
        $slides = is_array($content['slides'] ?? null) ? $content['slides'] : [];

        if (! isset($slides[$index])) {
            return back()->with('error', 'Slide not found.');
        }

        $slides[$index] = [
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle', ''),
        ];

        $content['slides'] = array_values($slides);
        $section->update(['content' => $content]);

        return redirect()
            ->route('admin.cashboi.home.edit', 'hero')
            ->with('success', 'Slide updated successfully.');
    }

    public function destroySlide(int $index)
    {
        $section = CashboiHomeSection::where('section_key', 'hero')->firstOrFail();
        $content = $section->content ?? [];
        $slides = is_array($content['slides'] ?? null) ? $content['slides'] : [];

        if (isset($slides[$index])) {
            array_splice($slides, $index, 1);
            $content['slides'] = array_values($slides);
            $section->update(['content' => $content]);
        }

        return redirect()
            ->route('admin.cashboi.home.edit', 'hero')
            ->with('success', 'Slide deleted successfully.');
    }

    public function storeTestimonial(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'role' => 'nullable|string',
            'text' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'avatarInitials' => 'nullable|string|max:5',
            'avatarUrl' => 'nullable|string',
            'avatar_file' => 'nullable|image|max:4096',
        ]);

        CashboiHomeSection::ensureDefaults();
        $section = CashboiHomeSection::where('section_key', 'testimonials')->firstOrFail();
        $content = $section->content ?? [];
        $items = is_array($content['items'] ?? null) ? $content['items'] : [];

        $avatarUrl = $request->input('avatarUrl', '');
        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $dir = public_path('uploads/cashboi/testimonials');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = 'testimonial_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $avatarUrl = '/uploads/cashboi/testimonials/'.$filename;
        }

        $items[] = [
            'name' => $request->input('name'),
            'role' => $request->input('role', ''),
            'text' => $request->input('text'),
            'rating' => (int) $request->input('rating', 5),
            'avatarInitials' => $request->input('avatarInitials', mb_substr($request->input('name'), 0, 1)),
            'avatarUrl' => $avatarUrl,
        ];

        $content['items'] = array_values($items);
        $section->update(['content' => $content]);

        return redirect()
            ->route('admin.cashboi.home.edit', 'testimonials')
            ->with('success', 'New testimonial added successfully.');
    }

    public function updateTestimonial(Request $request, int $index)
    {
        $request->validate([
            'name' => 'required|string',
            'role' => 'nullable|string',
            'text' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:5',
            'avatarInitials' => 'nullable|string|max:5',
            'avatarUrl' => 'nullable|string',
            'avatar_file' => 'nullable|image|max:4096',
        ]);

        $section = CashboiHomeSection::where('section_key', 'testimonials')->firstOrFail();
        $content = $section->content ?? [];
        $items = is_array($content['items'] ?? null) ? $content['items'] : [];

        if (! isset($items[$index])) {
            return back()->with('error', 'Testimonial not found.');
        }

        $avatarUrl = $request->input('avatarUrl', $items[$index]['avatarUrl'] ?? '');
        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $dir = public_path('uploads/cashboi/testimonials');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = 'testimonial_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $avatarUrl = '/uploads/cashboi/testimonials/'.$filename;
        }

        $items[$index] = [
            'name' => $request->input('name'),
            'role' => $request->input('role', ''),
            'text' => $request->input('text'),
            'rating' => (int) $request->input('rating', 5),
            'avatarInitials' => $request->input('avatarInitials', mb_substr($request->input('name'), 0, 1)),
            'avatarUrl' => $avatarUrl,
        ];

        $content['items'] = array_values($items);
        $section->update(['content' => $content]);

        return redirect()
            ->route('admin.cashboi.home.edit', 'testimonials')
            ->with('success', 'Testimonial updated successfully.');
    }

    public function destroyTestimonial(int $index)
    {
        $section = CashboiHomeSection::where('section_key', 'testimonials')->firstOrFail();
        $content = $section->content ?? [];
        $items = is_array($content['items'] ?? null) ? $content['items'] : [];

        if (isset($items[$index])) {
            array_splice($items, $index, 1);
            $content['items'] = array_values($items);
            $section->update(['content' => $content]);
        }

        return redirect()
            ->route('admin.cashboi.home.edit', 'testimonials')
            ->with('success', 'Testimonial deleted successfully.');
    }

    public static function defaultLayoutContent(): array
    {
        return [
            'showTopBar' => true,
            'topBarPhone' => '+৮৮০ ১৯৮৮ ০০০৮০০',
            'topBarEmail' => 'support@cashboi.com',
            'headerLogo' => '/logo.jpeg',
            'headerLogoAlt' => 'ক্যাশবই (CashBoi) লোগো',
            'loginText' => 'লগইন',
            'clientLoginUrl' => '',
            'ctaText' => 'ফ্রি ডাউনলোড',
            'googlePlayUrl' => 'https://play.google.com/store/apps/details?id=com.webnstech.cashboi',
            'navLinks' => [
                ['label' => 'হোম', 'url' => '/home'],
                ['label' => 'বিজনেস', 'url' => '/business'],
                ['label' => 'পার্সোনাল', 'url' => '/personal'],
                ['label' => 'প্যাকেজ', 'url' => '/pricing'],
                ['label' => 'ব্লগ', 'url' => '/blog'],
                ['label' => 'যোগাযোগ', 'url' => '/contact'],
            ],
            'footerLogo' => '/logo.jpeg',
            'footerLogoAlt' => 'ক্যাশবই (CashBoi)',
            'footerCtaTitle' => 'আজই শুরু করুন আপনার ব্যবসার ডিজিটাল হিসাব',
            'footerCtaText' => 'খাতা-কলমের ঝামেলা ছেড়ে ক্যাশবইয়ে চলে আসুন — সম্পূর্ণ ফ্রি।',
            'footerAboutBn' => 'বাংলাদেশের ছোট ও মাঝারি ব্যবসার জন্য সহজ হিসাব-নিকাশ অ্যাপ। বাকি, বিক্রি, স্টক ও খরচের হিসাব রাখুন এক জায়গায়।',
            'phone' => '+৮৮০ ১৯৮৮ ০০০৮০০',
            'email' => 'support@cashboi.com',
            'address' => 'ঢাকা, বাংলাদেশ',
            'facebookUrl' => 'https://facebook.com',
            'youtubeUrl' => '',
            'instagramUrl' => '',
            'linkedinUrl' => '',
            'pinterestUrl' => '',
            'twitterUrl' => '',
            'quoraUrl' => '',
            'tiktokUrl' => '',
            'whatsappNumber' => '',
            'footerLinks' => [
                ['group' => 'প্রোডাক্ট', 'label' => 'হোম', 'url' => '/home'],
                ['group' => 'প্রোডাক্ট', 'label' => 'বিজনেস', 'url' => '/business'],
                ['group' => 'প্রোডাক্ট', 'label' => 'পার্সোনাল', 'url' => '/personal'],
                ['group' => 'প্রোডাক্ট', 'label' => 'প্যাকেজ', 'url' => '/pricing'],
                ['group' => 'সাপোর্ট', 'label' => 'ব্লগ', 'url' => '/blog'],
                ['group' => 'সাপোর্ট', 'label' => 'যোগাযোগ', 'url' => '/contact'],
                ['group' => 'কোম্পানি', 'label' => 'ব্লগ', 'url' => '/blog'],
                ['group' => 'কোম্পানি', 'label' => 'প্রাইভেসি পলিসি', 'url' => '/privacy'],
                ['group' => 'কোম্পানি', 'label' => 'রিফান্ড নীতি', 'url' => '/refund'],
                ['group' => 'কোম্পানি', 'label' => 'রিসেলার শর্তাবলী', 'url' => '/reseller-terms'],
            ],
            'copyright' => 'ক্যাশবই (CashBoi) — সর্বস্বত্ব সংরক্ষিত।',
            'paymentLabel' => 'পেমেন্ট',
            'paymentDesktopImage' => '/eps/Footer-Desktop-Light-Version.png',
            'paymentMobileImage' => '/eps/Checkout-Page-Pay_with_EPS.png',
        ];
    }

    public function editLayout()
    {
        $section = CashboiHomeSection::firstOrCreate(
            ['section_key' => 'layout'],
            [
                'title' => 'Header & Footer CMS',
                'content' => self::defaultLayoutContent(),
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        $layout = array_merge(self::defaultLayoutContent(), $section->content ?? []);

        return view('admin.cashboi.layout.edit', compact('section', 'layout'));
    }

    public function updateLayout(Request $request)
    {
        $section = CashboiHomeSection::firstOrCreate(
            ['section_key' => 'layout'],
            [
                'title' => 'Header & Footer CMS',
                'content' => self::defaultLayoutContent(),
                'is_active' => true,
                'sort_order' => 0,
            ]
        );

        $content = $request->input('content', []);
        if (! is_array($content)) {
            $content = [];
        }

        $content['showTopBar'] = filter_var($content['showTopBar'] ?? false, FILTER_VALIDATE_BOOLEAN);

        // Normalize navLinks & footerLinks
        foreach (['navLinks', 'footerLinks'] as $linkKey) {
            if (isset($content[$linkKey]) && is_array($content[$linkKey])) {
                $content[$linkKey] = array_values(array_filter($content[$linkKey], function ($row) {
                    return is_array($row) && (trim((string) ($row['label'] ?? '')) !== '' || trim((string) ($row['url'] ?? '')) !== '');
                }));
            } else {
                $content[$linkKey] = [];
            }
        }

        // Handle Header & Footer Logo uploads
        $dir = public_path('uploads/cashboi/layout');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        if ($request->hasFile('header_logo_file')) {
            $file = $request->file('header_logo_file');
            $filename = 'header_logo_'.time().'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $content['headerLogo'] = '/uploads/cashboi/layout/'.$filename;
        }
        if ($request->hasFile('footer_logo_file')) {
            $file = $request->file('footer_logo_file');
            $filename = 'footer_logo_'.time().'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $content['footerLogo'] = '/uploads/cashboi/layout/'.$filename;
        }
        if ($request->hasFile('payment_desktop_file')) {
            $file = $request->file('payment_desktop_file');
            $filename = 'payment_desktop_'.time().'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $content['paymentDesktopImage'] = '/uploads/cashboi/layout/'.$filename;
        }
        if ($request->hasFile('payment_mobile_file')) {
            $file = $request->file('payment_mobile_file');
            $filename = 'payment_mobile_'.time().'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $content['paymentMobileImage'] = '/uploads/cashboi/layout/'.$filename;
        }

        $section->update(['content' => $content]);

        return redirect()
            ->route('admin.cashboi.layout.edit')
            ->with('success', 'Header & Footer settings updated successfully.');
    }
}
