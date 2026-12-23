@extends('themes.sector.layout')

@section('content')
    <div class="sector-wrap sector-inner">
        <p class="sector-kicker"><a href="/">{{ $siteName }}</a></p>
        <h1>{{ $title }}</h1>
        <form class="sector-filters" method="get">
            <label>Arama <input name="q" type="search" value="{{ $filters['q'] ?? '' }}" maxlength="120"></label>
            @if ($module === 'properties')
                <label>Konum <input name="location" value="{{ $filters['location'] ?? '' }}" maxlength="120"></label>
                <label>İşlem
                    <select name="deal">
                        <option value="">Tümü</option>
                        <option value="satilik" @selected(($filters['deal'] ?? '') === 'satilik')>Satılık</option>
                        <option value="kiralik" @selected(($filters['deal'] ?? '') === 'kiralik')>Kiralık</option>
                    </select>
                </label>
                <label>En yüksek fiyat (TL) <input name="max_price" type="number" min="0" value="{{ $filters['max_price'] ?? '' }}"></label>
            @endif
            @foreach (['topic' => $topics, 'person' => $people] as $key => $options)
                @continue($options->isEmpty())
                <label>{{ \App\Support\SectorCatalog::MODULES[$module]['relations'][$key === 'topic' ? 'topics' : 'people'] }}
                    <select name="{{ $key }}">
                        <option value="">Tümü</option>
                        @foreach ($options as $value => $label)
                            <option value="{{ $value }}" @selected((string) ($filters[$key] ?? '') === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            @endforeach
            <button class="sector-action">Filtrele</button>
        </form>
        @if ($records->isEmpty())
            <p class="sector-empty">Gösterilecek kayıt bulunamadı.</p>
        @else
            <div class="sector-records sector-records--{{ $module }}">
                @foreach ($records as $record)
                    @include('themes.sector.card')
                @endforeach
            </div>
            @if ($records->hasPages())
                <nav aria-label="Sonuç sayfaları" class="sector-pagination">
                    @if ($records->previousPageUrl())<a href="{{ $records->previousPageUrl() }}">← Önceki</a>@endif
                    <span>{{ $records->currentPage() }} / {{ $records->lastPage() }}</span>
                    @if ($records->nextPageUrl())<a href="{{ $records->nextPageUrl() }}">Sonraki →</a>@endif
                </nav>
            @endif
        @endif
    </div>
@endsection
