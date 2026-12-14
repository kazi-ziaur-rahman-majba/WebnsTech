<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\HeaderFooterCms;
use Illuminate\Http\Request;

class HeaderFooterCmsController extends Controller
{
    public function index()
    {
        $cms = HeaderFooterCms::getSettings();
        return view('admin.header_footer_cms.index', compact('cms'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'header_phone'              => 'nullable|string|max:100',
            'header_email'              => 'nullable|email|max:150',
            'header_button_text'        => 'required|string|max:100',
            'header_button_url'         => 'nullable|string|max:255',
            'header_logo'               => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',

            'linkedin_url'              => 'nullable|url|max:255',
            'facebook_url'              => 'nullable|url|max:255',
            'youtube_url'               => 'nullable|url|max:255',
            'pinterest_url'             => 'nullable|url|max:255',
            'twitter_url'               => 'nullable|url|max:255',
            'quora_url'                 => 'nullable|url|max:255',

            'footer_contact_title'      => 'required|string|max:100',
            'footer_phone'              => 'nullable|string|max:100',
            'footer_address'            => 'nullable|string|max:500',
            'footer_subscribe_title'    => 'required|string|max:100',
            'footer_subscribe_subtitle' => 'nullable|string|max:1000',
            'footer_nbr_url'            => 'nullable|url|max:255',
            'footer_basis_url'          => 'nullable|url|max:255',
            'footer_copyright'          => 'nullable|string|max:1000',

            'footer_logo'               => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'footer_nbr_logo'           => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'footer_basis_logo'         => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $cms = HeaderFooterCms::first() ?? new HeaderFooterCms();

        $imageFields = ['header_logo', 'footer_logo', 'footer_nbr_logo', 'footer_basis_logo'];
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = $field . '_' . time() . '.' . $file->getClientOriginalExtension();
                $destination = public_path('company/images/cms');
                if (!file_exists($destination)) {
                    mkdir($destination, 0755, true);
                }
                $file->move($destination, $filename);
                $validated[$field] = 'company/images/cms/' . $filename;
            } else {
                unset($validated[$field]);
            }
        }

        $cms->fill($validated);
        $cms->save();

        HeaderFooterCms::clearCache();

        return redirect()->back()->with('message', 'Header & Footer CMS updated successfully.');
    }
}
