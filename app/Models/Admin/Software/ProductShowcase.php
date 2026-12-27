<?php

namespace App\Models\Admin\Software;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

final class ProductShowcase
{
    public const LABELS = [
        'hero' => 'Hero & stats', 'benefits' => 'Highlights',
        'challenges' => 'Comparison', 'modules' => 'Modules & features', 'workflow' => 'Workflow',
        'integration' => 'Data entry', 'deployment' => 'Hosting', 'sectors' => 'User roles',
        'implementation' => 'Support', 'screens' => 'Screen gallery', 'clients' => 'Client logos',
        'technical' => 'Technical requirements', 'faq' => 'FAQ',
    ];

    // MySQL can reorder JSON keys. Keep the editor fields in a predictable order.
    public static function fields(string $key): array
    {
        $extra = match ($key) {
            'hero' => ['badge', 'icon', 'primary_btn_text', 'secondary_btn_text', 'secondary_btn_phone'],
            'challenges' => ['without_title', 'with_title'],
            'modules' => ['cta_text'],
            'faq' => ['cta_title', 'cta_desc', 'cta_btn'],
            default => [],
        };

        return $key === 'modules' ? ['title', ...$extra] : ['title', 'subtitle', ...$extra];
    }

    // Keep the row definitions even when an editor removes the last item.
    public const ROWS = [
        'hero' => ['stats' => ['value', 'label']],
        'challenges' => ['without_items' => [], 'with_items' => []],
        'benefits' => ['items' => ['icon', 'title', 'desc']],
        'modules' => ['items' => ['badge', 'cat', 'icon', 'title', 'desc']],
        'workflow' => ['items' => ['num', 'icon', 'title', 'desc']],
        'integration' => ['items' => ['icon', 'title', 'desc']],
        'deployment' => ['items' => ['icon', 'title', 'desc']],
        'sectors' => ['items' => ['icon', 'name']],
        'implementation' => ['items' => ['step', 'icon', 'title', 'desc']],
        'screens' => ['items' => ['title', 'desc', 'image']],
        'clients' => ['items' => ['name', 'image']],
        'technical' => ['items' => ['label', 'value']],
        'faq' => ['items' => ['q', 'a']],
    ];

    private const DIRECTORY = 'company/images/product_landing/';

    public static function editableSections(array $sections): array
    {
        // Older VAT pages used an editable dashboard instead of a hero image.
        if (! empty($sections['dashboard']['is_active'])) {
            $sections['hero']['banner_image'] ??= 'company/images/vatbangla/hero.png';
        }

        return array_intersect_key($sections, self::LABELS);
    }

    private static function rules(array $previous): array
    {
        $rules = [
            'hero_icon_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'remove_hero_icon_image' => 'sometimes|boolean',
            'uploads' => 'sometimes|array',
            'uploads.*' => 'array',
            'uploads.*.*' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
        ];

        foreach (array_keys($previous) as $key) {
            $rules["sections.$key"] = 'required|array';
            $rules["sections.$key.is_active"] = 'sometimes|boolean';
            foreach (self::fields($key) as $field) {
                $rules["sections.$key.$field"] = 'present|nullable|string|max:3000';
            }
            foreach (self::ROWS[$key] as $list => $columns) {
                $prefix = "sections.$key.$list";
                $rules[$prefix] = 'sometimes|array|max:75';
                $rules[$prefix.'.*'] = $columns ? 'array' : 'required|string|max:1000';
                foreach (array_diff($columns, ['image']) as $column) {
                    $required = in_array($column, ['name', 'title', 'q', 'a', 'label', 'value']);
                    $rules[$prefix.'.*.'.$column] ??= ($required ? 'required' : 'nullable').'|string|max:2000';
                }
            }
        }

        return $rules;
    }

    public static function update(ProductLandingPage $page, Request $request): void
    {
        $previous = self::editableSections($page->sections);
        $request->validate(self::rules($previous));

        $sections = $previous;
        $uploaded = [];
        try {
            foreach ($previous as $key => $section) {
                $input = $request->input("sections.$key");
                $sections[$key]['is_active'] = $request->boolean("sections.$key.is_active");
                foreach (self::fields($key) as $field) {
                    $sections[$key][$field] = $input[$field];
                }

                foreach (self::ROWS[$key] as $list => $columns) {
                    $rows = [];
                    foreach ($input[$list] ?? [] as $index => $row) {
                        if (! ctype_digit((string) $index)) {
                            throw ValidationException::withMessages([$key => 'Invalid row number.']);
                        }
                        if (! $columns) {
                            $rows[] = $row;

                            continue;
                        }
                        $item = array_intersect_key($row, array_flip($columns));
                        if (in_array('image', $columns)) {
                            // Use the original row index to retain images when reordering or deleting rows.
                            $file = $request->file("uploads.$key.$index");
                            $item['image'] = $file ? self::store($file, $uploaded) : ($section[$list][$index]['image'] ?? null);
                            if (! $item['image']) {
                                throw ValidationException::withMessages([$key => 'Choose an image for each new row in '.self::LABELS[$key].'.']);
                            }
                        }
                        $rows[] = $item;
                    }
                    $sections[$key][$list] = $rows;
                }
            }
            foreach (['banner_image', 'icon_image'] as $field) {
                if ($request->hasFile('hero_'.$field)) {
                    $sections['hero'][$field] = self::store($request->file('hero_'.$field), $uploaded);
                } elseif ($request->boolean('remove_hero_'.$field)) {
                    $sections['hero'][$field] = null;
                }
            }
            $page->update([
                'page_slug_id' => $request->input('page_slug_id') ?: null,
                'is_active' => $request->boolean('is_active'),
                'sections' => $sections,
            ]);
        } catch (Throwable $exception) {
            File::delete($uploaded);
            throw $exception;
        }

        foreach (array_diff(self::images($previous), self::images($sections)) as $path) {
            if ($path === self::DIRECTORY.basename($path)) {
                File::delete(self::paths($path));
            }
        }
    }

    private static function images(array $sections): array
    {
        return array_filter([
            $sections['hero']['banner_image'] ?? null,
            $sections['hero']['icon_image'] ?? null,
            ...array_column($sections['screens']['items'] ?? [], 'image'),
            ...array_column($sections['clients']['items'] ?? [], 'image'),
        ]);
    }

    private static function store(UploadedFile $file, array &$uploaded): string
    {
        $path = self::DIRECTORY.$file->hashName();
        foreach (self::paths($path) as $target) {
            File::ensureDirectoryExists(dirname($target));
            $uploaded[] = $target;
            if (! File::copy($file->getRealPath(), $target)) {
                throw new RuntimeException('Could not save the landing page image.');
            }
        }

        return $path;
    }

    private static function paths(string $path): array
    {
        $paths = [public_path($path)];
        if (is_dir(base_path('company/images')) && realpath(public_path('company/images')) !== realpath(base_path('company/images'))) {
            $paths[] = base_path($path);
        }

        return $paths;
    }
}
