@use('App\Support\SectorPortal')
@if (isset($navigation['rooms']) && $sectionRows('rooms')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['rooms']['layout'] ?? '' }}" class="py-section-lg max-w-7xl mx-auto px-6" id="odalar">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8 border-b border-light-outline-variant mb-12">
<div class="flex flex-col gap-2 max-w-2xl">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Konaklama Koleksiyonu</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">{{ $managedHeading('rooms', 'Odalarımız') }}</h2>
<p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $managedDescription('rooms') ?: "Doğal taş duvarlar, keten dokular ve gün ışığını içeri alan yüksek pencerelerle kurgulanmış dingin yaşam alanları." }}</p>
</div>

@if ($navigation['rooms']['url'] ?? null)
<a class="inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:underline shrink-0" href="{{ $navigation['rooms']['url'] ?? null }}">
<span>Tüm Odaları Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
@endif

</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">


@php($rows0 = $sectionRows('rooms'))

@if ($item = $rows0->values()->get(0))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="aspect-[4/3] w-full overflow-hidden bg-light-surface-container">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Deniz Manzaralı · 35 m² · 2 Kişilik</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺9.400 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Odayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="aspect-[4/3] w-full overflow-hidden bg-light-surface-container">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Bahçe Teraslı · 28 m² · 2 Kişilik</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺7.200 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Odayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="aspect-[4/3] w-full overflow-hidden bg-light-surface-container">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Özel Havuzlu · 52 m² · 3 Kişilik</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺14.800 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Odayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif

@foreach ($rows0->slice(3) as $item)
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="aspect-[4/3] w-full overflow-hidden bg-light-surface-container">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Özel Havuzlu · 52 m² · 3 Kişilik</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺14.800 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Odayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endforeach

</div>
</section>
@endif
