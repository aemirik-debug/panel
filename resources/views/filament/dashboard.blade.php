<x-filament-panels::page>
    <div class="mp-home">
        <header class="mp-dashboard-heading">
            <div>
                <p class="mp-eyebrow">{{ $central ? 'Müşteri merkezi' : $siteName }}</p>
                <h1>{{ $central ? 'Platform genel bakışı' : 'Hoş geldiniz, '.filament()->auth()->user()->name }}</h1>
                <p>{{ $central ? 'Müşteri sitelerini, alan adlarını ve destek taleplerini yönetin.' : 'Kurulum durumunu, içeriklerinizi ve bekleyen yanıtları takip edin.' }}</p>
            </div>
            <div class="mp-controls">
                @if ($central)
                    @if ($createUrl)
                        <a class="mp-button" href="{{ $createUrl }}"><x-heroicon-o-plus/>Yeni site oluştur</a>
                    @endif
                @else
                    @if ($settingsUrl)
                        <a class="mp-button mp-secondary" href="{{ $settingsUrl }}"><x-heroicon-o-cog-6-tooth/>Site ayarları</a>
                    @endif
                    <a class="mp-button" href="{{ url('/') }}" target="_blank" rel="noopener">Siteyi aç <x-heroicon-o-arrow-top-right-on-square/></a>
                @endif
            </div>
        </header>

        <section class="mp-metrics" aria-label="İş özeti">
            @foreach ($metrics as [$label, $count, $icon, $url, $caption])
                <a class="mp-stat" href="{{ $url }}">
                    <div class="mp-stat-title">
                        <span>{{ $label }}</span>
                        <span class="mp-icon"><x-dynamic-component :component="'heroicon-o-'.$icon"/></span>
                    </div>
                    <strong>{{ $count }}</strong>
                    <span class="mp-stat-link">{{ $caption }} <x-heroicon-o-arrow-right/></span>
                </a>
            @endforeach
        </section>

        @include($central ? 'filament.central-overview' : 'filament.site-overview')
    </div>
</x-filament-panels::page>
