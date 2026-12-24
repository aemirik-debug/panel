@use('App\Support\SectorPortal')
@if (isset($navigation['clinical_services']) && $sectionRows('clinical_services')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['clinical_services']['layout'] ?? '' }}" class="py-section bg-surface-container-low border-b border-outline-variant" id="tedaviler">
<div class="max-w-[1200px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-sm max-w-2xl">
<h2 class="font-headline text-headline-lg text-on-surface">{{ $managedHeading('clinical_services', 'Tedavilerimiz') }}</h2>
<p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $managedDescription('clinical_services') ?: "Her hastamız için bilimsel protokoller, dijital ölçüm teknolojileri ve minimal invaziv yaklaşımla planlanan uzmanlık alanlarımız." }}</p>
</div>

@if ($navigation['clinical_services']['url'] ?? null)
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $navigation['clinical_services']['url'] ?? null }}">
<span>Tüm Tedavileri Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
@endif

</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('clinical_services'))

@if ($item = $rows0->values()->get(0))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">dentistry</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">auto_awesome</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">straighten</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(3))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">mood</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(4))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">medical_services</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(5))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">brightness_7</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif

@foreach ($rows0->slice(6) as $item)
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">brightness_7</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endforeach

</div>
</div>
</section>
@endif
