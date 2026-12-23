@extends('themes.sector.layout')

@section('content')
    @use('App\Support\SectorPortal')
    <div class="sector-wrap sector-inner">
        <p class="sector-kicker"><a href="{{ SectorPortal::url('home') }}">{{ $siteName }}</a></p>
        <h1>{{ $title }}</h1>
        <form class="sector-filters" method="get">
            @if ($language === 'en')<input type="hidden" name="dil" value="en">@endif
            @if ($demo ?? false)<input type="hidden" name="stil" value="{{ $style }}">@endif
            <label>{{ SectorPortal::text('search') }} <input name="q" type="search" value="{{ $filters['q'] ?? '' }}" maxlength="120"></label>
            @if (isset(\App\Support\SectorCatalog::MODULES[$module]['fields']['starts_at']))
                <label>{{ SectorPortal::text('month') }} <input name="ay" type="month" value="{{ $filters['ay'] ?? (isset($filters['gun']) ? substr($filters['gun'], 0, 7) : '') }}"></label>
            @endif
            @if ($module === 'properties')
                <label>Konum <input name="location" value="{{ $filters['location'] ?? '' }}" maxlength="120"></label>
                <label>En yüksek fiyat (TL) <input name="max_price" type="number" min="0" value="{{ $filters['max_price'] ?? '' }}"></label>
            @endif
            @foreach ($selectFilters as $key => $options)
                <label>{{ \App\Support\SectorCatalog::MODULES[$module]['fields'][$key][0] }}
                    <select name="{{ $key }}">
                        <option value="">{{ SectorPortal::text('all') }}</option>
                        @foreach ($options as $value => $label)
                            <option value="{{ $value }}" @selected(($filters[$key] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            @endforeach
            @foreach (['topic' => $topics, 'person' => $people] as $key => $options)
                @continue($options->isEmpty())
                <label>{{ $language === 'en' ? SectorPortal::text($key === 'topic' ? 'category' : 'person') : \App\Support\SectorCatalog::MODULES[$module]['relations'][$key === 'topic' ? 'topics' : 'people'] }}
                    <select name="{{ $key }}">
                        <option value="">{{ SectorPortal::text('all') }}</option>
                        @foreach ($options as $value => $label)
                            <option value="{{ $value }}" @selected((string) ($filters[$key] ?? '') === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            @endforeach
            <button class="sector-action">{{ SectorPortal::text('filter') }}</button>
        </form>
        @if ($module === 'dining')
            @vite('resources/js/sector-qr.js')
            <details class="sector-menu-qr" id="qr-menu" data-menu-qr="{{ SectorPortal::url('index', ['menu']) }}">
                <summary>Masa için QR menüyü aç</summary>
                <canvas width="184" height="184" role="img" aria-label="Menü bağlantısının QR kodu"></canvas>
                <a href="{{ SectorPortal::url('index', ['menu']) }}">{{ SectorPortal::url('index', ['menu']) }}</a>
                <a data-qr-download hidden download="qr-menu.png">QR kodunu indir</a>
            </details>
        @endif
        @if ($month)
            <details class="sector-calendar" @if (isset($filters['ay']) || isset($filters['gun'])) open @endif>
                <summary>{{ SectorPortal::text('calendar') }} · {{ $month->locale($language)->translatedFormat('F Y') }}</summary>
                <div class="sector-calendar-grid">
                    @foreach (SectorPortal::weekdays($language) as $dayName)<strong>{{ $dayName }}</strong>@endforeach
                    @for ($blank = 1; $blank < $month->dayOfWeekIso; $blank++)<span aria-hidden="true"></span>@endfor
                    @for ($day = 1; $day <= $month->daysInMonth; $day++)
                        @php($date = $month->copy()->day($day)->toDateString())
                        @if (isset($calendar[$date]))
                            <a href="{{ request()->fullUrlWithQuery(['gun' => $date, 'page' => null]) }}" @if (($filters['gun'] ?? null) === $date) aria-current="date" @endif aria-label="{{ $date }} · {{ $calendar[$date] }}">{{ $day }} <small>{{ $calendar[$date] }}</small></a>
                        @else
                            <span>{{ $day }}</span>
                        @endif
                    @endfor
                </div>
                @if (isset($filters['gun']))<a href="{{ request()->fullUrlWithQuery(['gun' => null, 'page' => null, 'ay' => $month->format('Y-m')]) }}">{{ SectorPortal::text('view_all') }}</a>@endif
            </details>
        @endif
        @if ($records->isEmpty())
            <p class="sector-empty">{{ SectorPortal::text('empty') }}</p>
        @else
            <div class="sector-records sector-records--{{ $module }}">
                @foreach ($records as $record)
                    @include('themes.sector.card')
                @endforeach
            </div>
            @if ($records->hasPages())
                <nav aria-label="Sonuç sayfaları" class="sector-pagination">
                    @if ($records->previousPageUrl())<a href="{{ $records->previousPageUrl() }}">← {{ SectorPortal::text('previous') }}</a>@endif
                    <span>{{ $records->currentPage() }} / {{ $records->lastPage() }}</span>
                    @if ($records->nextPageUrl())<a href="{{ $records->nextPageUrl() }}">{{ SectorPortal::text('next') }} →</a>@endif
                </nav>
            @endif
        @endif
    </div>
@endsection
