@php($quality = \App\Support\SiteQuality::settings($settings ?? null))
@if (($arkonExample ?? false) && !($demo ?? false))
    <meta name="robots" content="noindex,follow">
@elseif (($demo ?? false) || \App\Support\SiteQuality::noindex(tenant(), $settings ?? null))
    <meta name="robots" content="noindex, nofollow">
@elseif (!empty($quality['google_verification']))
    <meta name="google-site-verification" content="{{ $quality['google_verification'] }}">
@endif
