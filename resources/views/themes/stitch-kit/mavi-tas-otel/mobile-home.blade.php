@use('App\Support\SectorPortal')
<header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant px-4 h-16 flex items-center justify-between gap-3">

@if (SectorPortal::url('home'))
<a class="flex flex-col leading-tight" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="font-headline text-headline-sm text-light-on-surface">{{ $siteName }}</span>
<span class="font-body text-label-sm text-light-on-surface-variant">Butik Otel & Restoran</span>

@endif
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
@if ($presentation['hero_kicker'] ?? null)<p class="mp-site-kicker">{{ $presentation['hero_kicker'] }}</p>@endif
<h1 class="font-headline text-display-lg-mobile text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-md text-light-on-primary/90 text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-col gap-2.5 pt-2">

@if ($heroButtonUrl || ($navigation['rooms']['url'] ?? null))
<a class="w-full inline-flex items-center justify-center px-5 py-3 rounded bg-light-primary text-light-on-primary font-body text-label-lg" href="{{ $heroButtonUrl ?: ($navigation['rooms']['url'] ?? null) }}">{{ $heroButtonLabel ?: "Odaları Keşfet" }}</a>
@endif

</div>
</div>
</section>
@include('themes.site.blocks', ['placement' => 'home_top'])


@php($kitNativeSlots = ['rooms'])
@php($kitOrderedSlots = $orderedSlots($kitNativeSlots))
@include('themes.stitch-kit.'.$theme.'.sections.mobile-'.$kitOrderedSlots[0])



@include('themes.site.extra-modules', ['nativeModules' => $kitNativeSlots ?? []])
@include('themes.site.blocks', ['placement' => 'home_bottom'])
@if ($presentation['show_module_index'] ?? true)
    @include('themes.stitch-kit.more-modules')
@endif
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
