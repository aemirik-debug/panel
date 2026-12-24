@use('App\Support\SectorPortal')
@if (isset($navigation['people']) && $sectionRows('people')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['people']['layout'] ?? '' }}" class="bg-surface py-section border-b border-outline-variant" id="ekibimiz">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-2">
<span class="font-label text-label-md text-secondary uppercase tracking-wider">Yönetici Ortaklar</span>
<h2 class="font-headline text-headline-lg text-on-surface text-balance">{{ $managedHeading('people', 'Ekibimiz') }}</h2>
@if ($customDescription = $managedDescription('people'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>
<p class="font-body text-body-md text-on-surface-variant max-w-md text-pretty">
              İstanbul Barosu’na kayıtlı, ulusal ve uluslararası projelerde görev almış kıdemli hukuk kadromuz.
            </p>
</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">


@php($rows1 = $sectionRows('people'))

@if ($item = $rows1->values()->get(0))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-[3/4] bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-md flex-1">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Kurucu Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Profili İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
@endif



@if ($item = $rows1->values()->get(1))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-[3/4] bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-md flex-1">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Yönetici Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Profili İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
@endif



@if ($item = $rows1->values()->get(2))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-[3/4] bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-md flex-1">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Profili İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
@endif

@foreach ($rows1->slice(3) as $item)
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-[3/4] bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-md flex-1">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Profili İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
@endforeach

</div>
</div>
</section>
@endif
