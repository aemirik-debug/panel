<?php

namespace App\Filament;

use App\Models\Setting;
use App\Support\MoonPikStudio;
use Illuminate\Support\Str;

class PanelIdentity
{
    public static function siteName(): string
    {
        $site = tenant();
        if (! $site) {
            return 'MoonPik';
        }

        $key = self::class.':'.$site->getTenantKey();
        if (! request()->attributes->has($key)) {
            $studio = MoonPikStudio::active($site);
            $settingsName = $site->hasModule('settings') || $studio
                ? Setting::query()->value('site_name')
                : null;
            $defaultName = $studio ? 'MoonPik Teknoloji' : Str::headline($site->getTenantKey());

            request()->attributes->set($key, $settingsName ?: ($site->site_label ?: $defaultName));
        }

        return request()->attributes->get($key);
    }

    public static function initials(string $name): string
    {
        return collect(preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY))
            ->take(2)
            ->map(fn (string $word): string => Str::upper(Str::substr($word, 0, 1)))
            ->implode('') ?: 'M';
    }
}
