@use('App\Support\SectorPortal')
@if (isset($navigation['supplies']) && $sectionRows('supplies')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['supplies']['layout'] ?? '' }}" class="bg-surface-container-low px-gutter-md py-gutter-lg flex flex-col gap-gutter-md" id="mobile-urunler">
<h2 class="font-headline text-headline-md text-on-surface">{{ $managedHeading('supplies', 'Ürün Gruplarımız') }}</h2>
@if ($customDescription = $managedDescription('supplies'))<p class="mp-section-description">{{ $customDescription }}</p>@endif


@php($rows0 = $sectionRows('supplies'))

@if ($item = $rows0->values()->get(0))
<article class="bg-surface border border-outline-variant rounded p-gutter-md flex flex-col gap-gutter-sm" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-40 object-cover rounded-sm border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center justify-between">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm">TF-CNC-500X</span>
<span class="font-label text-label-sm text-on-surface-variant">CNC İşleme</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<div class="grid grid-cols-2 gap-2 pt-1">
<a class="py-2 rounded border border-outline-variant font-label text-label-md text-on-surface" href="{{ $detailUrl($item) }}">Teknik PDF</a>
<a class="py-2 rounded bg-primary font-label text-label-md text-on-primary" href="{{ $detailUrl($item) }}">Teklif İste</a>
</div>
</article>
@endif

</section>
@endif
