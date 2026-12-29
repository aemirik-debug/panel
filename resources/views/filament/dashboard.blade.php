<x-filament-panels::page>
    @php $easy = !$central && request('gorunum') !== 'gelismis'; @endphp
    @if ($easy)
        @include('filament.desk.home')
    @endif
    <div class="mp-home" @if($easy) hidden inert style="display:none" @endif>
        <header class="mp-dashboard-heading">
            <div>
                @if ($central)<span class="sr-only">Müşteri merkezi</span>@endif
                @if (! $central && tenant()?->sector_style === 'arkon-mimarlik')
                    <h1>{{ \App\Filament\PanelIdentity::siteName() }} · Site Yönetimi</h1>
                    <p>Projeleri, emlak portföyünü, hizmet içeriklerini ve gelen teklif taleplerini yönetin.</p>
                @else
                    <h1>{{ $central ? 'Platform Genel Bakışı' : 'Hoş geldiniz, '.filament()->auth()->user()->name }}</h1>
                    <p>{{ $central ? 'Müşteri sitelerini, alan adlarını ve destek taleplerini yönetin.' : 'Sitenizin kurulum durumunu, hızlı içerik işlemlerini ve bekleyen yanıtları buradan takip edebilirsiniz.' }}</p>
                @endif
            </div>
            @if ($central)
                <span class="mp-isolation"><x-heroicon-o-shield-check/>Site veritabanları ayrı</span>
            @endif
        </header>

        <section class="mp-metrics" aria-label="İş özeti">
            @foreach ($metrics as $metric)
                @php
                    [$label, $count, $icon, $url, $caption] = $metric;
                    $attention = ($metric[5] ?? false) && $count > 0;
                @endphp
                <a @class(['mp-stat', 'mp-stat-unread' => $attention]) href="{{ $url }}">
                    <div class="mp-stat-title">
                        <span>{{ $label }}</span>
                        <x-dynamic-component :component="'heroicon-o-'.$icon" class="mp-stat-icon"/>
                    </div>
                    <div class="mp-stat-value">
                        <strong>{{ $count }}</strong>
                        <span class="mp-stat-link">{{ $caption }} <x-heroicon-o-arrow-right/></span>
                    </div>
                </a>
            @endforeach
        </section>

        @include($central ? 'filament.central-overview' : 'filament.site-overview')
    </div>
</x-filament-panels::page>
