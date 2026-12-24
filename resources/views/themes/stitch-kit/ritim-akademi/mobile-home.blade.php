@use('App\Support\SectorPortal')
<header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant px-mobile-margin py-3 flex items-center justify-between gap-gutter-sm">
<a class="flex items-center gap-gutter-xs" href="#mobile-ust">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">music_note</span>
</span>
<span class="font-headline text-title-lg text-light-on-surface">{{ $siteName }}</span>

@endif
</a>
<button aria-expanded="false" aria-label="Menüyü aç" class="w-11 h-11 rounded-full bg-light-surface-container-low border border-light-outline-variant flex items-center justify-center text-light-on-surface" data-kit-menu-toggle="" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">menu</span>
</button>
</header>


<main class="px-mobile-margin py-gutter-lg flex flex-col gap-gutter-xl" id="mobile-ust">

<section class="flex flex-col gap-gutter-md">
<span class="self-start px-3 py-1.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Yeni Dönem Kayıtları Başladı</span>
@if ($presentation['hero_kicker'] ?? null)<p class="mp-site-kicker">{{ $presentation['hero_kicker'] }}</p>@endif
<h1 class="font-display text-display-lg-mobile text-light-on-surface text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-col gap-gutter-sm">

@if ($heroButtonUrl || ($contactUrl))
<a class="w-full text-center py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg" href="{{ $heroButtonUrl ?: ($contactUrl) }}">{{ $heroButtonLabel ?: "Ön Kayıt Oluştur" }}</a>
@endif

<a class="w-full text-center py-3.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-label text-label-lg" href="#mobile-programlar">Programları İncele</a>
</div>
<div class="relative mt-gutter-xs">
<img alt="{{ $siteName }} stüdyo" class="w-full h-56 object-cover rounded-card border border-light-outline-variant" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/ritim-akademi/c2e6bbc9663b21.webp') }}"/>
<div class="absolute bottom-3 left-3 rounded-full bg-light-surface border border-light-outline-variant px-3 py-1.5 flex items-center gap-gutter-xs">
<span class="font-label text-label-sm text-light-on-surface tabular-nums">12+ Branş • Her Yaş Grubu</span>
</div>
</div>
</section>
@include('themes.site.blocks', ['placement' => 'home_top'])



@php($kitNativeSlots = ['courses'])
@php($kitOrderedSlots = $orderedSlots($kitNativeSlots))
@include('themes.stitch-kit.'.$theme.'.sections.mobile-'.$kitOrderedSlots[0])



@include('themes.site.extra-modules', ['nativeModules' => $kitNativeSlots ?? []])
@include('themes.site.blocks', ['placement' => 'home_bottom'])
@if ($presentation['show_module_index'] ?? true)
    @include('themes.stitch-kit.more-modules')
@endif
</main>

<nav aria-label="Hızlı iletişim çubuğu" class="fixed bottom-0 inset-x-0 z-50 bg-light-surface border-t border-light-outline-variant px-mobile-margin py-2.5 grid grid-cols-3 gap-gutter-xs">

@if ($settings?->phone)
<a class="flex items-center justify-center gap-1 py-2.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-md text-light-on-surface" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">call</span>
<span>Ara</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="flex items-center justify-center gap-1 py-2.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-md text-success" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">chat</span>
<span>WhatsApp</span>
</a>
@endif


@if ($contactUrl)
<a class="flex items-center justify-center py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $contactUrl }}">
<span>Teklif Al</span>
</a>
@endif

</nav>
