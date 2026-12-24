@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<div class="bg-graphite text-on-graphite border-b border-graphite-elevated">
<div class="max-w-7xl mx-auto px-gutter-lg py-2 flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-lg">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs text-body-sm text-on-graphite hover:text-dark-primary transition-colors duration-state-change tabular-nums" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-safety-orange">support_agent</span>
<span class="font-label text-label-sm uppercase">7/24 Çağrı Hattı:</span>
<span class="font-mono text-mono-md font-semibold">{{ $settings?->phone }}</span>
</a>
@endif

<span class="hidden md:inline-flex items-center gap-gutter-xs text-body-sm text-on-graphite-muted">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">mail</span>
<span>
@if ($settings?->email){{ $settings->email }}@endif
</span>
</span>
</div>
<div class="flex items-center gap-gutter-md text-body-sm text-on-graphite-muted">
<span class="inline-flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-safety-orange">location_on</span>
<span class="font-label text-label-sm uppercase text-on-graphite">Şubeler:</span>
<span>İstanbul (Gebze) • Ankara • İzmir • Mersin</span>
</span>
</div>
</div>
</div>
<header class="bg-light-surface-container-lowest border-b border-light-outline-variant sticky top-0 z-40">
<div class="max-w-7xl mx-auto px-gutter-lg h-20 flex items-center justify-between gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm shrink-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<div class="w-10 h-10 rounded bg-graphite flex items-center justify-center">
<svg aria-hidden="true" class="w-6 h-6 text-safety-orange" fill="none" stroke="currentColor" stroke-width="2.2" viewbox="0 0 24 24">
<path d="M3 17h13V6H3v11z"></path>
<path d="M16 10h4l2 3v4h-6v-7z"></path>
<circle cx="7" cy="17" fill="currentColor" r="2"></circle>
<circle cx="18" cy="17" fill="currentColor" r="2"></circle>
</svg>
</div>
<div class="flex flex-col">
<span class="font-headline text-headline-sm text-light-on-surface leading-none tracking-tight">{{ $siteName }}</span>
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Lojistik & Filo</span>
</div>

@endif
</a>
@endif

<nav aria-label="Ana Navigasyon" class="hidden lg:flex items-center gap-gutter-xl">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['rates']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['rates']['url'] ?? null }}">Hizmetler</a>
@endif


@if ($navigation['fleet']['url'] ?? null)
<a class="font-label text-label-lg text-light-primary" href="{{ $navigation['fleet']['url'] ?? null }}">Filo / Araçlar</a>
@endif


@if (SectorPortal::url('home'))
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ SectorPortal::url('home') }}">Hizmet Bölgeleri</a>
@endif


@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Kurumsal</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-gutter-md">

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Hızlı Teklif Al</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
@endif

</div>
</div>
</header>
<main class="flex-1">

<section class="bg-graphite text-on-graphite py-gutter-xl">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-sm">
<span class="font-label text-label-sm uppercase text-safety-orange">MoonPik CMS İçerik Arşivi</span>
<h1 class="font-display text-display-md text-on-graphite">{{ $module === 'fleet' ? 'Filo, Projeler & Duyurular' : $title }}</h1>
<p class="text-body-lg text-on-graphite-muted max-w-prose">{{ $module === 'fleet' ? 'Araç filomuzdaki tüm ticari modelleri, tamamladığımız kurumsal lojistik projelerini ve şirket duyurularını filtreleyerek inceleyin.' : $siteName }}</p>
</div>
</section>


@include('themes.stitch-kit.filters')


<section class="py-section">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch" id="listing-grid">

@php($rows0 = $records->getCollection())

@if ($item = $rows0->values()->get(0))
<article class="listing-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-cat="filo" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-tertiary">Filo & Araçlar</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">33 Palet</span>
<a class="font-label text-label-md text-light-primary hover:underline" href="{{ $detailUrl($item) }}">İncele →</a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="listing-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-cat="filo" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-tertiary">Filo & Araçlar</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">1.5 Ton</span>
<a class="font-label text-label-md text-light-primary hover:underline" href="{{ $detailUrl($item) }}">İncele →</a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="listing-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-cat="proje" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-primary">Projeler</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">%99.7 SLA</span>
<a class="font-label text-label-md text-light-primary hover:underline" href="{{ $detailUrl($item) }}">İncele →</a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(3))
<article class="listing-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-cat="duyuru" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Duyurular</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">18 Ara 2026</span>
<a class="font-label text-label-md text-light-primary hover:underline" href="{{ $detailUrl($item) }}">İncele →</a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(4))
<article class="listing-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-cat="proje" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-primary">Projeler</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">60 Araç</span>
<a class="font-label text-label-md text-light-primary hover:underline" href="{{ $detailUrl($item) }}">İncele →</a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(5))
<article class="listing-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-cat="duyuru" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Duyurular</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">22 Kas 2026</span>
<a class="font-label text-label-md text-light-primary hover:underline" href="{{ $detailUrl($item) }}">İncele →</a>
</footer>
</article>
@endif

@foreach ($rows0->slice(6) as $item)
<article class="listing-card h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col justify-between" data-cat="duyuru" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Duyurular</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<footer class="px-gutter-lg py-gutter-md bg-light-surface-container-low border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">22 Kas 2026</span>
<a class="font-label text-label-md text-light-primary hover:underline" href="{{ $detailUrl($item) }}">İncele →</a>
</footer>
</article>
@endforeach

</div>
@include('themes.stitch-kit.pagination')




<div class="flex flex-col sm:flex-row items-center justify-between gap-gutter-md pt-gutter-md border-t border-light-outline-variant">
<span class="text-body-sm text-light-on-surface-variant">Boş arama durumu: "Aramanızla eşleşen içerik bulunamadı."</span>

</div>
</div>
</section>
</main>

<footer class="bg-graphite text-on-graphite border-t border-graphite-elevated">
<div class="max-w-7xl mx-auto px-gutter-lg py-section grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<div class="w-9 h-9 rounded bg-safety-orange flex items-center justify-center text-on-safety-orange font-headline font-extrabold">A</div>
<span class="font-headline text-headline-sm text-on-graphite">ATLAS LOJİSTİK</span>
</div>
<p class="text-body-sm text-on-graphite-muted">250+ özmal araçlık modern filosu ve 81 il dağıtım ağıyla Türkiye'nin güvenilir kurumsal filo ve lojistik çözüm ortağı.</p>
</div>
<div class="flex flex-col gap-gutter-sm">
<h4 class="font-label text-label-sm uppercase text-safety-orange">Hizmetlerimiz</h4>

@if ($navigation['rates']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['rates']['url'] ?? null }}">Şehirler Arası Taşımacılık</a>
@endif


@if (SectorPortal::url('about'))
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ SectorPortal::url('about') }}">Kurumsal Filo Kiralama</a>
@endif


@if ($navigation['rates']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['rates']['url'] ?? null }}">Depolama & Dağıtım</a>
@endif


@if ($navigation['rates']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['rates']['url'] ?? null }}">7/24 Teknik Destek</a>
@endif

</div>
<div class="flex flex-col gap-gutter-sm">
<h4 class="font-label text-label-sm uppercase text-safety-orange">Kurumsal</h4>

@if (SectorPortal::url('about'))
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif


@if ($navigation['fleet']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['fleet']['url'] ?? null }}">Araç Filosu & Projeler</a>
@endif


@if (SectorPortal::url('about'))
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ SectorPortal::url('about') }}">Sık Sorulan Sorular</a>
@endif


@if ($contactUrl)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $contactUrl }}">KVKK Aydınlatma Metni</a>
@endif

</div>
<div class="flex flex-col gap-gutter-sm">
<h4 class="font-label text-label-sm uppercase text-safety-orange">7/24 İletişim</h4>
<span class="font-mono text-mono-md text-on-graphite tabular-nums">0850 309 42 10</span>
<span class="text-body-sm text-on-graphite-muted">
@if ($settings?->email){{ $settings->email }}@endif
</span>
<span class="text-body-sm text-on-graphite-muted">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
GOSB İhsan Dede Cad. No:114 Gebze / Kocaeli
@endif
</span>
</div>
</div>
<div class="border-t border-graphite-elevated">
<div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-body-sm text-on-graphite-muted">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Modüler Şablon Altyapısı</span>
</div>
</div>
</footer>
</div>
