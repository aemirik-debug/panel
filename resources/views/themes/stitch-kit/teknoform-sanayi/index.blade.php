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
<a class="font-label text-label-lg text-primary border-b-2 border-primary py-1" href="{{ $navigation['supplies']['url'] ?? null }}">Ürünler</a>
@endif


@if ($navigation['expertise']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['expertise']['url'] ?? null }}">Üretim Kapasitesi</a>
@endif


@if ($navigation['certificates']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['certificates']['url'] ?? null }}">Kalite & Belgeler</a>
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

<section class="bg-surface-container-low border-b border-outline-variant py-section-sm">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-sm">
<span class="font-mono text-mono-sm text-primary">VİTRİN KATALOG • 2027</span>
<h1 class="font-headline text-display-lg text-on-surface">{{ $module === 'supplies' ? 'Ürünler ve Referans Projeler' : $title }}</h1>
<p class="font-body text-body-lg text-on-surface-variant max-w-prose">{{ $module === 'supplies' ? 'Tüm standart CNC komponentleri, hidrolik manifold blokları ve özel OEM imalat projelerimizi teknik kodlara göre filtreleyin.' : $siteName }}</p>
</div>
</section>

<section class="bg-surface py-section">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">

<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">

<div aria-label="Kategori Filtresi" class="flex flex-wrap items-center gap-gutter-sm" role="tablist">
<span class="px-3.5 py-2 rounded bg-primary text-on-primary font-label text-label-md">Tümü</span>
<span class="px-3.5 py-2 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">CNC İşleme</span>
<span class="px-3.5 py-2 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">Hidrolik Bloklar</span>
<span class="px-3.5 py-2 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">Dişli & Redüktör</span>
<span class="px-3.5 py-2 rounded bg-surface border border-outline-variant text-on-surface font-label text-label-md hover:border-primary">Özel OEM</span>
</div>

</div>


@include('themes.stitch-kit.filters')
<div class="grid grid-cols-3 gap-gutter-lg items-stretch">


@php($rows0 = $records->getCollection())

@if ($item = $rows0->values()->get(0))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary" data-kit-record="">
<div>
<div class="p-gutter-md border-b border-outline-variant">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm">TF-CNC-500X</span>
<span class="font-label text-label-sm text-on-surface-variant">CNC İşleme</span>
</div>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 px-3 py-2 rounded border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:border-primary" href="{{ $detailUrl($item) }}">Teknik PDF</a>
<a class="flex-1 px-3 py-2 rounded bg-primary font-label text-label-md text-on-primary hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">Teklif İste</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary" data-kit-record="">
<div>
<div class="p-gutter-md border-b border-outline-variant">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm">TF-HYD-240</span>
<span class="font-label text-label-sm text-on-surface-variant">Hidrolik Bloklar</span>
</div>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 px-3 py-2 rounded border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:border-primary" href="{{ $detailUrl($item) }}">Teknik PDF</a>
<a class="flex-1 px-3 py-2 rounded bg-primary font-label text-label-md text-on-primary hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">Teklif İste</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary" data-kit-record="">
<div>
<div class="p-gutter-md border-b border-outline-variant">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm">TF-RED-880</span>
<span class="font-label text-label-sm text-on-surface-variant">Dişli & Redüktör</span>
</div>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 px-3 py-2 rounded border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:border-primary" href="{{ $detailUrl($item) }}">Teknik PDF</a>
<a class="flex-1 px-3 py-2 rounded bg-primary font-label text-label-md text-on-primary hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">Teklif İste</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(3))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary" data-kit-record="">
<div>
<div class="p-gutter-md border-b border-outline-variant">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm">TF-OEM-910</span>
<span class="font-label text-label-sm text-on-surface-variant">Özel OEM</span>
</div>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 px-3 py-2 rounded border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:border-primary" href="{{ $detailUrl($item) }}">Teknik PDF</a>
<a class="flex-1 px-3 py-2 rounded bg-primary font-label text-label-md text-on-primary hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">Teklif İste</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(4))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary" data-kit-record="">
<div>
<div class="p-gutter-md border-b border-outline-variant">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm">TF-CNC-320</span>
<span class="font-label text-label-sm text-on-surface-variant">CNC İşleme</span>
</div>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 px-3 py-2 rounded border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:border-primary" href="{{ $detailUrl($item) }}">Teknik PDF</a>
<a class="flex-1 px-3 py-2 rounded bg-primary font-label text-label-md text-on-primary hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">Teklif İste</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(5))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary" data-kit-record="">
<div>
<div class="p-gutter-md border-b border-outline-variant">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm">TF-HYD-410</span>
<span class="font-label text-label-sm text-on-surface-variant">Hidrolik Bloklar</span>
</div>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 px-3 py-2 rounded border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:border-primary" href="{{ $detailUrl($item) }}">Teknik PDF</a>
<a class="flex-1 px-3 py-2 rounded bg-primary font-label text-label-md text-on-primary hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">Teklif İste</a>
</footer>
</article>
@endif

@foreach ($rows0->slice(6) as $item)
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between h-full hover:border-primary" data-kit-record="">
<div>
<div class="p-gutter-md border-b border-outline-variant">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-mono text-mono-sm text-primary bg-primary-container px-2 py-0.5 rounded-sm">TF-HYD-410</span>
<span class="font-label text-label-sm text-on-surface-variant">Hidrolik Bloklar</span>
</div>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-surface-container-low border-t border-outline-variant flex items-center gap-gutter-sm">
<a class="flex-1 px-3 py-2 rounded border border-outline-variant bg-surface font-label text-label-md text-on-surface hover:border-primary" href="{{ $detailUrl($item) }}">Teknik PDF</a>
<a class="flex-1 px-3 py-2 rounded bg-primary font-label text-label-md text-on-primary hover:bg-on-primary-container" href="{{ $detailUrl($item) }}">Teklif İste</a>
</footer>
</article>
@endforeach

</div>
@include('themes.stitch-kit.pagination')


<div class="bg-surface-container-low border border-outline-variant rounded px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant text-[20px]">info</span>
<span class="font-body text-body-md text-on-surface-variant">Boş arama durumu mesajı (CMS Şablon Önizlemesi): <strong class="font-label text-on-surface">"Aramanızla eşleşen içerik bulunamadı."</strong></span>
</div>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">6 / 24 Ürün Gösteriliyor</span>
</div>


</div>
</section>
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
