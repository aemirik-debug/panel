@use('App\Support\SectorPortal')
@if (isset($navigation['expertise']) && $sectionRows('expertise')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['expertise']['layout'] ?? '' }}" class="bg-surface border-b border-outline-variant py-section" id="uretim">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-mono text-mono-sm text-primary">TEKNOLOJİ & KAPASİTE</span>
<h2 class="font-headline text-headline-lg text-on-surface">{{ $managedHeading('expertise', 'Üretim Altyapımız') }}</h2>
@if ($customDescription = $managedDescription('expertise'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>
<p class="font-body text-body-md text-on-surface-variant max-w-md">
              12.500 m² kapalı üretim tesisimizde 28 adet CNC işleme merkezi ve tam otomasyonlu ölçüm laboratuvarı ile kesintisiz seri üretim.
            </p>
</div>
<div data-mp-managed-grid class="grid grid-cols-4 gap-gutter-lg items-stretch">

@php($rows1 = $sectionRows('expertise'))

@if ($item = $rows1->values()->get(0))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex items-center justify-between">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">precision_manufacturing</span>
<span class="font-mono text-mono-sm text-on-surface-variant">28 MAKİNE</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows1->values()->get(1))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex items-center justify-between">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">architecture</span>
<span class="font-mono text-mono-sm text-on-surface-variant">CAD / CAM</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows1->values()->get(2))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex items-center justify-between">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">biotech</span>
<span class="font-mono text-mono-sm text-on-surface-variant">CMM ZEISS</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows1->values()->get(3))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex items-center justify-between">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">settings_suggest</span>
<span class="font-mono text-mono-sm text-on-surface-variant">OEM / ODM</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows1->slice(4) as $item)
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex items-center justify-between">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">settings_suggest</span>
<span class="font-mono text-mono-sm text-on-surface-variant">OEM / ODM</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</div>
</section>
@endif
