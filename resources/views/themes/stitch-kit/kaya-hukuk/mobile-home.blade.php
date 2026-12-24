@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col pb-20">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant px-gutter-md h-16 flex items-center justify-between">
<a class="flex items-center gap-2.5" href="#mobile-top">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<svg aria-hidden="true" class="shrink-0" fill="none" height="32" viewbox="0 0 36 36" width="32">
<rect fill="#111D2E" height="36" rx="4" width="36"></rect>
<path d="M11 10V26M11 18L19 10M14.5 14.5L20.5 26" stroke="#FDFDFB" stroke-linecap="square" stroke-width="1.75"></path>
<path d="M25 10V26" stroke="#8B6B3D" stroke-linecap="square" stroke-width="1.75"></path>
</svg>
<div class="flex flex-col">
<span class="font-headline text-title-sm text-on-surface leading-tight">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Hukuk ve Danışmanlık</span>
</div>

@endif
</a>
<button aria-expanded="false" aria-label="Menüyü aç" class="w-10 h-10 rounded border border-outline-variant bg-surface text-on-surface flex items-center justify-center cursor-pointer" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" data-kit-menu-toggle="" id="mobile-menuBtn" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-[22px]">menu</span>
</button>
</header>


<main class="flex-1 flex flex-col" id="mobile-top">

<section class="relative bg-primary px-gutter-md py-12 overflow-hidden">
<img alt="{{ $siteName }} Ofis" class="absolute inset-0 w-full h-full object-cover opacity-30" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/kaya-hukuk/2d9abb46142709.webp') }}"/>
<div class="relative z-10 flex flex-col gap-gutter-md">
<span class="font-label text-label-md text-secondary-container uppercase tracking-wider">Kurumsal Hukuk</span>
@if ($presentation['hero_kicker'] ?? null)<p class="mp-site-kicker">{{ $presentation['hero_kicker'] }}</p>@endif
<h1 class="font-headline text-display-lg-mobile text-on-primary text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-md text-on-primary-container text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-col gap-2.5 pt-2">
<span class="w-full py-3 rounded bg-secondary text-on-secondary text-center font-label text-label-lg">
<span>Danışmanlık Al</span>
</span>
<a class="w-full py-3 rounded border border-on-primary-container text-on-primary bg-primary/60 text-center font-label text-label-lg" href="{{ $heroButtonUrl ?: ("#mobile-uzmanlik") }}">
<span>{{ $heroButtonLabel ?: "Uzmanlık Alanlarımız" }}</span>
</a>
</div>
</div>
</section>
@include('themes.site.blocks', ['placement' => 'home_top'])



@php($kitNativeSlots = ['expertise', 'people'])
@php($kitOrderedSlots = $orderedSlots($kitNativeSlots))
@include('themes.stitch-kit.'.$theme.'.sections.mobile-'.$kitOrderedSlots[0])




@include('themes.stitch-kit.'.$theme.'.sections.mobile-'.$kitOrderedSlots[1])



@include('themes.site.extra-modules', ['nativeModules' => $kitNativeSlots ?? []])
@include('themes.site.blocks', ['placement' => 'home_bottom'])
@if ($presentation['show_module_index'] ?? true)
    @include('themes.stitch-kit.more-modules')
@endif
</main>

<nav aria-label="Hızlı İletişim Çubuğu" class="fixed bottom-0 inset-x-0 z-40 bg-primary text-on-primary border-t border-primary-container px-gutter-sm py-2.5 grid grid-cols-3 gap-2">

@if ($settings?->phone)
<a class="flex items-center justify-center gap-1.5 py-2 rounded bg-primary-container text-on-primary font-label text-label-md" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">call</span>
<span>Ara</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="flex items-center justify-center gap-1.5 py-2 rounded bg-primary-container text-on-primary font-label text-label-md" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">chat</span>
<span>WhatsApp</span>
</a>
@endif


@if ($contactUrl)
<a class="flex items-center justify-center gap-1.5 py-2 rounded bg-secondary text-on-secondary font-label text-label-md" href="{{ $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">event_note</span>
<span>Teklif Al</span>
</a>
@endif

</nav>
</div>
