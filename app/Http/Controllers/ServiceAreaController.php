<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceArea;
use App\Models\Setting;
use App\Support\MoonPikStudio;
use App\Support\SiteQuality;
use Illuminate\View\View;

final class ServiceAreaController
{
    public function __invoke(?string $slug = null): View
    {
        abort_unless(ServiceArea::enabled(), 404);
        $areas = ServiceArea::published()->orderBy('city')->get();
        $area = $slug === null ? null : $areas->first(fn ($item) => $item->slug === $slug);
        abort_if($areas->isEmpty() || ($slug !== null && ! $area), 404);
        $studio = MoonPikStudio::active();
        $settings = Setting::first();
        $brand = $studio ? 'MoonPik Teknoloji' : ($settings?->site_name ?: tenant()->name);
        $noindex = SiteQuality::noindex(tenant(), $settings);
        $service = $area?->service_slug && tenant()->publishesModule('services')
            ? Service::where('is_active', true)->where('slug', $area->service_slug)->first() : null;
        $title = $area?->title ?? ($studio ? 'Şehirlere göre yazılım ve web çözümleri' : 'Hizmet bölgeleri');
        $intro = $area?->intro ?? ($studio
            ? 'Haber merkezlerinden üretim tesislerine, farklı işlerin web tasarım, SEO, mobil uygulama ve yapay zekâ ihtiyaçlarını örneklerle inceleyin.'
            : $brand.' hizmetlerini ve uygulama örneklerini bölgelere göre inceleyin.');
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $area ? 'Service' : 'CollectionPage',
            'name' => $title, 'description' => $intro, 'url' => SiteQuality::canonical(),
        ];
        if ($area) {
            $schema['areaServed'] = $area->city;
            $schema['provider'] = ['@type' => 'Organization', 'name' => $brand, 'url' => url('/')];
        }

        return view('site.areas', compact('areas', 'area', 'studio', 'brand', 'noindex', 'service', 'title', 'intro', 'schema'));
    }
}
