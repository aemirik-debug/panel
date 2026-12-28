@php
    use App\Support\SectorPortal;

    $path = \App\Support\SectorCatalog::MODULES[$module]['path'];
    $detailUrl = SectorPortal::url('show', [$path, $record->slug]);
    $title = SectorPortal::copy($record, 'title');
    $excerpt = SectorPortal::copy($record, 'summary');
    $publishedTopic = $record->relationLoaded('topic') ? $record->topic : null;
    $publishedPerson = $record->relationLoaded('person') ? $record->person : null;
    $status = ($arkon ?? false) && $module === 'developments'
        ? (\App\Support\SectorCatalog::MODULES['developments']['fields']['stage'][1][$record->details['stage'] ?? ''] ?? null) : null;
@endphp
<article @class(['sector-card', 'sector-card--feature' => $featured ?? false])>
    @if ($record->image)
        <a class="sector-card-image" href="{{ $detailUrl }}" tabindex="-1" aria-hidden="true">
            <img src="{{ SectorPortal::image($record->image, 480) }}"
                alt="" width="480" height="320" loading="lazy" decoding="async">
            @if ($status)<span class="arkon-status">{{ $status }}</span>@endif
        </a>
    @endif
    <div class="sector-card-copy">
        @if ($module === 'news' && ($record->details['priority'] ?? null) === 'son-dakika')
            <p class="sector-kicker">Son dakika</p>
        @elseif ($module === 'news' && ($record->details['priority'] ?? null) === 'kose')
            <p class="sector-kicker">Köşe yazısı</p>
        @elseif ($publishedTopic)
            <p class="sector-kicker">{{ $publishedTopic->title }}</p>
        @elseif ($module === 'properties' && isset($record->details['deal']))
            <p class="sector-kicker">{{ \App\Support\SectorCatalog::MODULES['properties']['fields']['deal'][1][$record->details['deal']] }}</p>
        @endif
        <h3><a href="{{ $detailUrl }}">{{ $title }}</a></h3>
        @if ($record->starts_at)
            <time datetime="{{ $record->starts_at->toIso8601String() }}">{{ $record->starts_at->timezone('Europe/Istanbul')->locale($language)->translatedFormat('j F Y · H:i') }}</time>
        @elseif ($module === 'news')
            <time datetime="{{ $record->published_at->toIso8601String() }}">{{ $record->published_at->timezone('Europe/Istanbul')->locale('tr')->translatedFormat('j F Y') }}</time>
        @endif
        @if ($excerpt)<p>{{ $excerpt }}</p>@endif
        <div class="sector-card-meta">
            @if (isset($record->details['location']))<span>{{ $record->details['location'] }}</span>@endif
            @if (($arkon ?? false) && isset($record->details['delivery_year']))<span>Teslim {{ $record->details['delivery_year'] }}</span>@endif
            @if (($arkon ?? false) && $module === 'people' && isset($record->details['role']))<span>{{ $record->details['role'] }}</span>@endif
            @if (isset($record->details['sku']))<span>{{ $record->details['sku'] }}</span>@endif
            @if ($publishedPerson)<span>{{ $publishedPerson->title }}</span>@endif
            @if (isset($record->details['price']))<strong>{{ number_format($record->details['price'], 2, ',', '.') }} TL</strong>@endif
        </div>
        @if ($style === 'catalog' || ($arkon ?? false))
            <a class="sector-card-link" href="{{ $detailUrl }}">{{ ($arkon ?? false) && $module === 'developments' ? 'Projeyi İncele' : SectorPortal::text('open') }} <span aria-hidden="true">↗</span></a>
        @endif
    </div>
</article>
