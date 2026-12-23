@extends('themes.sector.layout')

@section('content')
    @php
        $cover = $settings?->hero_background
            ? \Illuminate\Support\Facades\URL::signedRoute('site.image', ['width' => 1440, 'file' => $settings->hero_background])
            : ($preset['image'] ? asset('studio/'.$preset['image']) : null);
        $customLink = \App\Support\SiteTheme::safeLink($settings?->hero_button_link);
        $heroLink = $customLink && tenant()->allowsPublicPath($customLink) ? $customLink : null;
        $primary = $navigation ? reset($navigation) : null;
    @endphp

    <section class="sector-hero">
        <div class="sector-wrap sector-hero-grid">
            <div class="sector-hero-copy">
                <p class="sector-kicker">{{ $preset['label'] }}</p>
                <h1>{{ $settings?->hero_title ?: $preset['title'] }}</h1>
                <p>{{ $settings?->hero_subtitle ?: $preset['intro'] }}</p>
                @if ($heroLink || $primary)
                    <a class="sector-action" href="{{ $heroLink ?: $primary['url'] }}">
                        {{ $heroLink && $settings?->hero_button_text ? $settings->hero_button_text : ($primary['label'] ?? 'İncele') }}
                        <span aria-hidden="true">↗</span>
                    </a>
                @elseif ($requestsEnabled)
                    <a class="sector-action" href="{{ route('sector.apply') }}">Başvuru yap <span aria-hidden="true">↗</span></a>
                @endif
            </div>
            @if ($cover)
                <div class="sector-hero-image"><img src="{{ $cover }}" alt="" width="720" height="510" fetchpriority="high" decoding="async"></div>
            @endif
        </div>
    </section>

    <div class="sector-wrap sector-home-content">
        @foreach ($groups as $module => $records)
            @continue($records->isEmpty())
            <section class="sector-group" aria-labelledby="section-{{ $module }}">
                <div class="sector-section-heading">
                    <h2 id="section-{{ $module }}">{{ $navigation[$module]['label'] }}</h2>
                    <a href="{{ $navigation[$module]['url'] }}">Tümünü gör <span aria-hidden="true">↗</span></a>
                </div>
                @if ($module === 'news' && ($feature = $headline ?? $records->first()))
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
@endsection
