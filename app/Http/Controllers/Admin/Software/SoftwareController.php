<?php

namespace App\Http\Controllers\Admin\Software;

use App\Http\Controllers\Controller;
use App\Models\Admin\PageSeo;
use App\Models\Admin\Software\Software;
use App\Models\Admin\Software\SoftwareCard;
use Database\Seeders\VatBanglaSeeder;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SoftwareController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['software_all']['softwares']['software_manage']) && $permissionData['software_all']['softwares']['software_manage'] == 'software_manage') {
                // Keep inactive and duplicate rows available to administrators.
                $records = Software::query()->useWritePdo()
                    ->select(['id', 'name', 'short_name', 'software_slug', 'logo', 'logo_alt', 'status', 'popular_status'])
                    ->selectSub(Software::from('software as original')->selectRaw('MIN(original.id)')
                        ->whereColumn('original.software_slug', 'software.software_slug'), 'original_id')
                    ->orderBy('id')->get();
                $hasVatBangla = $records->contains(VatBanglaSeeder::matches(...));

                return response()->view('admin.software.manage', compact('records', 'hasVatBangla'))
                    ->header('Cache-Control', 'private, no-store');
            } else {
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['software_all']['softwares']['software_create']) && $permissionData['software_all']['softwares']['software_create'] == 'software_create') {
                return view('admin.software.index');
            } else {
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            if ($request->input('restore_default') === 'vatbangla') {
                return $this->restoreVatBangla($request);
            }

            $request->validate([
                'name' => ['required', 'string', 'max:255', 'unique:software,name'],
                'short_name' => ['required', 'string', 'max:60', 'unique:software,short_name'],
            ] + PageSeo::FIELD_RULES + SoftwareCard::rules($request));
            $slug = Str::slug($request->name);
            if ($slug === '' || Software::where('software_slug', $slug)->exists()) {
                throw ValidationException::withMessages(['name' => 'Choose a name with a new software URL.']);
            }
            $software = Software::createSoftware($request);
            PageSeo::saveFor(PageSeo::softwareKey($software->software_slug), $software->name, $request->meta_title, $request->meta_description);

            return back()->with('message', 'Software saved successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    private function restoreVatBangla(Request $request)
    {
        $permissions = json_decode($request->user()->permission, true)['software_all']['softwares'] ?? [];
        abort_unless(($permissions['software_manage'] ?? null) === 'software_manage'
            && ($permissions['software_create'] ?? null) === 'software_create', 403);

        $created = DB::transaction(function () {
            $records = Software::lockForUpdate()->get(['id', 'name', 'short_name', 'software_slug']);
            if ($records->contains(VatBanglaSeeder::matches(...))) {
                return false;
            }

            (new VatBanglaSeeder)->run();

            return true;
        });

        return redirect()->route('software.index', ['q' => 'VATBangla'])
            ->with('message', $created ? 'VATBangla added to Manage Software.' : 'VATBangla is already listed.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $software_slug)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['software_all']['softwares']['software_detail']) && $permissionData['software_all']['softwares']['software_detail'] == 'software_detail') {
                $software = $this->findSoftware($software_slug);

                if ($software) {
                    return view('admin.software.detail', [
                        'software' => $software,
                    ]);
                } else {
                    return view('admin.error.error');
                }
            } else {
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $software_slug)
    {
        try {
            $permissionData = json_decode(Auth::user()->permission, true);
            if ($permissionData && isset($permissionData['software_all']['softwares']['software_edit']) && $permissionData['software_all']['softwares']['software_edit'] == 'software_edit') {
                $software = $this->findSoftware($software_slug);

                if ($software) {
                    return view('admin.software.edit', [
                        'software' => $software,
                        'seo' => PageSeo::forKey(PageSeo::softwareKey($software->software_slug)),
                    ]);
                } else {
                    return view('admin.error.error');
                }
            } else {
                return view('admin.error.error');
            }
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    private function findSoftware(string $slug): ?Software
    {
        return Software::where('software_slug', $slug)
            ->when(request()->has('record'), fn ($query) => $query->whereKey(request()->integer('record')))
            ->oldest('id')->first();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $current = Software::findOrFail($id, ['id', 'software_slug', 'home_card']);
            $request->validate(PageSeo::FIELD_RULES + SoftwareCard::rules($request, $current));
            $software = Software::updateSoftware($request, $id);
            if (Software::originals()->whereKey($id)->exists()) {
                PageSeo::rekey(PageSeo::softwareKey($current->software_slug), PageSeo::softwareKey($software->software_slug));
                PageSeo::saveFor(PageSeo::softwareKey($software->software_slug), $software->name, $request->meta_title, $request->meta_description);
            }

            return redirect('/admin/software')->with('message', 'Software updated successfully.');

        } catch (DecryptException $e) {
            return view('admin.error.error');
        }

    }

    /**
     * Change Status the specified resource.
     */
    public function changeSoftwareStatus($id)
    {
        try {
            $software = Software::select('status')->where('id', $id)->first();
            if ($software->status == 'active') {
                $status = 'inActive';
            } elseif ($software->status == 'inActive') {
                $status = 'active';
            }
            Software::where('id', $id)->update(['status' => $status]);

            return back()->with('message', 'Selected software status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Change Status the specified resource.
     */
    public function changePopularSoftwareStatus($id)
    {
        try {
            $popular_software = Software::select('popular_status')->where('id', $id)->first();
            if ($popular_software->popular_status == 'active') {
                $popular_status = 'inActive';
            } elseif ($popular_software->popular_status == 'inActive') {
                $popular_status = 'active';
            }
            Software::where('id', $id)->update(['popular_status' => $popular_status]);

            return back()->with('message', 'Selected popular software status changed successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            Software::deleteSoftware($id);

            return redirect('/admin/software')->with('message', 'Software deleted successfully.');
        } catch (DecryptException $e) {
            return view('admin.error.error');
        }
    }
}
