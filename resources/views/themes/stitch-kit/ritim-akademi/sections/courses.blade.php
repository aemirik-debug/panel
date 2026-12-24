@use('App\Support\SectorPortal')
@if (isset($navigation['courses']) && $sectionRows('courses')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['courses']['layout'] ?? '' }}" aria-labelledby="programs-heading" class="flex flex-col gap-gutter-xl" id="programlar">
<div class="flex flex-wrap items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-light-on-surface" id="programs-heading">{{ $managedHeading('courses', 'Eğitim Programlarımız') }}</h2>
<p class="font-body text-body-md text-light-on-surface-variant">{{ $managedDescription('courses') ?: "Her seviyeye uygun dans ve müzik branşlarıyla enerjini sahneye taşı." }}</p>
</div>
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline" href="#programlar">
<span>Tüm Programları Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('courses'))

@if ($item = $rows0->values()->get(0))
<article class="md:col-span-7 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-64 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Başlangıç & Orta</span>
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">18+ Yaş</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-md">
<span class="font-mono text-mono-md text-light-on-surface-variant">Salı & Perşembe • 19:30</span>
<a class="px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="md:col-span-5 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-64 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Tüm Seviyeler</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">15+ Yaş</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-md">
<span class="font-mono text-mono-md text-light-on-surface-variant">Çarşamba • 18:30</span>
<a class="px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="md:col-span-4 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Başlangıç</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">4–11 Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant">Hafta Sonu</span>
<a class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(3))
<article class="md:col-span-4 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Orta & İleri</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">12–24 Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant">Cuma • 17:30</span>
<a class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(4))
<article class="md:col-span-4 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Birebir & Grup</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">6+ Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant">Esnek Saatler</span>
<a class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endif

@foreach ($rows0->slice(5) as $item)
<article class="md:col-span-4 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Birebir & Grup</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">6+ Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant">Esnek Saatler</span>
<a class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endforeach

</div>
</section>
@endif
