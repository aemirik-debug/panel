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
                <p class="arkon-kicker arkon-hero-tag"><span></span>{{ $arkonExample || $demo ? '2027 KOLEKSİYONU · İSTANBUL & BODRUM' : $preset['label'] }}</p>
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

    @if ($projects->isNotEmpty())
        <section id="projeler" class="arkon-wrap arkon-section" data-arkon-projects>
            <div class="arkon-section-head">
                <div><p class="arkon-kicker">Proje Portföyü</p><h2>Öne Çıkan Projeler</h2></div>
                <a href="{{ $navigation['developments']['url'] }}">Tüm projeleri gör ↗</a>
            </div>
            <div class="arkon-pills" aria-label="Proje filtresi">
                @foreach (['all' => 'Tümü', 'ongoing' => 'Devam Eden', 'completed' => 'Tamamlanan', 'commercial' => 'Ticari'] as $key => $label)
                    <button type="button" data-arkon-filter="{{ $key }}" aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}">{{ $label }}</button>
                @endforeach
            </div>
            <div class="arkon-feature-grid">
                @foreach ($projects as $record)
                    <div data-arkon-project="{{ ($record->details['stage'] ?? '').' '.($record->details['project_type'] ?? '') }}">
                        @include('themes.sector.card', ['module' => 'developments'])
                    </div>
                @endforeach
            </div>
            <p data-arkon-empty hidden>Bu filtreyle eşleşen öne çıkan proje bulunamadı.</p>
        </section>
    @endif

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

    @if ($gallery->isNotEmpty() || $brochure)
        <section class="arkon-wrap arkon-section">
            <div class="arkon-section-head">
                <div><p class="arkon-kicker">Görsel Arşiv</p><h2>Mimari Galeri</h2></div>
                @if ($brochure)
                    <a class="sector-action sector-action--quiet" href="{{ ! $demo && isset($brochure->details['document_pdf']) ? route('sector.file', ['belgeler', $brochure->slug, 'document_pdf']) : SectorPortal::url('show', ['belgeler', $brochure->slug]) }}">Proje Kataloğunu İndir (PDF)</a>
                @endif
            </div>
            <div class="arkon-gallery-grid">
                @foreach ($gallery->flatMap(fn ($album) => $album->details['gallery'] ?? [$album->image])->filter()->take(4) as $photo)
                    <img src="{{ SectorPortal::image($photo, 960) }}" alt="Mimari galeri görseli" loading="lazy" width="720" height="475">
                @endforeach
            </div>
            @if (isset($navigation['photo_sets']))<a class="arkon-text-link" href="{{ $navigation['photo_sets']['url'] }}">Fotoğraf albümlerini aç ↗</a>@endif
        </section>
    @endif

    @if ($requestsEnabled)
        <section id="iletisim" class="arkon-band">
            <div class="arkon-wrap arkon-section arkon-contact-layout">
                @include('themes.arkon.contact-info')
                @include('themes.sector.application-form', ['formTitle' => 'Teklif & Bilgi Al', 'action' => $demo ? null : route('sector.apply.store'), 'available' => true])
            </div>
        </section>
    @endif
@endsection
