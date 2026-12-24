@extends('themes.sector.layout')
@use('Illuminate\Support\Str')
@use('App\Support\SectorPortal')
@section('content')
    <section class="arkon-wrap arkon-section arkon-about">
        <div>
            <p class="arkon-kicker">Kurumsal Hikâyemiz</p>
            <h1>{{ $page?->title ?: 'Mühendislik Disiplini ve Mimari Zarafet.' }}</h1>
            <p class="arkon-lede">{{ $page?->excerpt ?: $settings?->hero_subtitle ?: $preset['intro'] }}</p>
            @if ($page?->content)<div class="sector-prose">{!! Str::sanitizeHtml($page->content) !!}</div>@endif
        </div>
        @if ($page?->featured_image || $demo)
            <img class="arkon-editorial-image" src="{{ $page?->featured_image ? SectorPortal::image($page->featured_image, 960) : asset('studio/sectors/arkon/office.webp') }}" alt="Mimarlık stüdyosu" width="960" height="660" decoding="async">
        @endif
    </section>
    @include('themes.arkon.metrics')
    @if ($people->isNotEmpty() && isset($navigation['people']))
        <section class="arkon-wrap arkon-section">
            <div class="arkon-section-head"><div><p class="arkon-kicker">İnsanlar</p><h2>Kurucu Ekibimiz</h2></div></div>
            <div class="sector-records sector-records--people">
                @foreach ($people as $record)
                    @include('themes.sector.card', ['module' => 'people'])
                @endforeach
            </div>
        </section>
    @endif
    @if ($faq->isNotEmpty())
        <section class="arkon-wrap arkon-section arkon-faq">
            <div class="arkon-section-head"><div><p class="arkon-kicker">Süreç</p><h2>Sık Sorulan Sorular</h2></div></div>
            @include('themes.sector.faq')
        </section>
    @endif
@endsection
