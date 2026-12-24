@use('App\Support\SectorPortal')
<header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant px-mobile-margin py-3 flex items-center justify-between gap-gutter-sm">

@if ($navigation['courses']['url'] ?? null)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-on-surface" href="{{ $navigation['courses']['url'] ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">arrow_back</span>
<span>Programlar</span>
</a>
@endif

<span class="font-headline text-title-md text-light-on-surface">Salsa & Bachata</span>
<span aria-hidden="true" class="w-8"></span>
<button type="button" class="kit-menu-fallback" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
</header>
<main class="px-mobile-margin py-gutter-lg flex flex-col gap-gutter-lg">

<section aria-label="Program görselleri" class="flex gap-gutter-sm overflow-x-auto pb-2 snap-x">
<img alt="{{ $title }}" class="w-80 h-52 object-cover rounded-card border border-light-outline-variant shrink-0 snap-center" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/ritim-akademi/c76cb57dad4d56.webp') }}"/>

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-80 h-52 object-cover rounded-card border border-light-outline-variant shrink-0 snap-center" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-80 h-52 object-cover rounded-card border border-light-outline-variant shrink-0 snap-center" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif

</section>

<section class="flex flex-col gap-gutter-sm">
<div class="flex flex-wrap items-center gap-gutter-xs">
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Latin Dansları</span>
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">18+ Yaş</span>
</div>
<h1 class="font-display text-display-md-mobile text-light-on-surface">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="font-body text-body-md text-light-on-surface-variant">{{ $description }}</p>
</section>

<section class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-sm">
<h2 class="font-headline text-title-lg text-light-on-surface">Program Özellikleri</h2>
<div class="flex items-center justify-between py-2 border-b border-light-outline-variant">
<span class="font-body text-body-sm text-light-on-surface-variant">Ders Günleri</span>
<span class="font-mono text-mono-md text-light-on-surface">Salı & Perşembe</span>
</div>
<div class="flex items-center justify-between py-2 border-b border-light-outline-variant">
<span class="font-body text-body-sm text-light-on-surface-variant">Saat</span>
<span class="font-mono text-mono-md text-light-on-surface tabular-nums">19:30 – 20:45</span>
</div>
<div class="flex items-center justify-between py-2">
<span class="font-body text-body-sm text-light-on-surface-variant">Eğitmen</span>
<span class="font-label text-label-md text-light-on-surface">Kerem Demir</span>
</div>
</section>

<section class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-title-lg text-light-on-surface">Genel Bakış</h2>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>
</section>
</main>

<div class="fixed bottom-0 inset-x-0 z-50 bg-light-surface border-t border-light-outline-variant px-mobile-margin py-3">

@if ($contactUrl)
<a class="block w-full text-center py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg" href="{{ (($requestLabel ?? null) && !$demo) ? '#mobil-kayit-talebi' : $contactUrl }}">
      Ücretsiz Deneme Dersi Al
    </a>
@endif

</div>
