<?php

namespace App\Http\Controllers\Admin\Industry;

use App\Http\Controllers\Controller;
use App\Models\Admin\Industry\IndustryClient;
use App\Models\Admin\Industry\IndustryFaq;
use App\Models\Admin\Industry\IndustryGroup;
use App\Models\Admin\Industry\IndustryPageSetting;
use App\Models\Admin\Industry\IndustrySolution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class IndustryPageController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'settings');
        $allowedTabs = ['settings', 'clients', 'groups', 'solutions', 'faqs'];
        if (! in_array($tab, $allowedTabs, true)) {
            $tab = 'settings';
        }

        $setting = IndustryPageSetting::current();

        $clientsQuery = IndustryClient::ordered();
        if ($search = trim((string) $request->query('q', ''))) {
            $clientsQuery->where('name', 'like', '%'.$search.'%');
        }
        if ($sector = $request->query('sector')) {
            if (array_key_exists($sector, IndustryClient::SECTORS)) {
                $clientsQuery->where('sector_slug', $sector);
            }
        }

        return view('admin.industry.index', [
            'tab' => $tab,
            'setting' => $setting,
            'clients' => $clientsQuery->get(),
            'groups' => IndustryGroup::ordered()->get(),
            'solutions' => IndustrySolution::ordered()->get(),
            'faqs' => IndustryFaq::ordered()->get(),
            'sectors' => IndustryClient::SECTORS,
            'filterSearch' => $search,
            'filterSector' => $sector,
        ]);
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'eyebrow' => ['required', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:1000'],
            'hero_primary_cta_label' => ['required', 'string', 'max:80'],
            'hero_primary_cta_url' => ['required', 'string', 'max:255'],
            'hero_secondary_cta_label' => ['required', 'string', 'max:80'],
            'hero_secondary_cta_url' => ['required', 'string', 'max:255'],
            'hero_badge_top_number' => ['nullable', 'string', 'max:20'],
            'hero_badge_top_label' => ['nullable', 'string', 'max:60'],
            'hero_badge_bottom_number' => ['nullable', 'string', 'max:20'],
            'hero_badge_bottom_label' => ['nullable', 'string', 'max:60'],
            'stats' => ['nullable', 'array', 'max:6'],
            'stats.*.number' => ['nullable', 'string', 'max:30'],
            'stats.*.label' => ['nullable', 'string', 'max:120'],
            'featured_title' => ['required', 'string', 'max:255'],
            'featured_subtitle' => ['nullable', 'string', 'max:1000'],
            'directory_title' => ['required', 'string', 'max:255'],
            'directory_subtitle' => ['nullable', 'string', 'max:500'],
            'groups_title' => ['required', 'string', 'max:255'],
            'groups_subtitle' => ['nullable', 'string', 'max:500'],
            'solutions_title' => ['required', 'string', 'max:255'],
            'solutions_subtitle' => ['nullable', 'string', 'max:500'],
            'faq_title' => ['required', 'string', 'max:255'],
            'cta_title' => ['required', 'string', 'max:255'],
            'cta_subtitle' => ['nullable', 'string', 'max:1000'],
            'cta_phone' => ['nullable', 'string', 'max:60'],
            'cta_email' => ['nullable', 'email', 'max:150'],
            'cta_address' => ['nullable', 'string', 'max:500'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
        ]);

        $stats = collect($validated['stats'] ?? [])
            ->filter(fn ($row) => filled($row['number'] ?? null) || filled($row['label'] ?? null))
            ->map(fn ($row) => [
                'number' => trim((string) ($row['number'] ?? '')),
                'label' => trim((string) ($row['label'] ?? '')),
            ])
            ->values()
            ->all();

        $validated['stats'] = $stats;

        $setting = IndustryPageSetting::first() ?? new IndustryPageSetting();
        $setting->fill($validated)->saveOrFail();

        return redirect()->route('admin.industry.index', ['tab' => 'settings'])
            ->with('message', 'Industry page settings saved successfully.');
    }

    // ==================== CLIENTS CRUD ====================

    public function storeClient(Request $request)
    {
        return $this->saveClient($request, new IndustryClient());
    }

    public function updateClient(Request $request, IndustryClient $client)
    {
        return $this->saveClient($request, $client);
    }

    private function saveClient(Request $request, IndustryClient $client)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string', 'max:120'],
            'monogram' => ['nullable', 'string', 'max:8'],
            'sector_slug' => ['required', Rule::in(array_keys(IndustryClient::SECTORS))],
            'sector_label' => ['nullable', 'string', 'max:80'],
            'website_url' => ['nullable', 'url:http,https', 'max:2048'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_hero_showcase' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $oldLogo = $client->logo_path;
        $newLogo = null;

        if ($request->boolean('remove_logo')) {
            $client->logo_path = null;
        }

        if ($request->hasFile('logo')) {
            $newLogo = $request->file('logo')->store('industry-clients', 'public');
            $client->logo_path = $newLogo;
        }

        $client->fill([
            'name' => $validated['name'],
            'short_name' => $validated['short_name'] ?? null,
            'monogram' => $validated['monogram'] ?? IndustryClient::makeMonogram($validated['name']),
            'sector_slug' => $validated['sector_slug'],
            'sector_label' => filled($validated['sector_label'] ?? null)
                ? $validated['sector_label']
                : IndustryClient::SECTORS[$validated['sector_slug']],
            'website_url' => $validated['website_url'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'is_hero_showcase' => $request->boolean('is_hero_showcase'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
        ])->saveOrFail();

        if (($newLogo || $request->boolean('remove_logo')) && $oldLogo && str_starts_with($oldLogo, 'industry-clients/')) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()->route('admin.industry.index', ['tab' => 'clients'])
            ->with('message', $client->wasRecentlyCreated ? 'Client added successfully.' : 'Client updated successfully.');
    }

    public function toggleClientStatus(IndustryClient $client)
    {
        $client->update(['status' => $client->status === 'active' ? 'inactive' : 'active']);

        return redirect()->route('admin.industry.index', ['tab' => 'clients'])
            ->with('message', 'Client status updated.');
    }

    public function destroyClient(IndustryClient $client)
    {
        $logo = $client->logo_path;
        $client->deleteOrFail();

        if ($logo && str_starts_with($logo, 'industry-clients/')) {
            Storage::disk('public')->delete($logo);
        }

        return redirect()->route('admin.industry.index', ['tab' => 'clients'])
            ->with('message', 'Client deleted successfully.');
    }

    // ==================== GROUPS CRUD ====================

    public function storeGroup(Request $request)
    {
        return $this->saveGroup($request, new IndustryGroup());
    }

    public function updateGroup(Request $request, IndustryGroup $group)
    {
        return $this->saveGroup($request, $group);
    }

    private function saveGroup(Request $request, IndustryGroup $group)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'website_url' => ['nullable', 'url:http,https', 'max:2048'],
            'entities_text' => ['nullable', 'string', 'max:5000'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $oldLogo = $group->logo_path;
        $newLogo = null;

        if ($request->boolean('remove_logo')) {
            $group->logo_path = null;
        }

        if ($request->hasFile('logo')) {
            $newLogo = $request->file('logo')->store('industry-groups', 'public');
            $group->logo_path = $newLogo;
        }

        $entities = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['entities_text'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $group->fill([
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'] ?? null,
            'website_url' => $validated['website_url'] ?? null,
            'entities' => $entities,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
        ])->saveOrFail();

        if (($newLogo || $request->boolean('remove_logo')) && $oldLogo && str_starts_with($oldLogo, 'industry-groups/')) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()->route('admin.industry.index', ['tab' => 'groups'])
            ->with('message', $group->wasRecentlyCreated ? 'Group added successfully.' : 'Group updated successfully.');
    }

    public function destroyGroup(IndustryGroup $group)
    {
        $logo = $group->logo_path;
        $group->deleteOrFail();

        if ($logo && str_starts_with($logo, 'industry-groups/')) {
            Storage::disk('public')->delete($logo);
        }

        return redirect()->route('admin.industry.index', ['tab' => 'groups'])
            ->with('message', 'Group deleted successfully.');
    }

    // ==================== SOLUTIONS CRUD ====================

    public function storeSolution(Request $request)
    {
        return $this->saveSolution($request, new IndustrySolution());
    }

    public function updateSolution(Request $request, IndustrySolution $solution)
    {
        return $this->saveSolution($request, $solution);
    }

    private function saveSolution(Request $request, IndustrySolution $solution)
    {
        $validated = $request->validate([
            'badge' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'url' => ['required', 'string', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $solution->fill([
            'badge' => $validated['badge'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'url' => $validated['url'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
        ])->saveOrFail();

        return redirect()->route('admin.industry.index', ['tab' => 'solutions'])
            ->with('message', $solution->wasRecentlyCreated ? 'Solution added successfully.' : 'Solution updated successfully.');
    }

    public function destroySolution(IndustrySolution $solution)
    {
        $solution->deleteOrFail();

        return redirect()->route('admin.industry.index', ['tab' => 'solutions'])
            ->with('message', 'Solution deleted successfully.');
    }

    // ==================== FAQS CRUD ====================

    public function storeFaq(Request $request)
    {
        return $this->saveFaq($request, new IndustryFaq());
    }

    public function updateFaq(Request $request, IndustryFaq $faq)
    {
        return $this->saveFaq($request, $faq);
    }

    private function saveFaq(Request $request, IndustryFaq $faq)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $faq->fill([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
        ])->saveOrFail();

        return redirect()->route('admin.industry.index', ['tab' => 'faqs'])
            ->with('message', $faq->wasRecentlyCreated ? 'FAQ added successfully.' : 'FAQ updated successfully.');
    }

    public function destroyFaq(IndustryFaq $faq)
    {
        $faq->deleteOrFail();

        return redirect()->route('admin.industry.index', ['tab' => 'faqs'])
            ->with('message', 'FAQ deleted successfully.');
    }
}
