@use('App\Support\SectorPortal')
@php
    $mobile = 'mobile-'.$screen;
    $hasMobile = isset($kit['screens'][$mobile]);
    $assetBase = 'studio/sectors/kits/'.$theme.'/';
    $desktop = $kit['screens'][$screen];
    $publicTitle = isset($title) ? $title.' · '.$siteName : ($settings?->meta_title ?: $siteName);
    $publicDescription = \Illuminate\Support\Str::limit(strip_tags($description ?? ($settings?->meta_description ?: $heroIntro)), 155, '');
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
    @if ($settings?->favicon)<link rel="icon" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings->favicon) }}">@endif
    @if ($demo)<meta name="robots" content="noindex, nofollow">@endif
    @unless ($demo)
        <link rel="canonical" href="{{ request()->url().($language === 'en' ? '?dil=en' : '') }}">
        @if ($english)
            <link rel="alternate" hreflang="tr" href="{{ request()->url() }}">
            <link rel="alternate" hreflang="en" href="{{ request()->url() }}?dil=en">
        @endif
        @php($schema = ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => $siteName, 'url' => SectorPortal::url('home'), 'inLanguage' => $language])
        <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
    @endunless
    @foreach (array_unique([...$desktop['fonts'], ...($kit['screens'][$mobile]['fonts'] ?? [])]) as $font)
        <link rel="stylesheet" href="{{ $font }}">
    @endforeach
    <link rel="stylesheet" href="{{ asset($assetBase.$screen.'.css') }}" @if ($hasMobile) media="(min-width: 768px)" @endif>
    @if ($hasMobile)<link rel="stylesheet" href="{{ asset($assetBase.$mobile.'.css') }}" media="(max-width: 767px)">@endif
    <link rel="stylesheet" href="{{ asset('studio/sectors/kits/screen.css') }}">
    <link rel="stylesheet" href="{{ asset('studio/sectors/presentation.css') }}">
    <script src="{{ asset('studio/sectors/kits/screen.js') }}" defer></script>
</head>
<body data-sector-theme="{{ $theme }}" class="sector-{{ $profile }}"
    @if ($siteAccent ?? null) data-mp-site-accent style="--mp-site-accent: {{ $siteAccent }}; --mp-on-site-accent: {{ $onSiteAccent }}" @endif>
    @if ($demo)<aside class="kit-preview" aria-label="Şablon önizlemesi"><a href="{{ \App\Filament\Admin\Pages\ThemeCatalog::getUrl(panel: 'admin') }}">← Tema kataloğu</a> · Şablon önizlemesi</aside>@endif
    @include('themes.site.notice')
    @if (in_array($screen, ['contact', 'detail'], true))<span id="basvuru" aria-hidden="true"></span>@endif
    @unless ($hasMobile)
        <button type="button" class="kit-floating-menu" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
    @endunless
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
    <dialog class="kit-menu {{ $desktop['body'] }}" data-kit-menu aria-label="Site menüsü">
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
                <a href="{{ $entry['url'] }}">{{ $entry['label'] }}</a>
            @endforeach
            @if ($contactUrl)<a href="{{ $contactUrl }}">{{ $applicationLabel }}</a>@endif
        </nav>
    </dialog>
</body>
</html>
