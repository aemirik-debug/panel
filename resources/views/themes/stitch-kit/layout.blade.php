@use('App\Support\SectorPortal')
@php
    $mobile = 'mobile-'.$screen;
    $hasMobile = isset($kit['screens'][$mobile]);
    $assetBase = 'studio/sectors/kits/'.$theme.'/';
    $desktop = $kit['screens'][$screen];
    $publicTitle = isset($title) ? (($page->meta_title ?? null) ?: $title).' · '.$siteName : ($settings?->meta_title ?: $siteName);
    $publicDescription = \App\Support\SiteQuality::description($description ?? null, isset($record) ? SectorPortal::copy($record, 'summary') : null, $page->meta_description ?? $page->excerpt ?? null, $language === 'en' ? ($english['meta_description'] ?? null) : null, $settings?->meta_description, $heroIntro, $siteName);
    $canonical = \App\Support\SiteQuality::canonical($language);
    $shareImage = $recordImage ?: ($heroImage ?: asset('studio/'.\App\Support\SectorThemeCatalog::cover($theme)));
@endphp
<!DOCTYPE html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $publicTitle }}</title>
    <meta name="description" content="{{ $publicDescription }}">
    <meta property="og:title" content="{{ $publicTitle }}">
    <meta property="og:description" content="{{ $publicDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ $shareImage }}">
    @if ($settings?->favicon)<link rel="icon" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings->favicon) }}">@endif
    @include('site.search-settings')
    @unless ($demo)
        <link rel="canonical" href="{{ $canonical }}">
        @if ($english)
            <link rel="alternate" hreflang="tr" href="{{ request()->url() }}">
            <link rel="alternate" hreflang="en" href="{{ request()->url() }}?dil=en">
        @endif
        @php($schema = ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => $publicTitle, 'url' => $canonical, 'description' => $publicDescription, 'inLanguage' => $language, 'publisher' => ['@type' => 'Organization', 'name' => $siteName, 'url' => SectorPortal::url('home')]])
        <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
    @endunless
    @foreach (array_unique([...$desktop['fonts'], ...($kit['screens'][$mobile]['fonts'] ?? [])]) as $font)
        <link rel="stylesheet" href="{{ $font }}">
    @endforeach
    <link rel="stylesheet" href="{{ asset($assetBase.$screen.'.css') }}" @if ($hasMobile) media="(min-width: 768px)" @endif>
    @if ($hasMobile)<link rel="stylesheet" href="{{ asset($assetBase.$mobile.'.css') }}" media="(max-width: 767px)">@endif
    <link rel="stylesheet" href="{{ \App\Support\SiteQuality::versionedAsset('studio/sectors/kits/screen.css') }}">
    <link rel="stylesheet" href="{{ asset('studio/sectors/presentation.css') }}">
    <script src="{{ asset('studio/sectors/kits/screen.js') }}" defer></script>
    @include('site.motion')
</head>
<body data-sector-theme="{{ $theme }}" class="sector-{{ $profile }}"
    @if ($siteAccent ?? null) data-mp-site-accent style="--mp-site-accent: {{ $siteAccent }}; --mp-on-site-accent: {{ $onSiteAccent }}" @endif>
    @if ($demo)<aside class="kit-preview" aria-label="Şablon önizlemesi"><a href="{{ \App\Filament\Admin\Pages\ThemeCatalog::getUrl(panel: 'admin') }}">← Tema kataloğu</a> · Şablon önizlemesi</aside>@endif
    @include('themes.site.notice')
    @if (in_array($screen, ['contact', 'detail'], true))<span id="basvuru" aria-hidden="true"></span>@endif
    @if (! $hasMobile && $theme !== 'anadolu-odasi')
        <button type="button" class="kit-floating-menu" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
    @endif
    @if ($hasMobile)
        <div class="kit-mobile {{ $kit['screens'][$mobile]['body'] }}" data-kit-screen="{{ $mobile }}">
            @include('themes.stitch-kit.'.$theme.'.'.$mobile)
            @if ($screen === 'detail') @include('themes.stitch-kit.mobile-request') @endif
            @include('themes.site.blocks', ['placement' => 'footer'])
        </div>
    @endif
    <div @class(['kit-desktop' => $hasMobile, $desktop['body']]) data-kit-screen="{{ $screen }}">
        @include('themes.stitch-kit.'.$theme.'.'.$screen)
        @include('themes.site.blocks', ['placement' => 'footer'])
    </div>
    @include('site.desk-recent')
    <dialog class="kit-menu" id="kit-site-menu" data-kit-menu aria-label="Site menüsü">
        <form method="dialog" class="kit-menu-header">
            <strong>{{ $siteName }}</strong>
            <button type="submit" aria-label="Menüyü kapat">×</button>
        </form>
        <nav class="kit-menu-links" aria-label="Ana menü">
            <a href="{{ SectorPortal::url('home') }}">Ana Sayfa</a>
            <a href="{{ SectorPortal::url('about') }}">Kurumsal</a>
            @unless (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
                @foreach ($navigation as $entry)
                    <a href="{{ $entry['url'] }}">{{ $entry['label'] }}</a>
                @endforeach
            @endunless
            @foreach ($links as $entry)
                <a data-mp-site-link href="{{ $entry['url'] }}">{{ $entry['label'] }}</a>
            @endforeach
            @if ($contactUrl)<a href="{{ $contactUrl }}">{{ $applicationLabel }}</a>@endif
            @if (!$demo && $contactEnabled)<a href="{{ route('contact.index') }}">Genel iletişim</a>@endif
        </nav>
    </dialog>
    @include('site.measurement')
</body>
</html>
