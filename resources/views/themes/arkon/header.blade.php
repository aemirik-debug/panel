@use('App\Support\SectorPortal')
<header class="arkon-header">
    <div class="arkon-wrap arkon-header-inner">
        <a class="arkon-brand" href="{{ SectorPortal::url('home') }}">
            @if ($logo)
                <img src="{{ $logo }}" alt="{{ $siteName }}" width="130" height="42">
            @else
                <svg viewBox="0 0 32 32" width="32" height="32" fill="none" aria-hidden="true">
                    <rect x="2" y="2" width="28" height="28" rx="2" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M9 23V12L16 7L23 12V23M13 23V16H19V23" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                @if ($demo || $arkonExample)
                    <span><strong>ARKON</strong><small>MİMARLIK &amp; YAPI</small></span>
                @else
                    <span><strong>{{ $siteName }}</strong></span>
                @endif
            @endif
        </a>
        <nav class="arkon-desktop-nav" aria-label="Ana menü">
            @foreach ($arkonNav as $label => $href)<a href="{{ $href }}">{{ $label }}</a>@endforeach
        </nav>
        @if ($requestsEnabled)
            <a class="sector-action arkon-header-cta" href="{{ SectorPortal::url('apply') }}">Teklif &amp; Bilgi Al</a>
        @endif
        <details class="arkon-drawer">
            <summary aria-label="Menüyü aç">☰</summary>
            <nav aria-label="Mobil menü">
                @foreach ($arkonNav as $label => $href)<a href="{{ $href }}">{{ $label }}</a>@endforeach
                @if ($requestsEnabled)<a class="sector-action" href="{{ SectorPortal::url('apply') }}">Teklif &amp; Bilgi Al</a>@endif
            </nav>
        </details>
    </div>
</header>
