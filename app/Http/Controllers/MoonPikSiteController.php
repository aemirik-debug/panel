<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;
use App\Support\MoonPikStudio;
use App\Support\ProjectStory;
use App\Support\SiteQuality;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;

class MoonPikSiteController extends Controller
{
    public static function screen(string $page, ?Setting $settings = null, array $data = []): View
    {
        abort_unless(MoonPikStudio::active(), 404);

        $headings = [
            'home' => null,
            'services' => 'Hizmetler ve Çözüm Mimarisi',
            'projects' => 'Projeler ve Referanslar',
            'contact' => 'Teklif Al ve İletişim',
            'sectors' => 'Sektör Çözümleri',
            'about' => 'Hakkımızda',
        ];

        $settings ??= Setting::first();

        $data['featureProjects'] = MoonPikStudio::projects()->toBase()->keyBy('slug');

        $project = $data['activeProject'] ?? null;
        if ($product = MoonPikStudio::OWN_PRODUCTS[$project?->slug] ?? null) {
            $story = $project->story();
            $website = ProjectStory::website($project->slug, $story);
            $image = $project->featured_image ? url(Storage::disk('public')->url($project->featured_image)) : asset($product['image']);
            $data['ownedProduct'] = compact('story', 'website', 'image');
            $data['shareImage'] = $image;
            $data['featuredApplication'] = array_filter([
                '@type' => $project->slug === 'ortaknaber' ? 'WebApplication' : 'SoftwareApplication',
                'name' => $project->title,
                'description' => SiteQuality::description($project->description, $product['summary']),
                'applicationCategory' => $product['category'],
                'image' => $image,
                'url' => $website,
                'mainEntityOfPage' => SiteQuality::canonical(),
                'publisher' => ['@id' => url('/').'#kurum'],
            ]);
        }

        if ($page === 'services') {
            $data['offers'] ??= MoonPikStudio::items(Service::where('is_active', true)->orderBy('order')->get(), Service::class);
        }

        return view('studio.stitch.page', $data + [
            'settings' => $settings,
            'screen' => $page,
            'screenTitle' => $headings[$page],
        ]);
    }
}
