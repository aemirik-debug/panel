<?php

namespace App\Support;

use App\Models\SectorEntry;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\URL;

class SectorPortal
{
    public static function url(string $page, array $parameters = [], ?string $language = null): string
    {
        $demo = request()->attributes->get('sector.demo');
        $language ??= request()->attributes->get('sector.language', 'tr');
        if ($language === 'en') {
            $parameters['dil'] = 'en';
        }
        if ($demo) {
            $parameters = ['profile' => $demo] + $parameters;
            $theme = request()->attributes->get('sector.theme');
            if ($theme) {
                $parameters['stil'] ??= $theme;
            }

            return Filament::getPanel('admin')->route('sector-preview.'.$page, $parameters);
        }

        return $page === 'home' ? url('/').($language === 'en' ? '?dil=en' : '') : route('sector.'.$page, $parameters);
    }

    public static function text(string $key): string
    {
        return Lang::get('sector.'.$key, [], request()->attributes->get('sector.language', 'tr'), false);
    }

    public static function weekdays(string $language): array
    {
        return $language === 'en' ? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] : ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'];
    }

    public static function copy(SectorEntry $record, string $field): ?string
    {
        return request()->attributes->get('sector.language') === 'en'
            ? ($record->details['en'][$field] ?? null) ?: $record->{$field}
            : $record->{$field};
    }

    public static function image(?string $path, int $width): ?string
    {
        if (! $path) {
            return null;
        }
        if (str_starts_with($path, 'studio/') && SiteTheme::canResizeImage($path)) {
            return asset($path);
        }

        return URL::signedRoute('site.image', ['width' => $width, 'file' => $path]);
    }
}
