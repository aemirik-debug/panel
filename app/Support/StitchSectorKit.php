<?php

namespace App\Support;

use App\Models\SectorEntry;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StitchSectorKit
{
    private static array $manifests = [];

    public static function available(?string $theme): bool
    {
        return $theme !== 'arkon-mimarlik' && isset(SectorThemeCatalog::STITCH[$theme]);
    }

    public static function manifest(string $theme): array
    {
        return self::$manifests[$theme] ??= json_decode(
            file_get_contents(resource_path("sector-kits/{$theme}.json")), true, flags: JSON_THROW_ON_ERROR,
        );
    }

    public static function usesScreen(string $screen, array $data): bool
    {
        if ($screen !== 'detail') {
            return true;
        }

        return $data['module'] === self::manifest($data['theme'])['primary_module'];
    }

    public static function view(string $screen, array $data): View
    {
        $theme = $data['theme'];
        $kit = self::manifest($theme);
        $data['kit'] = $kit;
        $data['screen'] = $screen;
        $data['heroTitle'] = ($data['language'] === 'en' ? ($data['english']['hero_title'] ?? null) : null)
            ?: ($data['settings']?->hero_title ?: $kit['title']);
        $data['heroIntro'] = ($data['language'] === 'en' ? ($data['english']['hero_intro'] ?? null) : null)
            ?: ($data['settings']?->hero_subtitle ?: ($data['demo'] ? $kit['intro'] : $data['preset']['intro']));
        $data['heroImage'] = SectorPortal::image($data['settings']?->hero_background, 1440);
        $data['heroButtonLabel'] = ($data['language'] === 'en' ? ($data['english']['hero_button'] ?? null) : null) ?: $data['settings']?->hero_button_text;
        $data['heroButtonUrl'] = $data['customHeroUrl'] ?? null;
        $data['orderedSlots'] = $data['sectionOrder'] ?? fn (array $slots): array => $slots;
        $data['managedHeading'] = fn (string $module, string $default): string => ($data['sectionSettings'][$module]['heading'] ?? null) ?: $default;
        $data['managedDescription'] = fn (string $module): ?string => $data['sectionSettings'][$module]['description'] ?? null;
        $data['contactUrl'] = $data['requestsEnabled'] ? SectorPortal::url('apply') : null;
        $data['detailUrl'] = fn (SectorEntry $row): string => self::entryUrl($row);
        $data['sectionRows'] = fn (string $module) => $data['groups'][$module] ?? collect();
        $data['primaryModule'] = $kit['primary_module'];
        $data['recordImage'] = isset($data['record']) ? SectorPortal::image($data['record']->image, 1440) : null;

        return view('themes.stitch-kit.layout', $data);
    }

    public static function entryUrl(SectorEntry $entry): string
    {
        return SectorPortal::url('show', [SectorCatalog::MODULES[$entry->module]['path'], $entry->slug]);
    }

    public static function records(string $theme, string $profile, string $module): Collection
    {
        $rows = self::manifest($theme)['records'][$module] ?? [];
        if (! $rows || SectorThemeCatalog::STITCH[$theme]['example'] !== $profile) {
            return SectorExamples::records($profile, $module);
        }

        return collect($rows)->values()->map(function (array $row, int $index) use ($module): SectorEntry {
            $definition = SectorCatalog::MODULES[$module];
            $details = $row['details'] ?? [];
            return (new SectorEntry)->setDateFormat('Y-m-d H:i:s')->fill([
                'module' => $module, 'title' => $row['title'], 'slug' => Str::slug($row['title']),
                'summary' => $row['summary'], 'body' => $row['body'] ?? null, 'image' => $row['image'] ?? null,
                'published_at' => now()->subDay()->subMinutes($index), 'details' => $details,
                'starts_at' => isset($definition['fields']['starts_at']) ? now()->addDays(7 + $index)->setTime(14, 0) : null,
                'capacity' => $details['capacity'] ?? null,
            ]);
        });
    }
}
