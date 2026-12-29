<?php

declare(strict_types=1);

use App\Http\Controllers\DeskPublicController;
use App\Http\Controllers\MoonPikSiteController;
use App\Http\Controllers\SectorSiteController;
use App\Http\Controllers\SiteImageController;
use App\Http\Middleware\RequirePublicSiteModule;
use App\Support\MoonPikStudio;
use App\Support\SectorCatalog;
use App\Support\SiteTheme;
use App\Support\StitchSectorKit;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::get(\App\Support\DanceSchool::PATH, static function () {
        $school = \App\Support\DanceSchool::read()['content'];
        abort_unless($school['enabled'], 404);

        return response()->view('studio.dance.index', ['school' => $school])
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->header('Cache-Control', 'private, no-store');
    })->name('demo.dance');

    Route::get(\App\Support\DanceSchool::PATH.'/gorsel/{photo}', static function (string $photo) {
        $school = \App\Support\DanceSchool::read()['content'];
        $path = 'pekcan/'.$photo;
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        abort_unless(($school['enabled'] || auth()->check()) && \App\Support\DanceSchool::ownsImage($path)
            && $disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'X-Robots-Tag' => 'noindex, noarchive',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    })->where('photo', '[A-Za-z0-9_-]+\.(?:jpg|jpeg|webp|png|JPG|JPEG|WEBP|PNG)')->name('demo.dance.photo');

    Route::post(\App\Support\DanceSchool::PATH.'/talep', \App\Http\Controllers\DanceInquiryController::class)
        ->middleware('throttle:8,1')->name('demo.dance.request');

    // Keep the detector's scripts and network requests on this site, including vendor diagnostics.
    Route::get('/studio/photo-worker', static fn () => response()->file(resource_path('js/photo-worker.js'), [
        'Content-Type' => 'text/javascript; charset=UTF-8',
        'Content-Security-Policy' => "default-src 'none'; script-src blob: 'wasm-unsafe-eval'; connect-src 'self' blob:",
        'X-Content-Type-Options' => 'nosniff',
    ]))->name('desk.photo-worker');

    Route::get('/site/paylasimlar', [DeskPublicController::class, 'show'])->name('desk.index');
    Route::get('/site/paylasimlar/{slug}', [DeskPublicController::class, 'show'])->name('desk.show');
    Route::get('/site/paylasimlar/{slug}/dosya/{slot}', [DeskPublicController::class, 'media'])->whereNumber('slot')->name('desk.media');
    Route::post('/site/sayac', [DeskPublicController::class, 'count'])->middleware('throttle:60,1')->name('desk.count');
    Route::get('/hizmet-bolgeleri/{slug}', \App\Http\Controllers\ServiceAreaController::class)->name('areas');
    Route::get('/robots.txt', [\App\Http\Controllers\SiteDiscoveryController::class, 'robots']);
    Route::get('/sitemap.xml', [\App\Http\Controllers\SiteDiscoveryController::class, 'sitemap']);
    Route::get('/site-image/{width}.webp', SiteImageController::class)
        ->whereIn('width', ['480', '960', '1440'])
        ->middleware('signed')
        ->name('site.image');

    Route::prefix('portal')->group(function () {
        Route::get('/kurumsal', [SectorSiteController::class, 'about'])->name('sector.about');
        Route::get('/basvuru', [SectorSiteController::class, 'application'])->name('sector.apply');
        Route::post('/basvuru', [SectorSiteController::class, 'submit'])->middleware('throttle:8,1')->name('sector.apply.store');
        Route::get('/{catalog}', [SectorSiteController::class, 'index'])->name('sector.index');
        Route::get('/{catalog}/{slug}', [SectorSiteController::class, 'show'])->name('sector.show');
        Route::get('/{catalog}/{slug}/dosya/{field}', [SectorSiteController::class, 'file'])->name('sector.file');
        Route::post('/{catalog}/{slug}/talep', [SectorSiteController::class, 'submit'])->middleware('throttle:8,1')->name('sector.request');
    });

    Route::get('/ornek-siteler/{path?}', function () {
        abort_unless(MoonPikStudio::active(), 404);

        return redirect('/sektorler#ornek-siteler', 301);
    })->where('path', '.*');

    // ANA SAYFA
    Route::get('/', function () {
        if (! MoonPikStudio::active() && tenant()->sectorProfile()) {
            return app(SectorSiteController::class)->home();
        }

        $theme = SiteTheme::resolve(tenant()?->theme);
        
        $site = tenant();
        $services = $site->publishesModule('services') ? \App\Models\Service::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get() : collect();
        
        $sliders = $site->publishesModule('sliders') ? \App\Models\Slider::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get() : collect();
        
        $settings = \App\Models\Setting::first();
        
        $homeAlbums = $site->publishesModule('galleries') ? \App\Models\Album::where('is_active', true)
            ->whereJsonContains('show_on', 'home')
            ->orderBy('order', 'asc')
            ->get() : collect();

        $references = $site->publishesModule('portfolios') ? \App\Models\Portfolio::due()->where('is_active', true)
            ->orderBy('order', 'asc')
            ->get() : collect();
        
        $hasActivePosts = Schema::hasColumn('posts', 'is_active');
        $posts = $site->publishesModule('posts') ? \App\Models\Post::due()
            ->when($hasActivePosts, fn ($query) => $query->where('is_active', true))
            ->where('is_published', true)
            ->when($theme === SiteTheme::CORPORATE, fn ($query) => $query->limit(3))
            ->orderByRaw('COALESCE(published_at, created_at) DESC')
            ->get() : collect();
        
        if (MoonPikStudio::active()) {
            return MoonPikSiteController::screen('home', $settings);
        }

        $home = "themes.{$theme}.pages.welcome";

        return view($home, compact('services', 'sliders', 'settings', 'homeAlbums', 'references', 'posts'));
    });
    
    // SERVİS DETAY
    Route::get('/servis/{slug}', function ($slug) {
        $theme = SiteTheme::resolve(tenant()?->theme);
        
        if (\App\Support\MoonPikStudio::active()) {
            $services = \App\Support\MoonPikStudio::items(
                \App\Models\Service::where('is_active', true)->orderBy('order')->get(),
                \App\Models\Service::class
            );
            $service = $services->first(fn ($row) => $row->slug === $slug);
            abort_unless($service, 404);
            $settings = \App\Models\Setting::first();

            $offers = $services->reject(fn ($offer) => $offer->slug === $service->slug);

            return MoonPikSiteController::screen('services', $settings, [
                'activeService' => $service,
                'offers' => $offers,
                'screenTitle' => $service->meta_title ?: $service->title,
            ]);
        }

        $service = \App\Models\Service::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        
        $settings = \App\Models\Setting::first();
        $services = \App\Models\Service::where('is_active', true)->get();

        if (SectorCatalog::style(tenant()->sector_style, tenant()->sectorProfile()) === 'arkon-mimarlik') {
            return app(SectorSiteController::class)->arkonServices($services, $service);
        }
        
        return view("themes.{$theme}.pages.service-detail", compact('service', 'settings', 'services'));
    })->middleware(RequirePublicSiteModule::class)->name('service.detail');
    
    // HİZMETLER LİSTESİ
    Route::get('/hizmetler', function () {
        $theme = SiteTheme::resolve(tenant()?->theme);
        
        $services = \App\Models\Service::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();
        
        $settings = \App\Models\Setting::first();

        if (SectorCatalog::style(tenant()->sector_style, tenant()->sectorProfile()) === 'arkon-mimarlik') {
            return app(SectorSiteController::class)->arkonServices($services);
        }

        if (\App\Support\MoonPikStudio::active()) {
            $offers = \App\Support\MoonPikStudio::items($services, \App\Models\Service::class);

            return MoonPikSiteController::screen('services', $settings, compact('offers'));
        }

        $serviceAlbums = \App\Models\Album::where('is_active', true)
            ->whereJsonContains('show_on', 'services')
            ->orderBy('order', 'asc')
            ->get();

        return view("themes.{$theme}.pages.services", compact('services', 'settings', 'serviceAlbums'));
    })->middleware(RequirePublicSiteModule::class)->name('services.index');

    Route::get('/foto-galeri', function () {
        $theme = SiteTheme::resolve(tenant()?->theme);

        $albums = \App\Models\Album::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();

        $selectedAlbum = null;
        $selectedSlug = request('album');

        if ($selectedSlug) {
            $selectedAlbum = $albums->firstWhere('slug', $selectedSlug);
        }

        if (! $selectedAlbum) {
            $selectedAlbum = $albums->first();
        }

        $settings = \App\Models\Setting::first();

        return view("themes.{$theme}.pages.photo-gallery", compact('albums', 'selectedAlbum', 'settings'));
    })->middleware(RequirePublicSiteModule::class)->name('photo-gallery.index');

    // URUNLER LISTESI
    Route::get('/urunler', function () {
        $theme = SiteTheme::resolve(tenant()?->theme);

        $activeCategorySlug = request('category');

        $categories = \App\Models\Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->with([
                'children' => fn ($query) => $query->where('is_active', true)->orderBy('name'),
            ])
            ->orderBy('name')
            ->get();

        $filterCategoryIds = [];
        if ($activeCategorySlug) {
            $selectedCategory = \App\Models\Category::query()
                ->where('slug', $activeCategorySlug)
                ->where('is_active', true)
                ->with('children:id,parent_id')
                ->first();

            if ($selectedCategory) {
                $filterCategoryIds = array_merge(
                    [$selectedCategory->id],
                    $selectedCategory->children->pluck('id')->all(),
                );
            }
        }

        $products = \App\Models\Product::query()
            ->where('is_active', true)
            ->when(!empty($filterCategoryIds), function ($query) use ($filterCategoryIds) {
                $query->whereHas('categories', function ($categoryQuery) use ($filterCategoryIds) {
                    $categoryQuery->whereIn('categories.id', $filterCategoryIds);
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $settings = \App\Models\Setting::first();

        return view("themes.{$theme}.pages.products", compact('products', 'categories', 'activeCategorySlug', 'settings'));
    })->middleware(RequirePublicSiteModule::class)->name('products.index');

    // URUN DETAY
    Route::get('/urunler/{slug}', function ($slug) {
        $theme = SiteTheme::resolve(tenant()?->theme);

        $product = \App\Models\Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with(['categories', 'reviews' => fn ($query) => $query->where('is_active', true)])
            ->firstOrFail();

        $relatedProducts = \App\Models\Product::query()
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();

        $categories = \App\Models\Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->with([
                'children' => fn ($query) => $query->where('is_active', true)->orderBy('name'),
            ])
            ->orderBy('name')
            ->get();

        $activeCategorySlug = optional($product->categories->first())->slug;
        $reviews = $product->reviews;
        $averageRating = $reviews->count() > 0 ? round($reviews->avg('rating'), 1) : 0;

        $settings = \App\Models\Setting::first();

        return view("themes.{$theme}.pages.product-detail", compact('product', 'relatedProducts', 'categories', 'activeCategorySlug', 'reviews', 'averageRating', 'settings'));
    })->middleware(RequirePublicSiteModule::class)->name('products.show');
    
    // BLOG LİSTESİ
    Route::get('/blog', function () {
        $theme = SiteTheme::resolve(tenant()?->theme);
        
        $query = \App\Models\Post::due()->where('is_published', true);
        
        if (request('q')) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . request('q') . '%')
                  ->orWhere('content', 'like', '%' . request('q') . '%');
            });
        }
        
        $posts = $query->orderBy('published_at', 'desc')->paginate(9);
        $recentPosts = \App\Models\Post::due()->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();
        
        $settings = \App\Models\Setting::first();
        
        return view("themes.{$theme}.pages.blog", compact('posts', 'recentPosts', 'settings'));
    })->middleware(RequirePublicSiteModule::class)->name('blog.index');
    
    // BLOG DETAY
    Route::get('/blog/{slug}', function ($slug) {
        $theme = SiteTheme::resolve(tenant()?->theme);
        
        $post = \App\Models\Post::due()->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();
        
        $recentPosts = \App\Models\Post::due()->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();
        
        $settings = \App\Models\Setting::first();
        
        return view("themes.{$theme}.pages.blog-detail", compact('post', 'recentPosts', 'settings'));
    })->middleware(RequirePublicSiteModule::class)->name('blog.detail');
    
    // PORTFOLYO
    Route::get('/projeler/{projectSlug}', function (string $projectSlug) {
        abort_unless(\App\Support\MoonPikStudio::active(), 404);
        $projects = \App\Support\MoonPikStudio::projects();
        $project = $projects->firstWhere('slug', $projectSlug);
        abort_unless($project, 404);
        $settings = \App\Models\Setting::first();

        return MoonPikSiteController::screen('projects', $settings, [
            'activeProject' => $project,
            'screenTitle' => $project->title,
        ]);
    })->name('studio.case');

    // İLETİŞİM
    Route::get('/iletisim', function () {
        $theme = SiteTheme::resolve(tenant()?->theme);
        
        $settings = \App\Models\Setting::first();

        if (MoonPikStudio::active()) {
            return MoonPikSiteController::screen('contact', $settings);
        }

        if (tenant()->sectorProfile()) {
            return app(SectorSiteController::class)->contact();
        }

        $maps = collect();

        if (\Illuminate\Support\Facades\Schema::hasTable('maps')) {
            $maps = \App\Models\Map::query()
                ->where('is_active', true)
                ->where('page', 'iletisim')
                ->orderBy('id', 'asc')
                ->get();
        }
        
        return view("themes.{$theme}.pages.contact", compact('settings', 'maps'));
    })->middleware(RequirePublicSiteModule::class)->name('contact.index');
    
    // İLETİŞİM FORM
    Route::post('/iletisim', function () {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'required|string|max:255',
            'message' => tenant()->sectorProfile() === 'saglik' ? 'prohibited' : 'required|string|max:5000',
            'website' => 'prohibited',
        ]);

        $validated['message'] ??= '';

        $validated['form_name'] = 'İletişim Formu';
        if (MoonPikStudio::active() && request()->boolean('_studio_quote')) {
            $extras = request()->validate([
                'company' => 'nullable|string|max:255',
                'timeline' => 'nullable|string|max:255',
                'message' => 'required|string|max:5000',
            ]);
            $details = array_filter([
                filled($extras['company'] ?? null) ? 'Firma: '.$extras['company'] : null,
                filled($extras['timeline'] ?? null) ? 'Hedeflenen süre: '.$extras['timeline'] : null,
                $validated['message'],
            ]);
            $validated['message'] = implode("\n\n", $details);
            $validated['form_name'] = 'Proje Teklifi';
        }
        
        $contact = \App\Models\Contact::create($validated);

        app(\App\Support\SiteFormNotifications::class)->notify($contact, \App\Models\Setting::first(), $validated['form_name'] === 'Proje Teklifi' ? 'quote' : 'contact');
        request()->session()->flash('site_lead', (string) \Illuminate\Support\Str::uuid());
        
        // AJAX request'ler için "OK" cevabı, normal post'lar için redirect with session
        if (request()->header('X-Requested-With') === 'XMLHttpRequest') {
            return response('OK');
        }
        
        return back()->with('success', 'Mesajınız başarıyla gönderildi!');
    })->middleware([RequirePublicSiteModule::class, 'throttle:8,1'])->name('contact.store');

    // ÖZEL SAYFALAR (Menüden bağlanan içerik sayfaları)
    Route::get('/{slug}', function (string $slug) {
        if ($slug === 'hizmet-bolgeleri' && \App\Models\ServiceArea::enabled() && \App\Models\ServiceArea::published()->exists()) {
            return app(\App\Http\Controllers\ServiceAreaController::class)();
        }
        // Laravel retains the original position of this shared page route.
        // Only the Moonpik tenant may resolve the conventional icon aliases.
        $iconTypes = [
            'favicon.ico' => 'image/x-icon',
            'favicon.png' => 'image/png',
            'apple-touch-icon.png' => 'image/png',
            'site.webmanifest' => 'application/manifest+json',
        ];
        if (isset($iconTypes[$slug]) && MoonPikStudio::active()) {
            return response()->file(public_path('studio/icons/'.$slug), [
                'Content-Type' => $iconTypes[$slug],
                'Cache-Control' => 'public, max-age=86400',
            ]);
        }
        $theme = SiteTheme::resolve(tenant()?->theme);

        if (MoonPikStudio::active() && in_array($slug, ['hakkimizda', 'sektorler'], true)) {
            return MoonPikSiteController::screen($slug === 'hakkimizda' ? 'about' : 'sectors');
        }

        if (!\Illuminate\Support\Facades\Schema::hasTable('pages')) {
            abort(404);
        }

        $page = \App\Models\Page::due()->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        $sectorTheme = SectorCatalog::style(tenant()->sector_style, tenant()->sectorProfile());
        if ($sectorTheme === 'arkon-mimarlik') {
            return app(SectorSiteController::class)->arkonPage($page);
        }
        if (StitchSectorKit::available($sectorTheme)) {
            return app(SectorSiteController::class)->kitInformation($page);
        }

        $settings = \App\Models\Setting::first();

        $aboutAlbums = collect();
        if ($slug === 'hakkimizda') {
            $aboutAlbums = \App\Models\Album::where('is_active', true)
                ->whereJsonContains('show_on', 'about')
                ->orderBy('order', 'asc')
                ->get();
        }

        return view("themes.{$theme}.pages.custom-page", compact('page', 'settings', 'aboutAlbums'));
    })->where('slug', '^(?!admin|panel|storage|projeler|referanslar|hizmetler|servis|blog|iletisim|urunler|foto-galeri|robots\.txt$|sitemap\.xml$)[^/]+$')
        ->middleware(RequirePublicSiteModule::class)->name('pages.show');
});

// API ROUTES (Duyurular, İçerik, vb.)
Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->prefix('api')->group(function () {
    Route::get('/announcements', [\App\Http\Controllers\Api\AnnouncementController::class, 'index']);
    Route::get('/announcements/{announcement}', [\App\Http\Controllers\Api\AnnouncementController::class, 'show']);
    Route::post('/announcements/{announcement}/view', [\App\Http\Controllers\Api\AnnouncementController::class, 'view']);
});
