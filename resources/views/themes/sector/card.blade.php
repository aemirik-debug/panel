@php
    $path = \App\Support\SectorCatalog::MODULES[$module]['path'];
    $publishedTopic = $record->relationLoaded('topic') ? $record->topic : null;
    $publishedPerson = $record->relationLoaded('person') ? $record->person : null;
@endphp
<article @class(['sector-card', 'sector-card--feature' => $featured ?? false])>
    @if ($record->image)
        <a class="sector-card-image" href="{{ route('sector.show', [$path, $record->slug]) }}" tabindex="-1" aria-hidden="true">
            <img src="{{ \Illuminate\Support\Facades\URL::signedRoute('site.image', ['width' => 480, 'file' => $record->image]) }}"
                alt="" width="480" height="320" loading="lazy" decoding="async">
        </a>
    @endif
    <div class="sector-card-copy">
        @if ($module === 'news' && ($record->details['priority'] ?? null) === 'son-dakika')
            <p class="sector-kicker">Son dakika</p>
        @elseif ($publishedTopic)
            <p class="sector-kicker">{{ $publishedTopic->title }}</p>
        @elseif ($module === 'properties' && isset($record->details['deal']))
            <p class="sector-kicker">{{ \App\Support\SectorCatalog::MODULES['properties']['fields']['deal'][1][$record->details['deal']] }}</p>
        @endif
        <h3><a href="{{ route('sector.show', [$path, $record->slug]) }}">{{ $record->title }}</a></h3>
        @if ($record->starts_at)
            <time datetime="{{ $record->starts_at->toIso8601String() }}">{{ $record->starts_at->timezone('Europe/Istanbul')->locale('tr')->translatedFormat('j F Y · H:i') }}</time>
        @elseif ($module === 'news')
            <time datetime="{{ $record->published_at->toIso8601String() }}">{{ $record->published_at->timezone('Europe/Istanbul')->locale('tr')->translatedFormat('j F Y') }}</time>
        @endif
        @if ($record->summary)<p>{{ $record->summary }}</p>@endif
        <div class="sector-card-meta">
            @if (isset($record->details['location']))<span>{{ $record->details['location'] }}</span>@endif
            @if ($publishedPerson)<span>{{ $publishedPerson->title }}</span>@endif
            @if (isset($record->details['price']))<strong>{{ number_format($record->details['price'], 2, ',', '.') }} TL</strong>@endif
        </div>
    </div>
</article>
