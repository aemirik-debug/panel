@use('App\Support\SectorPortal')
@if (isset($navigation['bulletins']) && $sectionRows('bulletins')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['bulletins']['layout'] ?? '' }}" class="py-section bg-light-surface">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">

<div class="flex flex-col gap-gutter-md">
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Referanslarımız</span>
<div class="grid grid-cols-2 md:grid-cols-6 gap-gutter-md">
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded py-gutter-md px-gutter-md flex items-center justify-center font-headline text-title-md text-light-on-surface-variant">ANADOLU OTO</div>
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded py-gutter-md px-gutter-md flex items-center justify-center font-headline text-title-md text-light-on-surface-variant">KAYA ÇELİK</div>
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded py-gutter-md px-gutter-md flex items-center justify-center font-headline text-title-md text-light-on-surface-variant">MARMARA GIDA</div>
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded py-gutter-md px-gutter-md flex items-center justify-center font-headline text-title-md text-light-on-surface-variant">TRAKYA KİMYA</div>
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded py-gutter-md px-gutter-md flex items-center justify-center font-headline text-title-md text-light-on-surface-variant">EGE MAKİNA</div>
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded py-gutter-md px-gutter-md flex items-center justify-center font-headline text-title-md text-light-on-surface-variant">DELTA MEDİKAL</div>
</div>
</div>

<div class="flex flex-col gap-gutter-lg pt-gutter-md border-t border-light-outline-variant">
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-primary">Güncel Gelişmeler</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">{{ $managedHeading('bulletins', 'Çözüm Ortaklarımız & Duyurular') }}</h2>
@if ($customDescription = $managedDescription('bulletins'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>

@if ($navigation['bulletins']['url'] ?? null)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline" href="{{ $navigation['bulletins']['url'] ?? null }}">
<span>Tüm Duyurular</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">chevron_right</span>
</a>
@endif

</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows2 = $sectionRows('bulletins'))

@if ($item = $rows2->values()->get(0))
<a class="group h-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-light-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">18 Aralık 2026</span>
<h3 class="font-headline text-headline-sm text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-md text-light-primary inline-flex items-center gap-gutter-xs">Haberi Oku <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></span>
</a>
@endif


@if ($item = $rows2->values()->get(1))
<a class="group h-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-light-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">04 Aralık 2026</span>
<h3 class="font-headline text-headline-sm text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-md text-light-primary inline-flex items-center gap-gutter-xs">Haberi Oku <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></span>
</a>
@endif


@if ($item = $rows2->values()->get(2))
<a class="group h-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-light-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">22 Kasım 2026</span>
<h3 class="font-headline text-headline-sm text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-md text-light-primary inline-flex items-center gap-gutter-xs">Haberi Oku <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></span>
</a>
@endif

@foreach ($rows2->slice(3) as $item)
<a class="group h-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-light-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">22 Kasım 2026</span>
<h3 class="font-headline text-headline-sm text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-md text-light-primary inline-flex items-center gap-gutter-xs">Haberi Oku <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></span>
</a>
@endforeach

</div>
</div>
</div>
</section>
@endif
