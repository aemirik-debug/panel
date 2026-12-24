@use('App\Support\SectorPortal')
@if (isset($navigation['member_updates']) && $sectionRows('member_updates')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['member_updates']['layout'] ?? '' }}" class="bg-surface py-section border-b border-outline-variant" id="hizmetler">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-primary">{{ $managedHeading('member_updates', 'Üye Hizmetleri ve Hızlı Erişim') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ $managedDescription('member_updates') ?: "Üyelerimizin en sık başvurduğu oda hizmetlerine tek tıkla ulaşın." }}</p>
</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows1 = $sectionRows('member_updates'))

@if ($item = $rows1->values()->get(0))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">badge</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows1->values()->get(1))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">description</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows1->values()->get(2))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">school</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows1->values()->get(3))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">gavel</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows1->values()->get(4))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">menu_book</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows1->values()->get(5))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">payments</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif

@foreach ($rows1->slice(6) as $item)
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">payments</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endforeach

</div>
</div>
</section>
@endif
