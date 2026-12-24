@if ($navigation || $contactUrl)
    <nav class="kit-more" aria-label="Diğer bölümler">
        <a href="{{ \App\Support\SectorPortal::url('about') }}">Kurumsal</a>
        @foreach ($navigation as $entry)<a href="{{ $entry['url'] }}">{{ $entry['label'] }}</a>@endforeach
        @if ($contactUrl)<a href="{{ $contactUrl }}">{{ $applicationLabel }}</a>@endif
    </nav>
@endif
