@php
    $sections = collect(\App\Support\MoonPikStudio::sections($settings?->home_sections))->where('is_visible', true)->pluck('key');
    $links = collect(['services' => ['Hizmetler','hizmetler'], 'references' => ['Referanslar','projeler'], 'split_slider' => ['Süreç','surec']])
        ->filter(fn ($link, $key) => $sections->contains($key) && match ($key) {
            'services' => \App\Support\MoonPikStudio::hasVisibleItems(\App\Models\Service::class),
            'references' => \App\Support\MoonPikStudio::hasVisibleItems(\App\Models\Portfolio::class) || \App\Models\Comment::due()->where('is_active', true)->exists(),
            default => true,
        });
@endphp
<header class="orbit-header">
    <div class="orbit-wrap orbit-bar">
        <a href="/" class="orbit-logo-link" aria-label="MoonPik ana sayfa"><img class="orbit-brand" src="{{ $logo ?: '/studio/moonpik.svg' }}" width="182" height="36" alt="{{ $siteName }}"></a>
        <nav class="orbit-desktop" aria-label="Ana menü">
            @include('studio.links')
        </nav>
        <a href="/iletisim" class="orbit-top">Teklif isteyin <span class="orbit-top-icon"><x-heroicon-o-arrow-up-right/></span></a>
        <details class="orbit-mobile">
            <summary aria-label="Menüyü aç veya kapat"><x-heroicon-o-bars-2/></summary>
            <nav aria-label="Mobil menü">@include('studio.links')<a href="/iletisim">İletişim</a></nav>
        </details>
    </div>
</header>
