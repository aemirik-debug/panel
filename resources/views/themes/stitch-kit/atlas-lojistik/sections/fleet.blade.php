@use('App\Support\SectorPortal')
@if (isset($navigation['fleet']) && $sectionRows('fleet')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['fleet']['layout'] ?? '' }}" class="py-section bg-light-surface-container-low border-y border-light-outline-variant">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-primary">Modern Araç Parkuru</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">{{ $managedHeading('fleet', 'Araç Filomuz & Çözüm Paketleri') }}</h2>
@if ($customDescription = $managedDescription('fleet'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>

<div aria-label="Filo kategorileri" class="flex flex-wrap items-center gap-gutter-sm" role="tablist">
<span class="fleet-tab px-gutter-md py-2 rounded-full bg-graphite text-on-graphite font-label text-label-md cursor-pointer transition-colors duration-state-change" data-filter="all">Tümü</span>
<span class="fleet-tab px-gutter-md py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-md hover:border-light-primary cursor-pointer transition-colors duration-state-change" data-filter="agir">Ağır Vasıta</span>
<span class="fleet-tab px-gutter-md py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-md hover:border-light-primary cursor-pointer transition-colors duration-state-change" data-filter="soguk">Soğuk Zincir</span>
<span class="fleet-tab px-gutter-md py-2 rounded-full bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-label text-label-md hover:border-light-primary cursor-pointer transition-colors duration-state-change" data-filter="sehirici">Şehir İçi Dağıtım</span>
</div>
</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch" id="fleet-grid">


@php($rows1 = $sectionRows('fleet'))

@if ($item = $rows1->values()->get(0))
<article class="fleet-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="agir soguk" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="relative">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-52 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<span class="absolute top-3 left-3 px-2.5 py-1 rounded-sm bg-graphite text-on-graphite font-label text-label-sm uppercase tabular-nums">24 TON • 33 PALET</span>
</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<span class="font-label text-label-sm uppercase text-light-tertiary">Soğuk Zincir & Uzun Yol</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-gutter-xs flex flex-wrap gap-gutter-xs font-mono text-mono-md text-light-on-surface-variant tabular-nums">
<span class="px-2 py-1 rounded-sm bg-light-surface-container-low">13.60m Dorse</span>
<span class="px-2 py-1 rounded-sm bg-light-surface-container-low">GPS + Isı Log</span>
</div>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between gap-gutter-md">
<a class="font-label text-label-md text-light-on-surface hover:text-light-primary" href="{{ $detailUrl($item) }}">Teknik Detay</a>
<a class="inline-flex items-center justify-center px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Teklif Al</a>
</footer>
</article>
@endif



@if ($item = $rows1->values()->get(1))
<article class="fleet-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="sehirici" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="relative">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-52 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<span class="absolute top-3 left-3 px-2.5 py-1 rounded-sm bg-graphite text-on-graphite font-label text-label-sm uppercase tabular-nums">1.5 TON • 15 m³</span>
</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<span class="font-label text-label-sm uppercase text-light-primary">Şehir İçi Ekspres</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-gutter-xs flex flex-wrap gap-gutter-xs font-mono text-mono-md text-light-on-surface-variant tabular-nums">
<span class="px-2 py-1 rounded-sm bg-light-surface-container-low">Aynı Gün Teslim</span>
<span class="px-2 py-1 rounded-sm bg-light-surface-container-low">5 Euro Palet</span>
</div>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between gap-gutter-md">
<a class="font-label text-label-md text-light-on-surface hover:text-light-primary" href="{{ $detailUrl($item) }}">Teknik Detay</a>
<a class="inline-flex items-center justify-center px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Teklif Al</a>
</footer>
</article>
@endif



@if ($item = $rows1->values()->get(2))
<article class="fleet-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="agir" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="relative">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-52 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<span class="absolute top-3 left-3 px-2.5 py-1 rounded-sm bg-graphite text-on-graphite font-label text-label-sm uppercase tabular-nums">100 m³ • MEGA</span>
</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<span class="font-label text-label-sm uppercase text-light-tertiary">Entegre Depo & Dağıtım</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-gutter-xs flex flex-wrap gap-gutter-xs font-mono text-mono-md text-light-on-surface-variant tabular-nums">
<span class="px-2 py-1 rounded-sm bg-light-surface-container-low">3.00m İç Yükseklik</span>
<span class="px-2 py-1 rounded-sm bg-light-surface-container-low">WMS API</span>
</div>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between gap-gutter-md">
<a class="font-label text-label-md text-light-on-surface hover:text-light-primary" href="{{ $detailUrl($item) }}">Teknik Detay</a>
<a class="inline-flex items-center justify-center px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Teklif Al</a>
</footer>
</article>
@endif

@foreach ($rows1->slice(3) as $item)
<article class="fleet-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="agir" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="relative">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-52 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<span class="absolute top-3 left-3 px-2.5 py-1 rounded-sm bg-graphite text-on-graphite font-label text-label-sm uppercase tabular-nums">100 m³ • MEGA</span>
</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<span class="font-label text-label-sm uppercase text-light-tertiary">Entegre Depo & Dağıtım</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-gutter-xs flex flex-wrap gap-gutter-xs font-mono text-mono-md text-light-on-surface-variant tabular-nums">
<span class="px-2 py-1 rounded-sm bg-light-surface-container-low">3.00m İç Yükseklik</span>
<span class="px-2 py-1 rounded-sm bg-light-surface-container-low">WMS API</span>
</div>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between gap-gutter-md">
<a class="font-label text-label-md text-light-on-surface hover:text-light-primary" href="{{ $detailUrl($item) }}">Teknik Detay</a>
<a class="inline-flex items-center justify-center px-gutter-md py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Teklif Al</a>
</footer>
</article>
@endforeach

</div>
</div>
</section>
@endif
