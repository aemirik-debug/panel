@use('App\Support\SectorPortal')
@if (isset($navigation['expertise']) && $sectionRows('expertise')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['expertise']['layout'] ?? '' }}" class="bg-surface px-gutter-md py-10 flex flex-col gap-gutter-md" id="mobile-uzmanlik">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary uppercase tracking-wider">Faaliyet Alanları</span>
<h2 class="font-headline text-headline-lg-mobile text-on-surface">{{ $managedHeading('expertise', 'Uzmanlık Alanlarımız') }}</h2>
@if ($customDescription = $managedDescription('expertise'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>
<div class="flex flex-col gap-3">

@php($rows0 = $sectionRows('expertise'))

@if ($item = $rows0->values()->get(0))
<a class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-3" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-sm text-secondary tabular-nums">01</span>
<h3 class="font-headline text-title-md text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary shrink-0">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-3" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-sm text-secondary tabular-nums">02</span>
<h3 class="font-headline text-title-md text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary shrink-0">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-3" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-sm text-secondary tabular-nums">03</span>
<h3 class="font-headline text-title-md text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary shrink-0">chevron_right</span>
</a>
@endif

</div>
</section>
@endif
