@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col pb-20">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant px-gutter-md h-16 flex items-center justify-between">
<a class="flex items-center gap-2.5" href="#mobile-top">
<svg aria-hidden="true" class="shrink-0" fill="none" height="32" viewbox="0 0 36 36" width="32">
<rect fill="#111D2E" height="36" rx="4" width="36"></rect>
<path d="M11 10V26M11 18L19 10M14.5 14.5L20.5 26" stroke="#FDFDFB" stroke-linecap="square" stroke-width="1.75"></path>
<path d="M25 10V26" stroke="#8B6B3D" stroke-linecap="square" stroke-width="1.75"></path>
</svg>
<div class="flex flex-col">
<span class="font-headline text-title-sm text-on-surface leading-tight">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Hukuk ve Danışmanlık</span>
</div>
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
<h1 class="font-headline text-display-lg-mobile text-on-primary text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-md text-on-primary-container text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-col gap-2.5 pt-2">
<span class="w-full py-3 rounded bg-secondary text-on-secondary text-center font-label text-label-lg">
<span>Danışmanlık Al</span>
</span>
<a class="w-full py-3 rounded border border-on-primary-container text-on-primary bg-primary/60 text-center font-label text-label-lg" href="#mobile-uzmanlik">
<span>Uzmanlık Alanlarımız</span>
</a>
</div>
</div>
</section>


@if (isset($navigation['expertise']) && $sectionRows('expertise')->isNotEmpty())
<section class="bg-surface px-gutter-md py-10 flex flex-col gap-gutter-md" id="mobile-uzmanlik">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary uppercase tracking-wider">Faaliyet Alanları</span>
<h2 class="font-headline text-headline-lg-mobile text-on-surface">Uzmanlık Alanlarımız</h2>
</div>
<div class="flex flex-col gap-3">

@php($rows0 = $sectionRows('expertise'))

@if ($item = $rows0->values()->get(0))
<a class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-3" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-sm text-secondary tabular-nums">01</span>
<h3 class="font-headline text-title-md text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary shrink-0">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-3" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-sm text-secondary tabular-nums">02</span>
<h3 class="font-headline text-title-md text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary shrink-0">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-3" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-sm text-secondary tabular-nums">03</span>
<h3 class="font-headline text-title-md text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary shrink-0">chevron_right</span>
</a>
@endif

</div>
</section>
@endif



@if (isset($navigation['people']) && $sectionRows('people')->isNotEmpty())
<section class="bg-surface-container px-gutter-md py-10 flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-lg-mobile text-on-surface">Yönetici Ortaklarımız</h2>

@php($rows1 = $sectionRows('people'))

@if ($item = $rows1->values()->get(0))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex items-center gap-3 p-3 relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-16 h-20 object-cover object-top rounded shrink-0" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-0.5">
<span class="font-label text-label-sm text-secondary">Kurucu Ortak</span>
<h3 class="font-headline text-title-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

</section>
@endif


@include('themes.stitch-kit.more-modules')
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
