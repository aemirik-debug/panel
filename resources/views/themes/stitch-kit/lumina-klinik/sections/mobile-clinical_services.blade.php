@use('App\Support\SectorPortal')
@if (isset($navigation['clinical_services']) && $sectionRows('clinical_services')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['clinical_services']['layout'] ?? '' }}" class="px-page-margin-mobile py-gutter-xl bg-surface-container-low border-b border-outline-variant flex flex-col gap-gutter-md" id="mobile-mobil-tedaviler">
<h2 class="font-headline text-headline-lg-mobile text-on-surface">{{ $managedHeading('clinical_services', 'Tedavilerimiz') }}</h2>
@if ($customDescription = $managedDescription('clinical_services'))<p class="mp-section-description">{{ $customDescription }}</p>@endif


@php($rows0 = $sectionRows('clinical_services'))

@if ($item = $rows0->values()->get(0))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm" data-kit-record="">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center justify-center w-9 h-9 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">dentistry</span>
</span>
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a class="inline-flex items-center gap-1 text-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-body-md">arrow_forward</span></a>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm" data-kit-record="">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center justify-center w-9 h-9 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">auto_awesome</span>
</span>
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a class="inline-flex items-center gap-1 text-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-body-md">arrow_forward</span></a>
</article>
@endif

</section>
@endif
