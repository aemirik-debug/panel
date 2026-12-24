@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col pb-20">

<div class="bg-graphite text-on-graphite px-gutter-md py-1.5 flex items-center justify-between text-body-sm tabular-nums">
<span class="inline-flex items-center gap-1 font-mono text-mono-md">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-safety-orange">call</span>
        0850 309 42 10
      </span>
<span class="font-label text-label-sm uppercase text-safety-orange">7/24 Destek</span>
</div>

<header class="bg-light-surface-container-lowest border-b border-light-outline-variant sticky top-0 z-30 px-gutter-md h-16 flex items-center justify-between">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm" href="{{ SectorPortal::url('home') }}">
<div class="w-9 h-9 rounded bg-graphite flex items-center justify-center">
<svg aria-hidden="true" class="w-5 h-5 text-safety-orange" fill="none" stroke="currentColor" stroke-width="2.2" viewbox="0 0 24 24">
<path d="M3 17h13V6H3v11z"></path>
<path d="M16 10h4l2 3v4h-6v-7z"></path>
<circle cx="7" cy="17" fill="currentColor" r="2"></circle>
<circle cx="18" cy="17" fill="currentColor" r="2"></circle>
</svg>
</div>
<div class="flex flex-col">
<span class="font-headline text-title-lg text-light-on-surface leading-none">{{ $siteName }}</span>
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Lojistik & Filo</span>
</div>
</a>
@endif

<button aria-expanded="false" aria-label="Menüyü aç" class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface cursor-pointer" data-kit-menu-toggle="" id="mobile-open-drawer-btn" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">menu</span>
</button>
</header>


<main class="flex-1 flex flex-col">

<section class="bg-graphite text-on-graphite px-gutter-md py-gutter-xl flex flex-col gap-gutter-md">
<span class="inline-flex items-center gap-1.5 self-start px-2.5 py-1 rounded-sm bg-graphite-elevated border border-dark-outline-variant font-label text-label-sm uppercase text-dark-primary">
          81 İle Operasyon
        </span>
<h1 class="font-display text-display-lg-mobile text-on-graphite text-balance">{{ $heroTitle }}</h1>
<p class="text-body-md text-on-graphite-muted">{{ $heroIntro }}</p>
<div class="flex flex-col gap-gutter-sm pt-gutter-xs">

@if ($contactUrl)
<a class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg" href="{{ $contactUrl }}">
<span>Teklif İsteyin</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">request_quote</span>
</a>
@endif


@if ($settings?->phone)
<a class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded bg-graphite-elevated border border-dark-outline-variant text-on-graphite font-label text-label-lg tabular-nums" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-safety-orange">call</span>
<span>Hemen Arayın</span>
</a>
@endif

</div>
<img alt="{{ $siteName }} Filo" class="w-full h-48 object-cover rounded border border-dark-outline-variant mt-gutter-xs" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/atlas-lojistik/116481768d60c0.webp') }}"/>
</section>


@if (isset($navigation['rates']) && $sectionRows('rates')->isNotEmpty())
<section class="px-gutter-md py-gutter-xl flex flex-col gap-gutter-md">
<div class="flex flex-col gap-1">
<span class="font-label text-label-sm uppercase text-light-primary">Hizmetlerimiz</span>
<h2 class="font-headline text-headline-md text-light-on-surface">Operasyonel Çözümler</h2>
</div>
<div class="flex flex-col gap-gutter-sm">

@php($rows0 = $sectionRows('rates'))

@if ($item = $rows0->values()->get(0))
<a class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex items-center gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="w-11 h-11 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">local_shipping</span>
</div>
<div class="flex-1">
<h3 class="font-title text-title-md text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex items-center gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="w-11 h-11 rounded bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">directions_car</span>
</div>
<div class="flex-1">
<h3 class="font-title text-title-md text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex items-center gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="w-11 h-11 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">warehouse</span>
</div>
<div class="flex-1">
<h3 class="font-title text-title-md text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-surface-variant">chevron_right</span>
</a>
@endif

</div>
</section>
@endif


<section class="px-gutter-md py-gutter-lg bg-light-surface-container-low border-t border-light-outline-variant flex flex-col gap-gutter-sm">

<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex flex-col gap-gutter-md shadow-sm">
<div class="flex items-center justify-between pb-gutter-sm border-b border-light-outline-variant">
<span class="font-headline text-title-lg text-light-on-surface">ATLAS Navigasyon</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-surface-variant">close</span>
</div>
<nav class="flex flex-col gap-1">

@if ($navigation['rates']['url'] ?? null)
<a class="px-3 py-2.5 rounded bg-light-surface-container-low font-label text-label-md text-light-primary" href="{{ $navigation['rates']['url'] ?? null }}">Hizmetler</a>
@endif


@if ($navigation['fleet']['url'] ?? null)
<a class="px-3 py-2.5 rounded font-label text-label-md text-light-on-surface" href="{{ $navigation['fleet']['url'] ?? null }}">Filo / Araçlar</a>
@endif


@if (SectorPortal::url('about'))
<a class="px-3 py-2.5 rounded font-label text-label-md text-light-on-surface" href="{{ SectorPortal::url('about') }}">Kurumsal</a>
@endif


@if ($contactUrl)
<a class="px-3 py-2.5 rounded font-label text-label-md text-light-on-surface" href="{{ $contactUrl }}">İletişim</a>
@endif

</nav>

@if ($contactUrl)
<a class="w-full inline-flex items-center justify-center gap-gutter-xs py-3 rounded bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $contactUrl }}">
<span>Hızlı Teklif Al</span>
</a>
@endif

</div>
</section>

@include('themes.stitch-kit.more-modules')
</main>

<div class="fixed bottom-0 inset-x-0 z-40 bg-graphite border-t border-dark-outline-variant px-gutter-sm py-2 grid grid-cols-3 gap-gutter-xs">

@if ($settings?->phone)
<a class="flex items-center justify-center gap-1 py-2.5 rounded bg-graphite-elevated text-on-graphite font-label text-label-md" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-safety-orange">call</span>
<span>Ara</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="flex items-center justify-center gap-1 py-2.5 rounded bg-graphite-elevated text-on-graphite font-label text-label-md" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-success">chat</span>
<span>WhatsApp</span>
</a>
@endif


@if ($contactUrl)
<a class="flex items-center justify-center gap-1 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">request_quote</span>
<span>Teklif Al</span>
</a>
@endif

</div>
</div>
