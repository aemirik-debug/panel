@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col pb-20 relative overflow-x-hidden">

<header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md py-3 flex items-center justify-between">
<div class="flex items-center gap-2.5">
<div class="w-8 h-8 rounded bg-primary flex items-center justify-center text-on-primary">
<svg aria-hidden="true" fill="none" height="18" viewbox="0 0 24 24" width="18">
<path d="M4 5H20V9H14V19H10V9H4V5Z" fill="currentColor"></path>
<rect fill="#D97706" height="6" width="4" x="16" y="13"></rect>
</svg>
</div>
<div class="flex flex-col">
<span class="font-headline text-title-md text-on-surface leading-tight">{{ $siteName }}</span>
<span class="font-mono text-mono-sm text-on-surface-variant">MAKİNE & ENDÜSTRİ</span>
</div>
</div>
<button aria-expanded="false" aria-label="Menüyü Aç" class="w-10 h-10 rounded border border-outline-variant bg-surface flex items-center justify-center text-on-surface" data-kit-menu-toggle="" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-[22px]">menu</span>
</button>
</header>


<main class="flex-1 flex flex-col">

<section class="bg-surface border-b border-outline-variant px-gutter-md py-gutter-lg flex flex-col gap-gutter-md">
<span class="inline-flex self-start px-2.5 py-1 rounded-sm bg-primary-container text-on-primary-container font-label text-label-sm">ISO 9001 & CE</span>
<h1 class="font-headline text-display-lg-mobile text-on-surface text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-md text-on-surface-variant">{{ $heroIntro }}</p>
<div class="rounded border border-outline-variant overflow-hidden">
<img alt="{{ $siteName }} CNC İşleme" class="w-full h-44 object-cover" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/teknoform-sanayi/acfd7a489b9801.webp') }}"/>
</div>
<div class="flex flex-col gap-2">
<a class="w-full py-3 rounded bg-primary text-on-primary text-center font-label text-label-lg" href="#mobile-urunler">Ürün Kataloğunu İncele</a>

@if ($contactUrl)
<a class="w-full py-3 rounded border border-outline-variant bg-surface text-on-surface text-center font-label text-label-lg" href="{{ $contactUrl }}">Hızlı Teklif Al</a>
@endif

</div>
</section>


@if (isset($navigation['supplies']) && $sectionRows('supplies')->isNotEmpty())
<section class="bg-surface-container-low px-gutter-md py-gutter-lg flex flex-col gap-gutter-md" id="mobile-urunler">
<h2 class="font-headline text-headline-md text-on-surface">Ürün Gruplarımız</h2>

@php($rows0 = $sectionRows('supplies'))

@if ($item = $rows0->values()->get(0))
<article class="bg-surface border border-outline-variant rounded p-gutter-md flex flex-col gap-gutter-sm" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-40 object-cover rounded-sm border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center justify-between">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm">TF-CNC-500X</span>
<span class="font-label text-label-sm text-on-surface-variant">CNC İşleme</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<div class="grid grid-cols-2 gap-2 pt-1">
<a class="py-2 rounded border border-outline-variant font-label text-label-md text-on-surface" href="{{ $detailUrl($item) }}">Teknik PDF</a>
<a class="py-2 rounded bg-primary font-label text-label-md text-on-primary" href="{{ $detailUrl($item) }}">Teklif İste</a>
</div>
</article>
@endif

</section>
@endif


@include('themes.stitch-kit.more-modules')
</main>

<div class="fixed bottom-0 left-0 right-0 z-30 bg-surface border-t border-outline-variant px-gutter-md py-2.5 grid grid-cols-3 gap-2">

@if ($settings?->phone)
<a class="flex items-center justify-center gap-1 py-2 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px] text-primary">call</span>
<span>Ara</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="flex items-center justify-center gap-1 py-2 rounded bg-secondary-container text-on-secondary-container font-label text-label-md" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">chat</span>
<span>WhatsApp</span>
</a>
@endif


@if ($contactUrl)
<a class="flex items-center justify-center gap-1 py-2 rounded bg-primary text-on-primary font-label text-label-md" href="{{ $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">request_quote</span>
<span>Teklif Al</span>
</a>
@endif

</div>
</div>
