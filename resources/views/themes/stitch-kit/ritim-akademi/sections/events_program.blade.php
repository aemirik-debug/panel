@use('App\Support\SectorPortal')
@if (isset($navigation['events_program']) && $sectionRows('events_program')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['events_program']['layout'] ?? '' }}" aria-labelledby="events-heading" class="flex flex-col gap-gutter-xl" id="etkinlikler">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-light-on-surface" id="events-heading">{{ $managedHeading('events_program', 'Yaklaşan Etkinlikler & Stüdyo Galerisi') }}</h2>
<p class="font-body text-body-md text-light-on-surface-variant">{{ $managedDescription('events_program') ?: "Sahneden, atölyelerden ve stüdyo hayatımızdan en canlı anlar." }}</p>
</div>
<div data-mp-managed-grid class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">

<div class="lg:col-span-5 flex flex-col gap-gutter-md">

@php($rows3 = $sectionRows('events_program'))

@if ($item = $rows3->values()->get(0))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex items-start gap-gutter-md relative" data-kit-record="">
<div class="px-gutter-md py-2 rounded bg-light-primary text-light-on-primary text-center shrink-0">
<div class="font-headline text-title-lg tabular-nums">18</div>
<div class="font-label text-label-sm">OCAK</div>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows3->values()->get(1))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex items-start gap-gutter-md relative" data-kit-record="">
<div class="px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary text-center shrink-0">
<div class="font-headline text-title-lg tabular-nums">02</div>
<div class="font-label text-label-sm">ŞUBAT</div>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows3->values()->get(2))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex items-start gap-gutter-md relative" data-kit-record="">
<div class="px-gutter-md py-2 rounded bg-light-primary-container text-light-on-primary-container text-center shrink-0">
<div class="font-headline text-title-lg tabular-nums">14</div>
<div class="font-label text-label-sm">ŞUBAT</div>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows3->slice(3) as $item)
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex items-start gap-gutter-md relative" data-kit-record="">
<div class="px-gutter-md py-2 rounded bg-light-primary-container text-light-on-primary-container text-center shrink-0">
<div class="font-headline text-title-lg tabular-nums">14</div>
<div class="font-label text-label-sm">ŞUBAT</div>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>

<div class="lg:col-span-7 grid grid-cols-2 gap-gutter-md" id="galeri">
<img alt="Sahne gösterisi" class="col-span-2 w-full h-52 object-cover rounded-card border border-light-outline-variant" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/ritim-akademi/2717fb2ac6515d.webp') }}"/>
<img alt="{{ $siteName }} stüdyo koridoru" class="w-full h-44 object-cover rounded-card border border-light-outline-variant" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/ritim-akademi/55b028d3cd8c65.webp') }}"/>
<img alt="Hip-Hop atölyesi" class="w-full h-44 object-cover rounded-card border border-light-outline-variant" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/ritim-akademi/724f513a33d0dc.webp') }}"/>
</div>
</div>
</section>
@endif
