<?php

namespace App\Support;

use App\Models\Setting;
use App\Models\Tenant;
use Illuminate\Support\Str;

final class SiteQuality
{
    public const KEY = 'site_quality';

    public static function settings(?Setting $setting): array
    {
        $value = collect($setting?->home_sections)->firstWhere('key', self::KEY)['value'] ?? [];

        return self::clean(is_array($value) ? $value : []);
    }

    public static function clean(array $settings): array
    {
        $result = ['noindex' => (bool) ($settings['noindex'] ?? false)];
        foreach (['meta_pixel' => '/\A[0-9]{6,25}\z/', 'google_verification' => '/\A[A-Za-z0-9_-]{8,150}\z/'] as $key => $pattern) {
            $value = trim((string) ($settings[$key] ?? ''));
            if (preg_match($pattern, $value)) {
                $result[$key] = $value;
            }
        }
        foreach (['quote_email', 'request_email'] as $key) {
            $value = trim((string) ($settings[$key] ?? ''));
            if (strlen($value) <= 254 && filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    public static function analytics(?Setting $settings): ?string
    {
        $value = strtoupper(trim((string) $settings?->google_analytics));

        return preg_match('/\AG-[A-Z0-9]{5,20}\z/', $value) ? $value : null;
    }

    public static function noindex(?Tenant $site, ?Setting $settings): bool
    {
        return $site?->getKey() === 'moonpik-insaat-test' || self::settings($settings)['noindex'];
    }

    public static function canonical(string $language = 'tr'): string
    {
        $url = request()->url();
        $query = [];
        if ($language === 'en') {
            $query['dil'] = 'en';
        }
        $page = request()->query('page');
        if (is_scalar($page) && filter_var($page, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2]])
            && (request()->routeIs('sector.index', 'blog.index', 'products.index'))) {
            $query['page'] = (int) $page;
        }

        return $url.($query ? '?'.http_build_query($query) : '');
    }

    public static function versionedAsset(string $path): string
    {
        return asset($path).'?v='.filemtime(public_path($path));
    }

    public static function description(?string ...$options): string
    {
        foreach ($options as $option) {
            $text = Str::squish(html_entity_decode(strip_tags((string) $option), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($text !== '') {
                return Str::limit($text, 160, '');
            }
        }

        return '';
    }
}
