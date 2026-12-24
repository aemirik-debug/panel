@use('App\Support\SectorPortal')
<header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant px-4 h-16 flex items-center justify-between gap-3">

@if (SectorPortal::url('home'))
<a class="inline-flex items-center gap-1.5 text-light-on-surface font-body text-label-lg" href="{{ SectorPortal::url('home') }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_back</span>
<span>Geri</span>
</a>
@endif

<span class="font-headline text-headline-sm text-light-on-surface">{{ $siteName }}</span>

@if ($contactUrl)
<a aria-label="İletişim" class="inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant text-light-on-surface" href="{{ $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">call</span>
</a>
@endif

<button type="button" class="kit-menu-fallback" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
</header>
<main class="flex flex-col gap-6 pt-4">

<section aria-label="Oda Fotoğrafları" class="px-4">
<div class="flex gap-3 overflow-x-auto snap-x snap-mandatory pb-2">
<div class="snap-center shrink-0 w-[88%] overflow-hidden rounded border border-light-outline-variant">
<img alt="{{ $title }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/mavi-tas-otel/8a192f21827188.webp') }}"/>
</div>
<div class="snap-center shrink-0 w-[88%] overflow-hidden rounded border border-light-outline-variant">

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif

</div>
<div class="snap-center shrink-0 w-[88%] overflow-hidden rounded border border-light-outline-variant">

@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif

</div>
</div>
<span class="font-body text-label-sm text-light-on-surface-variant">Diğer fotoğraflar için yana kaydırın</span>
</section>

<section class="px-4 flex flex-col gap-3 pb-6 border-b border-light-outline-variant">
<span class="self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-sm">Deniz Manzaralı Süit</span>
<h1 class="font-headline text-headline-lg-mobile text-light-on-surface">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="kit-detail-copy">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>

<span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">35 m² · 2 Kişilik · Kahvaltı Dahil</span>
<p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $description }}</p>
</section>

<section class="px-4 flex flex-col gap-4">
<h2 class="font-headline text-headline-sm text-light-on-surface">Oda Özellikleri</h2>
<div class="flex flex-col gap-3">
<div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary">king_bed</span>
<span class="font-body text-body-md text-light-on-surface">King Size Ortopedik Yatak</span>
</div>
<div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary">balcony</span>
<span class="font-body text-body-md text-light-on-surface">Özel Deniz Manzaralı Balkon</span>
</div>
<div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary">restaurant</span>
<span class="font-body text-body-md text-light-on-surface">Zeytin Avlusunda Serpme Ege Kahvaltısı</span>
</div>
</div>
</section>
</main>

<div class="fixed bottom-0 inset-x-0 z-40 bg-light-surface border-t border-light-outline-variant px-4 py-3 flex items-center justify-between gap-4">
<div class="flex flex-col">
<span class="font-body text-label-sm text-light-on-surface-variant">Başlangıç</span>
<span class="font-headline text-headline-sm text-light-on-surface tabular-nums">₺9.400</span>
</div>

@if ($contactUrl)
<a class="flex-1 inline-flex items-center justify-center px-5 py-3.5 rounded bg-light-primary text-light-on-primary font-body text-label-lg" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ (($requestLabel ?? null) && !$demo) ? '#mobil-kayit-talebi' : $contactUrl }}">
      Teklif & Müsaitlik İste
    </a>
@endif

</div>
