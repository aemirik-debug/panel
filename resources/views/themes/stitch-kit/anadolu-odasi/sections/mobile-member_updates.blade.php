@use('App\Support\SectorPortal')
@if (isset($navigation['member_updates']) && $sectionRows('member_updates')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['member_updates']['layout'] ?? '' }}" class="bg-surface-container px-gutter-md py-gutter-xl flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-primary">{{ $managedHeading('member_updates', 'Üye Hizmetleri') }}</h2>
@if ($customDescription = $managedDescription('member_updates'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

<div data-mp-managed-grid class="grid grid-cols-1 gap-gutter-sm">

@php($rows0 = $sectionRows('member_updates'))

@if ($item = $rows0->values()->get(0))
<a class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-center gap-gutter-md">
<span class="w-10 h-10 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">description</span>
</span>
<div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-center gap-gutter-md">
<span class="w-10 h-10 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">badge</span>
</span>
<div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-center gap-gutter-md">
<span class="w-10 h-10 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">gavel</span>
</span>
<div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline">chevron_right</span>
</a>
@endif

</div>
</section>
@endif
