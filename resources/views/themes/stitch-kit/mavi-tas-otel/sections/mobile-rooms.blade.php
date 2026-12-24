@use('App\Support\SectorPortal')
@if (isset($navigation['rooms']) && $sectionRows('rooms')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['rooms']['layout'] ?? '' }}" class="px-4 flex flex-col gap-5">
<h2 class="font-headline text-headline-lg-mobile text-light-on-surface">{{ $managedHeading('rooms', 'Odalarımız') }}</h2>
@if ($customDescription = $managedDescription('rooms'))<p class="mp-section-description">{{ $customDescription }}</p>@endif


@php($rows0 = $sectionRows('rooms'))

@if ($item = $rows0->values()->get(0))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-5 flex flex-col gap-3">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Deniz Manzaralı · 35 m²</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<div class="pt-3 border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺9.400 / gece</span>
<a class="font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">Odayı İncele</a>
</div>
</div>
</article>
@endif

</section>
@endif
