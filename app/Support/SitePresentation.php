<?php

namespace App\Support;

use App\Models\SectorEntry;
use App\Models\Setting;
use App\Models\Tenant;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SitePresentation
{
    public const KEY = 'site_presentation';

    public static function settings(?array $rows): array
    {
        $value = collect($rows)->firstWhere('key', self::KEY)['value'] ?? [];

        return self::clean(is_array($value) ? $value : []);
    }

    public static function clean(array $settings): array
    {
        $clean = [];
        foreach (['hero_kicker' => 120, 'about_heading' => 120, 'contact_heading' => 120, 'contact_intro' => 450, 'hours' => 160] as $key => $max) {
            if (is_string($settings[$key] ?? null) && ($text = trim($settings[$key])) !== '') {
                $clean[$key] = Str::limit($text, $max, '');
            }
        }
        $clean['custom_menu'] = (bool) ($settings['custom_menu'] ?? false);
        $clean['show_module_index'] = (bool) ($settings['show_module_index'] ?? true);

        if (is_array($settings['showcase_order'] ?? null)) {
            $knownProjects = MoonPikStudio::PROJECTS + MoonPikStudio::OWN_PRODUCTS;
            $clean['showcase_order'] = array_values(array_unique(array_filter(
                $settings['showcase_order'],
                fn ($slug): bool => is_string($slug) && isset($knownProjects[$slug]),
            )));
        }

        return $clean;
    }

    public static function content(Tenant $site, ?Setting $settings): array
    {
        $blocks = $site->hasModule('site_blocks')
            ? SectorEntry::query()->where('module', 'site_blocks')->published()
                ->latest('published_at')->latest('id')->limit(60)->get()
                ->sortBy(fn (SectorEntry $record) => (int) ($record->details['position'] ?? 100))->values()
            : collect();
        $notice = $site->hasModule('site_notices')
            ? SectorEntry::query()->where('module', 'site_notices')->published()
                ->where(fn ($query) => $query->whereNull('details->expires_at')->orWhere('details->expires_at', '>', now()->toDateTimeString()))
                ->latest('published_at')->latest('id')->first()
            : null;
        $sections = collect(SectorCatalog::homeSections($site, $settings?->home_sections))
            ->mapWithKeys(fn (array $row) => [substr($row['key'], 7) => $row]);
        $metrics = $site->hasModule('project_metrics')
            ? SectorEntry::query()->where('module', 'project_metrics')->published()->latest('published_at')->latest('id')->limit(8)->get()
            : collect();
        $custom = self::settings($settings?->home_sections);
        $actualOrder = collect($settings?->home_sections)->pluck('key')->filter(fn ($key) => is_string($key) && str_starts_with($key, 'sector_'))
            ->map(fn (string $key) => substr($key, 7))->values()->all();
        $accent = preg_match('/\A#[a-f0-9]{6}\z/i', (string) $settings?->primary_color) ? $settings->primary_color : null;

        return [
            'presentation' => $custom, 'siteBlocks' => $blocks, 'siteNotice' => $notice, 'siteMetrics' => $metrics, 'sectionSettings' => $sections,
            'sectionOrder' => fn (array $slots): array => array_values(array_unique([...array_intersect($actualOrder, $slots), ...$slots])),
            'customHeroUrl' => self::link($settings?->hero_button_link, $site),
            'siteAccent' => $accent, 'onSiteAccent' => $accent ? self::foreground($accent) : null,
        ];
    }

    public static function link(?string $value, Tenant $site): ?string
    {
        $url = SiteTheme::safeLink($value);

        return $url && $site->allowsPublicPath($url) ? $url : null;
    }

    public static function blocksAt(?Collection $blocks, string $placement, ?string $page = null): Collection
    {
        return ($blocks ?? collect())->filter(fn (SectorEntry $record): bool =>
            ($record->details['placement'] ?? null) === $placement
            && ($placement !== 'page' || ($record->details['page_slug'] ?? null) === $page)
        );
    }

    private static function foreground(string $background): string
    {
        $rgb = array_map(fn (string $pair): float => hexdec($pair) / 255, str_split(substr($background, 1), 2));
        [$red, $green, $blue] = array_map(fn (float $channel): float => $channel <= .04045 ? $channel / 12.92 : (($channel + .055) / 1.055) ** 2.4, $rgb);

        return (.2126 * $red + .7152 * $green + .0722 * $blue) > .179 ? '#111827' : '#ffffff';
    }
}
