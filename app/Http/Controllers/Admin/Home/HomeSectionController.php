<?php

namespace App\Http\Controllers\Admin\Home;

use App\Http\Controllers\Controller;
use App\Models\Admin\Home\HomeSection;
use App\Models\Admin\PageSeo;
use Illuminate\Http\Request;

class HomeSectionController extends Controller
{
    private const HOME_SEO_KEY = 'home';

    public function index(Request $request)
    {
        HomeSection::ensureSeeded();

        $group = $request->query('group');
        $query = HomeSection::orderBy('sort_order');

        if ($group) {
            $query->where('group_name', $group);
        }

        $sections = $query->get();

        return view('admin.home-sections.index', [
            'sections' => $sections,
            'activeGroup' => $group,
            'seo' => PageSeo::forKey(self::HOME_SEO_KEY),
        ]);
    }

    /** Meta title/description of the website home page (route "home"). */
    public function editSeo()
    {
        return view('admin.home-sections.seo', [
            'seo' => PageSeo::forKey(self::HOME_SEO_KEY),
        ]);
    }

    public function updateSeo(Request $request)
    {
        $request->validate(PageSeo::FIELD_RULES);
        PageSeo::saveFor(self::HOME_SEO_KEY, 'Home Page', $request->meta_title, $request->meta_description);

        return redirect()->route('admin.home-sections.index')->with('message', 'Home page SEO updated successfully.');
    }

    public function edit($id)
    {
        $section = HomeSection::findOrFail($id);

        return view('admin.home-sections.edit', [
            'section' => $section,
            'seo' => PageSeo::forKey(self::HOME_SEO_KEY),
        ]);
    }

    public function update(Request $request, $id)
    {
        $section = HomeSection::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:4096',
            'video' => 'nullable|mimetypes:video/mp4,video/webm|max:51200',
            ...PageSeo::FIELD_RULES,
        ]);

        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'description' => $request->description,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $dest = public_path('company/images/home-sections');
            if (!is_dir($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $data['image'] = 'company/images/home-sections/' . $filename;
        }

        if ($request->hasFile('video')) {
            $file = $request->file('video');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $dest = public_path('company/video/home-page');
            if (!is_dir($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $data['video'] = 'company/video/home-page/' . $filename;
        }

        $section->update($data);

        // Every section form carries the home page's meta title/description (one page, one SEO entry).
        PageSeo::saveFor(self::HOME_SEO_KEY, 'Home Page', $request->meta_title, $request->meta_description);

        return redirect()
            ->route('admin.home-sections.index', ['group' => $section->group_name])
            ->with('message', 'Home section updated successfully.');
    }
}
