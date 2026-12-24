@use('App\Support\SectorPortal')
@if (isset($navigation['expertise']) && $sectionRows('expertise')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['expertise']['layout'] ?? '' }}" class="bg-surface py-section border-b border-outline-variant" id="uzmanlik-alanlari">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md border-b border-outline-variant pb-gutter-lg">
<div class="flex flex-col gap-2 max-w-2xl">
<span class="font-label text-label-md text-secondary uppercase tracking-wider">Faaliyet Alanları</span>
<h2 class="font-headline text-headline-lg text-on-surface text-balance">{{ $managedHeading('expertise', 'Uzmanlık Alanlarımız') }}</h2>
@if ($customDescription = $managedDescription('expertise'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>
<p class="font-body text-body-md text-on-surface-variant max-w-md text-pretty">
              Her biri alanında uzman ortaklarımız liderliğinde altı temel hukuk disiplininde bütüncül danışmanlık sağlıyoruz.
            </p>
</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('expertise'))

@if ($item = $rows0->values()->get(0))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">01</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">02</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">03</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif


@if ($item = $rows0->values()->get(3))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">04</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif


@if ($item = $rows0->values()->get(4))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">05</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif


@if ($item = $rows0->values()->get(5))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">06</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif

@foreach ($rows0->slice(6) as $item)
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">06</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endforeach

</div>
</div>
</section>
@endif
