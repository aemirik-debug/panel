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
<div class="max-w-[1280px] mx-auto px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-3" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<div class="w-10 h-10 rounded bg-primary flex items-center justify-center text-on-primary">
<svg aria-hidden="true" fill="none" height="22" viewbox="0 0 24 24" width="22">
<path d="M4 5H20V9H14V19H10V9H4V5Z" fill="currentColor"></path>
<rect fill="#D97706" height="6" width="4" x="16" y="13"></rect>
</svg>
</div>
<div class="flex flex-col">
<span class="font-headline text-title-lg text-on-surface leading-tight">{{ $siteName }}</span>
<span class="font-mono text-mono-sm text-on-surface-variant">MAKİNE & ENDÜSTRİ</span>
</div>

@endif
</a>
@endif

<nav aria-label="Ana Menü" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['supplies']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['supplies']['url'] ?? null }}">Ürünler</a>
@endif


@if ($navigation['expertise']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['expertise']['url'] ?? null }}">Üretim Kapasitesi</a>
@endif


@if ($navigation['certificates']['url'] ?? null)
<a class="font-label text-label-lg text-primary border-b-2 border-primary py-1" href="{{ $navigation['certificates']['url'] ?? null }}">Kalite & Belgeler</a>
@endif


@if ($navigation['events_program']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['events_program']['url'] ?? null }}">Fuarlar</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md lg:px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-md lg:text-label-lg hover:bg-on-primary-container whitespace-nowrap shrink-0" href="{{ $contactUrl }}">
<span>Teklif İste</span>
</a>
@endif

</div>
</header>
<main class="flex-1">
@if (isset($customPage))
    @include('themes.site.information')
@else


<section class="bg-surface border-b border-outline-variant py-section">
<div class="max-w-[1280px] mx-auto px-gutter-lg grid grid-cols-12 gap-gutter-xl items-center">
<div class="col-span-6 flex flex-col gap-gutter-md">
<span class="font-mono text-mono-sm text-primary">KURUMSAL HİKAYEMİZ • 2004–2027</span>
<h1 class="font-headline text-display-lg text-on-surface text-balance">{{ ($presentation['about_heading'] ?? null) ?: $page?->title ?: ($demo ? $kit['about_title'] : 'Hakkımızda') }}</h1>
@if ($page?->content)<div class="mp-site-prose mp-site-rich">{!! \Illuminate\Support\Str::sanitizeHtml($page->content) !!}</div>@endif

<p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $page?->excerpt ?: ($demo ? '2004 yılında Bursa Nilüfer Organize Sanayi Bölgesi’nde kurulan TeknoForm Makine & Endüstri, bugün 12.500 m² kapalı alanda 140 uzman mühendis ve teknisyenle Avrupa’nın önde gelen makine üreticilerine kritik komponent tedariki sağlamaktadır.' : $heroIntro) }}</p>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
              Her bir parça, hammadde sertifikasyonundan son CMM koordinat ölçüm raporuna kadar izlenebilir ERP altyapımızla kayıt altına alınır.
            </p>
</div>
<div class="col-span-6">
<div class="border border-outline-variant rounded overflow-hidden bg-surface-container-low p-2">
<img alt="{{ $siteName }} Metroloji ve Kalite Kontrol Laboratuvarı" class="w-full h-80 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ ($page?->featured_image ? SectorPortal::image($page->featured_image, 960) : null) ?: asset('studio/sectors/kits/teknoform-sanayi/074afca75a4b24.webp') }}"/>
</div>
</div>
</div>
</section>


@if ($demo)
<section class="bg-surface-container-low border-b border-outline-variant py-section-sm">
<div class="max-w-[1280px] mx-auto px-gutter-lg grid grid-cols-4 gap-gutter-lg">
<div class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-1">
<span class="font-mono text-headline-lg text-primary tabular-nums">23 Yıl</span>
<span class="font-label text-label-lg text-on-surface">Sektörel Deneyim</span>
<span class="font-body text-body-md text-on-surface-variant">2004’ten beri kesintisiz üretim</span>
</div>
<div class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-1">
<span class="font-mono text-headline-lg text-primary tabular-nums">38 Ülke</span>
<span class="font-label text-label-lg text-on-surface">Küresel İhracat</span>
<span class="font-body text-body-md text-on-surface-variant">AB, İskandinavya ve MENA</span>
</div>
<div class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-1">
<span class="font-mono text-headline-lg text-primary tabular-nums">%99.4</span>
<span class="font-label text-label-lg text-on-surface">Zamanında Teslimat</span>
<span class="font-body text-body-md text-on-surface-variant">OTIF lojistik performansı</span>
</div>
<div class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-1">
<span class="font-mono text-headline-lg text-primary tabular-nums">12.500 m²</span>
<span class="font-label text-label-lg text-on-surface">Üretim Alanı</span>
<span class="font-body text-body-md text-on-surface-variant">28 adet 5 eksen & CNC merkezi</span>
</div>
</div>
</section>
@else
@include('themes.site.metrics')
@endif



@if (isset($navigation['people']) && $people->isNotEmpty())
<section class="bg-surface border-b border-outline-variant py-section">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-mono text-mono-sm text-primary">YÖNETİM & MÜHENDİSLİK EKİBİ</span>
<h2 class="font-headline text-headline-lg text-on-surface">Liderlik Kadromuz</h2>
</div>
<div class="grid grid-cols-3 gap-gutter-lg">

@php($rows0 = $people)

@if ($item = $rows0->values()->get(0))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex items-center gap-gutter-md relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-20 h-20 rounded object-cover border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-1">
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-primary">Genel Müdür & Kurucu Ortak</span>
<span class="font-mono text-mono-sm text-on-surface-variant">Makine Yük. Müh. (İTÜ)</span>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex items-center gap-gutter-md relative" data-kit-record="">
<div class="w-20 h-20 rounded bg-primary-container text-on-primary-container flex items-center justify-center font-headline text-headline-md border border-outline-variant">ZÖ</div>
<div class="flex flex-col gap-1">
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-primary">Kalite & Metroloji Direktörü</span>
<span class="font-mono text-mono-sm text-on-surface-variant">IATF 16949 Baş Denetçi</span>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex items-center gap-gutter-md relative" data-kit-record="">
<div class="w-20 h-20 rounded bg-primary-container text-on-primary-container flex items-center justify-center font-headline text-headline-md border border-outline-variant">MK</div>
<div class="flex flex-col gap-1">
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-primary">İhracat & İş Geliştirme Müdürü</span>
<span class="font-mono text-mono-sm text-on-surface-variant">TR / EN / DE İhracat Masası</span>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows0->slice(3) as $item)
<article class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex items-center gap-gutter-md relative" data-kit-record="">
<div class="w-20 h-20 rounded bg-primary-container text-on-primary-container flex items-center justify-center font-headline text-headline-md border border-outline-variant">MK</div>
<div class="flex flex-col gap-1">
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-primary">İhracat & İş Geliştirme Müdürü</span>
<span class="font-mono text-mono-sm text-on-surface-variant">TR / EN / DE İhracat Masası</span>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</div>
</section>
@endif



@if ($faq->isNotEmpty())
<section class="bg-surface-container-low py-section">
<div class="max-w-[1280px] mx-auto px-gutter-lg grid grid-cols-12 gap-gutter-xl">
<div class="col-span-4 flex flex-col gap-gutter-sm">
<span class="font-mono text-mono-sm text-primary">SSS • PROSEDÜRLER</span>
<h2 class="font-headline text-headline-lg text-on-surface">Sık Sorulan Sorular</h2>
<p class="font-body text-body-md text-on-surface-variant">
              Tekliflendirme, prototip onayları, kalite sertifikaları ve uluslararası lojistik süreçlerimiz hakkında en çok sorulan sorular.
            </p>
</div>
<div class="col-span-8">

<div class="flex flex-col gap-gutter-sm w-full" data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group">

@foreach ($faq as $item)
<details class="bg-surface border border-outline-variant rounded group" open="">
<summary class="flex items-center justify-between gap-gutter-md px-gutter-lg py-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface hover:bg-surface-container-low">
<span>{{ $item->title }}</span>
<span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant text-[20px] transition-transform duration-state-change group-open:rotate-180">expand_more</span>
</summary>
<div class="px-gutter-lg pb-gutter-md pt-2 border-t border-outline-variant">
<p class="font-body text-body-md text-on-surface-variant">{{ $item->summary }}</p>
</div>
</details>
@endforeach




</div>
</div>
</div>
</section>
@endif
    @include('themes.site.blocks', ['placement' => 'about'])
@endif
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

@if (SectorPortal::url('about'))
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif


@if ($navigation['expertise']['url'] ?? null)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $navigation['expertise']['url'] ?? null }}">Üretim Parkuru</a>
@endif


@if ($navigation['certificates']['url'] ?? null)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $navigation['certificates']['url'] ?? null }}">Kalite Belgeleri</a>
@endif


@if ($navigation['events_program']['url'] ?? null)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $navigation['events_program']['url'] ?? null }}">Fuar Takvimi</a>
@endif

</div>
<div class="md:col-span-3 flex flex-col gap-2">
<h3 class="font-label text-label-md text-inverse-on-surface">Ürün Grupları</h3>
<span class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface">CNC İş Mili Üniteleri</span>
<span class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface">Hidrolik Manifold Blokları</span>
<span class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface">Planeter Dişli & Şaftlar</span>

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
<span class="font-body text-body-md text-inverse-on-surface-muted">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Nilüfer OSB, Bursa / Türkiye
@endif
</span>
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
