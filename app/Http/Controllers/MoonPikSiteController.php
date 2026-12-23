<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Setting;
use App\Support\MoonPikStudio;
use Illuminate\Contracts\View\View;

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

        if (in_array($page, ['projects', 'home'], true)) {
            $data['featureProjects'] = MoonPikStudio::projects()->toBase()->keyBy('slug');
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
