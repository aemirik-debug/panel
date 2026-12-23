@extends('themes.sector.layout')

@section('content')
    @php
        $publishedTopic = $record->relationLoaded('topic') ? $record->topic : null;
        $publishedPerson = $record->relationLoaded('person') ? $record->person : null;
        $publishedService = $record->relationLoaded('service') ? $record->service : null;
        $facts = [];
        foreach ($definition['fields'] as $key => [$label, $type]) {
            if (in_array($key, ['starts_at', 'capacity', 'document_url', 'priority'], true) || ! isset($record->details[$key])) {
                continue;
            }
            $value = $record->details[$key];
            $facts[$label] = is_array($type) ? ($type[$value] ?? $value) : ($type === 'money' ? number_format($value, 2, ',', '.').' TL' : $value);
        }
        if ($record->starts_at) {
            $facts['Başlangıç'] = $record->starts_at->timezone('Europe/Istanbul')->locale('tr')->translatedFormat('j F Y · H:i');
        }
        if ($publishedService) {
            $facts['Hizmet'] = $publishedService->title;
        }
    @endphp
    <div class="sector-wrap sector-inner">
        <article class="sector-detail">
            <div class="sector-detail-heading">
                <p class="sector-kicker"><a href="{{ route('sector.index', $definition['path']) }}">{{ $navigation[$module]['label'] }}</a>
                    @if ($publishedTopic)
                        <span aria-hidden="true"> / </span><a href="{{ route('sector.index', ['catalog' => $definition['path'], 'topic' => $publishedTopic->id]) }}">{{ $publishedTopic->title }}</a>
                    @endif
                </p>
                <h1>{{ $record->title }}</h1>
                @if ($record->summary)<p class="sector-intro">{{ $record->summary }}</p>@endif
                @if ($publishedPerson)
                    <p><a href="{{ route('sector.show', ['ekip', $publishedPerson->slug]) }}">{{ $publishedPerson->title }}</a></p>
                @endif
                @if ($module === 'news')<time datetime="{{ $record->published_at->toIso8601String() }}">{{ $record->published_at->timezone('Europe/Istanbul')->locale('tr')->translatedFormat('j F Y · H:i') }}</time>@endif
            </div>

            @if ($record->image)
                <img class="sector-detail-image" src="{{ \Illuminate\Support\Facades\URL::signedRoute('site.image', ['width' => 960, 'file' => $record->image]) }}" alt="{{ $record->title }}" width="960" height="580" decoding="async">
            @endif
            @if ($facts)
                <dl class="sector-facts">
                    @foreach ($facts as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach
                </dl>
            @endif
            @if ($record->body)<div class="sector-prose">{{ $record->body }}</div>@endif
            @if ($module === 'documents' && ($download = \App\Support\SiteTheme::safeLink($record->details['document_url'] ?? null)))
                <a class="sector-action" href="{{ $download }}" target="_blank" rel="noopener">Belgeyi aç <span aria-hidden="true">↗</span></a>
            @endif
            @if ($module === 'people')
                <div class="sector-person-links">
                    @foreach (['news', 'properties', 'classes', 'courses', 'slots'] as $related)
                        @if (isset($navigation[$related]))
                            <a href="{{ route('sector.index', ['catalog' => \App\Support\SectorCatalog::MODULES[$related]['path'], 'person' => $record->id]) }}">{{ $navigation[$related]['label'] }} <span aria-hidden="true">↗</span></a>
                        @endif
                    @endforeach
                </div>
            @endif
        </article>
        @if ($requestLabel)
            @include('themes.sector.application-form', ['formTitle' => $requestLabel, 'action' => route('sector.request', [$definition['path'], $record->slug]), 'available' => $record->bookable()])
        @endif
    </div>
@endsection
