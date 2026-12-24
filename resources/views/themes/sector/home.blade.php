@extends('themes.sector.layout')

@section('content')
    @php
        use App\Support\SectorPortal;

        $cover = $settings?->hero_background
            ? SectorPortal::image($settings->hero_background, 1440)
            : ($preset['image'] ? asset('studio/'.$preset['image']) : null);
        $customLink = \App\Support\SiteTheme::safeLink($settings?->hero_button_link);
        $heroLink = $customLink && tenant()->allowsPublicPath($customLink) ? $customLink : null;
        $primary = $navigation ? reset($navigation) : null;
        $opening = $language === 'en' ? $english : [];
    @endphp

    <section class="sector-hero">
        <div class="sector-wrap sector-hero-grid">
            <div class="sector-hero-copy">
                <p class="sector-kicker">{{ ($presentation['hero_kicker'] ?? null) ?: $preset['label'] }}</p>
                <h1>{{ $opening['hero_title'] ?? ($settings?->hero_title ?: $preset['title']) }}</h1>
                <p>{{ $opening['hero_intro'] ?? ($settings?->hero_subtitle ?: $preset['intro']) }}</p>
                <div class="sector-hero-actions">
                    @if ($heroLink || $primary)
                        <a class="sector-action" href="{{ $heroLink ?: $primary['url'] }}">
                            {{ $opening['hero_button'] ?? ($heroLink && $settings?->hero_button_text ? $settings->hero_button_text : ($primary['label'] ?? SectorPortal::text('browse'))) }}
                            <span aria-hidden="true">↗</span>
                        </a>
                    @endif
                    @if ($requestsEnabled && ($style !== 'classic' || (! $heroLink && ! $primary)))
                        <a class="sector-action sector-action--quiet" href="{{ SectorPortal::url('apply') }}">{{ $applicationLabel }} <span aria-hidden="true">↗</span></a>
                    @endif
                    @if ($whatsapp)
                        <a class="sector-action sector-action--quiet" href="{{ $whatsapp }}" target="_blank" rel="noopener">{{ SectorPortal::text('whatsapp') }}</a>
                    @endif
                </div>
            </div>
            @if ($cover)
                <div class="sector-hero-image"><img src="{{ $cover }}" alt="" width="720" height="510" fetchpriority="high" decoding="async"></div>
            @endif
        </div>
    </section>
    @include('themes.site.blocks', ['placement' => 'home_top'])

    @if (in_array($style, ['catalog', 'teknoform-sanayi'], true) && $primary)
        <div class="sector-wrap sector-catalog-launch">
            <form class="sector-filters" action="{{ strtok($primary['url'], '?') }}" method="get">
                @if ($language === 'en')<input type="hidden" name="dil" value="en">@endif
                @if ($demo ?? false)<input type="hidden" name="stil" value="{{ $theme }}">@endif
                <label>{{ $primary['label'] }} <input type="search" name="q" maxlength="120" placeholder="{{ SectorPortal::text('search') }}"></label>
                <button class="sector-action" type="submit">{{ SectorPortal::text('browse') }}</button>
            </form>
            <nav aria-label="{{ SectorPortal::text('menu') }}">
                @foreach (array_slice($navigation, 0, 5) as $link)<a href="{{ $link['url'] }}">{{ $link['label'] }} ↗</a>@endforeach
            </nav>
        </div>
    @endif

    @if ($style === 'anadolu-odasi' && $navigation)
        <nav class="sector-wrap sector-stitch-shortcuts" aria-label="{{ SectorPortal::text('menu') }}">
            @foreach (array_intersect_key($navigation, array_flip(['bulletins', 'documents', 'events_program', 'member_updates'])) as $link)
                <a href="{{ $link['url'] }}">{{ $link['label'] }} <span aria-hidden="true">↗</span></a>
            @endforeach
        </nav>
    @endif

    <div class="sector-wrap sector-home-content">
        @foreach ($groups as $module => $records)
            @continue($records->isEmpty())
            <section class="sector-group" aria-labelledby="section-{{ $module }}" data-mp-section-layout="{{ $sectionSettings[$module]['layout'] ?? '' }}">
                <div class="sector-section-heading">
                    <h2 id="section-{{ $module }}">{{ $sectionSettings[$module]['heading'] ?? $navigation[$module]['label'] }}</h2>
                    <a href="{{ $navigation[$module]['url'] }}">{{ SectorPortal::text('view_all') }} <span aria-hidden="true">↗</span></a>
                </div>
                @if ($intro = $sectionSettings[$module]['description'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif
                @if ($stitch && $module === 'faq')
                    @include('themes.sector.faq', ['faq' => $records])
                @elseif ($module === 'news' && ($feature = $headline ?? $records->first()))
                    <div class="sector-news-lead">
                        @include('themes.sector.card', ['record' => $feature, 'featured' => true])
                        <div class="sector-news-list">
                            @foreach ($records->reject(fn ($entry) => $entry->id === $feature->id)->take(4) as $record)
                                @include('themes.sector.card', ['featured' => false])
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="sector-records sector-records--{{ $module }}">
                        @foreach ($records as $record)
                            @include('themes.sector.card', ['featured' => false])
                        @endforeach
                    </div>
                @endif
            </section>
        @endforeach
    </div>
    @include('themes.site.blocks', ['placement' => 'home_bottom'])

    @if ($stitch && $requestsEnabled)
        <aside class="sector-stitch-inquiry"><div class="sector-wrap">
            <h2>{{ $applicationLabel }}</h2>
            <a class="sector-action" href="{{ SectorPortal::url('apply') }}">{{ SectorPortal::text('apply') }} <span aria-hidden="true">↗</span></a>
        </div></aside>
    @endif
@endsection
