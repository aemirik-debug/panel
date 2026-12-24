@use('App\Support\SectorPortal')
@if (isset($navigation['courses']) && $sectionRows('courses')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['courses']['layout'] ?? '' }}" class="flex flex-col gap-gutter-md" id="mobile-programlar">
<h2 class="font-headline text-headline-lg-mobile text-light-on-surface">{{ $managedHeading('courses', 'Eğitim Programlarımız') }}</h2>
@if ($customDescription = $managedDescription('courses'))<p class="mp-section-description">{{ $customDescription }}</p>@endif


@php($rows0 = $sectionRows('courses'))

@if ($item = $rows0->values()->get(0))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-sm" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Başlangıç & Orta</span>
<span class="px-2.5 py-0.5 rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface font-label text-label-sm">18+ Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a class="w-full text-center py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-sm" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Çocuk</span>
<span class="px-2.5 py-0.5 rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface font-label text-label-sm">4–11 Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a class="w-full text-center py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</article>
@endif

</section>
@endif
