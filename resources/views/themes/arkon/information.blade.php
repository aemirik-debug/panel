@extends('themes.sector.layout')
@use('App\Support\SectorPortal')
@use('Illuminate\Support\Str')
@section('content')
    <article class="arkon-wrap arkon-section">
        <p class="arkon-kicker"><a href="{{ SectorPortal::url('home') }}">Ana Sayfa</a> / {{ $page->title }}</p>
        <h1>{{ $page->title }}</h1>
        @if ($page->excerpt)<p class="arkon-lede">{{ $page->excerpt }}</p>@endif
        @if ($page->featured_image)<img class="arkon-editorial-image" src="{{ SectorPortal::image($page->featured_image, 960) }}" alt="" width="960" height="600">@endif
        <div class="sector-prose">{!! Str::sanitizeHtml((string) $page->content) !!}</div>
        @include('themes.site.blocks', ['placement' => 'page', 'pageSlug' => $page->slug])
    </article>
@endsection
