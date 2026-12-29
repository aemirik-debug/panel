<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | {{ $brand }}</title>
    <meta name="description" content="{{ $intro }}">
    @if ($noindex)<meta name="robots" content="noindex,follow">@endif
    <link rel="canonical" href="{{ $schema['url'] }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $intro }}">
    <meta property="og:url" content="{{ $schema['url'] }}">
    <meta property="og:type" content="website">
    <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <link rel="stylesheet" href="/studio/areas.css">
    @include('site.motion')
</head>
<body>
<header class="mp-area-header">
    <a href="/" class="brand">@if ($studio)<img src="/studio/stitch/moonpik.svg" width="160" height="36" alt="{{ $brand }}">@else{{ $brand }}@endif</a>
    <nav>
        @if (tenant()->publishesModule('services'))<a href="/hizmetler">Hizmetler</a>@endif
        @if ($studio)<a href="/projeler">Projeler</a>@endif
        @if (tenant()->publishesModule('contacts'))<a class="cta" href="/iletisim">İletişim <span aria-hidden="true">↗</span></a>@endif
    </nav>
</header>
<main>
    <div class="hero">
        <nav aria-label="Sayfa yolu"><a href="/">Ana sayfa</a> /
            @if ($area)<a href="/hizmet-bolgeleri">Hizmet bölgeleri</a> / <b>{{ $area->city }}</b>@else<b>Hizmet bölgeleri</b>@endif
        </nav>
        <h1>{{ $title }}</h1>
        <p>{{ $intro }}</p>
    </div>
    @if ($area)
        <article>
            <div>
                <small>Örnek senaryo</small>
                <h2>{{ $area->focus }}</h2>
                <p>{{ $area->example }}</p>
                @if ($service)<a class="detail" href="/servis/{{ $service->slug }}">{{ $service->title }} →</a>@endif
            </div>
            <section>
                <h2>Nasıl ilerliyoruz?</h2>
                <ol>@foreach (preg_split('/\R/u', $area->steps, -1, PREG_SPLIT_NO_EMPTY) as $step)<li>{{ $step }}</li>@endforeach</ol>
            </section>
        </article>
        <aside>
            <h2>{{ $area->question }}</h2><p>{{ $area->answer }}</p>
            @if (tenant()->publishesModule('contacts'))<a class="cta" href="/iletisim">Projenizi konuşalım ↗</a>@endif
        </aside>
        @if ($areas->count() > 1)
            <h2>Diğer hizmet bölgeleri</h2>
            <nav class="others">@foreach ($areas->except($area->id) as $item)<a href="/hizmet-bolgeleri/{{ $item->slug }}">{{ $item->city }} →</a>@endforeach</nav>
        @endif
    @else
        <section class="cards" aria-label="Şehirler">
            @foreach ($areas as $item)
                <a href="/hizmet-bolgeleri/{{ $item->slug }}">
                    <small>{{ $item->city }} <span aria-hidden="true">↗</span></small>
                    <h2>{{ $item->focus }}</h2>
                    <p>{{ $item->intro }}</p>
                </a>
            @endforeach
        </section>
    @endif
</main>
<footer><a href="/">{{ $brand }}</a><a href="#top">Başa dön ↑</a></footer>
</body>
</html>
