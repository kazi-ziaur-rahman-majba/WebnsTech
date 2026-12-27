<?php

namespace App\Models\Admin\Software;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Throwable;

final class SoftwareCard
{
    public const ICONS = [
        'Steps ERP' => 'LayoutGrid', 'Steps HRMS' => 'Users', 'Steps AFS' => 'Wallet',
        'Steps SCM' => 'Truck', 'Steps IMS' => 'Boxes', 'Steps PPMS' => 'Factory',
        'Steps SDM' => 'ChartNoAxesCombined', 'Steps DIS' => 'Warehouse', 'Steps CRM' => 'Handshake',
        'Steps FAMS' => 'Building2', 'Steps FMS' => 'Landmark', 'Steps VMS' => 'Car',
        'Steps POS' => 'ShoppingCart', 'VATBangla' => 'ReceiptText', 'Steps eTender' => 'FileCheck',
    ];

    private const DIRECTORY = 'company/images/software-cards/';

    public static function presetIcon(array $card, string $shortName): string
    {
        $preset = $card['preset_icon'] ?? $card['icon'] ?? null;

        return in_array($preset, self::ICONS, true) ? $preset : (self::ICONS[$shortName] ?? 'LayoutGrid');
    }

    public static function presetTitleType(array $card): string
    {
        return ($card['preset_title_type'] ?? $card['title_type'] ?? null) === 'logo' ? 'logo' : 'text';
    }

    public static function defaults(string $shortName, ?int $order = null): array
    {
        return [
            'icon' => self::presetIcon([], $shortName),
            'title_type' => 'text',
            'button_text' => 'View details',
            'order' => $order,
        ];
    }

    public static function rules(Request $request, ?Software $software = null): array
    {
        $rules = [
            'card' => ['sometimes', 'array', 'min:1'],
            'card.icon' => ['required_with:card', Rule::in([...array_values(self::ICONS), 'upload'])],
            'card.title_type' => ['required_with:card', Rule::in(['text', 'logo', 'upload'])],
            'card.title' => ['nullable', 'string', 'max:80'],
            'card.description' => ['nullable', 'string', 'max:255'],
            'card.button_text' => ['nullable', 'string', 'max:40'],
            'card.order' => ['nullable', 'integer', 'min:1', 'max:9999'],
        ];
        foreach (['icon' => 'icon', 'title' => 'title_type'] as $key => $mode) {
            $required = $request->input("card.$mode") === 'upload' && empty($software?->home_card[$key.'_image']);
            $rules["card.{$key}_image"] = [Rule::requiredIf($required), 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        }

        return $rules;
    }

    public static function save(Software $software, Request $request): void
    {
        if (! $request->has('card')) {
            $software->save();

            return;
        }

        $previous = $software->home_card ?? [];
        $card = $request->only(['card.icon', 'card.title_type', 'card.title', 'card.description', 'card.button_text', 'card.order'])['card'];
        $uploaded = [];
        try {
            foreach (['icon' => 'icon', 'title' => 'title_type'] as $key => $mode) {
                $field = $key.'_image';
                $file = $request->file("card.$field");
                if (! $file) {
                    if ($card[$mode] === 'upload') {
                        $card[$field] = $previous[$field];
                    }

                    continue;
                }
                $card[$mode] = 'upload';
                $path = self::DIRECTORY.$file->hashName();
                $uploaded[] = $path;
                foreach (self::paths($path) as $target) {
                    File::ensureDirectoryExists(dirname($target));
                    if (! File::copy($file->getRealPath(), $target)) {
                        throw new \RuntimeException('Could not store software card image.');
                    }
                }
                $card[$field] = $path;
            }
            if ($card['icon'] === 'upload') {
                $card['preset_icon'] = self::presetIcon($previous, $software->short_name ?? '');
            }
            if ($card['title_type'] === 'upload') {
                $card['preset_title_type'] = self::presetTitleType($previous);
            }
            $software->home_card = $card;
            $software->save();
        } catch (Throwable $exception) {
            self::removeImages($uploaded);
            throw $exception;
        }

        self::removeImages(array_diff(self::images($previous), self::images($card)));
    }

    public static function images(array $card): array
    {
        return array_intersect_key($card, array_flip(['icon_image', 'title_image']));
    }

    public static function removeImages(array $images): void
    {
        foreach ($images as $path) {
            if ($path === self::DIRECTORY.basename($path)
                && ! Software::where('home_card->icon_image', $path)->orWhere('home_card->title_image', $path)->exists()) {
                File::delete(self::paths($path));
            }
        }
    }

    private static function paths(string $path): array
    {
        // The site supports both Laravel's public folder and a project-root web server.
        $paths = [public_path($path)];
        if (is_dir(base_path('company/images')) && realpath(public_path('company/images')) !== realpath(base_path('company/images'))) {
            $paths[] = base_path($path);
        }

        return $paths;
    }
}
