@use('App\Support\SectorPortal')
<header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant px-4 h-16 flex items-center justify-between gap-3">

@if (SectorPortal::url('home'))
<a class="flex flex-col leading-tight" href="{{ SectorPortal::url('home') }}">
<span class="font-headline text-headline-sm text-light-on-surface">{{ $siteName }}</span>
<span class="font-body text-label-sm text-light-on-surface-variant">Butik Otel & Restoran</span>
</a>
@endif

<button aria-expanded="false" aria-label="Menüyü aç" class="inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant bg-light-surface text-light-on-surface" data-kit-menu-toggle="" id="mobile-open-drawer-btn" type="button">
<span aria-hidden="true" class="material-symbols-outlined">menu</span>
</button>
</header>



<main class="flex flex-col gap-10">
<section class="relative min-h-[480px] flex items-end overflow-hidden">
<img alt="Ege Denizi manzaralı otel terası" class="absolute inset-0 w-full h-full object-cover" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/mavi-tas-otel/60c5a92c210bf8.webp') }}"/>
<div class="absolute inset-0 bg-gradient-to-t from-light-scrim/80 via-light-scrim/35 to-transparent"></div>
<div class="relative z-10 p-6 flex flex-col gap-4 text-light-on-primary">
<span class="font-body text-label-sm uppercase tracking-wider opacity-90">Alaçatı · Ege Kıyısı</span>
<h1 class="font-headline text-display-lg-mobile text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-md text-light-on-primary/90 text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-col gap-2.5 pt-2">

@if ($navigation['rooms']['url'] ?? null)
<a class="w-full inline-flex items-center justify-center px-5 py-3 rounded bg-light-primary text-light-on-primary font-body text-label-lg" href="{{ $navigation['rooms']['url'] ?? null }}">
            Odaları Keşfet
          </a>
@endif

</div>
</div>
</section>

@if (isset($navigation['rooms']) && $sectionRows('rooms')->isNotEmpty())
<section class="px-4 flex flex-col gap-5">
<h2 class="font-headline text-headline-lg-mobile text-light-on-surface">Odalarımız</h2>

@php($rows0 = $sectionRows('rooms'))

@if ($item = $rows0->values()->get(0))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-5 flex flex-col gap-3">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Deniz Manzaralı · 35 m²</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<div class="pt-3 border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺9.400 / gece</span>
<a class="font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">Odayı İncele</a>
</div>
</div>
</article>
@endif

</section>
@endif


@include('themes.stitch-kit.more-modules')
</main>

<nav aria-label="Hızlı Eylemler" class="fixed bottom-0 inset-x-0 z-40 bg-light-surface border-t border-light-outline-variant px-4 py-2.5 grid grid-cols-3 gap-2">

@if ($settings?->phone)
<a class="inline-flex items-center justify-center gap-1.5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface font-body text-label-sm" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">call</span>
<span>Ara</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="inline-flex items-center justify-center gap-1.5 py-2.5 rounded bg-light-secondary text-light-on-secondary font-body text-label-sm" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">chat</span>
<span>WhatsApp</span>
</a>
@endif


@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-1.5 py-2.5 rounded bg-light-primary text-light-on-primary font-body text-label-sm" href="{{ $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">calendar_month</span>
<span>Teklif Al</span>
</a>
@endif

</nav>
