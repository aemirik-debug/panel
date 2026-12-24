@use('App\Support\SectorPortal')
<form class="kit-filters" method="get" aria-label="Kayıtları filtrele">
    @if ($demo)<input type="hidden" name="stil" value="{{ $theme }}">@endif
    @if ($language === 'en')<input type="hidden" name="dil" value="en">@endif
    <label>{{ SectorPortal::text('search') }}<input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="120" placeholder="Ara…"></label>
    @if ($module === 'properties')
        <label>Konum<input name="location" value="{{ $filters['location'] ?? '' }}" maxlength="120"></label>
        <label>En yüksek fiyat (TL)<input name="max_price" type="number" min="0" value="{{ $filters['max_price'] ?? '' }}"></label>
    @endif
    @foreach ($selectFilters as $field => $options)
        <label>{{ \App\Support\SectorCatalog::MODULES[$module]['fields'][$field][0] }}
            <select name="{{ $field }}">
                <option value="">Tümü</option>
                @foreach ($options as $key => $label)
                    <option value="{{ $key }}" @selected(($filters[$field] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    @endforeach
    @foreach (['topic' => $topics, 'person' => $people] as $field => $options)
        @continue($options->isEmpty())
        <label>{{ $field === 'topic' ? 'Kategori' : 'Kişi' }}
            <select name="{{ $field }}">
                <option value="">Tümü</option>
                @foreach ($options as $key => $label)
                    <option value="{{ $key }}" @selected((string) ($filters[$field] ?? '') === (string) $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    @endforeach
    @if ($month)<label>Ay<input type="month" name="ay" value="{{ $filters['ay'] ?? '' }}"></label>@endif
    <button type="submit">{{ SectorPortal::text('filter') }}</button>
</form>
@if ($month && $calendar)
    <nav class="kit-calendar" aria-label="Etkinlik günleri">
        @foreach ($calendar as $day => $count)
            <a href="{{ request()->fullUrlWithQuery(['gun' => $day, 'page' => null]) }}" @if (($filters['gun'] ?? null) === $day) aria-current="date" @endif>{{ \Illuminate\Support\Carbon::parse($day)->format('d.m.Y') }} ({{ $count }})</a>
        @endforeach
    </nav>
@endif
@if ($module === 'dining')
    @vite('resources/js/sector-qr.js')
    <details class="kit-menu-qr" id="qr-menu" data-menu-qr="{{ SectorPortal::url('index', ['menu']) }}">
        <summary>Masa için QR menüyü aç</summary>
        <canvas width="184" height="184" role="img" aria-label="Menü bağlantısının QR kodu"></canvas>
        <a href="{{ SectorPortal::url('index', ['menu']) }}">Menüyü aç</a>
        <a data-qr-download hidden download="qr-menu.png">QR kodunu indir</a>
    </details>
@endif
