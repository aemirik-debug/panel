@extends('themes.sector.layout')
@use('App\Support\SectorPortal')
@use('App\Support\SiteTheme')
@section('content')
    @php
        $heroImage = $settings?->hero_background ? SectorPortal::image($settings->hero_background, 1440) : asset('studio/sectors/arkon/hero.webp');
        $heroSlides = collect($slides)->pluck('image')->filter()->map(fn ($image) => SectorPortal::image($image, 1440))->prepend($heroImage)->unique()->values();
        $projects = $groups['developments'] ?? collect();
        $preferredLink = SiteTheme::safeLink($settings?->hero_button_link);
        $mainLink = $preferredLink && ($demo || tenant()->allowsPublicPath($preferredLink)) ? $preferredLink : ($projects->isNotEmpty() ? '#projeler' : ($navigation['developments']['url'] ?? null));
        $gallery = $groups['photo_sets'] ?? collect();
        $brochure = ($groups['documents'] ?? collect())->first();
    @endphp
    <section class="sector-hero arkon-hero" data-arkon-slides='@json($heroSlides)'>
        <img class="arkon-hero-photo" src="{{ $heroImage }}" alt="" width="1440" height="800" fetchpriority="high" decoding="async">
        <div class="arkon-wrap arkon-hero-inner">
            <div>
                <p class="arkon-kicker arkon-hero-tag"><span></span>{{ ($presentation['hero_kicker'] ?? null) ?: ($arkonExample || $demo ? '2027 KOLEKSİYONU · İSTANBUL & BODRUM' : $preset['label']) }}</p>
                <h1>{{ $settings?->hero_title ?: 'Zamansız Mimari, Güvenilir Yaşam Alanları.' }}</h1>
                <p class="arkon-lede">{{ $settings?->hero_subtitle ?: $preset['intro'] }}</p>
                <div class="arkon-actions">
                    @if ($mainLink)<a class="sector-action" href="{{ $mainLink }}">{{ $settings?->hero_button_text ?: 'Projeleri Keşfet' }} <span aria-hidden="true">→</span></a>@endif
                    @if ($requestsEnabled)<a class="sector-action sector-action--quiet" href="{{ SectorPortal::url('apply') }}">İletişime Geç</a>@endif
                </div>
            </div>
            @if ($heroSlides->count() > 1)
                <div class="arkon-slide-controls" aria-label="Proje görselleri">
                    <span data-arkon-count aria-live="polite">01 / {{ str_pad((string) $heroSlides->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    <button type="button" data-arkon-step="-1" aria-label="Önceki görsel">‹</button>
                    <button type="button" data-arkon-step="1" aria-label="Sonraki görsel">›</button>
                </div>
            @endif
        </div>
    </section>

    @include('themes.site.blocks', ['placement' => 'home_top'])
    @php($arkonSlots = isset($sectionOrder) ? $sectionOrder(['developments', 'photo_sets']) : ['developments', 'photo_sets'])
    @include('themes.arkon.home-'.$arkonSlots[0])

    @if ($services->isNotEmpty())
        <section id="hizmetler" class="arkon-band">
            <div class="arkon-wrap arkon-section">
                <div class="arkon-section-head">
                    <div><p class="arkon-kicker">Mimarlık ve Yapı</p><h2>{{ $settings?->services_section_title ?: 'Uzmanlık Alanlarımız' }}</h2></div>
                    <a href="{{ route('services.index') }}">Hizmetleri incele ↗</a>
                </div>
                @include('themes.arkon.service-cards', ['offers' => $services->take(4)])
            </div>
        </section>
    @endif
    @include('themes.arkon.metrics')

    @include('themes.arkon.home-'.$arkonSlots[1])

    @if ($requestsEnabled)
        <section id="iletisim" class="arkon-band">
            <div class="arkon-wrap arkon-section arkon-contact-layout arkon-home-contact">
                @include('themes.sector.application-form', ['formTitle' => 'Teklif & Geri Arama Talebi', 'action' => $demo ? null : route('sector.apply.store'), 'available' => true])
                @include('themes.arkon.contact-info')
            </div>
        </section>
    @endif
    @include('themes.site.extra-modules', ['nativeModules' => ['developments', 'photo_sets', 'documents']])
    @include('themes.site.blocks', ['placement' => 'home_bottom'])
@endsection
