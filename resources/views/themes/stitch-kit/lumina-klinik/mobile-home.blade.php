@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col pb-20">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
<div class="px-page-margin-mobile h-16 flex items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="inline-flex items-center justify-center w-8 h-8 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">dentistry</span>
</span>
<span class="flex flex-col">
<span class="font-headline text-headline-sm text-on-surface leading-none">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Diş & Estetik</span>
</span>

@endif
</a>
@endif

<button aria-expanded="false" aria-label="Menüyü Aç" class="inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant bg-surface-container-lowest text-on-surface" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" data-kit-menu-toggle="" id="mobile-open-drawer" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">menu</span>
</button>
</div>
</header>


<main class="flex-1">

<section class="px-page-margin-mobile py-gutter-xl border-b border-outline-variant flex flex-col gap-gutter-lg">
<div class="inline-flex items-center gap-gutter-xs self-start px-3 py-1 rounded-full bg-primary-container border border-outline-variant">
<span aria-hidden="true" class="material-symbols-outlined text-body-md text-primary" style="font-variation-settings: 'FILL' 1;">star</span>

@if ($demo)
<span class="font-label text-label-md text-on-primary-container tabular-nums">4.9 Hasta Memnuniyeti</span>
@endif

</div>
@if ($presentation['hero_kicker'] ?? null)<p class="mp-site-kicker">{{ $presentation['hero_kicker'] }}</p>@endif
<h1 class="font-headline text-display-lg-mobile text-on-surface text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-col gap-gutter-sm">

@if ($heroButtonUrl || ($contactUrl))
<a class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary py-3 rounded" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $heroButtonUrl ?: ($contactUrl) }}">
<span class="font-label text-label-lg">{{ $heroButtonLabel ?: "Hemen Randevu Al" }}</span>
</a>
@endif

<a class="w-full inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest text-on-surface border border-outline py-3 rounded" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" href="#mobile-mobil-tedaviler">
<span class="font-label text-label-lg">Tedavileri İncele</span>
</a>
</div>
<div class="rounded-md overflow-hidden border border-outline-variant bg-surface-container">
<img alt="Lumina Klinik modern iç mekan" class="w-full h-56 object-cover" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/lumina-klinik/7f0ef52e79453e.webp') }}"/>
</div>
</section>
@include('themes.site.blocks', ['placement' => 'home_top'])



@php($kitNativeSlots = ['clinical_services', 'people'])
@php($kitOrderedSlots = $orderedSlots($kitNativeSlots))
@include('themes.stitch-kit.'.$theme.'.sections.mobile-'.$kitOrderedSlots[0])




@include('themes.stitch-kit.'.$theme.'.sections.mobile-'.$kitOrderedSlots[1])



@include('themes.site.extra-modules', ['nativeModules' => $kitNativeSlots ?? []])
@include('themes.site.blocks', ['placement' => 'home_bottom'])
@if ($presentation['show_module_index'] ?? true)
    @include('themes.stitch-kit.more-modules')
@endif
</main>

<nav aria-label="Hızlı İşlemler" class="fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest border-t border-outline-variant px-page-margin-mobile py-2.5 grid grid-cols-3 gap-gutter-sm">

@if ($settings?->phone)
<a class="inline-flex items-center justify-center gap-1 py-2 rounded border border-outline bg-surface-container text-on-surface font-label text-label-md" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-body-md text-primary">call</span>
<span>Ara</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="inline-flex items-center justify-center gap-1 py-2 rounded bg-primary-container text-on-primary-container font-label text-label-md" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-body-md">chat</span>
<span>WhatsApp</span>
</a>
@endif


@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-1 py-2 rounded bg-primary text-on-primary font-label text-label-md" href="{{ $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-body-md">calendar_month</span>
<span>Teklif Al</span>
</a>
@endif

</nav>
</div>
