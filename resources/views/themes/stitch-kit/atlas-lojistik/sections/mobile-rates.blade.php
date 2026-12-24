@use('App\Support\SectorPortal')
@if (isset($navigation['rates']) && $sectionRows('rates')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['rates']['layout'] ?? '' }}" class="px-gutter-md py-gutter-xl flex flex-col gap-gutter-md">
<div class="flex flex-col gap-1">
<span class="font-label text-label-sm uppercase text-light-primary">Hizmetlerimiz</span>
<h2 class="font-headline text-headline-md text-light-on-surface">{{ $managedHeading('rates', 'Operasyonel Çözümler') }}</h2>
@if ($customDescription = $managedDescription('rates'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>
<div class="flex flex-col gap-gutter-sm">

@php($rows0 = $sectionRows('rates'))

@if ($item = $rows0->values()->get(0))
<a class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex items-center gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="w-11 h-11 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">local_shipping</span>
</div>
<div class="flex-1">
<h3 class="font-title text-title-md text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex items-center gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="w-11 h-11 rounded bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">directions_car</span>
</div>
<div class="flex-1">
<h3 class="font-title text-title-md text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex items-center gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="w-11 h-11 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">warehouse</span>
</div>
<div class="flex-1">
<h3 class="font-title text-title-md text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
</a>
@endif

</div>
</section>
@endif
