<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post?->title ?? 'Paylaşımlar' }} · {{ $settings?->site_name ?? request()->getHost() }}</title>
    @if ($post)<meta name="description" content="{{ $post->description ?: \Illuminate\Support\Str::limit($post->body,155) }}">@endif
    @if (\App\Support\SiteQuality::noindex(tenant(),$settings))<meta name="robots" content="noindex,nofollow">@endif
    <link rel="canonical" href="{{ request()->fullUrlWithoutQuery(array_diff(array_keys(request()->query()),['page'])) }}">
    <link rel="stylesheet" href="{{ \App\Support\SiteQuality::versionedAsset('studio/desk-posts.css') }}">
    @include('site.motion')
</head>
<body>
<main class="mp-stories">
    <nav><a href="{{ url('/') }}">← {{ $settings?->site_name ?: 'Ana sayfa' }}</a>
        @if ($post)<a href="{{ route('desk.index') }}">Tüm paylaşımlar</a>@endif</nav>
    @if ($post)
        <article>
            <time>{{ $post->published_at->timezone('Europe/Istanbul')->format('d.m.Y') }}</time>
            <h1>{{ $post->title }}</h1>
            <p>{{ $post->body }}</p>
            @foreach ($post->media as $i=>$medium)
                @if (str_starts_with($medium['type'],'video/'))
                    <video aria-label="{{ $medium['alt'] }}" controls playsinline preload="metadata" src="{{ route('desk.media',[$post->slug,$i]) }}"></video>
                @else
                    <img loading="lazy" src="{{ route('desk.media',[$post->slug,$i]) }}" alt="{{ $medium['alt'] }}">
                @endif
            @endforeach
        </article>
    @else
        <h1>Paylaşımlar</h1>
        @include('site.desk-cards',['list'=>$posts])
        <nav>@if ($posts->previousPageUrl())<a href="{{ $posts->previousPageUrl() }}">← Önceki</a>@endif
        @if ($posts->nextPageUrl())<a href="{{ $posts->nextPageUrl() }}">Sonraki →</a>@endif</nav>
    @endif
</main>
@include('site.measurement')
</body>
</html>
