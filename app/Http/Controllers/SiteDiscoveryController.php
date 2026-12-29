<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\SectorEntry;
use App\Models\Service;
use App\Models\ServiceArea;
use App\Models\Setting;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use App\Support\SiteQuality;
use App\Support\StitchSectorKit;
use Symfony\Component\HttpFoundation\Response;

final class SiteDiscoveryController
{
    public function robots(): Response
    {
        $policy = "User-agent: *\nDisallow: /admin/\nDisallow: /yonetim/\nDisallow: /livewire/\nDisallow: /api/\n";
        if (! tenant() || SiteQuality::noindex(tenant(), Setting::first())) {
            $policy = "User-agent: *\nDisallow: /\n";
        } else {
            $policy .= 'Sitemap: '.url('/sitemap.xml')."\n";
        }

        return response($policy)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        $site = tenant();
        abort_unless($site && ! SiteQuality::noindex($site, Setting::first()), 404);
        $studio = MoonPikStudio::active();
        $profile = $site->sectorProfile();
        $theme = SectorCatalog::style($site->sector_style, $profile);
        $paths = ['/'];
        $modified = [];
        $add = function (string $path, $record) use (&$paths, &$modified) {
            $paths[] = $path;
            $date = collect([$record->updated_at, $record->published_at])->filter()->max();
            if ($date && ! $date->isFuture()) {
                $modified[rtrim(url('/'), '/').$path] = $date->toAtomString();
            }
        };
        if (\App\Models\DeskPost::enabled()) {
            foreach (\App\Models\DeskPost::visible()->limit(5000)->get(['slug','published_at','updated_at']) as $item) {
                $add('/site/paylasimlar/'.$item->slug, $item);
            }
        }
        if (ServiceArea::enabled()) {
            $areas = ServiceArea::published()->limit(5000)->get(['slug', 'updated_at', 'published_at']);
            if ($areas->isNotEmpty()) {
                $paths[] = '/hizmet-bolgeleri';
                foreach ($areas as $area) {
                    $add('/hizmet-bolgeleri/'.rawurlencode($area->slug), $area);
                }
            }
        }

        foreach (['services' => '/hizmetler', 'contacts' => '/iletisim', 'galleries' => '/foto-galeri', 'products' => '/urunler', 'posts' => '/blog'] as $module => $path) {
            if ($site->publishesModule($module) && (! $studio || $module === 'services' || $module === 'contacts')) {
                $paths[] = $path;
            }
        }
        foreach (['services' => [Service::class, 'is_active', '/servis/'], 'products' => [Product::class, 'is_active', '/urunler/'], 'posts' => [Post::class, 'is_published', '/blog/'], 'pages' => [Page::class, 'is_active', '/']] as $module => [$model, $flag, $prefix]) {
            if (! $site->publishesModule($module) || ($studio && ! in_array($module, ['services', 'pages', 'posts'], true))) {
                continue;
            }
            $records = $model::query()->where($flag, true);
            if (in_array($module, ['pages', 'posts'], true)) {
                $records->due();
                if ($studio && $module === 'posts' && $records->exists()) {
                    $paths[] = '/blog';
                }
            }
            if ($module === 'pages') {
                $records->whereNotIn('slug', ['admin', 'panel', 'yonetim', 'storage', 'iletisim', 'projeler', 'referanslar', 'hizmetler', 'servis', 'blog', 'urunler', 'foto-galeri', 'robots.txt', 'sitemap.xml']);
            }
            $columns = in_array($module, ['pages', 'posts'], true) ? ['slug', 'updated_at', 'published_at'] : ['slug', 'updated_at'];
            foreach ($records->limit(5000)->get($columns) as $record) {
                $add($prefix.rawurlencode($record->slug), $record);
            }
        }

        if ($studio) {
            $paths = [...$paths, '/hakkimizda', '/sektorler', '/projeler', ...MoonPikStudio::projects()->map(fn ($project) => '/projeler/'.rawurlencode($project->slug))->all()];
        } elseif ($profile) {
            if ($site->publishesModule('pages') || StitchSectorKit::available($theme)) {
                $paths[] = '/portal/kurumsal';
            }
            if ($site->hasModule('requests')) {
                $paths[] = '/portal/basvuru';
            }
            $english = $site->hasModule('locales') && SectorEntry::query()->where('module', 'locales')->published()->exists();
            if ($english) {
                $paths[] = '/?dil=en';
            }
            foreach (SectorCatalog::publicModules($site) as $module => $label) {
                $definition = SectorCatalog::MODULES[$module];
                $query = SectorEntry::query()->where('module', $module)->published();
                if ($definition['publicationConsent'] ?? false) {
                    $query->where('details->publication_consent', true);
                }
                if (in_array($module, ['classes', 'slots', 'events_program'], true)) {
                    $query->where('starts_at', '>', now());
                }
                $records = $query->latest('published_at')->limit(5000)->get(['slug', 'details', 'updated_at', 'published_at']);
                if ($records->isEmpty()) {
                    continue;
                }
                $path = '/portal/'.$definition['path'];
                $paths[] = $path;
                foreach ($records as $record) {
                    $location = $path.'/'.rawurlencode($record->slug);
                    $add($location, $record);
                    if ($english && filled($record->details['en']['title'] ?? null)) {
                        $add($location.'?dil=en', $record);
                    }
                }
            }
        }

        $locations = array_map(fn (string $path) => rtrim(url('/'), '/').$path, array_slice(array_values(array_unique($paths)), 0, 50000));

        return response()->view('site.sitemap', compact('locations', 'modified'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
