@extends('themes.sector.layout')

@section('content')
    @use('App\Support\SectorPortal')
    @use('Illuminate\Support\Str')
    @php($cover = ($page?->featured_image || $settings?->hero_background) ? SectorPortal::image($page?->featured_image ?: $settings->hero_background, 960) : (isset($preset['image']) ? asset('studio/'.$preset['image']) : null))
    <div class="sector-wrap sector-inner">
        <div class="sector-stitch-about-intro">
            <div>
                <p class="sector-kicker"><a href="{{ SectorPortal::url('home') }}">{{ $siteName }}</a></p>
                <h1>{{ ($presentation['about_heading'] ?? null) ?: $title }}</h1>
                <p class="sector-intro">{{ $page?->excerpt ?: ($language === 'en' ? ($english['hero_intro'] ?? null) : null) ?: $settings?->hero_subtitle ?: $preset['intro'] }}</p>
                @if ($page?->content)
                    <div class="sector-prose">{!! Str::sanitizeHtml($page->content) !!}</div>
                @endif
                @if ($requestsEnabled)
                    <a class="sector-action" href="{{ SectorPortal::url('apply') }}">{{ $applicationLabel }}</a>
                @endif
            </div>
            @if ($cover)<img class="sector-detail-image" src="{{ $cover }}" width="960" height="580" alt="" decoding="async">@endif
        </div>
        @include('themes.site.metrics')
        @if ($people->isNotEmpty() && isset($navigation['people']))
            <section class="sector-group" aria-labelledby="about-people">
                <div class="sector-section-heading"><h2 id="about-people">{{ $navigation['people']['label'] }}</h2></div>
                <div class="sector-records sector-records--people">
                    @foreach ($people as $record)
                        @include('themes.sector.card', ['module' => 'people', 'featured' => false])
                    @endforeach
                </div>
            </section>
        @endif
        @if ($faq->isNotEmpty())
            <section class="sector-group" aria-labelledby="about-faq">
                <div class="sector-section-heading"><h2 id="about-faq">{{ SectorPortal::text('faq') }}</h2></div>
                @include('themes.sector.faq')
            </section>
        @endif
    </div>
@endsection
