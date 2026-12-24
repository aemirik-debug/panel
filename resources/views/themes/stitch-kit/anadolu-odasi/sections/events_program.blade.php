@use('App\Support\SectorPortal')
@if (isset($navigation['events_program']) && $sectionRows('events_program')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['events_program']['layout'] ?? '' }}" class="bg-surface-container py-section border-b border-outline-variant" id="etkinlikler">
<div data-mp-managed-grid class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">

<div class="lg:col-span-6 flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-md text-primary">{{ $managedHeading('events_program', 'Etkinlik Takvimi') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ $managedDescription('events_program') ?: "Yaklaşan seminer, genel kurul ve mesleki eğitim takvimi." }}</p>
</div>
<div class="flex flex-col gap-gutter-md">

@php($rows2 = $sectionRows('events_program'))

@if ($item = $rows2->values()->get(0))
<article class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center gap-gutter-md relative" data-kit-record="">
<div class="w-16 h-16 rounded bg-primary text-on-primary flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-lg tabular-nums">28</span>
<span class="font-label text-label-md">Aralık</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-on-surface-variant">
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">schedule</span> 14:00 – 16:30</span>
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">location_on</span> Oda Konferans Salonu</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(1))
<article class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center gap-gutter-md relative" data-kit-record="">
<div class="w-16 h-16 rounded bg-primary text-on-primary flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-lg tabular-nums">06</span>
<span class="font-label text-label-md">Ocak</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-on-surface-variant">
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">schedule</span> 10:30 – 12:30</span>
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">videocam</span> Çevrimiçi (Zoom)</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(2))
<article class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center gap-gutter-md relative" data-kit-record="">
<div class="w-16 h-16 rounded bg-primary text-on-primary flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-lg tabular-nums">15</span>
<span class="font-label text-label-md">Ocak</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-on-surface-variant">
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">schedule</span> 13:30 – 17:00</span>
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">location_on</span> Ankara Ticaret Merkezi</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

</div>
</div>

<div class="lg:col-span-6 flex flex-col gap-gutter-lg">
<div class="flex items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-md text-primary">Yönetim Kurulu</h2>
<p class="font-body text-body-md text-on-surface-variant">Odamızı temsil eden seçilmiş yönetim kadromuz.</p>
</div>

@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-tertiary hover:text-primary shrink-0" href="{{ SectorPortal::url('about') }}">Tüm Kadro</a>
@endif

</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-stretch">

@if ($item = $rows2->values()->get(3))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-md flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(4))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-md flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(5))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-md flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows2->slice(6) as $item)
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-md flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</div>
</div>
</section>
@endif
