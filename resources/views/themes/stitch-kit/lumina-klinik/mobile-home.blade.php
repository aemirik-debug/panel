@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col pb-20">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
<div class="px-page-margin-mobile h-16 flex items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm" href="{{ SectorPortal::url('home') }}">
<span class="inline-flex items-center justify-center w-8 h-8 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">dentistry</span>
</span>
<span class="flex flex-col">
<span class="font-headline text-headline-sm text-on-surface leading-none">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Diş & Estetik</span>
</span>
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
<h1 class="font-headline text-display-lg-mobile text-on-surface text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-col gap-gutter-sm">

@if ($contactUrl)
<a class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary py-3 rounded" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span class="font-label text-label-lg">Hemen Randevu Al</span>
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


@if (isset($navigation['clinical_services']) && $sectionRows('clinical_services')->isNotEmpty())
<section class="px-page-margin-mobile py-gutter-xl bg-surface-container-low border-b border-outline-variant flex flex-col gap-gutter-md" id="mobile-mobil-tedaviler">
<h2 class="font-headline text-headline-lg-mobile text-on-surface">Tedavilerimiz</h2>

@php($rows0 = $sectionRows('clinical_services'))

@if ($item = $rows0->values()->get(0))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm" data-kit-record="">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center justify-center w-9 h-9 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">dentistry</span>
</span>
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a class="inline-flex items-center gap-1 text-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-body-md">arrow_forward</span></a>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm" data-kit-record="">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center justify-center w-9 h-9 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">auto_awesome</span>
</span>
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a class="inline-flex items-center gap-1 text-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-body-md">arrow_forward</span></a>
</article>
@endif

</section>
@endif



@if (isset($navigation['people']) && $sectionRows('people')->isNotEmpty())
<section class="px-page-margin-mobile py-gutter-xl flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-lg-mobile text-on-surface">Hekim Kadromuz</h2>

@php($rows1 = $sectionRows('people'))

@if ($item = $rows1->values()->get(0))
<article class="bg-surface-container border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-64 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-md flex flex-col gap-1">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-primary">Estetik Diş Hekimliği & Protez</span>
<p class="font-body text-body-sm text-on-surface-variant pt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

</section>
@endif


@include('themes.stitch-kit.more-modules')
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
