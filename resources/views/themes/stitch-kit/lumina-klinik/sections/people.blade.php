@use('App\Support\SectorPortal')
@if (isset($navigation['people']) && $sectionRows('people')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['people']['layout'] ?? '' }}" class="py-section border-b border-outline-variant" id="hekimlerimiz">
<div class="max-w-[1200px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm max-w-2xl">
<h2 class="font-headline text-headline-lg text-on-surface">{{ $managedHeading('people', 'Hekim Kadromuz') }}</h2>
<p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $managedDescription('people') ?: "Her biri kendi alanında uzmanlaşmış, güncel klinik literatürü takip eden deneyimli diş hekimlerimizle tanışın." }}</p>
</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows1 = $sectionRows('people'))

@if ($item = $rows1->values()->get(0))
<article class="bg-surface-container border border-outline-variant rounded-md overflow-hidden flex flex-col h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-80 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<header class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-label text-label-md text-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                  Porselen lamina, zirkonyum restorasyonlar ve dijital gülüş tasarımı alanında 12 yıllık klinik deneyim.
                </p>
<div class="pt-gutter-sm mt-auto border-t border-outline-variant">
<span class="font-label text-label-sm text-on-surface-variant">İstanbul Üni. Diş Hekimliği • TDB Üyesi</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows1->values()->get(1))
<article class="bg-surface-container border border-outline-variant rounded-md overflow-hidden flex flex-col h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-80 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<header class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-label text-label-md text-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                  İleri implant cerrahisi, sinüs yükseltme ve rehberli dijital implantoloji konularında 15 yıllık uzmanlık.
                </p>
<div class="pt-gutter-sm mt-auto border-t border-outline-variant">
<span class="font-label text-label-sm text-on-surface-variant">Hacettepe Üni. • ITI Fellow</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows1->values()->get(2))
<article class="bg-surface-container border border-outline-variant rounded-md overflow-hidden flex flex-col h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-80 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<header class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-label text-label-md text-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                  Yetişkin ve gençlerde şeffaf plak tedavileri, dijital ortodontik planlama ve çene ortopedisi uzmanı.
                </p>
<div class="pt-gutter-sm mt-auto border-t border-outline-variant">
<span class="font-label text-label-sm text-on-surface-variant">Marmara Üni. • TOD Üyesi</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows1->slice(3) as $item)
<article class="bg-surface-container border border-outline-variant rounded-md overflow-hidden flex flex-col h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-80 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<header class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-label text-label-md text-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                  Yetişkin ve gençlerde şeffaf plak tedavileri, dijital ortodontik planlama ve çene ortopedisi uzmanı.
                </p>
<div class="pt-gutter-sm mt-auto border-t border-outline-variant">
<span class="font-label text-label-sm text-on-surface-variant">Marmara Üni. • TOD Üyesi</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</div>
</section>
@endif
