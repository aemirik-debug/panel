<x-filament-panels::page>
    <div class="mp-home">
        <header class="mp-hero">
            @if ($central || $studio)
                <img class="mp-sky" src="/studio/lunar-orbit-small.webp" style="object-fit:cover" alt="">
            @else
                @include('filament.landscape')
            @endif
            <div class="mp-intro">
                <p>{{ $central ? 'MoonPik · Süper Admin' : request()->getHost().'  ·  '.$theme }}</p>
                <h1>{{ $central ? 'Müşteri merkezi' : $siteName }}</h1>
                <div class="mp-controls">
                    @if ($central)
                        @if ($createUrl)
                            <a class="mp-button" href="{{ $createUrl }}"><x-heroicon-o-plus/>Yeni site ekle</a>
                        @endif
                        @if ($supportUrl)
                            <a class="mp-button mp-secondary" href="{{ $supportUrl }}"><x-heroicon-o-lifebuoy/>Destek talepleri</a>
                        @endif
                    @else
                        <a class="mp-button" href="{{ url('/') }}" target="_blank" rel="noopener">Siteyi görüntüle <x-heroicon-o-arrow-up-right/></a>
                        @if ($settingsUrl)
                            <a class="mp-button mp-secondary" href="{{ $settingsUrl }}"><x-heroicon-o-cog-6-tooth/>Site ayarları</a>
                        @endif
                    @endif
                </div>
            </div>
        </header>

        <section class="mp-metrics" aria-label="Genel bakış">
            @foreach ($metrics as [$label, $count, $icon, $url])
                <a class="mp-stat" href="{{ $url }}">
                    <span class="mp-icon"><x-dynamic-component :component="'heroicon-o-'.$icon"/></span>
                    <span><span>{{ $label }}</span><strong>{{ $count }}</strong></span>
                    <x-heroicon-o-chevron-right class="mp-arrow"/>
                </a>
            @endforeach
        </section>

        @include($central ? 'filament.central-overview' : 'filament.site-overview')
    </div>
</x-filament-panels::page>
