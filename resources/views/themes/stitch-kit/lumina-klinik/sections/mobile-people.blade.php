@use('App\Support\SectorPortal')
@if (isset($navigation['people']) && $sectionRows('people')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['people']['layout'] ?? '' }}" class="px-page-margin-mobile py-gutter-xl flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-lg-mobile text-on-surface">{{ $managedHeading('people', 'Hekim Kadromuz') }}</h2>
@if ($customDescription = $managedDescription('people'))<p class="mp-section-description">{{ $customDescription }}</p>@endif


@php($rows1 = $sectionRows('people'))

@if ($item = $rows1->values()->get(0))
<article class="bg-surface-container border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-64 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-md flex flex-col gap-1">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-primary">Estetik Diş Hekimliği & Protez</span>
<p class="font-body text-body-sm text-on-surface-variant pt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

</section>
@endif
