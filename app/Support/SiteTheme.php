<?php

namespace App\Support;

use App\Models\Menu;
use Illuminate\Support\Str;

class SiteTheme
{
    public const CORPORATE = 'corporate_v2';

    public const CLASSIC = 'theme_1';

    public static function resolve(?string $theme): string
    {
        return ($theme === self::CORPORATE || MoonPikStudio::active()) ? self::CORPORATE : self::CLASSIC;
    }

    public static function options(?string $current = null): array
    {
        $options = [
            self::CORPORATE => 'Modern Kurumsal',
            self::CLASSIC => 'Klasik Kurumsal',
        ];

        if (filled($current) && ! isset($options[$current])) {
            $options[$current] = 'Mevcut tema (klasik görünüm)';
        }

        return $options;
    }

    public static function safeLink(?string $value): ?string
    {
        $value = trim((string) $value);

        if (preg_match('/[\x00-\x20\x7f\\\\]/u', $value)) {
            return null;
        }

        if (str_starts_with($value, '#') || (str_starts_with($value, '/') && ! str_starts_with($value, '//'))) {
            return $value;
        }

        return in_array(parse_url($value, PHP_URL_SCHEME), ['https', 'http'], true) && parse_url($value, PHP_URL_HOST)
            ? $value
            : null;
    }

    public static function canResizeImage(string $path): bool
    {
        return preg_match('~\A[a-z0-9_-][a-z0-9_. /-]{0,250}\.(?:jpe?g|png|webp)\z~i', $path) === 1
            && ! preg_match('~(?:^|/)\.\.(?:/|$)~', $path);
    }

    public static function menuLink(Menu $menu): ?string
    {
        $knownPath = Menu::routeByMenuType((string) $menu->menu_type);
        $fallbackPath = match (Str::slug((string) ($menu->slug ?: $menu->title))) {
            'hakkimizda' => '/hakkimizda',
            'hizmetler' => '/hizmetler',
            'referanslar' => '/referanslar',
            'projeler', 'portfolyo' => '/projeler',
            'blog' => '/blog',
            'iletisim' => '/iletisim',
            default => null,
        };
        if ($menu->page_id && ! $menu->page?->visibleNow()) {
            return null;
        }
        $path = $menu->page?->is_active ? '/'.$menu->page->slug : ($knownPath ?? ($menu->url ?: $fallbackPath));

        if (filled($path) && preg_match('/\A[a-z0-9][a-z0-9_\/-]*\z/i', $path)) {
            $path = '/'.$path;
        }

        return self::safeLink($path);
    }
}
