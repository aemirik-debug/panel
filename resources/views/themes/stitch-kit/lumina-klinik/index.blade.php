@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<div class="bg-surface-container border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin py-2 flex items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-lg text-on-surface-variant">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs hover:text-primary" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-body-md text-primary">call</span>
<span class="font-label text-label-sm tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif

<span class="inline-flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-body-md text-primary">schedule</span>
<span class="font-label text-label-sm tabular-nums">Pzt – Cmt: 09:00 – 19:00</span>
</span>
</div>
<div aria-label="Dil Seçimi" class="inline-flex items-center rounded border border-outline-variant bg-surface-container-lowest p-0.5" role="group">

@if ($english)
<a aria-pressed="true" class="px-2 py-0.5 rounded-sm bg-primary text-on-primary font-label text-label-sm" href="{{ SectorPortal::url('home', language: 'tr') }}">TR</a>
@endif


@if ($english)
<a aria-pressed="false" class="px-2 py-0.5 rounded-sm text-on-surface-variant hover:text-on-surface font-label text-label-sm" href="{{ SectorPortal::url('home', language: 'en') }}">EN</a>
@endif

</div>
</div>
</div>
<header class="sticky top-0 z-40 bg-surface border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin h-20 flex items-center justify-between gap-gutter-md md:gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm shrink-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="inline-flex items-center justify-center w-9 h-9 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">dentistry</span>
</span>
<span class="flex flex-col">
<span class="font-headline text-headline-sm text-on-surface leading-none">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Diş & Estetik Kliniği</span>
</span>

@endif
</a>
@endif

<nav aria-label="Ana Menü" class="hidden md:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['clinical_services']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary" href="{{ $navigation['clinical_services']['url'] ?? null }}">Tedaviler</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary" href="{{ $navigation['people']['url'] ?? null }}">Hekimlerimiz</a>
@endif


@if ($navigation['results']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary" href="{{ $navigation['results']['url'] ?? null }}">Öncesi/Sonrası</a>
@endif


@if ($navigation['articles']['url'] ?? null)
<a class="font-label text-label-lg text-primary border-b-2 border-primary py-1" href="{{ $navigation['articles']['url'] ?? null }}">Blog</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>

@if ($contactUrl)
<a class="shrink-0 inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-secondary px-gutter-md md:px-gutter-lg py-2.5 rounded transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span class="font-label text-label-lg">Randevu Al</span>
</a>
@endif

</div>
</header>
<main class="flex-1">

<section class="py-section-sm bg-surface-container-low border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-sm">
<h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface">{{ $module === 'articles' ? 'Tedaviler & Sağlık Rehberi' : $title }}</h1>
<p class="font-body text-body-lg text-on-surface-variant max-w-2xl text-pretty">{{ $module === 'articles' ? 'Uzman hekimlerimizin hazırladığı klinik tedavi rehberleri, vaka incelemeleri ve ağız sağlığı makaleleri.' : $siteName }}</p>
</div>
</section>

<section class="py-section-sm md:py-section">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-xl">

<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
<div aria-label="Kategori Filtreleri" class="flex flex-wrap items-center gap-gutter-sm" role="group">
<span class="filter-pill px-gutter-md py-1.5 rounded-full bg-primary text-on-primary font-label text-label-md" data-cat="all">Tümü</span>
<span class="filter-pill px-gutter-md py-1.5 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:text-on-surface font-label text-label-md" data-cat="implant">İmplantoloji</span>
<span class="filter-pill px-gutter-md py-1.5 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:text-on-surface font-label text-label-md" data-cat="estetik">Estetik Diş</span>
<span class="filter-pill px-gutter-md py-1.5 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:text-on-surface font-label text-label-md" data-cat="ortodonti">Ortodonti</span>
<span class="filter-pill px-gutter-md py-1.5 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:text-on-surface font-label text-label-md" data-cat="bakim">Koruyucu Bakım</span>
</div>

</div>


@include('themes.stitch-kit.filters')
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch" id="listing-cards">

@php($rows0 = $records->getCollection())

@if ($item = $rows0->values()->get(0))
<article class="listing-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between" data-cat="implant" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">İmplantoloji • 18 Aralık 2026</span>
<h2 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary font-label text-label-lg" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="listing-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between" data-cat="estetik" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">Estetik Diş • 11 Aralık 2026</span>
<h2 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary font-label text-label-lg" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="listing-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between" data-cat="ortodonti" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">Ortodonti • 04 Aralık 2026</span>
<h2 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary font-label text-label-lg" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(3))
<article class="listing-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between" data-cat="bakim" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">Koruyucu Bakım • 27 Kasım 2026</span>
<h2 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary font-label text-label-lg" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(4))
<article class="listing-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between" data-cat="estetik" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">Estetik Diş • 19 Kasım 2026</span>
<h2 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary font-label text-label-lg" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(5))
<article class="listing-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between" data-cat="implant" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">İmplantoloji • 10 Kasım 2026</span>
<h2 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary font-label text-label-lg" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></a>
</footer>
</article>
@endif

@foreach ($rows0->slice(6) as $item)
<article class="listing-card bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col justify-between" data-cat="implant" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm text-primary">İmplantoloji • 10 Kasım 2026</span>
<h2 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs text-primary font-label text-label-lg" href="{{ $detailUrl($item) }}">Detaylı Bilgi <span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span></a>
</footer>
</article>
@endforeach

</div>
@include('themes.stitch-kit.pagination')



<div class="flex items-center justify-between pt-gutter-md border-t border-outline-variant">
<span class="font-body text-body-sm text-on-surface-variant">
              Toplam 6 içerik gösteriliyor (Arama sonuçsuz kalırsa: “Aramanızla eşleşen içerik bulunamadı.” durumu otomatik aktifleşir).
            </span>

</div>
</div>
</section>
</main>

<footer class="bg-surface-container border-t border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin py-section-sm grid grid-cols-12 gap-gutter-xl">
<div class="col-span-4 flex flex-col gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center justify-center w-8 h-8 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">dentistry</span>
</span>
<span class="font-headline text-headline-sm text-on-surface">{{ $siteName }}</span>
</div>
<p class="font-body text-body-sm text-on-surface-variant">Nişantaşı’nda dijital diş hekimliği, estetik gülüş tasarımı ve implantoloji alanlarında bilimsel ve şeffaf sağlık hizmeti.</p>
</div>
<div class="col-span-2 flex flex-col gap-gutter-sm">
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
<div class="col-span-3 flex flex-col gap-gutter-sm">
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
<div class="col-span-3 flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-md text-on-surface">Çalışma Saatleri</h3>
<p class="font-body text-body-sm text-on-surface-variant tabular-nums">Pazartesi – Cumartesi: 09:00 – 19:00</p>
<p class="font-body text-body-sm text-on-surface-variant">Pazar: Kapalı</p>
</div>
</div>
<div class="border-t border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin py-gutter-md flex items-center justify-between text-on-surface-variant">
<span class="font-body text-body-sm">© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<div class="flex items-center gap-gutter-lg">
<span class="font-body text-body-sm hover:text-primary">KVKK Aydınlatma Metni</span>
<span class="font-body text-body-sm hover:text-primary">Çerez Politikası</span>
</div>
</div>
</div>
</footer>
</div>
