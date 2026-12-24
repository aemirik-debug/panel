@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">

<div class="bg-inverse-surface text-inverse-on-surface border-b border-outline">
<div class="max-w-[1280px] mx-auto px-gutter-lg py-2 flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex flex-wrap items-center gap-gutter-lg">

@if ($settings?->phone)
<a class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-inverse-on-surface-muted hover:text-inverse-on-surface tabular-nums" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[15px] text-amber-accent">call</span>
<span>{{ $settings?->phone }}</span>
</a>
@endif


@if ($settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null)
<a class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[15px] text-amber-accent">mail</span>
<span>{{ $settings?->email }}</span>
</a>
@endif

</div>
<div class="flex items-center gap-gutter-md">
<div class="hidden sm:flex items-center gap-gutter-sm">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-sm bg-on-surface-variant text-inverse-on-surface font-mono text-mono-sm">ISO 9001:2015</span>
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-sm bg-on-surface-variant text-inverse-on-surface font-mono text-mono-sm">CE</span>
</div>
<div class="flex items-center gap-1 border-l border-outline pl-gutter-md font-mono text-mono-sm">

@if ($english)
<a class="px-1.5 py-0.5 rounded-sm bg-primary text-on-primary" href="{{ SectorPortal::url('home', language: 'tr') }}">TR</a>
@endif


@if ($english)
<a class="px-1.5 py-0.5 rounded-sm text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ SectorPortal::url('home', language: 'en') }}">EN</a>
@endif


</div>
</div>
</div>
</div>

<div class="max-w-[1280px] mx-auto px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
<a class="flex items-center gap-3" href="#top">
<div class="w-10 h-10 rounded bg-primary flex items-center justify-center text-on-primary shrink-0">
<svg aria-hidden="true" fill="none" height="22" viewbox="0 0 24 24" width="22">
<path d="M4 5H20V9H14V19H10V9H4V5Z" fill="currentColor"></path>
<rect fill="#D97706" height="6" width="4" x="16" y="13"></rect>
</svg>
</div>
<div class="flex flex-col">
<span class="font-headline text-title-lg text-on-surface leading-tight">{{ $siteName }}</span>
<span class="font-mono text-mono-sm text-on-surface-variant">MAKİNE & ENDÜSTRİ</span>
</div>
</a>
<nav aria-label="Ana Menü" class="hidden lg:flex items-center gap-gutter-lg">
<a class="font-label text-label-lg text-primary border-b-2 border-primary py-1" href="#urunler">Ürünler</a>
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="#uretim">Üretim Kapasitesi</a>
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="#kalite">Kalite & Belgeler</a>
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="#fuarlar">Fuarlar</a>

@if ($contactUrl)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $contactUrl }}">İletişim</a>
@endif

</nav>
<div class="flex items-center gap-gutter-sm shrink-0">


@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md lg:px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-on-primary-container whitespace-nowrap" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Teklif İste</span>
</a>
@endif

</div>
</div>
</header>
<main class="flex-1" id="top">

<section class="bg-surface border-b border-outline-variant py-section-sm">
<div class="max-w-[1280px] mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
<div class="lg:col-span-6 flex flex-col gap-gutter-lg">
<div class="flex flex-wrap items-center gap-gutter-sm">

<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-sm bg-primary-container text-on-primary-container font-label text-label-sm" data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status">
<span>B2B ENDÜSTRİYEL ÜRETİCİ</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">BURSA OSB • EST. 2004</span>
</div>
<h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-on-surface text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-wrap items-center gap-gutter-md">
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-on-primary-container whitespace-nowrap" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="#urunler">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">menu_book</span>
<span>Ürün Kataloğunu İncele</span>
</a>

@if ($contactUrl)
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-lg hover:bg-surface-container-low hover:border-primary whitespace-nowrap" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" href="{{ $contactUrl }}">
<span>Hızlı Teklif Al</span>
</a>
@endif

</div>
</div>
<div class="lg:col-span-6 flex flex-col gap-gutter-md">
<div class="rounded border border-outline-variant overflow-hidden bg-surface-container-low">
<img alt="{{ $siteName }} 5 Eksenli CNC İşleme Merkezi" class="w-full h-[340px] object-cover" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/teknoform-sanayi/acfd7a489b9801.webp') }}"/>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm">
<div class="bg-surface-container-low border border-outline-variant rounded px-gutter-md py-3 flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[22px]">public</span>
<div class="flex flex-col">
<span class="font-mono text-mono-md text-on-surface tabular-nums">38 Ülkeye İhracat</span>
<span class="font-label text-label-sm text-on-surface-variant">Aktif Sevkiyat Ağı</span>
</div>
</div>
<div class="bg-surface-container-low border border-outline-variant rounded px-gutter-md py-3 flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-secondary text-[22px]">verified</span>
<div class="flex flex-col">
<span class="font-mono text-mono-md text-on-surface tabular-nums">ISO 9001 & CE</span>
<span class="font-label text-label-sm text-on-surface-variant">Tam Sertifikasyon</span>
</div>
</div>
<div class="bg-surface-container-low border border-outline-variant rounded px-gutter-md py-3 flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[22px]">straighten</span>
<div class="flex flex-col">
<span class="font-mono text-mono-md text-on-surface tabular-nums">±0.005 mm</span>
<span class="font-label text-label-sm text-on-surface-variant">İşleme Toleransı</span>
</div>
</div>
</div>
</div>
</div>
</section>


@if (isset($navigation['supplies']) && $sectionRows('supplies')->isNotEmpty())
<section class="bg-surface-container-low border-b border-outline-variant py-section" id="urunler">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex flex-wrap items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-mono text-mono-sm text-primary">PRO ÜRÜN KATALOĞU</span>
<h2 class="font-headline text-headline-lg text-on-surface">Ürün Gruplarımız</h2>
</div>

<div aria-label="Ürün Kategorileri" class="flex flex-wrap items-center gap-gutter-sm" role="tablist">
<span class="px-gutter-md py-2 rounded bg-primary text-on-primary font-label text-label-md">Tümü</span>
<span class="px-gutter-md py-2 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">CNC İş Mili & Başlıklar</span>
<span class="px-gutter-md py-2 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">Hidrolik Bloklar</span>
<span class="px-gutter-md py-2 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">Dişli & Redüktör</span>
</div>
</div>

<div class="grid grid-cols-3 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('supplies'))

@if ($item = $rows0->values()->get(0))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="bg-surface border-b border-outline-variant p-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm tabular-nums">TF-CNC-500X</span>
<span class="font-label text-label-sm text-on-surface-variant">CNC İşleme</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface mt-1">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-primary" href="{{ $detailUrl($item) }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
<span>Teknik PDF</span>
</a>
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">
<span>Teklif İste</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="bg-surface border-b border-outline-variant p-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm tabular-nums">TF-HYD-240</span>
<span class="font-label text-label-sm text-on-surface-variant">Hidrolik Sistemler</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface mt-1">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-primary" href="{{ $detailUrl($item) }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
<span>Teknik PDF</span>
</a>
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">
<span>Teklif İste</span>
</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="bg-surface border-b border-outline-variant p-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm tabular-nums">TF-RED-880</span>
<span class="font-label text-label-sm text-on-surface-variant">Güç Aktarım</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface mt-1">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-primary" href="{{ $detailUrl($item) }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
<span>Teknik PDF</span>
</a>
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">
<span>Teklif İste</span>
</a>
</footer>
</article>
@endif

@foreach ($rows0->slice(3) as $item)
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div>
<div class="bg-surface border-b border-outline-variant p-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm tabular-nums">TF-RED-880</span>
<span class="font-label text-label-sm text-on-surface-variant">Güç Aktarım</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface mt-1">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-primary" href="{{ $detailUrl($item) }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
<span>Teknik PDF</span>
</a>
<a class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded bg-primary text-on-primary font-label text-label-md hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">
<span>Teklif İste</span>
</a>
</footer>
</article>
@endforeach

</div>
</div>
</section>
@endif



@if (isset($navigation['expertise']) && $sectionRows('expertise')->isNotEmpty())
<section class="bg-surface border-b border-outline-variant py-section" id="uretim">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-mono text-mono-sm text-primary">TEKNOLOJİ & KAPASİTE</span>
<h2 class="font-headline text-headline-lg text-on-surface">Üretim Altyapımız</h2>
</div>
<p class="font-body text-body-md text-on-surface-variant max-w-md">
              12.500 m² kapalı üretim tesisimizde 28 adet CNC işleme merkezi ve tam otomasyonlu ölçüm laboratuvarı ile kesintisiz seri üretim.
            </p>
</div>
<div class="grid grid-cols-4 gap-gutter-lg items-stretch">

@php($rows1 = $sectionRows('expertise'))

@if ($item = $rows1->values()->get(0))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex items-center justify-between">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">precision_manufacturing</span>
<span class="font-mono text-mono-sm text-on-surface-variant">28 MAKİNE</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows1->values()->get(1))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex items-center justify-between">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">architecture</span>
<span class="font-mono text-mono-sm text-on-surface-variant">CAD / CAM</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows1->values()->get(2))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex items-center justify-between">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">biotech</span>
<span class="font-mono text-mono-sm text-on-surface-variant">CMM ZEISS</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows1->values()->get(3))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex items-center justify-between">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">settings_suggest</span>
<span class="font-mono text-mono-sm text-on-surface-variant">OEM / ODM</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows1->slice(4) as $item)
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md h-full relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex items-center justify-between">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">settings_suggest</span>
<span class="font-mono text-mono-sm text-on-surface-variant">OEM / ODM</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</div>
</section>
@endif


<section class="bg-surface-container-low border-b border-outline-variant py-section-sm" id="kalite">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex items-center justify-between gap-gutter-lg">
<h2 class="font-headline text-headline-md text-on-surface">Kalite Belgelerimiz & Referanslar</h2>
<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-surface border border-outline-variant font-mono text-mono-sm text-on-surface">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[16px]">verified</span>
                ISO 9001:2015
              </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-surface border border-outline-variant font-mono text-mono-sm text-on-surface">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[16px]">verified</span>
                IATF 16949
              </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-surface border border-outline-variant font-mono text-mono-sm text-on-surface">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[16px]">verified</span>
                ISO 14001:2015
              </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-secondary-container border border-outline-variant font-mono text-mono-sm text-on-secondary-container">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">workspace_premium</span>
                CE UYGUNLUK
              </span>
</div>
</div>

<div class="grid grid-cols-5 gap-gutter-md">
<div class="bg-surface border border-outline-variant rounded py-4 px-gutter-md flex items-center justify-center font-headline text-title-md text-on-surface-variant">KRONOS AG</div>
<div class="bg-surface border border-outline-variant rounded py-4 px-gutter-md flex items-center justify-center font-headline text-title-md text-on-surface-variant">VALMET TURBINE</div>
<div class="bg-surface border border-outline-variant rounded py-4 px-gutter-md flex items-center justify-center font-headline text-title-md text-on-surface-variant">BOSCHMANN GMBH</div>
<div class="bg-surface border border-outline-variant rounded py-4 px-gutter-md flex items-center justify-center font-headline text-title-md text-on-surface-variant">ANADOLU OTOMOTİV</div>
<div class="bg-surface border border-outline-variant rounded py-4 px-gutter-md flex items-center justify-center font-headline text-title-md text-on-surface-variant">NORDIC HYDRAULICS</div>
</div>
</div>
</section>


@if (isset($navigation['events_program']) && $sectionRows('events_program')->isNotEmpty())
<section class="bg-surface border-b border-outline-variant py-section" id="fuarlar">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex items-end justify-between gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-mono text-mono-sm text-primary">KÜRESEL ETKİNLİKLER</span>
<h2 class="font-headline text-headline-lg text-on-surface">Haberler ve Fuar Duyuruları</h2>
</div>

@if ($navigation['supplies']['url'] ?? null)
<a class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:underline" href="{{ $navigation['supplies']['url'] ?? null }}">
<span>Tüm Duyurular</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
@endif

</div>
<div class="grid grid-cols-3 gap-gutter-lg items-stretch">

@php($rows2 = $sectionRows('events_program'))

@if ($item = $rows2->values()->get(0))
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded-sm">14–18 NİSAN 2027</span>
<span class="font-label text-label-sm text-on-surface-variant">Hannover, Almanya</span>
</header>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows2->values()->get(1))
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm bg-primary-container text-on-primary-container px-2 py-0.5 rounded-sm">22–25 MAYIS 2027</span>
<span class="font-label text-label-sm text-on-surface-variant">İstanbul, Türkiye</span>
</header>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows2->values()->get(2))
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-2 py-0.5 rounded-sm border border-outline-variant">10 OCAK 2027</span>
<span class="font-label text-label-sm text-on-surface-variant">Bursa OSB</span>
</header>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif

@foreach ($rows2->slice(3) as $item)
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm h-full hover:border-primary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center justify-between gap-gutter-sm">
<span class="font-mono text-mono-sm bg-surface-container-low text-on-surface px-2 py-0.5 rounded-sm border border-outline-variant">10 OCAK 2027</span>
<span class="font-label text-label-sm text-on-surface-variant">Bursa OSB</span>
</header>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endforeach

</div>
</div>
</section>
@endif


<section class="bg-surface-container-low py-section" id="teklif">
<div class="max-w-[1280px] mx-auto px-gutter-lg grid grid-cols-12 gap-gutter-xl">

<div class="col-span-5 flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-mono text-mono-sm text-primary">B2B TEKLİF & İLETİŞİM</span>
<h2 class="font-headline text-headline-lg text-on-surface">Projeniz İçin Hızlı Teklif Alın</h2>
<p class="font-body text-body-md text-on-surface-variant">
                Teknik resim, adet ve teslimat bilgilerinizi paylaşın; mühendislik ekibimiz 24 saat içinde fiyat ve termin teklifi iletsin.
              </p>
</div>
<div class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
<div class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[20px] mt-0.5">location_on</span>
<div class="flex flex-col">
<span class="font-label text-label-md text-on-surface">Fabrika & Genel Merkez</span>
<span class="font-body text-body-md text-on-surface-variant">Nilüfer Organize Sanayi Bölgesi, 214. Cadde No: 18, 16140 Bursa / Türkiye</span>
</div>
</div>
<div class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[20px] mt-0.5">schedule</span>
<div class="flex flex-col">
<span class="font-label text-label-md text-on-surface">Çalışma Saatleri</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Pzt – Cum: 08:30 – 18:00 (GMT+3)</span>
</div>
</div>
</div>

<div class="bg-surface border border-outline-variant rounded overflow-hidden">
<div class="h-44 bg-surface-container relative flex items-center justify-center">
<div class="bg-surface border border-outline-variant rounded px-gutter-md py-2 flex items-center gap-2">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[18px]">pin_drop</span>
<span class="font-mono text-mono-sm text-on-surface">Nilüfer OSB • Bursa (40.228° N, 28.943° E)</span>
</div>
</div>
</div>
</div>

<div class="col-span-7 bg-surface border border-outline-variant rounded p-gutter-xl">

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="grid grid-cols-2 gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Ad Soyad *</span>
<input autocomplete="name" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Firma Adı *</span>
<input class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="interest" type="text" value="{{ old('interest') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">E-posta / Telefon *</span>
<input autocomplete="tel" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>

<label class="col-span-2 flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Proje Özeti ve Teknik Notlar</span>
<textarea class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="3500" name="message" rows="4">{{ old('message') }}</textarea>
</label>
<div class="col-span-2 flex items-center justify-between gap-gutter-md pt-2">
<span class="font-body text-body-md text-on-surface-variant">Tüm teklifler gizlilik sözleşmesi (NDA) kapsamında değerlendirilir.</span>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-on-primary-container" type="submit">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">send</span>
<span>Teklif Talebini Gönder</span>
</button>
</div>
</form>
@endif

</div>
</div>
</section>

@include('themes.stitch-kit.more-modules')
</main>

<footer class="bg-inverse-surface text-inverse-on-surface border-t border-outline">
<div class="max-w-[1280px] mx-auto px-gutter-lg py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
<div class="md:col-span-4 flex flex-col gap-gutter-sm">
<div class="flex items-center gap-2.5">
<span class="font-headline text-title-lg text-inverse-on-surface">{{ $siteName }}</span>
<span class="font-mono text-mono-sm text-amber-accent">MAKİNE & ENDÜSTRİ</span>
</div>
<p class="font-body text-body-md text-inverse-on-surface-muted">
            2004’ten bu yana yüksek hassasiyetli CNC işleme, hidrolik sistemler ve güç aktarım komponentleri üreticisi.
          </p>
</div>
<div class="md:col-span-2 flex flex-col gap-2">
<h3 class="font-label text-label-md text-inverse-on-surface">Kurumsal</h3>
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="#urunler">Hakkımızda</a>
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="#uretim">Üretim Parkuru</a>
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="#kalite">Kalite Belgeleri</a>
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="#fuarlar">Fuar Takvimi</a>
</div>
<div class="md:col-span-3 flex flex-col gap-2">
<h3 class="font-label text-label-md text-inverse-on-surface">Ürün Grupları</h3>
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="#urunler">CNC İş Mili Üniteleri</a>
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="#urunler">Hidrolik Manifold Blokları</a>
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="#urunler">Planeter Dişli & Şaftlar</a>

@if ($contactUrl)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $contactUrl }}">Özel Fason İmalat</a>
@endif

</div>
<div class="md:col-span-3 flex flex-col gap-2">
<h3 class="font-label text-label-md text-inverse-on-surface">İhracat & İletişim</h3>
<span class="font-mono text-mono-sm text-inverse-on-surface-muted tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
<span class="font-mono text-mono-sm text-inverse-on-surface-muted">
@if ($settings?->email){{ $settings->email }}@endif
</span>
<span class="font-body text-body-md text-inverse-on-surface-muted">Nilüfer OSB, Bursa / Türkiye</span>
</div>
</div>
<div class="border-t border-outline">
<div class="max-w-[1280px] mx-auto px-gutter-lg py-gutter-md flex flex-wrap items-center justify-between gap-2 font-mono text-mono-sm text-inverse-on-surface-muted">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Pro • Vitrin Katalog Şablonu</span>
</div>
</div>
</footer>
</div>
