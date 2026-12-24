@use('App\Support\SectorPortal')
@if (isset($navigation['people']) && $sectionRows('people')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['people']['layout'] ?? '' }}" class="bg-surface-container px-gutter-md py-10 flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-lg-mobile text-on-surface">{{ $managedHeading('people', 'Yönetici Ortaklarımız') }}</h2>
@if ($customDescription = $managedDescription('people'))<p class="mp-section-description">{{ $customDescription }}</p>@endif


@php($rows1 = $sectionRows('people'))

@if ($item = $rows1->values()->get(0))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex items-center gap-3 p-3 relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-16 h-20 object-cover object-top rounded shrink-0" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-0.5">
<span class="font-label text-label-sm text-secondary">Kurucu Ortak</span>
<h3 class="font-headline text-title-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

</section>
@endif
