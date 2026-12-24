@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<div class="bg-surface-container border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin py-2 flex items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-lg text-on-surface-variant">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs hover:text-primary transition-colors duration-state-change" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-body-md text-primary">call</span>
<span class="font-label text-label-sm tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif

<span class="inline-flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-body-md text-primary">schedule</span>

@if ($demo)
<span class="font-label text-label-sm tabular-nums">Pzt – Cmt: 09:00 – 19:00</span>
@endif

</span>
</div>
<div class="flex items-center gap-gutter-sm">
<div aria-label="Dil Seçimi" class="inline-flex items-center rounded border border-outline-variant bg-surface-container-lowest p-0.5" role="group">

@if ($english)
<a aria-pressed="true" class="px-2 py-0.5 rounded-sm bg-primary text-on-primary font-label text-label-sm" href="{{ SectorPortal::url('home', language: 'tr') }}">TR</a>
@endif


@if ($english)
<a aria-pressed="false" class="px-2 py-0.5 rounded-sm text-on-surface-variant hover:text-on-surface font-label text-label-sm transition-colors duration-state-change" href="{{ SectorPortal::url('home', language: 'en') }}">EN</a>
@endif

</div>
</div>
</div>
</div>
<header class="sticky top-0 z-40 bg-surface border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin h-20 flex items-center justify-between gap-gutter-md md:gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm shrink-0" href="{{ SectorPortal::url('home') }}">
<span class="inline-flex items-center justify-center w-9 h-9 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">dentistry</span>
</span>
<span class="flex flex-col">
<span class="font-headline text-headline-sm text-on-surface leading-none">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Diş & Estetik Kliniği</span>
</span>
</a>
@endif

<nav aria-label="Ana Menü" class="hidden md:flex items-center gap-gutter-lg">
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change" href="#tedaviler">Tedaviler</a>
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change" href="#hekimlerimiz">Hekimlerimiz</a>
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change" href="#galeri">Öncesi/Sonrası</a>
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change" href="#blog">Blog</a>
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change" href="#iletisim">İletişim</a>
</nav>

@if ($contactUrl)
<a class="shrink-0 inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-secondary px-gutter-md md:px-gutter-lg py-2.5 rounded transition-colors duration-state-change ease-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span class="font-label text-label-lg">Randevu Al</span>
</a>
@endif

</div>
</header>
<main class="flex-1">

<section class="py-section-sm md:py-section border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-center">
<div class="md:col-span-6 flex flex-col gap-gutter-lg">
<div class="inline-flex items-center gap-gutter-sm self-start px-gutter-md py-1.5 rounded-full bg-primary-container border border-outline-variant">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-primary" style="font-variation-settings: 'FILL' 1;">star</span>

@if ($demo)
<span class="font-label text-label-md text-on-primary-container tabular-nums">4.9 Hasta Memnuniyeti • 2.400+ Onaylı Değerlendirme</span>
@endif

</div>
<h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">

@if ($contactUrl)
<a class="shrink-0 inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-secondary px-gutter-lg py-3 rounded transition-colors duration-state-change ease-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span class="font-label text-label-lg">Hemen Randevu Al</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
@endif

<a class="shrink-0 inline-flex items-center justify-center gap-gutter-sm bg-surface-container-lowest text-on-surface border border-outline hover:bg-surface-container px-gutter-lg py-3 rounded transition-colors duration-state-change ease-state-change" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" href="#tedaviler">
<span class="font-label text-label-lg">Tedavileri İncele</span>
</a>
</div>
</div>
<div class="md:col-span-6 relative">
<div class="rounded-md overflow-hidden border border-outline-variant bg-surface-container">
<img alt="Lumina Diş ve Estetik Kliniği aydınlık modern bekleme ve muayene alanı" class="w-full h-72 md:h-[460px] object-cover" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/lumina-klinik/7f0ef52e79453e.webp') }}"/>
</div>

<div class="mt-gutter-md md:mt-0 md:absolute md:bottom-gutter-lg md:left-gutter-lg md:right-gutter-lg bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-md">
<span class="inline-flex items-center justify-center w-10 h-10 rounded bg-primary-container text-on-primary-container shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">event_available</span>
</span>
<div class="flex flex-col">
<span class="font-title text-title-md text-on-surface">Klinik Çalışma Saatleri</span>

@if ($demo)
<span class="font-body text-body-sm text-on-surface-variant tabular-nums">Pazartesi – Cumartesi: 09:00 – 19:00</span>
@endif

</div>
</div>

@if ($demo)
<span class="px-gutter-md py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Bugün Açık</span>
@endif

</div>
</div>
</div>
</section>


@if (isset($navigation['clinical_services']) && $sectionRows('clinical_services')->isNotEmpty())
<section class="py-section bg-surface-container-low border-b border-outline-variant" id="tedaviler">
<div class="max-w-[1200px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-sm max-w-2xl">
<h2 class="font-headline text-headline-lg text-on-surface">Tedavilerimiz</h2>
<p class="font-body text-body-lg text-on-surface-variant text-pretty">
                Her hastamız için bilimsel protokoller, dijital ölçüm teknolojileri ve minimal invaziv yaklaşımla planlanan uzmanlık alanlarımız.
              </p>
</div>

@if ($navigation['clinical_services']['url'] ?? null)
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $navigation['clinical_services']['url'] ?? null }}">
<span>Tüm Tedavileri Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
@endif

</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('clinical_services'))

@if ($item = $rows0->values()->get(0))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">dentistry</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">auto_awesome</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">straighten</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(3))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">mood</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(4))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">medical_services</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(5))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">brightness_7</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endif

@foreach ($rows0->slice(6) as $item)
<article class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<span class="inline-flex items-center justify-center w-11 h-11 rounded bg-primary-container text-on-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">brightness_7</span>
</span>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</footer>
</article>
@endforeach

</div>
</div>
</section>
@endif



@if (isset($navigation['people']) && $sectionRows('people')->isNotEmpty())
<section class="py-section border-b border-outline-variant" id="hekimlerimiz">
<div class="max-w-[1200px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm max-w-2xl">
<h2 class="font-headline text-headline-lg text-on-surface">Hekim Kadromuz</h2>
<p class="font-body text-body-lg text-on-surface-variant text-pretty">
              Her biri kendi alanında uzmanlaşmış, güncel klinik literatürü takip eden deneyimli diş hekimlerimizle tanışın.
            </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows1 = $sectionRows('people'))

@if ($item = $rows1->values()->get(0))
<article class="bg-surface-container border border-outline-variant rounded-md overflow-hidden flex flex-col h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-80 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<header class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-label text-label-md text-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                  Porselen lamina, zirkonyum restorasyonlar ve dijital gülüş tasarımı alanında 12 yıllık klinik deneyim.
                </p>
<div class="pt-gutter-sm mt-auto border-t border-outline-variant">
<span class="font-label text-label-sm text-on-surface-variant">İstanbul Üni. Diş Hekimliği • TDB Üyesi</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows1->values()->get(1))
<article class="bg-surface-container border border-outline-variant rounded-md overflow-hidden flex flex-col h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-80 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<header class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-label text-label-md text-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                  İleri implant cerrahisi, sinüs yükseltme ve rehberli dijital implantoloji konularında 15 yıllık uzmanlık.
                </p>
<div class="pt-gutter-sm mt-auto border-t border-outline-variant">
<span class="font-label text-label-sm text-on-surface-variant">Hacettepe Üni. • ITI Fellow</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows1->values()->get(2))
<article class="bg-surface-container border border-outline-variant rounded-md overflow-hidden flex flex-col h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-80 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<header class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-label text-label-md text-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                  Yetişkin ve gençlerde şeffaf plak tedavileri, dijital ortodontik planlama ve çene ortopedisi uzmanı.
                </p>
<div class="pt-gutter-sm mt-auto border-t border-outline-variant">
<span class="font-label text-label-sm text-on-surface-variant">Marmara Üni. • TOD Üyesi</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows1->slice(3) as $item)
<article class="bg-surface-container border border-outline-variant rounded-md overflow-hidden flex flex-col h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-80 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<header class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-label text-label-md text-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                  Yetişkin ve gençlerde şeffaf plak tedavileri, dijital ortodontik planlama ve çene ortopedisi uzmanı.
                </p>
<div class="pt-gutter-sm mt-auto border-t border-outline-variant">
<span class="font-label text-label-sm text-on-surface-variant">Marmara Üni. • TOD Üyesi</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</div>
</section>
@endif



@if (isset($navigation['photo_sets']) && $sectionRows('photo_sets')->isNotEmpty())
<section class="py-section bg-surface-container-low border-b border-outline-variant" id="galeri">
<div class="max-w-[1200px] mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-sm max-w-2xl">
<h2 class="font-headline text-headline-lg text-on-surface">Vaka Örnekleri & Kliniğimiz</h2>
<p class="font-body text-body-lg text-on-surface-variant text-pretty">
                Klinik vakalarımızdan elde edilen doğal estetik sonuçları ve steril tedavi ortamlarımızı inceleyin.
              </p>
</div>
</div>
<div class="flex flex-col gap-gutter-lg" data-component-id="tabs-horizontal" data-component-type="tabs" data-component-variant="horizontal">
<div aria-label="Galeri Sekmeleri" class="inline-flex items-center gap-gutter-sm border-b border-outline-variant pb-gutter-md" role="tablist">
<span aria-controls="panel-cases" aria-selected="true" class="px-gutter-lg py-2 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change" role="tab" tabindex="0">
<span>Vaka Örnekleri</span>
</span>
<span aria-controls="panel-clinic" aria-selected="false" class="px-gutter-lg py-2 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:text-on-surface font-label text-label-lg transition-colors duration-state-change" role="tab" tabindex="-1">
<span>Kliniğimizden Kareler</span>
</span>
</div>
<div aria-labelledby="tab-cases" class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg" id="panel-cases" role="tabpanel" tabindex="0">

@php($rows2 = $sectionRows('photo_sets'))

@if ($item = $rows2->values()->get(0))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">Porselen Lamina • 8 Diş</span>
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(1))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">Dijital İmplant • Tek Seansta Yükleme</span>
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(2))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">Klinik Altyapı • Dijital Tarama</span>
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

</div>

</div>
</div>
</section>
@endif


<section class="py-section border-b border-outline-variant" id="blog">
<div class="max-w-[1200px] mx-auto px-page-margin flex flex-col gap-section-sm">

<div class="flex flex-col gap-gutter-xl">
<div class="flex items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-sm">
<h2 class="font-headline text-headline-lg text-on-surface">Hasta Yorumları</h2>
<p class="font-body text-body-lg text-on-surface-variant">Kliniğimizde tedavi sürecini tamamlayan hastalarımızın deneyimleri.</p>
</div>
<div class="inline-flex items-center gap-gutter-xs text-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg" style="font-variation-settings: 'FILL' 1;">verified</span>
<span class="font-label text-label-md">Onaylı Hasta Değerlendirmeleri</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
<article class="bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-sm">
<div aria-label="5 üzerinden 5 yıldız" class="flex items-center gap-1 text-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body text-body-md text-on-surface text-pretty">
                    “İmplant sürecim boyunca her aşama bana önceden detaylıca anlatıldı. Ağrısız ve son derece sakin bir operasyon geçirdim.”
                  </p>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between">
<span class="font-title text-title-md text-on-surface">Murat Kaya</span>
<span class="font-label text-label-sm text-on-surface-variant">İmplant Tedavisi</span>
</footer>
</article>
<article class="bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-sm">
<div aria-label="5 üzerinden 5 yıldız" class="flex items-center gap-1 text-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body text-body-md text-on-surface text-pretty">
                    “Selin Hanım ile yaptığımız gülüş tasarımı o kadar doğal oldu ki çevremdekiler sadece çok dinlenmiş göründüğümü söylüyor.”
                  </p>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between">
<span class="font-title text-title-md text-on-surface">Zeynep Arslan</span>
<span class="font-label text-label-sm text-on-surface-variant">Gülüş Tasarımı</span>
</footer>
</article>
<article class="bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-sm">
<div aria-label="5 üzerinden 5 yıldız" class="flex items-center gap-1 text-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md" style="font-variation-settings: 'FILL' 1;">star</span>
</div>
<p class="font-body text-body-md text-on-surface text-pretty">
                    “Şeffaf plak tedavimde dijital takip sayesinde klinik randevularım çok pratik geçti. Hijyen ve ilgi üst düzeyde.”
                  </p>
</div>
<footer class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between">
<span class="font-title text-title-md text-on-surface">Deniz Yılmaz</span>
<span class="font-label text-label-sm text-on-surface-variant">Ortodonti</span>
</footer>
</article>
</div>
</div>

<div class="flex flex-col gap-gutter-xl pt-gutter-lg border-t border-outline-variant">
<div class="flex items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-sm">
<h2 class="font-headline text-headline-lg text-on-surface">Sağlık Rehberi</h2>
<p class="font-body text-body-lg text-on-surface-variant">Hekimlerimiz tarafından hazırlanan güncel ağız ve diş sağlığı yazıları.</p>
</div>

@if ($navigation['clinical_services']['url'] ?? null)
<a class="inline-flex items-center gap-gutter-xs text-primary hover:text-secondary font-label text-label-lg transition-colors duration-state-change" href="{{ $navigation['clinical_services']['url'] ?? null }}">
<span>Tüm Yazılar</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
@endif

</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
<span class="group bg-surface-container-lowest border border-outline-variant hover:border-primary rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive">
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-sm text-primary">18 Aralık 2026 • İmplantoloji</span>
<h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary transition-colors duration-state-change">İmplant Sonrası İlk 48 Saatte Dikkat Edilmesi Gerekenler</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">İyileşme sürecini hızlandıran beslenme önerileri ve ağız bakım rutini.</p>
</div>
<span class="inline-flex items-center gap-gutter-xs text-primary font-label text-label-md">Okumaya Devam Et</span>
</span>

@if ($navigation['articles']['url'] ?? null)
<a class="group bg-surface-container-lowest border border-outline-variant hover:border-primary rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" href="{{ $navigation['articles']['url'] ?? null }}">
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-sm text-primary">11 Aralık 2026 • Estetik</span>
<h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary transition-colors duration-state-change">Zirkonyum mu Porselen Lamina mı? Hangisi Size Uygun?</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">Diş yapısı, renk beklentisi ve dayanıklılık kriterlerine göre karşılaştırmalı rehber.</p>
</div>
<span class="inline-flex items-center gap-gutter-xs text-primary font-label text-label-md">Okumaya Devam Et</span>
</a>
@endif


@if ($navigation['clinical_services']['url'] ?? null)
<a class="group bg-surface-container-lowest border border-outline-variant hover:border-primary rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" href="{{ $navigation['clinical_services']['url'] ?? null }}">
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-sm text-primary">04 Aralık 2026 • Ortodonti</span>
<h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary transition-colors duration-state-change">Yetişkinlerde Şeffaf Plak Tedavisi Ne Kadar Sürer?</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">Dijital simülasyonla tedavi süresi planlaması ve günlük kullanım ipuçları.</p>
</div>
<span class="inline-flex items-center gap-gutter-xs text-primary font-label text-label-md">Okumaya Devam Et</span>
</a>
@endif

</div>
</div>
</div>
</section>

<section class="py-section-sm md:py-section bg-surface-container-low" id="randevu">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-start">

<div class="md:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-on-surface">Randevu & Ön Görüşme</h2>
<p class="font-body text-body-md text-on-surface-variant">Formu doldurun, hasta koordinatörümüz aynı gün içinde sizi arasın.</p>
</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs" data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text">
<span class="font-label text-label-md text-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full rounded border border-outline bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant px-gutter-md py-2.5 font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs" data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text">
<span class="font-label text-label-md text-on-surface">Telefon</span>
<input autocomplete="tel" class="w-full rounded border border-outline bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant px-gutter-md py-2.5 font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary" inputmode="numeric" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>



<div class="md:col-span-2 flex flex-wrap items-center justify-between gap-gutter-md pt-gutter-xs">

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="shrink-0 inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-secondary px-gutter-lg py-3 rounded transition-colors duration-state-change ease-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span class="font-label text-label-lg">Randevu Talebi Gönder</span>
</button>
<a class="shrink-0 inline-flex items-center justify-center gap-gutter-sm bg-primary-container text-on-primary-container hover:bg-secondary-container px-gutter-lg py-3 rounded transition-colors duration-state-change ease-state-change" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" href="#">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">chat</span>
<span class="font-label text-label-lg">WhatsApp ile Yazın</span>
</a>
</div>
</form>
@endif

</div>

<div class="md:col-span-5 flex flex-col gap-gutter-lg" id="iletisim">
<div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col">
<div class="h-64 bg-surface-container relative flex items-center justify-center border-b border-outline-variant">
<div class="flex flex-col items-center gap-gutter-sm text-center p-gutter-lg">
<span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">location_on</span>
</span>
<span class="font-title text-title-md text-on-surface">Lumina Diş & Estetik Kliniği</span>
<span class="font-body text-body-sm text-on-surface-variant">Teşvikiye Mah. Vali Konağı Cad. No: 42, Kat: 3, Şişli / İstanbul</span>
</div>
</div>
<div class="p-gutter-lg flex flex-col gap-gutter-md">
<div class="flex items-center gap-gutter-md">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg text-primary">call</span>
<div class="flex flex-col">
<span class="font-label text-label-sm text-on-surface-variant">Klinik Danışma Hattı</span>
<span class="font-title text-title-md text-on-surface tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
</div>
</div>
<div class="flex items-center gap-gutter-md">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg text-primary">mail</span>
<div class="flex flex-col">
<span class="font-label text-label-sm text-on-surface-variant">E-Posta</span>
<span class="font-title text-title-md text-on-surface">
@if ($settings?->email){{ $settings->email }}@endif
</span>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

@include('themes.stitch-kit.more-modules')
</main>

<footer class="bg-surface-container border-t border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
<div class="md:col-span-4 flex flex-col gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center justify-center w-8 h-8 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">dentistry</span>
</span>
<span class="font-headline text-headline-sm text-on-surface">{{ $siteName }}</span>
</div>
<p class="font-body text-body-sm text-on-surface-variant text-pretty">
            Nişantaşı’nda dijital diş hekimliği, estetik gülüş tasarımı ve implantoloji alanlarında bilimsel ve şeffaf sağlık hizmeti.
          </p>
</div>
<div class="md:col-span-2 flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-md text-on-surface">Tedaviler</h3>
<ul class="flex flex-col gap-gutter-xs text-on-surface-variant">
<li>
@if ($navigation['clinical_services']['url'] ?? null)
<a class="font-body text-body-sm hover:text-primary" href="{{ $navigation['clinical_services']['url'] ?? null }}">İmplant Tedavisi</a>
@endif
</li>
<li><span class="font-body text-body-sm hover:text-primary">Zirkonyum Kaplama</span></li>
<li><span class="font-body text-body-sm hover:text-primary">Gülüş Tasarımı</span></li>
<li><span class="font-body text-body-sm hover:text-primary">Ortodonti</span></li>
</ul>
</div>
<div class="md:col-span-3 flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-md text-on-surface">Kurumsal</h3>
<ul class="flex flex-col gap-gutter-xs text-on-surface-variant">
<li>
@if (SectorPortal::url('about'))
<a class="font-body text-body-sm hover:text-primary" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif
</li>
<li>
@if ($navigation['people']['url'] ?? null)
<a class="font-body text-body-sm hover:text-primary" href="{{ $navigation['people']['url'] ?? null }}">Hekim Kadromuz</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="font-body text-body-sm hover:text-primary" href="{{ SectorPortal::url('about') }}">Sık Sorulan Sorular</a>
@endif
</li>
<li>
@if ($navigation['articles']['url'] ?? null)
<a class="font-body text-body-sm hover:text-primary" href="{{ $navigation['articles']['url'] ?? null }}">Sağlık Rehberi</a>
@endif
</li>
</ul>
</div>
<div class="md:col-span-3 flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-md text-on-surface">Çalışma Saatleri</h3>
<p class="font-body text-body-sm text-on-surface-variant tabular-nums">Pazartesi – Cumartesi: 09:00 – 19:00</p>
<p class="font-body text-body-sm text-on-surface-variant">Pazar: Kapalı</p>
</div>
</div>
<div class="border-t border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm text-on-surface-variant">
<span class="font-body text-body-sm">© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<div class="flex items-center gap-gutter-lg">
<span class="font-body text-body-sm hover:text-primary">KVKK Aydınlatma Metni</span>
<span class="font-body text-body-sm hover:text-primary">Çerez Politikası</span>
</div>
</div>
</div>
</footer>
</div>
