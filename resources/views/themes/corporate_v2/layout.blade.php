@php
    use App\Support\SiteTheme;
    use Illuminate\Support\Str;

    $studio = \App\Support\MoonPikStudio::active();
    $stitch = $studio && $__env->hasSection('moonpik_stitch');
    if ($studio) {
        $settings ??= new \App\Models\Setting;
        foreach (\App\Support\MoonPikStudio::COPY as $key => $value) {
            if (blank($settings->{$key})) {
                $settings->{$key} = $value;
            }
        }
    }
    $siteName = $settings?->site_name ?: Str::headline((string) tenant('id'));
    $pageTitle = trim($__env->yieldContent('title')) ?: ($settings?->meta_title ?: $siteName);
    if ($studio && ! request()->is('/') && ! str_contains($pageTitle, 'MoonPik')) {
        $pageTitle .= ' · MoonPik';
    }
    $pageDescription = \App\Support\SiteQuality::description(trim($__env->yieldContent('meta_description')), $settings?->meta_description, $settings?->hero_subtitle, $siteName.' · '.($pageTitle ?: 'Kurumsal web sitesi'));
    $canonical = \App\Support\SiteQuality::canonical();
    $publicDisk = \Illuminate\Support\Facades\Storage::disk('public');
    $logo = filled($settings?->logo) ? $publicDisk->url($settings->logo) : null;
    $accent = preg_match('/\A#[a-f0-9]{6}\z/i', (string) $settings?->primary_color) ? $settings->primary_color : null;
    $social = \App\Models\SocialMedia::first();
    $phone = preg_replace('/[^0-9+]/', '', (string) $settings?->phone);
    $whatsapp = preg_replace('/\D/', '', (string) $social?->whatsapp_number);
    $socialLinks = array_filter([
        'Instagram' => SiteTheme::safeLink($social?->instagram),
        'LinkedIn' => SiteTheme::safeLink($social?->linkedin),
        'Facebook' => SiteTheme::safeLink($social?->facebook),
        'X' => SiteTheme::safeLink($social?->twitter),
        'WhatsApp' => $whatsapp ? 'https://wa.me/'.$whatsapp.($social?->whatsapp_message ? '?'.http_build_query(['text' => $social->whatsapp_message]) : '') : null,
    ]);
    if ($studio) {
        $socialLinks = \App\Support\StudioPublications::usesSocial($social)
            ? \App\Support\StudioPublications::networks($social)
            : array_replace($socialLinks, \App\Support\MoonPikStudio::SOCIAL);
    }
    $organization = array_filter([
        '@type' => 'Organization',
        '@id' => url('/').'#kurum',
        'name' => $siteName,
        'url' => url('/'),
        'description' => $settings?->meta_description,
        'logo' => $logo ? url($logo) : ($studio ? url('/studio/moonpik.svg') : null),
        'telephone' => $phone,
        'email' => $settings?->email,
        'sameAs' => array_values(array_filter($socialLinks, fn ($url) => str_starts_with($url, 'https://'))),
    ]);
    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            $organization,
            array_filter([
                '@type' => trim($__env->yieldContent('schema_type')) ?: 'WebPage',
                '@id' => $canonical.'#sayfa',
                'url' => $canonical,
                'name' => $pageTitle,
                'description' => $pageDescription,
                'inLanguage' => 'tr',
                'publisher' => ['@id' => $organization['@id']],
                'datePublished' => trim($__env->yieldContent('schema_date')),
            ]),
        ],
    ];
    if ($studio && request()->is('/')) {
        $structuredData['@graph'][] = [
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'name' => 'MoonPik Teknoloji',
            'alternateName' => 'MoonPik',
            'url' => url('/'),
            'inLanguage' => 'tr',
            'publisher' => ['@id' => $organization['@id']],
        ];
    }
    if (isset($featuredApplication)) {
        $structuredData['@graph'][] = $featuredApplication;
    }
@endphp
<!doctype html>
<html lang="tr" @if ($studio) class="studio-document" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    @if ($pageDescription)
        <meta name="description" content="{{ $pageDescription }}">
        <meta property="og:description" content="{{ $pageDescription }}">
    @endif
    <link rel="canonical" href="{{ $canonical }}">
    @include('site.search-settings')
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="{{ trim($__env->yieldContent('schema_type')) === 'Article' ? 'article' : 'website' }}">
    @if (filled($settings?->favicon))
        <link rel="icon" href="{{ $publicDisk->url($settings->favicon) }}">
    @endif
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
    @if ($stitch)
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bitter:ital,wght@0,400;0,500;0,600;1,400&amp;family=Instrument+Sans:wght@400;500;600;700&amp;family=Source+Code+Pro:wght@400;500;600&amp;display=swap">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block&amp;icon_names=apartment,arrow_downward,arrow_forward,arrow_outward,arrow_upward,auto_awesome,badge,battery_full,calendar_month,call,campaign,category,check_circle,close,confirmation_number,dashboard_customize,edit_note,event,event_available,explore,groups,hub,inbox,language,location_on,mail,menu,neurology,newspaper,notifications_active,open_in_new,payments,person,schedule_send,school,search,send,shopping_bag,signal_cellular_alt,smartphone,spa,sports_esports,storefront,verified_user,wifi">
        @vite(['resources/css/moonpik-stitch.css', 'resources/js/moonpik-stitch/main.js'])
    @else
        <link rel="stylesheet" href="{{ asset('fonts/filament/filament/inter/index.css') }}">
        @vite('resources/css/corporate.css')
    @endif
    @if ($studio)
        @if (! filled($settings?->favicon))
            <link rel="icon" type="image/png" sizes="96x96" href="/studio/icons/favicon.png">
            <link rel="icon" type="image/x-icon" sizes="16x16 32x32 48x48 64x64 128x128 256x256" href="/studio/icons/favicon.ico">
            <link rel="icon" type="image/png" sizes="32x32" href="/studio/icons/favicon-32x32.png">
            <link rel="apple-touch-icon" sizes="180x180" href="/studio/icons/apple-touch-icon.png">
            <link rel="manifest" href="/site.webmanifest">
        @endif
        <meta property="og:image" content="{{ $shareImage ?? ($settings?->hero_background ? url($publicDisk->url($settings->hero_background)) : url('/studio/lunar-orbit.webp')) }}">
        <meta name="theme-color" content="{{ $stitch ? '#F9F9F9' : '#060613' }}">
        <link rel="stylesheet" href="/studio/published.css?v=20261229a">
        @unless ($stitch) @vite(['resources/css/studio.css', 'resources/js/studio.js']) @endunless
    @endif
    @include('site.motion')
</head>
<body id="top" class="min-h-screen {{ $stitch ? 'bg-light-surface text-light-on-surface font-body antialiased' : ($studio ? 'studio' : '') }}" @if ($accent && ! $stitch) style="{{ $studio ? '--violet: '.$accent : '--site-action: color-mix(in srgb, #152a20 66%, '.$accent.')' }}" @endif>
    <a class="{{ $stitch ? 'moonpik-skip-link' : 'sr-only focus:not-sr-only focus:absolute focus:z-50 focus:m-4 focus:rounded-lg focus:bg-white focus:p-3' }}" href="#icerik">İçeriğe geç</a>
    @if ($stitch)
        @yield('content') @include('site.desk-recent')
    @elseif ($studio)
        @include('studio.header')
        <main id="icerik">@yield('content') @include('site.desk-recent')</main>
        @include('studio.footer')
    @else
    <header class="relative z-10 border-b border-line bg-white">
        <div class="site-shell flex min-h-18 items-center justify-between gap-4 py-3">
            <a href="/" class="flex min-w-0 items-center gap-3 text-lg font-semibold tracking-tight sm:text-xl">
                @if ($logo)
                    <img src="{{ $logo }}" alt="" class="h-10 w-auto max-w-20 object-contain" decoding="async">
                @endif
                <span class="break-words">{{ $siteName }}</span>
            </a>
            <nav aria-label="Ana menü" class="hidden lg:block">
                @include('themes.corporate_v2.partials.navigation')
            </nav>
            <details class="shrink-0 lg:hidden">
                <summary class="site-button site-button-outline cursor-pointer list-none">Menü</summary>
                <nav aria-label="Mobil ana menü" class="absolute inset-x-0 top-full border-b border-line bg-white px-5 py-4 shadow-lg">
                    @include('themes.corporate_v2.partials.navigation')
                </nav>
            </details>
        </div>
    </header>

    <main id="icerik">
        @yield('content') @include('site.desk-recent')
    </main>

    <footer class="mt-8 bg-ink text-white">
        <div class="site-shell grid gap-9 py-12 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr] lg:py-16">
            <div>
                <a href="/" class="text-2xl font-semibold tracking-tight">{{ $siteName }}</a>
                @if (filled($settings?->footer_text))
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-emerald-50/80">{{ strip_tags($settings->footer_text) }}</p>
                @endif
            </div>
            <div>
                <h2 class="text-sm font-semibold">İletişim</h2>
                <address class="mt-3 space-y-2 text-sm not-italic text-emerald-50/80">
                    @if ($settings?->address)<p>{{ $settings->address }}</p>@endif
                    @if ($phone)<p><a class="hover:underline" href="tel:{{ $phone }}">{{ $settings->phone }}</a></p>@endif
                    @if ($settings?->email)<p><a class="break-words hover:underline" href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></p>@endif
                    <p><a class="hover:underline" href="/iletisim">İletişim formu</a></p>
                </address>
            </div>
            @if ($socialLinks)
                <nav aria-label="Sosyal medya bağlantıları">
                    <h2 class="text-sm font-semibold">Bizi takip edin</h2>
                    <ul class="mt-3 grid gap-2 text-sm text-emerald-50/80">
                        @foreach ($socialLinks as $label => $link)
                            <li><a href="{{ $link }}" rel="noopener noreferrer" class="hover:underline">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </div>
        <div class="border-t border-white/15">
            <div class="site-shell flex flex-wrap justify-between gap-3 py-5 text-xs text-emerald-50/80">
                <span>© {{ now()->year }} {{ $siteName }}</span>
                @if (filled(tenant()?->footer_credit_text))<span>{{ strip_tags(tenant()->footer_credit_text) }}</span>@endif
            </div>
        </div>
    </footer>
    @endif
    @include('site.measurement')
</body>
</html>
