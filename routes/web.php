<?php

use Illuminate\Support\Facades\Route;
use App\Models\Service; 


Route::get('/blog', function () {
    $theme = 'theme_1';

    $query = \App\Models\Post::query()->where('is_published', true);

    if (request('q')) {
        $query->where(function ($q) {
            $q->where('title', 'like', '%' . request('q') . '%')
                ->orWhere('content', 'like', '%' . request('q') . '%');
        });
    }

    $posts = $query->orderBy('published_at', 'desc')->paginate(9);
    $recentPosts = \App\Models\Post::where('is_published', true)
        ->orderBy('published_at', 'desc')
        ->limit(5)
        ->get();

    $settings = \App\Models\Setting::first();

    return view("themes.{$theme}.pages.blog", compact('posts', 'recentPosts', 'settings'));
})->name('blog.index');

Route::get('/blog/{slug}', function ($slug) {
    $theme = 'theme_1';

    $post = \App\Models\Post::where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();

    $recentPosts = \App\Models\Post::where('is_published', true)
        ->where('id', '!=', $post->id)
        ->orderBy('published_at', 'desc')
        ->limit(5)
        ->get();

    $settings = \App\Models\Setting::first();

    return view("themes.{$theme}.pages.blog-detail", compact('post', 'recentPosts', 'settings'));
})->name('blog.show');


// 1. ANA SAYFA (Central - Fallback to theme_1)
Route::get('/', function () {
    $theme = 'theme_1'; // Central domain için fallback tema
    
    $services = \App\Models\Service::where('is_active', true)
        ->orderBy('order', 'asc')
        ->get();
    
    $sliders = \App\Models\Slider::where('is_active', true)
        ->orderBy('order', 'asc')
        ->get();
    
    $settings = \App\Models\Setting::first();

    $homeAlbums = \App\Models\Album::where('is_active', true)
        ->whereJsonContains('show_on', 'home')
        ->orderBy('order', 'asc')
        ->get();

    $references = \App\Models\Portfolio::where('is_active', true)
        ->orderBy('order', 'asc')
        ->get();

    $posts = \App\Models\Post::where('is_active', true)->orderBy('created_at', 'desc')->get();
    
    return view("themes.{$theme}.pages.welcome", compact('services', 'sliders', 'settings', 'homeAlbums', 'references', 'posts'));
});

// 2. HİZMET DETAY
Route::get('/servis/{slug}', function ($slug) {
    $theme = 'theme_1';
    
    $service = \App\Models\Service::where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    $settings = \App\Models\Setting::first();
    $services = \App\Models\Service::where('is_active', true)->get();

    return view("themes.{$theme}.pages.service-detail", compact('service', 'settings', 'services'));
})->name('service.detail');

// 3. HİZMETLER LİSTESİ
Route::get('/hizmetler', function () {
    $theme = 'theme_1';
    
    $services = \App\Models\Service::where('is_active', true)
        ->orderBy('order', 'asc')
        ->get();
    
    $settings = \App\Models\Setting::first();

    $serviceAlbums = \App\Models\Album::where('is_active', true)
        ->whereJsonContains('show_on', 'services')
        ->orderBy('order', 'asc')
        ->get();

    return view("themes.{$theme}.pages.services", compact('services', 'settings', 'serviceAlbums'));
})->name('services.index');

Route::get('/foto-galeri', function () {
    $theme = 'theme_1';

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
})->name('photo-gallery.index');

// 3.1 URUNLER LISTESI
Route::get('/urunler', function () {
    $theme = 'theme_1';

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
})->name('products.index');

Route::get('/urunler/{slug}', function ($slug) {
    $theme = 'theme_1';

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
})->name('products.show');

// 4. PORTFOLYO
// 4. PORTFOLYO (redirect to /projeler)
Route::get('/portfolyo', function () {
    return redirect('/projeler', 301);
});

// 5. İLETİŞİM
Route::get('/iletisim', function () {
    $theme = 'theme_1';
    
    $settings = \App\Models\Setting::first();
    $maps = collect();

    if (\Illuminate\Support\Facades\Schema::hasTable('maps')) {
        $maps = \App\Models\Map::query()
            ->where('is_active', true)
            ->where('page', 'iletisim')
            ->orderBy('id', 'asc')
            ->get();
    }
    
    return view("themes.{$theme}.pages.contact", compact('settings', 'maps'));
})->name('contact.index');

Route::post('/iletisim', function () {
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:50',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ]);

    $validated['form_name'] = 'İletişim Formu';
    
    $contact = \App\Models\Contact::create($validated);

    $settings = \App\Models\Setting::first();

    if (
        $settings?->send_contact_notifications &&
        filled($settings->contact_notification_email)
    ) {
        try {
            \Illuminate\Support\Facades\Mail::to($settings->contact_notification_email)
                ->send(new \App\Mail\ContactFormSubmittedMail($contact, null));
        } catch (\Throwable $e) {
            report($e);
        }
    }
    
    // AJAX request'ler için "OK" cevabı, normal post'lar için redirect with session
    if (request()->header('X-Requested-With') === 'XMLHttpRequest') {
        return response('OK');
    }
    
    return back()->with('success', 'Mesajınız başarıyla gönderildi!');
})->name('contact.store');

// 6. PROJELER
Route::get('/projeler', function () {
    $theme = 'theme_1';
    
    $portfolios = \App\Models\Portfolio::where('is_active', true)
        ->orderBy('order', 'asc')
        ->get();
    
    $settings = \App\Models\Setting::first();
    
    return view("themes.{$theme}.pages.projeler", compact('portfolios', 'settings'));
})->name('portfolio.index');

// 7. REFERANSLAR
Route::get('/referanslar', function () {
    $theme = 'theme_1';
    
    $clients = \App\Models\Gallery::where('is_active', true)
        ->orderBy('order', 'asc')
        ->get();
    
    $testimonials = \App\Models\Comment::where('is_active', true)
        ->orderBy('created_at', 'desc')
        ->get();
    
    $settings = \App\Models\Setting::first();
    
    return view("themes.{$theme}.pages.references", compact('clients', 'testimonials', 'settings'));
})->name('references.index');

// Tenant API fallback routes (announcement widget)
Route::middleware([
    'web',
    \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class,
    \Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains::class,
])->prefix('api')->group(function () {
    Route::get('/announcements', [\App\Http\Controllers\Api\AnnouncementController::class, 'index']);
    Route::get('/announcements/{announcement}', [\App\Http\Controllers\Api\AnnouncementController::class, 'show']);
    Route::post('/announcements/{announcement}/view', [\App\Http\Controllers\Api\AnnouncementController::class, 'view']);
});

Route::get('/debug-domains', function () {
    if (!\Illuminate\Support\Facades\Schema::hasTable('domains')) {
        return 'Domains table missing.';
    }
    return response()->json(
        \Stancl\Tenancy\Database\Models\Domain::all()->toArray()
    );
});

Route::get('/force-setup', function () {
    try {
        $dbPath = database_path('database.sqlite');
        
        // Ensure database directory exists
        if (!file_exists(database_path())) {
            mkdir(database_path(), 0777, true);
        }
        
        // Touch sqlite file if not exists
        if (!file_exists($dbPath)) {
            touch($dbPath);
        }
        chmod($dbPath, 0666);

        $output = [];
        
        // Run fix command for central
        \Illuminate\Support\Facades\Artisan::call('app:fix-missing-tables');
        $output['central_fix'] = \Illuminate\Support\Facades\Artisan::output();

        // Run migrate central
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $output['central_migrate'] = \Illuminate\Support\Facades\Artisan::output();

        // Run seed central
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
        $output['central_seed'] = \Illuminate\Support\Facades\Artisan::output();
        
        // Fix Tenant databases
        if (\Illuminate\Support\Facades\Schema::hasTable('tenants')) {
            $tenants = \App\Models\Tenant::all();
            foreach ($tenants as $tenant) {
                // Determine tenant db path
                // Tenancy creates it with prefix 'tenant' and id.
                $tenantDbName = 'tenant' . $tenant->id;
                $tenantDbPath = database_path($tenantDbName);
                
                if (!file_exists($tenantDbPath)) {
                    touch($tenantDbPath);
                    chmod($tenantDbPath, 0666);
                    $output['tenant_creation_' . $tenant->id] = "Created missing DB at $tenantDbPath";
                }
                
                // For safety, force the migrations for this specific tenant
                \Illuminate\Support\Facades\Artisan::call('tenants:migrate', [
                    '--tenants' => [$tenant->id],
                    '--force' => true
                ]);
                $output['tenant_migrate_' . $tenant->id] = \Illuminate\Support\Facades\Artisan::output();
                
                // Force seed
                \Illuminate\Support\Facades\Artisan::call('tenants:seed', [
                    '--tenants' => [$tenant->id],
                    '--force' => true
                ]);
                $output['tenant_seed_' . $tenant->id] = \Illuminate\Support\Facades\Artisan::output();
                
                // Make sure admin user exists in tenant db
                $tenant->run(function ($t) {
                    if (!\App\Models\User::where('email', 'admin@' . $t->id . '.com')->exists()) {
                        \App\Models\User::create([
                            'name'     => 'Müşteri Yöneticisi',
                            'email'    => 'admin@' . $t->id . '.com',
                            'password' => \Illuminate\Support\Facades\Hash::make('12345678'),
                            'role'     => 'admin',
                        ]);
                    }
                });
            }
        }
        
        return response()->json([
            'status' => 'success',
            'db_path' => $dbPath,
            'db_writable' => is_writable($dbPath),
            'output' => $output
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// 8. ÖZEL SAYFALAR (Menüden bağlanan içerik sayfaları)
Route::get('/{slug}', function (string $slug) {
    $theme = 'theme_1';

    if (!\Illuminate\Support\Facades\Schema::hasTable('pages')) {
        abort(404);
    }

    $page = \App\Models\Page::where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    $settings = \App\Models\Setting::first();

    $aboutAlbums = collect();
    if ($slug === 'hakkimizda') {
        $aboutAlbums = \App\Models\Album::where('is_active', true)
            ->whereJsonContains('show_on', 'about')
            ->orderBy('order', 'asc')
            ->get();
    }

    return view("themes.{$theme}.pages.custom-page", compact('page', 'settings', 'aboutAlbums'));
})->where('slug', '^(?!admin|panel|storage).*$')->name('pages.show');