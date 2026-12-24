@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col pb-24">

<header class="bg-light-surface-container-lowest border-b border-light-outline-variant sticky top-0 z-30 px-gutter-md h-16 flex items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a aria-label="Geri dön" class="inline-flex items-center gap-1 font-label text-label-md text-light-on-surface" href="{{ SectorPortal::url('home') }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">arrow_back</span>
<span>Geri</span>
</a>
@endif

<span class="font-headline text-title-md text-light-on-surface">Hizmet Detayı</span>

@if ($settings?->phone)
<a aria-label="Hemen ara" class="w-9 h-9 rounded bg-light-surface-container-low border border-light-outline-variant flex items-center justify-center text-light-primary" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">call</span>
</a>
@endif

<button type="button" class="kit-menu-fallback" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
</header>
<main class="flex-1 flex flex-col gap-gutter-lg px-gutter-md py-gutter-lg">

<div class="flex flex-col gap-gutter-xs">
<span class="inline-flex self-start px-2.5 py-1 rounded-sm bg-light-primary-container text-light-on-primary-container font-label text-label-sm uppercase">SOĞUK ZİNCİR ÇÖZÜMLERİ</span>
<h1 class="font-display text-display-md-mobile text-light-on-surface text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="kit-detail-copy">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>

<p class="text-body-md text-light-on-surface-variant">{{ $description }}</p>
</div>

<div class="flex flex-col gap-gutter-xs">
<div class="flex gap-gutter-sm overflow-x-auto snap-x snap-mandatory pb-1">
<img alt="{{ $title }}" class="w-80 h-48 object-cover rounded border border-light-outline-variant shrink-0 snap-center" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/atlas-lojistik/f69dc58b04a21b.webp') }}"/>

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-80 h-48 object-cover rounded border border-light-outline-variant shrink-0 snap-center" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-80 h-48 object-cover rounded border border-light-outline-variant shrink-0 snap-center" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif

</div>
<span class="text-body-sm text-light-on-surface-variant">Diğer görseller için sağa kaydırın →</span>
</div>

<div class="grid grid-cols-2 gap-gutter-sm">
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex flex-col gap-1">
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Sıcaklık</span>
<span class="font-mono text-mono-md text-light-on-surface tabular-nums">-24°C / +18°C</span>
</div>
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex flex-col gap-1">
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Kapasite</span>
<span class="font-mono text-mono-md text-light-on-surface tabular-nums">33 Euro Palet</span>
</div>
</div>

<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex flex-col gap-gutter-sm">
<h2 class="font-headline text-headline-sm text-light-on-surface">Neler Sunuyoruz?</h2>
<p class="text-body-md text-light-on-surface-variant text-pretty">
          Çift evaporatörlü dorselerimiz yükleme anından teslimata kadar 7/24 uydu telemetrisiyle izlenir. İlaç ve gıda sektörleri için GDP standartlarında dijital termograf raporu sunulur.
        </p>

@if ($demo && $module === $primaryModule)
<ul class="flex flex-col gap-gutter-xs text-body-sm text-light-on-surface-variant pt-1">
<li class="flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary">check_circle</span>
<span>Ön soğutma doğrulamalı rampa yüklemesi</span>
</li>
<li class="flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary">check_circle</span>
<span>Çift şoförlü 81 il ekspres teslimat</span>
</li>
</ul>
@endif

</section>
</main>

<div class="fixed bottom-0 inset-x-0 z-40 bg-light-surface-container-lowest border-t border-light-outline-variant px-gutter-md py-3 flex items-center gap-gutter-sm">

@if ($settings?->phone)
<a aria-label="Hemen Ara" class="w-12 h-12 rounded bg-graphite text-on-graphite flex items-center justify-center shrink-0" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg text-safety-orange">call</span>
</a>
@endif


@if ($contactUrl)
<a class="flex-1 h-12 inline-flex items-center justify-center gap-gutter-xs rounded bg-light-primary text-light-on-primary font-label text-label-lg" href="{{ (($requestLabel ?? null) && !$demo) ? '#mobil-kayit-talebi' : $contactUrl }}">
<span>Bu Hizmet İçin Teklif Al</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
@endif

</div>
</div>
