@use('App\Support\SectorPortal')
@if (isset($navigation['supplies']) && $sectionRows('supplies')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['supplies']['layout'] ?? '' }}" class="bg-surface-container-low border-b border-outline-variant py-section" id="urunler">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex flex-wrap items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-mono text-mono-sm text-primary">PRO ÜRÜN KATALOĞU</span>
<h2 class="font-headline text-headline-lg text-on-surface">{{ $managedHeading('supplies', 'Ürün Gruplarımız') }}</h2>
@if ($customDescription = $managedDescription('supplies'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>

<div aria-label="Ürün Kategorileri" class="flex flex-wrap items-center gap-gutter-sm" role="tablist">
<span class="px-gutter-md py-2 rounded bg-primary text-on-primary font-label text-label-md">Tümü</span>
<span class="px-gutter-md py-2 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">CNC İş Mili & Başlıklar</span>
<span class="px-gutter-md py-2 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">Hidrolik Bloklar</span>
<span class="px-gutter-md py-2 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">Dişli & Redüktör</span>
</div>
</div>

<div data-mp-managed-grid class="grid grid-cols-3 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('supplies'))

@if ($item = $rows0->values()->get(0))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="bg-surface border-b border-outline-variant p-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm tabular-nums">TF-CNC-500X</span>
<span class="font-label text-label-sm text-on-surface-variant">CNC İşleme</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface mt-1">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-primary" href="{{ $detailUrl($item) }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
<span>Teknik PDF</span>
</a>
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">
<span>Teklif İste</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="bg-surface border-b border-outline-variant p-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm tabular-nums">TF-HYD-240</span>
<span class="font-label text-label-sm text-on-surface-variant">Hidrolik Sistemler</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface mt-1">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-primary" href="{{ $detailUrl($item) }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
<span>Teknik PDF</span>
</a>
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">
<span>Teklif İste</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="bg-surface border-b border-outline-variant p-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm tabular-nums">TF-RED-880</span>
<span class="font-label text-label-sm text-on-surface-variant">Güç Aktarım</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface mt-1">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-primary" href="{{ $detailUrl($item) }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
<span>Teknik PDF</span>
</a>
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">
<span>Teklif İste</span>
</a>
</footer>
</article>
@endif

@foreach ($rows0->slice(3) as $item)
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="bg-surface border-b border-outline-variant p-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm tabular-nums">TF-RED-880</span>
<span class="font-label text-label-sm text-on-surface-variant">Güç Aktarım</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface mt-1">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-primary" href="{{ $detailUrl($item) }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
<span>Teknik PDF</span>
</a>
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">
<span>Teklif İste</span>
</a>
</footer>
</article>
@endforeach

</div>
</div>
</section>
@endif
