<?php

namespace App\Support;

use App\Models\{Album, Comment, Event, Map, Menu, Post, Setting, Slider, SocialMedia};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class StudioPublications
{
    private const AREAS = [
        SocialMedia::class => 'social_media', Menu::class => 'menus', Map::class => 'maps',
        Slider::class => 'sliders', Comment::class => 'comments', Album::class => 'galleries',
        Event::class => 'events', Post::class => 'posts',
    ];

    private const COPY = [
        'hero_button_text', 'hero_button_link', 'hero_background', 'services_section_title',
        'services_description', 'portfolio_section_title', 'portfolio_section_description',
        'references_section_title', 'references_section_description', 'cta_title', 'cta_description',
        'footer_text', 'home_sections', 'logo', 'primary_color',
    ];

    /** Called on explicit editor saves. Imported and legacy rows must stay off the bespoke layout. */
    public static function saved(Model $record): void
    {
        $area = self::AREAS[$record::class] ?? null;
        if ((! $area && ! $record instanceof Setting) || ! MoonPikStudio::active()) {
            return;
        }
        $areas = $area ? [$area] : array_filter(self::COPY, static function ($key) use ($record) {
            $value = $record->{$key};
            if ($key === 'primary_color' && $value === '#b59aff') {
                return false;
            }
            if ($key === 'home_sections' && $record->wasRecentlyCreated) {
                return filled($value);
            }

            return $record->wasChanged($key) || ($record->wasRecentlyCreated && filled($value)
                && $value !== (MoonPikStudio::COPY[$key] ?? null));
        });
        foreach ($areas as $name) {
            DB::connection('tenant')->table('studio_publications')
                ->insertOrIgnore(['area' => $name, 'record_id' => $record->getKey()]);
        }
    }

    public static function defaults(): array
    {
        return array_change_key_case(MoonPikStudio::SOCIAL);
    }

    public static function usesSocial(?SocialMedia $social): bool
    {
        return $social && tenant()->publishesModule('social_media')
            && Schema::connection('tenant')->hasTable('studio_publications')
            && DB::connection('tenant')->table('studio_publications')
                ->where('area', 'social_media')->where('record_id', $social->id)->exists();
    }

    public static function networks(?SocialMedia $social): array
    {
        $connected = self::usesSocial($social);
        if (! $connected && (! $social || ! tenant()->publishesModule('social_media')
            || ! Schema::connection('tenant')->hasTable('studio_publications')
            || ! DB::connection('tenant')->table('studio_publications')->where('area', 'desk_whatsapp')
                ->where('record_id', $social->id)->exists())) {
            return MoonPikStudio::SOCIAL;
        }
        $number = preg_replace('/\D/', '', (string) $social->whatsapp_number);

        $networks = $connected ? [
            'Instagram' => SiteTheme::safeLink($social->instagram),
            'Facebook' => SiteTheme::safeLink($social->facebook),
            'LinkedIn' => SiteTheme::safeLink($social->linkedin),
            'X' => SiteTheme::safeLink($social->twitter),
        ] : MoonPikStudio::SOCIAL;

        return array_filter($networks + [
            'WhatsApp' => $number ? 'https://wa.me/'.$number.($social->whatsapp_message
                ? '?'.http_build_query(['text' => $social->whatsapp_message]) : '') : null,
        ]);
    }

    public static function content(string $screen, ?Setting $settings): array
    {
        $result = [
            'links' => [], 'maps' => [], 'slides' => [], 'events' => [], 'logos' => [],
            'albums' => [], 'posts' => [], 'side' => [], 'copy' => [], 'reorder' => false,
        ];
        if (! MoonPikStudio::active() || ! Schema::connection('tenant')->hasTable('studio_publications')) {
            return $result;
        }
        $db = DB::connection('tenant');
        $areas = $db->table('studio_publications')->distinct()->pluck('area');
        if ($areas->isEmpty()) {
            return $result;
        }
        if ($settings?->exists) {
            $keys = $db->table('studio_publications')->where('record_id', $settings->id)
                ->whereIn('area', self::COPY)->pluck('area');
            $result['reorder'] = $keys->contains('home_sections');
            foreach ($keys as $key) {
                if ($key === 'primary_color' && ($settings->{$key} === '#b59aff' || ! preg_match('/^#[0-9a-f]{6}$/iD', (string) $settings->{$key}))) {
                    continue;
                }
                if ($key !== 'home_sections' && filled($settings->{$key})
                    && $settings->{$key} !== (MoonPikStudio::COPY[$key] ?? null)) {
                    $result['copy'][$key] = $settings->{$key};
                }
            }
        }
        $can = fn ($area) => $areas->contains($area) && tenant()->publishesModule($area);
        $selected = static function ($class) use ($db) {
            return $class::query()->whereIn('id', $db->table('studio_publications')
                ->select('record_id')->where('area', self::AREAS[$class]));
        };
        if ($can('menus')) {
            $records = $selected(Menu::class)->where('is_active', true)->withVisiblePage()
                ->with(['page', 'parent' => fn ($q) => $q->withVisiblePage()->where('is_active', true)])
                ->orderBy('order')->orderBy('id')->get();
            foreach ($records->sortBy(fn ($item) => [$item->parent?->order ?? $item->order, (int) filled($item->parent_id), $item->order]) as $item) {
                if ($item->parent_id && ! $item->parent) {
                    continue;
                }
                $url = SiteTheme::menuLink($item);
                if ($url && tenant()->allowsPublicPath($url)) {
                    $result['links'][] = ['title' => $item->title, 'url' => $url, 'parent' => $item->parent?->title];
                }
            }
        }
        if ($can('maps')) {
            foreach ($selected(Map::class)->where('is_active', true)
                ->whereIn('page', $screen === 'contact' ? ['footer', 'iletisim'] : ['footer'])->get() as $map) {
                if ($embed = MapLocation::embed($map->iframe_code)) {
                    $result['maps'][] = ['title' => $map->title, 'embed' => $embed];
                }
            }
        }
        if ($can('galleries') && in_array($screen, ['home', 'services', 'about'], true)) {
            $result['albums'] = $selected(Album::class)->where('is_active', true)
                ->whereJsonContains('show_on', $screen)->orderBy('order')->get()->all();
        }
        if ($screen === 'projects' && $can('comments')) {
            $result['logos'] = $selected(Comment::class)->due()->where('is_active', true)->latest('id')->get()->all();
        }
        if ($screen === 'home') {
            if ($can('sliders')) {
                $slider = $selected(Slider::class)->where('is_active', true)->latest('id')->first();
                $result['slides'] = $slider?->publishedSlides() ?? [];
                if ($slider?->slider_model === 'split_layout') {
                    foreach (['right_top', 'right_bottom'] as $position) {
                        if ($path = $slider->{$position.'_image'}) {
                            $result['side'][] = ['image' => $path, 'caption' => $slider->{$position.'_caption'}];
                        }
                    }
                }
            }
            if ($can('events')) {
                $result['events'] = $selected(Event::class)->where('is_active', true)
                    ->where(fn ($q) => $q->where('end_date', '>=', now())
                        ->orWhere(fn ($q) => $q->whereNull('end_date')->where('start_date', '>=', today())))
                    ->orderBy('start_date')->get()->all();
            }
            if ($can('posts')) {
                $result['posts'] = $selected(Post::class)->due()->where('is_published', true)
                    ->latest('published_at')->latest('id')->limit(3)->get()->all();
            }
        }

        return $result;
    }
}
