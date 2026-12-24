@use('App\Support\SectorPortal')
<header class="w-full sticky top-0 z-30 bg-surface border-b border-outline-variant px-gutter-md h-16 flex items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary" href="{{ SectorPortal::url('home') }}">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">arrow_back</span>
<span>Geri</span>
</a>
@endif

<span class="font-title text-title-md text-primary">Hizmet Detayı</span>

@if ($contactUrl)
<a aria-label="İletişim" class="inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant text-primary" href="{{ $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">call</span>
</a>
@endif

<button type="button" class="kit-menu-fallback" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
</header>
<main class="flex-1 flex flex-col gap-gutter-lg px-gutter-md py-gutter-lg">

<div class="flex flex-col gap-gutter-sm">
<span class="self-start px-gutter-sm py-1 rounded-sm bg-primary-container text-on-primary-container font-label text-label-md">Dijital Üye Hizmeti</span>
<h1 class="font-display text-display-lg-mobile text-primary text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="kit-detail-copy">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>

<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $description }}</p>
</div>

<section aria-label="Hizmet Fotoğraf Galerisi" class="flex flex-col gap-gutter-xs">
<div class="flex gap-gutter-sm overflow-x-auto snap-x snap-mandatory pb-gutter-xs">
<img alt="{{ $title }}" class="w-80 h-48 shrink-0 snap-start object-cover rounded border border-outline-variant" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/anadolu-odasi/e0a598f549dbd5.webp') }}"/>

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-80 h-48 shrink-0 snap-start object-cover rounded border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-80 h-48 shrink-0 snap-start object-cover rounded border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif

</div>
<span class="font-body text-body-sm text-on-surface-variant">Diğer fotoğraflar için sola kaydırın</span>
</section>

<article class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-sm text-primary">Genel Bakış</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
        Üyelerimiz banka kredi başvuruları, kamu ihaleleri ve KOSGEB destek dosyaları için gereken resmi belgeleri telefonları üzerinden dakikalar içinde talep edebilir.
      </p>
<h2 class="font-headline text-headline-sm text-primary">Kapsam ve Özellikler</h2>
<ul class="flex flex-col gap-gutter-sm">
<li class="bg-surface-container border border-outline-variant rounded p-gutter-md flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-primary shrink-0 mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Karekodlu ve e-Devlet doğrulamalı PDF teslimatı</span>
</li>
<li class="bg-surface-container border border-outline-variant rounded p-gutter-md flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-primary shrink-0 mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Oda kayıt sureti, faaliyet ve ihale durum belgeleri</span>
</li>
</ul>
</article>

<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-gutter-sm">
<div class="flex items-center gap-gutter-sm min-w-0">
<span aria-hidden="true" class="material-symbols-outlined text-[24px] text-secondary shrink-0">picture_as_pdf</span>
<div class="flex flex-col min-w-0">
<span class="font-title text-title-md text-primary">Başvuru Kılavuzu 2027</span>
<span class="font-mono text-mono-sm text-on-surface-variant">PDF • 840 KB</span>
</div>
</div>
<span class="px-gutter-md py-2 rounded border border-primary text-primary font-label text-label-md shrink-0">İndir</span>
</div>
</main>

<div class="fixed bottom-0 inset-x-0 z-30 bg-surface border-t border-outline-variant px-gutter-md py-3 flex items-center gap-gutter-sm shadow-sm">

@if ($settings?->phone)
<a aria-label="Odayı Ara" class="w-12 h-11 rounded border border-outline-variant bg-surface-container text-primary inline-flex items-center justify-center shrink-0" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">call</span>
</a>
@endif


@if ($contactUrl)
<a class="flex-1 h-11 inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ (($requestLabel ?? null) && !$demo) ? '#mobil-kayit-talebi' : $contactUrl }}">
<span>Randevu / Bilgi İste</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
@endif

</div>
