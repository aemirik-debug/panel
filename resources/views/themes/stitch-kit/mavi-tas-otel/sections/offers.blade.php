@use('App\Support\SectorPortal')
@if (isset($navigation['offers']) && $sectionRows('offers')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['offers']['layout'] ?? '' }}" class="py-section-lg max-w-7xl mx-auto px-6" id="deneyimler">
<div class="flex flex-col gap-2 max-w-2xl mb-12">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Özel Seçkiler</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">{{ $managedHeading('offers', 'Dönemsel Fırsatlar & Deneyimler') }}</h2>
@if ($customDescription = $managedDescription('offers'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">

@php($rows1 = $sectionRows('offers'))

@if ($item = $rows1->values()->get(0))
<article class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-6" data-kit-record="">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">%15 Avantaj</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-primary-container">calendar_month</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Detayları İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endif


@if ($item = $rows1->values()->get(1))
<article class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-6" data-kit-record="">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-sm">3 Gece Paket</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary">favorite</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Paketi İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endif


@if ($item = $rows1->values()->get(2))
<article class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-6" data-kit-record="">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">Özel Rota</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-primary-container">sailing</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Rotayı Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endif

@foreach ($rows1->slice(3) as $item)
<article class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-6" data-kit-record="">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">Özel Rota</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-primary-container">sailing</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Rotayı Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endforeach

</div>
</section>
@endif
