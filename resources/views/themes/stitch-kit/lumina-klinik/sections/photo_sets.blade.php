@use('App\Support\SectorPortal')
@if (isset($navigation['photo_sets']) && $sectionRows('photo_sets')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['photo_sets']['layout'] ?? '' }}" class="py-section bg-surface-container-low border-b border-outline-variant" id="galeri">
<div class="max-w-[1200px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-sm max-w-2xl">
<h2 class="font-headline text-headline-lg text-on-surface">{{ $managedHeading('photo_sets', 'Vaka Örnekleri & Kliniğimiz') }}</h2>
<p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $managedDescription('photo_sets') ?: "Klinik vakalarımızdan elde edilen doğal estetik sonuçları ve steril tedavi ortamlarımızı inceleyin." }}</p>
</div>
</div>
<div class="flex flex-col gap-gutter-lg" data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal">
<div aria-label="Galeri Sekmeleri" class="inline-flex items-center gap-gutter-sm border-b border-outline-variant pb-gutter-md" role="tablist">
<span aria-controls="panel-cases" aria-selected="true" class="px-gutter-lg py-2 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change" role="tab" tabindex="0">
<span>Vaka Örnekleri</span>
</span>
<span aria-controls="panel-clinic" aria-selected="false" class="px-gutter-lg py-2 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:text-on-surface font-label text-label-lg transition-colors duration-state-change" role="tab" tabindex="-1">
<span>Kliniğimizden Kareler</span>
</span>
</div>
<div data-mp-managed-grid aria-labelledby="tab-cases" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg" id="panel-cases" role="tabpanel" tabindex="0">

@php($rows2 = $sectionRows('photo_sets'))

@if ($item = $rows2->values()->get(0))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">Porselen Lamina • 8 Diş</span>
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(1))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">Dijital İmplant • Tek Seansta Yükleme</span>
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(2))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">Klinik Altyapı • Dijital Tarama</span>
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

</div>

</div>
</div>
</section>
@endif
