@use('App\Support\SectorPortal')
@if (isset($navigation['events_program']) && $sectionRows('events_program')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['events_program']['layout'] ?? '' }}" class="bg-surface border-b border-outline-variant py-section" id="fuarlar">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-mono text-mono-sm text-primary">KÜRESEL ETKİNLİKLER</span>
<h2 class="font-headline text-headline-lg text-on-surface">{{ $managedHeading('events_program', 'Haberler ve Fuar Duyuruları') }}</h2>
@if ($customDescription = $managedDescription('events_program'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>

@if ($navigation['supplies']['url'] ?? null)
<a class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:underline" href="{{ $navigation['supplies']['url'] ?? null }}">
<span>Tüm Duyurular</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
@endif

</div>
<div data-mp-managed-grid class="grid grid-cols-3 gap-gutter-lg items-stretch">

@php($rows2 = $sectionRows('events_program'))

@if ($item = $rows2->values()->get(0))
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded-sm">14–18 NİSAN 2027</span>
<span class="font-label text-label-sm text-on-surface-variant">Hannover, Almanya</span>
</header>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows2->values()->get(1))
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm bg-primary-container text-on-primary-container px-2 py-0.5 rounded-sm">22–25 MAYIS 2027</span>
<span class="font-label text-label-sm text-on-surface-variant">İstanbul, Türkiye</span>
</header>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows2->values()->get(2))
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-2 py-0.5 rounded-sm border border-outline-variant">10 OCAK 2027</span>
<span class="font-label text-label-sm text-on-surface-variant">Bursa OSB</span>
</header>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif

@foreach ($rows2->slice(3) as $item)
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-2 py-0.5 rounded-sm border border-outline-variant">10 OCAK 2027</span>
<span class="font-label text-label-sm text-on-surface-variant">Bursa OSB</span>
</header>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endforeach

</div>
</div>
</section>
@endif
