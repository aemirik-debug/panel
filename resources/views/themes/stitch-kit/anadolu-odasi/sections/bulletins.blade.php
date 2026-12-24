@use('App\Support\SectorPortal')
@if (isset($navigation['bulletins']) && $sectionRows('bulletins')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['bulletins']['layout'] ?? '' }}" class="bg-surface-container py-section border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-wrap items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-primary">{{ $managedHeading('bulletins', 'Duyurular ve Haberler') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ $managedDescription('bulletins') ?: "Odamızdan en güncel resmi genelgeler, eğitim duyuruları ve sektör haberleri." }}</p>
</div>

@if ($navigation['bulletins']['url'] ?? null)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary transition-colors duration-state-change" href="{{ $navigation['bulletins']['url'] ?? null }}">
<span>Tüm Duyuruları Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
@endif

</div>
<div data-mp-managed-grid class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('bulletins'))

@if ($item = $rows0->values()->get(0))
<article class="lg:col-span-5 bg-surface border border-outline-variant rounded overflow-hidden shadow-sm flex flex-col justify-between" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-1 rounded-sm bg-primary-container text-on-primary-container font-label text-label-md" data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status">
<span>Toplantı</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">22 Aralık 2026</span>
</div>
<h3 class="font-headline text-headline-sm text-primary text-balance">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary" href="{{ $detailUrl($item) }}">
<span>Haberi İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</article>
@endif


<div class="lg:col-span-7 bg-surface border border-outline-variant rounded divide-y divide-outline-variant flex flex-col">

@if ($item = $rows0->values()->get(1))
<a class="p-gutter-lg flex items-start justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-start gap-gutter-md">
<div class="w-14 h-14 rounded bg-surface-container border border-outline-variant flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-md text-primary tabular-nums">23</span>
<span class="font-label text-label-md text-on-surface-variant">Ara</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-secondary-container text-on-secondary-container font-label text-label-md" data-component-id="badge-error" data-component-type="badge" data-component-variant="error" role="status">
<span>Genelge</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">No: 2026/114</span>
</div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline shrink-0 mt-1">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="p-gutter-lg flex items-start justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-start gap-gutter-md">
<div class="w-14 h-14 rounded bg-surface-container border border-outline-variant flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-md text-primary tabular-nums">20</span>
<span class="font-label text-label-md text-on-surface-variant">Ara</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-md" data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status">
<span>Eğitim</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Ücretsiz Katılım</span>
</div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline shrink-0 mt-1">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(3))
<a class="p-gutter-lg flex items-start justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-start gap-gutter-md">
<div class="w-14 h-14 rounded bg-surface-container border border-outline-variant flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-md text-primary tabular-nums">17</span>
<span class="font-label text-label-md text-on-surface-variant">Ara</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-primary-container text-on-primary-container font-label text-label-md" data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status">
<span>Toplantı</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Genel Kurul</span>
</div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline shrink-0 mt-1">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(4))
<a class="p-gutter-lg flex items-start justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-start gap-gutter-md">
<div class="w-14 h-14 rounded bg-surface-container border border-outline-variant flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-md text-primary tabular-nums">14</span>
<span class="font-label text-label-md text-on-surface-variant">Ara</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-secondary-container text-on-secondary-container font-label text-label-md" data-component-id="badge-error" data-component-type="badge" data-component-variant="error" role="status">
<span>Genelge</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">No: 2026/108</span>
</div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline shrink-0 mt-1">chevron_right</span>
</a>
@endif

@foreach ($rows0->slice(5) as $item)
<a class="p-gutter-lg flex items-start justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-start gap-gutter-md">
<div class="w-14 h-14 rounded bg-surface-container border border-outline-variant flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-md text-primary tabular-nums">14</span>
<span class="font-label text-label-md text-on-surface-variant">Ara</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-secondary-container text-on-secondary-container font-label text-label-md" data-component-id="badge-error" data-component-type="badge" data-component-variant="error" role="status">
<span>Genelge</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">No: 2026/108</span>
</div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline shrink-0 mt-1">chevron_right</span>
</a>
@endforeach

</div>
</div>
</div>
</section>
@endif
