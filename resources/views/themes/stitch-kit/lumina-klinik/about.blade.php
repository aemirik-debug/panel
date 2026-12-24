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
<a class="font-label text-label-lg text-primary border-b-2 border-primary py-1" href="{{ $navigation['people']['url'] ?? null }}">Hekimlerimiz</a>
@endif


@if ($navigation['results']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary" href="{{ $navigation['results']['url'] ?? null }}">Öncesi/Sonrası</a>
@endif


@if ($navigation['articles']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary" href="{{ $navigation['articles']['url'] ?? null }}">Blog</a>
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
@if (isset($customPage))
    @include('themes.site.information')
@else


<section class="py-section-sm md:py-section border-b border-outline-variant bg-surface-container-low">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-center">
<div class="md:col-span-6 flex flex-col gap-gutter-md">
<span class="self-start px-gutter-md py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Kurumsal Yaklaşım</span>
<h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface text-balance">{{ ($presentation['about_heading'] ?? null) ?: $page?->title ?: ($demo ? $kit['about_title'] : 'Hakkımızda') }}</h1>
@if ($page?->content)<div class="mp-site-prose mp-site-rich">{!! \Illuminate\Support\Str::sanitizeHtml($page->content) !!}</div>@endif

<p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $page?->excerpt ?: ($demo ? '2016 yılında Nişantaşı’nda kurulan Lumina Diş & Estetik Kliniği, diş hekimliğini yalnızca bir tedavi değil, hastanın kendini güvende hissettiği bütüncül bir sağlık deneyimi olarak tasarlar.' : $heroIntro) }}</p>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
              Tüm tedavi planlarımızda doğal diş dokusunu korumayı önceliklendirir, dijital görüntüleme ile süreci en başından şeffaf biçimde paylaşırız.
            </p>
</div>
<div class="md:col-span-6">
<div class="rounded-md overflow-hidden border border-outline-variant bg-surface-container">
<img alt="Lumina Diş Kliniği hekimleri dijital planlama yaparken" class="w-full h-64 md:h-96 object-cover" decoding="async" loading="lazy" src="{{ ($page?->featured_image ? SectorPortal::image($page->featured_image, 960) : null) ?: asset('studio/sectors/kits/lumina-klinik/86f6093b0f8577.webp') }}"/>
</div>
</div>
</div>
</section>


@if ($demo)
<section class="py-section-sm border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-gutter-lg">
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-headline text-headline-lg text-primary tabular-nums">11+ Yıl</span>
<span class="font-body text-body-md text-on-surface-variant">Nişantaşı’nda kesintisiz klinik tecrübe</span>
</div>
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-headline text-headline-lg text-primary tabular-nums">14.500+</span>
<span class="font-body text-body-md text-on-surface-variant">Başarıyla tamamlanan estetik & cerrahi vaka</span>
</div>
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-headline text-headline-lg text-primary tabular-nums">4.9 / 5.0</span>
<span class="font-body text-body-md text-on-surface-variant">Bağımsız hasta memnuniyeti ortalaması</span>
</div>
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-headline text-headline-lg text-primary tabular-nums">%100</span>
<span class="font-body text-body-md text-on-surface-variant">Avrupa standartlarında otoklav sterilizasyonu</span>
</div>
</div>
</section>
@else
@include('themes.site.metrics')
@endif



@if (isset($navigation['people']) && $people->isNotEmpty())
<section class="py-section-sm md:py-section bg-surface-container-low border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm max-w-2xl">
<h2 class="font-headline text-headline-lg text-on-surface">Kurucu ve Uzman Hekimlerimiz</h2>
<p class="font-body text-body-lg text-on-surface-variant">Multidisipliner vaka konseylerimizle her hastaya ortak uzman görüşü sunuyoruz.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">

@php($rows0 = $people)

@if ($item = $rows0->values()->get(0))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-72 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-1">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-primary">Kurucu Ortak • Estetik Diş Hekimi</span>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-72 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-1">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-primary">Kurucu Ortak • Çene Cerrahisi</span>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-72 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-1">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-primary">Ortodonti Uzmanı</span>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows0->slice(3) as $item)
<article class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-72 object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-1">
<h3 class="font-headline text-headline-sm text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-primary">Ortodonti Uzmanı</span>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</div>
</section>
@endif



@if ($faq->isNotEmpty())
<section class="py-section-sm md:py-section">
<div class="max-w-[900px] mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm text-center items-center">
<h2 class="font-headline text-headline-lg text-on-surface">Sık Sorulan Sorular</h2>
<p class="font-body text-body-lg text-on-surface-variant max-w-xl">
              Randevu, tedavi süreçleri ve ödeme planları hakkında en çok merak edilen sorular.
            </p>
</div>
<div class="flex flex-col gap-gutter-md" data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group">

@foreach ($faq as $item)
<details class="group bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg" open="">
<summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface">
<span>{{ $item->title }}</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-lg text-primary transition-transform duration-state-change group-open:rotate-180">expand_more</span>
</summary>
<div class="pt-gutter-md mt-gutter-md border-t border-outline-variant">
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $item->summary }}</p>
</div>
</details>
@endforeach




</div>
</div>
</section>
@endif
    @include('themes.site.blocks', ['placement' => 'about'])
@endif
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
<p class="font-body text-body-sm text-on-surface-variant">Nişantaşı’nda dijital diş hekimliği, estetik gülüş tasarımı ve implantoloji alanlarında bilimsel ve şeffaf sağlık hizmeti.</p>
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
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin py-gutter-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-sm text-on-surface-variant">
<span class="font-body text-body-sm">© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<div class="flex items-center gap-gutter-lg">
<span class="font-body text-body-sm hover:text-primary">KVKK Aydınlatma Metni</span>
<span class="font-body text-body-sm hover:text-primary">Çerez Politikası</span>
</div>
</div>
</div>
</footer>
</div>
