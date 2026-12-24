@use('App\Support\SectorPortal')
@php
    $mobile = 'mobile-'.$screen;
    $hasMobile = isset($kit['screens'][$mobile]);
    $assetBase = 'studio/sectors/kits/'.$theme.'/';
    $desktop = $kit['screens'][$screen];
@endphp
<!DOCTYPE html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? ($settings?->meta_title ?: $siteName) }}</title>
    <meta name="description" content="{{ $description ?? ($settings?->meta_description ?: $heroIntro) }}">
    @if ($demo)<meta name="robots" content="noindex, nofollow">@endif
    @foreach (array_unique([...$desktop['fonts'], ...($kit['screens'][$mobile]['fonts'] ?? [])]) as $font)
        <link rel="stylesheet" href="{{ $font }}">
    @endforeach
    <link rel="stylesheet" href="{{ asset($assetBase.$screen.'.css') }}" @if ($hasMobile) media="(min-width: 768px)" @endif>
    @if ($hasMobile)<link rel="stylesheet" href="{{ asset($assetBase.$mobile.'.css') }}" media="(max-width: 767px)">@endif
    <link rel="stylesheet" href="{{ asset('studio/sectors/kits/screen.css') }}">
    <script src="{{ asset('studio/sectors/kits/screen.js') }}" defer></script>
</head>
<body data-sector-theme="{{ $theme }}" class="sector-{{ $profile }}">
    @if ($demo)<aside class="kit-preview" aria-label="Şablon önizlemesi">MoonPik · Şablon önizlemesi</aside>@endif
    @if ($screen === 'contact')<span id="basvuru" aria-hidden="true"></span>@endif
    @unless ($hasMobile)
        <button type="button" class="kit-floating-menu" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
    @endunless
    @if ($hasMobile)
        <div class="kit-mobile {{ $kit['screens'][$mobile]['body'] }}" data-kit-screen="{{ $mobile }}">
            @include('themes.stitch-kit.'.$theme.'.'.$mobile)
        </div>
    @endif
    <div @class(['kit-desktop' => $hasMobile, $desktop['body']]) data-kit-screen="{{ $screen }}">
        @include('themes.stitch-kit.'.$theme.'.'.$screen)
    </div>
    <dialog class="kit-menu {{ $desktop['body'] }}" data-kit-menu aria-label="Site menüsü">
        <form method="dialog" class="kit-menu-header">
            <strong>{{ $siteName }}</strong>
            <button type="submit" aria-label="Menüyü kapat">×</button>
        </form>
        <nav class="kit-menu-links" aria-label="Ana menü">
            <a href="{{ SectorPortal::url('home') }}">Ana Sayfa</a>
            <a href="{{ SectorPortal::url('about') }}">Kurumsal</a>
            @foreach ($navigation as $entry)
                <a href="{{ $entry['url'] }}">{{ $entry['label'] }}</a>
            @endforeach
            @foreach ($links as $entry)
                <a href="{{ $entry['url'] }}">{{ $entry['label'] }}</a>
            @endforeach
            @if ($contactUrl)<a href="{{ $contactUrl }}">{{ $applicationLabel }}</a>@endif
        </nav>
    </dialog>
</body>
</html>
