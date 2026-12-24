@extends('themes.sector.layout')

@section('content')
    @php
        use App\Support\SectorPortal;
        use App\Support\SiteTheme;

        $publishedTopic = $record->relationLoaded('topic') ? $record->topic : null;
        $publishedPerson = $record->relationLoaded('person') ? $record->person : null;
        $publishedService = $record->relationLoaded('service') ? $record->service : null;
        $facts = [];
        $files = [];
        $photos = [];
        foreach ($definition['fields'] as $key => [$label, $type]) {
            if (in_array($key, ['starts_at', 'capacity', 'document_url', 'priority', 'approach'], true) || ! isset($record->details[$key])) {
                continue;
            }
            $translation = SectorPortal::text('fields.'.$key);
            $label = str_starts_with($translation, 'sector.fields.') ? $label : $translation;
            $value = $record->details[$key];
            if ($type === 'pdf' || $type === 'image') {
                if (! ($demo ?? false)) {
                    $asset = route('sector.file', [$definition['path'], $record->slug, $key]);
                    if ($type === 'pdf') $files[$label] = $asset;
                    if ($type === 'image') $photos[$label] = $asset;
                }
            } elseif ($type === 'url') {
                if ($url = SiteTheme::safeLink($value)) $files[$label] = $url;
            } else {
                $facts[$label] = is_array($type) ? ($type[$value] ?? $value) : ($type === 'money' ? number_format($value, 2, ',', '.').' TL' : $value);
            }
        }
        if ($record->starts_at) {
            $facts[$language === 'en' ? 'Start time' : 'Başlangıç'] = $record->starts_at->timezone('Europe/Istanbul')->locale($language)->translatedFormat('j F Y · H:i');
        }
        if ($publishedService && isset($navigation[$publishedService->module])) {
            $relationLabel = $definition['relations'][$publishedService->module] ?? 'İlgili kayıt';
            $files[$relationLabel.' · '.$publishedService->title] = SectorPortal::url('show', [
                \App\Support\SectorCatalog::MODULES[$publishedService->module]['path'], $publishedService->slug,
            ]);
        }
    @endphp
    @if ($arkon ?? false)
        <header class="arkon-wrap arkon-project-hero">
            <nav aria-label="Sayfa yolu" class="arkon-kicker">
                <a href="{{ SectorPortal::url('home') }}">Ana Sayfa</a> /
                <a href="{{ $navigation[$module]['url'] }}">{{ $navigation[$module]['label'] }}</a> /
                <span>{{ SectorPortal::copy($record, 'title') }}</span>
            </nav>
            <h1>{{ SectorPortal::copy($record, 'title') }}</h1>
            @if ($excerpt = SectorPortal::copy($record, 'summary'))<p class="arkon-lede">{{ $excerpt }}</p>@endif
            @if ($record->image)<img class="arkon-project-cover" src="{{ SectorPortal::image($record->image, 1440) }}" alt="{{ SectorPortal::copy($record, 'title') }}" width="1280" height="565" decoding="async" fetchpriority="high">@endif
        </header>
    @endif
    <div @class(['sector-wrap sector-inner', 'sector-stitch-detail-grid' => $stitch && $requestLabel])>
        <article class="sector-detail">
            @unless ($arkon ?? false)
            <div class="sector-detail-heading">
                <p class="sector-kicker">
                    @if ($stitch)<a href="{{ SectorPortal::url('home') }}">{{ $siteName }}</a> <span aria-hidden="true">/</span>@endif
                    <a href="{{ SectorPortal::url('index', [$definition['path']]) }}">{{ $navigation[$module]['label'] }}</a>
                    @if ($publishedTopic)
                        <span aria-hidden="true"> / </span><a href="{{ SectorPortal::url('index', ['catalog' => $definition['path'], 'topic' => $publishedTopic->id]) }}">{{ SectorPortal::copy($publishedTopic, 'title') }}</a>
                    @endif
                </p>
                <h1>{{ SectorPortal::copy($record, 'title') }}</h1>
                @if ($excerpt = SectorPortal::copy($record, 'summary'))<p class="sector-intro">{{ $excerpt }}</p>@endif
                @if ($publishedPerson)
                    <p><a href="{{ SectorPortal::url('show', ['ekip', $publishedPerson->slug]) }}">{{ SectorPortal::copy($publishedPerson, 'title') }}</a></p>
                @endif
                @if ($module === 'news')<time datetime="{{ $record->published_at->toIso8601String() }}">{{ $record->published_at->timezone('Europe/Istanbul')->locale('tr')->translatedFormat('j F Y · H:i') }}</time>@endif
            </div>

            @if ($record->image)
                <img class="sector-detail-image" src="{{ SectorPortal::image($record->image, 960) }}" alt="{{ SectorPortal::copy($record, 'title') }}" width="960" height="580" decoding="async">
            @endif
            @endunless
            @if (($arkon ?? false) && ($body = SectorPortal::copy($record, 'body')))
                <section><h2>Genel Bakış</h2><div class="sector-prose">{{ $body }}</div></section>
            @endif
            @if ($facts)
                <dl class="sector-facts">
                    @foreach ($facts as $label => $value)<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach
                </dl>
            @endif
            @if (! ($arkon ?? false) && ($body = SectorPortal::copy($record, 'body')))<div class="sector-prose">{{ $body }}</div>@endif
            @if (($arkon ?? false) && ($approach = $record->details['approach'] ?? null))
                <section><h2>Süreç ve Avantajlar</h2><div class="sector-prose">{{ $approach }}</div></section>
            @endif
            @if ($photos || ! empty($record->details['gallery']))
                @if ($arkon ?? false)<h2>Proje Galerisi</h2>@endif
                <div class="sector-detail-gallery">
                    @foreach ($photos as $label => $asset)
                        <figure><img src="{{ $asset }}" alt="{{ $label }}" loading="lazy" width="640" height="420"><figcaption>{{ $label }}</figcaption></figure>
                    @endforeach
                    @foreach (($record->details['gallery'] ?? []) as $image)
                        <img src="{{ SectorPortal::image($image, 960) }}" alt="{{ SectorPortal::copy($record, 'title') }}" loading="lazy" width="640" height="420">
                    @endforeach
                </div>
            @endif
            @if (! empty($record->details['specifications']))
                <table class="sector-specs">
                    <caption>{{ SectorPortal::text('specs') }}</caption>
                    @foreach ($record->details['specifications'] as $key => $value)
                        <tr><th scope="row">{{ $key }}</th><td>{{ $value }}</td></tr>
                    @endforeach
                </table>
            @endif
            @if ($module === 'documents' && ($download = SiteTheme::safeLink($record->details['document_url'] ?? null)))
                @php($files['Belgeyi aç'] = $download)
            @endif
            @if ($files)
                <div class="sector-hero-actions">
                    @foreach ($files as $label => $asset)
                        <a class="sector-action sector-action--quiet" href="{{ $asset }}" target="_blank" rel="noopener">{{ $label }} <span aria-hidden="true">↗</span></a>
                    @endforeach
                </div>
            @endif
            @if ($module === 'people')
                <div class="sector-person-links">
                    @foreach ($navigation as $related => $link)
                        @if (isset(\App\Support\SectorCatalog::MODULES[$related]['relations']['people']) && $record->id)
                            <a href="{{ SectorPortal::url('index', ['catalog' => \App\Support\SectorCatalog::MODULES[$related]['path'], 'person' => $record->id]) }}">{{ $link['label'] }} <span aria-hidden="true">↗</span></a>
                        @endif
                    @endforeach
                </div>
            @endif
        </article>
        @if ($requestLabel)
            <div class="sector-request-column">
                @include('themes.sector.application-form', ['formTitle' => ($arkon ?? false) ? 'Hızlı Teklif Al' : ($language === 'en' ? SectorPortal::text('apply') : $requestLabel), 'action' => ($demo ?? false) ? null : SectorPortal::url('request', [$definition['path'], $record->slug]), 'available' => $record->bookable()])
            </div>
        @endif
    </div>
    @if ($relatedRecords->isNotEmpty())
        <section class="sector-wrap sector-inner" aria-labelledby="sector-related">
            <div class="sector-section-heading"><h2 id="sector-related">{{ SectorPortal::text('related') }}</h2></div>
            <div class="sector-records">
                @foreach ($relatedRecords as $record)
                    @include('themes.sector.card', ['featured' => false])
                @endforeach
            </div>
        </section>
    @endif
@endsection
