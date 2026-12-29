@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
    use App\Support\SectorPortal;
    use App\Support\SectorThemeCatalog;

    $demo = $demo ?? false;
    $opening = $language === 'en' ? $english : [];
    $accent = preg_match('/\A#[a-f0-9]{6}\z/i', (string) $settings?->primary_color) ? $settings->primary_color : ($stitch ? null : ($preset['accent'] ?? null));
    $pageTitle = isset($title) ? (($page->meta_title ?? null) ?: $title).' · '.$siteName : ($settings?->meta_title ?: $siteName);
    $summary = \App\Support\SiteQuality::description($description ?? null, isset($record) ? SectorPortal::copy($record, 'summary') : null, $page->meta_description ?? $page->excerpt ?? null, $opening['meta_description'] ?? $opening['hero_intro'] ?? null, $settings?->meta_description, $preset['intro'], $siteName);
    $logo = $settings?->logo ? Storage::disk('public')->url($settings->logo) : null;
    $canonical = \App\Support\SiteQuality::canonical($language);
    $shareImage = isset($record) ? SectorPortal::image($record->image, 960) : ($page->featured_image ?? null ? SectorPortal::image($page->featured_image, 960) : null);
    $shareImage ??= SectorPortal::image($settings?->hero_background, 960) ?: ($preset['image'] ? asset('studio/'.$preset['image']) : null);
    if ($arkon ?? false) {
        $arkonNav = array_filter([
            'Projeler' => $navigation['developments']['url'] ?? null,
            'Hizmetler' => $demo ? SectorPortal::url('home').'#hizmetler' : (tenant()->publishesModule('services') ? route('services.index') : null),
            'Satılık Portföy' => isset($navigation['properties']) ? SectorPortal::url('index', ['catalog' => 'ilanlar', 'deal' => 'satilik']) : null,
            'Hakkımızda' => SectorPortal::url('about'),
            'İletişim' => ! $demo && $contactEnabled ? route('contact.index') : null,
        ]);
        if (! $demo && $links->isNotEmpty()) {
            $custom = $links->pluck('url','label')->all();
            if ($presentation['custom_menu'] ?? false) {
                $arkonNav = $custom;
            } else {
                $paths = array_map(fn ($href) => url($href), $custom);
                $arkonNav = array_filter($arkonNav, fn ($href) => ! in_array(url($href),$paths,true)) + $custom;
            }
        }
    }
    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => ($module ?? null) === 'news' && isset($record) ? 'NewsArticle' : 'WebPage',
        'name' => $pageTitle, 'headline' => isset($record) ? SectorPortal::copy($record, 'title') : null, 'url' => $canonical,
        'description' => $summary, 'inLanguage' => $language, 'datePublished' => isset($record) ? $record->published_at?->toIso8601String() : null,
        'publisher' => ['@type' => 'Organization', 'name' => $siteName, 'url' => SectorPortal::url('home')],
    ]);
@endphp
<!doctype html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $summary }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $summary }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="{{ ($module ?? null) === 'news' && isset($record) ? 'article' : 'website' }}">
    @if ($shareImage)<meta property="og:image" content="{{ $shareImage }}">@endif
    <link rel="canonical" href="{{ $canonical }}">
    @if ($english)
        <link rel="alternate" hreflang="tr" href="{{ request()->url() }}">
        <link rel="alternate" hreflang="en" href="{{ request()->url() }}?dil=en">
    @endif
    @include('site.search-settings')
    @if ($settings?->favicon)
        <link rel="icon" href="{{ Storage::disk('public')->url($settings->favicon) }}">
    @endif
    <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
    @vite('resources/css/sector-portal.css')
    <link rel="stylesheet" href="{{ asset('studio/sectors/presentation.css') }}">
    @if ($arkon ?? false)
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Alatsi&amp;family=Instrument+Sans:wght@400;500;600;700&amp;family=Source+Code+Pro:wght@500;600&amp;display=swap">
        @vite('resources/js/arkon-portal.js')
    @endif
    @include('site.motion')
</head>
<body @class(['sector-site', 'sector-'.($profile ?? 'kurumsal'), 'sector-style-'.$style => $style, 'sector-demo' => $demo, 'sector-stitch' => $stitch]) @if ($theme) data-sector-theme="{{ $theme }}" @endif @if ($accent) style="--sector-brand: {{ $accent }}" @endif>
    <a class="sector-skip" href="#icerik">{{ SectorPortal::text('skip') }}</a>
    @if ($demo)
        <aside class="sector-demo-bar">
            <div class="sector-wrap">
                <a href="{{ \App\Filament\Admin\Pages\ThemeCatalog::getUrl(panel: 'admin') }}">← Tema kataloğu</a>
                <form action="{{ request()->url() }}" method="get">
                    @if ($language === 'en')<input type="hidden" name="dil" value="en">@endif
                    <label>Site teması <select name="stil">
                        @foreach (SectorThemeCatalog::options() as $key => $label)
                            <option value="{{ $key }}" @selected($theme === $key)>{{ $label }}</option>
                        @endforeach
                    </select></label>
                    <button type="submit">Uygula</button>
                </form>
            </div>
        </aside>
    @endif
    @include('themes.site.notice')
    @if ($arkon ?? false)
        @include('themes.arkon.header')
    @else
    <header class="sector-header">
        @if (in_array($style, ['classic', 'lumina-klinik', 'kaya-hukuk', 'anadolu-odasi'], true) && ($settings?->phone || $settings?->email || $settings?->address || $demo))
            <div class="sector-contact-strip"><div class="sector-wrap">
                <span>{{ $settings?->address ?: $preset['label'] }}</span>
                @if ($settings?->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a>@endif
                @if ($settings?->email)<a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>@endif
            </div></div>
        @endif
        <div class="sector-wrap sector-masthead">
            <a class="sector-brand" href="{{ SectorPortal::url('home') }}">
                @if ($logo)
                    <img src="{{ $logo }}" alt="{{ $siteName }}" width="128" height="50">
                @else
                    <span>{{ $siteName }}</span>
                @endif
            </a>
            @if ($stitch)
                @include('themes.sector.navigation', ['navClass' => 'sector-nav sector-stitch-desktop-nav', 'mobile' => false])
            @endif
            <div class="sector-header-actions">
                @if ($english)
                    <nav class="sector-language" aria-label="Language">
                        @foreach (['tr', 'en'] as $option)
                            <a lang="{{ $option }}" href="{{ request()->fullUrlWithQuery(['dil' => $option]) }}" @if ($language === $option) aria-current="true" @endif>{{ strtoupper($option) }}</a>
                        @endforeach
                    </nav>
                @endif
                @if ($profile && $requestsEnabled)
                    <a class="sector-action sector-action--quiet" href="{{ SectorPortal::url('apply') }}">{{ $applicationLabel }} <span aria-hidden="true">↗</span></a>
                @elseif ($contactEnabled)
                    <a class="sector-action sector-action--quiet" href="{{ route('contact.index') }}">{{ SectorPortal::text('contact') }}</a>
                @endif
                @if ($stitch)
                    <details class="sector-stitch-mobile-nav">
                        <summary aria-label="{{ SectorPortal::text('menu') }}"><span aria-hidden="true">☰</span></summary>
                        @include('themes.sector.navigation', ['navClass' => 'sector-nav', 'mobile' => true])
                    </details>
                @endif
            </div>
        </div>
        @if (! $stitch && ($navigation || $links->isNotEmpty()))
            @include('themes.sector.navigation', ['navClass' => 'sector-wrap sector-nav'])
        @endif
    </header>
    @endif
    <main id="icerik">
        @yield('content') @include('site.desk-recent')
        @if (request()->routeIs('sector.about')) @include('themes.site.blocks', ['placement' => 'about']) @endif
        @if (request()->routeIs('sector.apply', 'contact.index')) @include('themes.site.blocks', ['placement' => 'contact']) @endif
    </main>
    @include('themes.site.blocks', ['placement' => 'footer'])
    @if ($arkon ?? false)
        @include('themes.arkon.footer')
    @else
    <footer class="sector-footer">
        <div class="sector-wrap sector-footer-inner">
            <div><strong>{{ $siteName }}</strong>@if ($settings?->address)<p>{{ $settings->address }}</p>@endif</div>
            <div>
                @if ($settings?->email)<a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>@endif
                @if ($settings?->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a>@endif
                @if (! $demo && $contactEnabled)<a href="{{ route('contact.index') }}">{{ SectorPortal::text('contact') }}</a>@endif
            </div>
            @if ($stitch)
                <div>
                    <a href="{{ SectorPortal::url('about') }}">{{ SectorPortal::text('about') }}</a>
                    @if ($requestsEnabled)<a href="{{ SectorPortal::url('apply') }}">{{ $applicationLabel }}</a>@endif
                </div>
            @endif
            @if ($demo)
                <a href="{{ \App\Filament\Admin\Pages\ThemeCatalog::getUrl(panel: 'admin') }}">MoonPik · Şablon önizlemesi</a>
            @elseif ($settings?->footer_text || tenant('footer_credit_text'))
                <p>{{ $settings?->footer_text ?: tenant('footer_credit_text') }}</p>
            @endif
        </div>
    </footer>
    @endif
    @include('site.measurement')
</body>
</html>
