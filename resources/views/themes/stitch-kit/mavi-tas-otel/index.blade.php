@use('App\Support\SectorPortal')
<header class="sticky top-0 z-50 bg-light-surface text-light-on-surface border-b border-light-outline-variant">
<div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-3 sm:gap-6">

@if (SectorPortal::url('home'))
<a class="flex flex-col leading-tight min-w-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="font-headline text-headline-sm tracking-tight">{{ $siteName }}</span>
<span class="font-body text-label-sm text-light-on-surface-variant truncate">Butik Otel & Restoran</span>

@endif
</a>
@endif

<nav aria-label="Ana Menü" class="hidden lg:flex items-center gap-7">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['rooms']['url'] ?? null)
<a class="font-body text-label-lg text-light-primary" href="{{ $navigation['rooms']['url'] ?? null }}">Odalar</a>
@endif


@if ($navigation['dining']['url'] ?? null)
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['dining']['url'] ?? null }}">Restoran & Menü</a>
@endif


@if ($navigation['tours']['url'] ?? null)
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['tours']['url'] ?? null }}">Deneyimler</a>
@endif


@if (SectorPortal::url('about'))
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Hakkımızda & SSS</a>
@endif


@if ($contactUrl)
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ $contactUrl }}">Konum & İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-2 sm:gap-4 shrink-0">
<div aria-label="Dil Seçimi" class="hidden sm:inline-flex items-center rounded border border-light-outline-variant p-0.5 text-label-sm" role="group">

@if ($english)
<a class="px-2.5 py-1 rounded-sm bg-light-primary text-light-on-primary font-body text-label-sm" href="{{ SectorPortal::url('home', language: 'tr') }}">TR</a>
@endif


@if ($english)
<a class="px-2.5 py-1 rounded-sm text-light-on-surface-variant font-body text-label-sm" href="{{ SectorPortal::url('home', language: 'en') }}">EN</a>
@endif

</div>

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:opacity-90 transition-opacity duration-state-change shrink-0" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span class="font-body text-label-lg whitespace-nowrap">Rezervasyon Talebi</span>
</a>
@endif

</div>
</div>
</header>
<main>

<section class="bg-light-surface-container-low border-b border-light-outline-variant py-14">
<div class="max-w-7xl mx-auto px-6 flex flex-col gap-3">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">MoonPik CMS Koleksiyon Listesi</span>
<h1 class="font-headline text-headline-lg text-light-on-surface">{{ $module === 'rooms' ? 'Odalar, Gastronomi & Deneyimler' : $title }}</h1>
<p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl text-pretty">{{ $module === 'rooms' ? 'Konaklama seçeneklerimizi, mevsimsel restoran etkinliklerimizi ve Ege koylarına uzanan özel rotalarımızı filtreleyerek keşfedin.' : $siteName }}</p>
</div>
</section>


@include('themes.stitch-kit.filters')


<section class="max-w-7xl mx-auto px-6 py-12">
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch" id="listing-grid">


@php($rows0 = $records->getCollection())

@if ($item = $rows0->values()->get(0))
<article class="listing-card flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-category="odalar" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Odalar & Süitler · 35 m²</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺9.400 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="listing-card flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-category="odalar" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Odalar & Süitler · 28 m²</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺7.200 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="listing-card flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-category="odalar" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Odalar & Süitler · 52 m²</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺14.800 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif



@if ($item = $rows0->values()->get(3))
<article class="listing-card flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-category="restoran" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Restoran & Menü · 6 Aşama</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺2.900 / kişi</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif



@if ($item = $rows0->values()->get(4))
<article class="listing-card flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-category="deneyim" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Deneyimler · Tam Gün</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺18.500 / grup</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif



@if ($item = $rows0->values()->get(5))
<article class="listing-card flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-category="deneyim" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Deneyimler · 2 Saat</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺1.450 / kişi</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif

@foreach ($rows0->slice(6) as $item)
<article class="listing-card flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-category="deneyim" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Deneyimler · 2 Saat</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺1.450 / kişi</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endforeach

</div>
@include('themes.stitch-kit.pagination')




<p class="mt-6 font-body text-label-sm text-light-on-surface-variant text-center">
        Not: Arama veya filtre sonucu boş döndüğünde sistem otomatik olarak “Aramanızla eşleşen içerik bulunamadı.” durumunu gösterir.
      </p>


</section>
</main>

<footer class="bg-light-inverse-surface text-light-inverse-on-surface py-16 border-t border-light-outline-variant mt-12">
<div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-light-inverse-on-surface/15">
<div class="md:col-span-5 flex flex-col gap-3">
<span class="font-headline text-headline-md">{{ $siteName }}</span>
<p class="font-body text-body-md text-light-inverse-on-surface/80 max-w-md">
          Ege'nin dinginliğinde zanaatkâr misafirperverlik, taş mimari ve mevsimsel gastronomi.
        </p>
</div>
<div class="md:col-span-3 flex flex-col gap-3">
<span class="font-body text-label-lg">Keşfet</span>
<ul class="flex flex-col gap-2 text-body-md text-light-inverse-on-surface/80">
<li>
@if ($navigation['rooms']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['rooms']['url'] ?? null }}">Odalar & Süitler</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Hakkımızda & SSS</a>
@endif
</li>
<li>
@if ($contactUrl)
<a class="hover:underline" href="{{ $contactUrl }}">İletişim & Teklif</a>
@endif
</li>
</ul>
</div>
<div class="md:col-span-4 flex flex-col gap-3">
<span class="font-body text-label-lg">İletişim</span>
<p class="font-body text-body-md text-light-inverse-on-surface/80">
@if ($settings?->email){{ $settings->email }}@endif
<br/>
@if ($settings?->phone){{ $settings->phone }}@endif
<br/>Alaçatı, Çeşme / İzmir
        </p>
</div>
</div>
<div class="max-w-7xl mx-auto px-6 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-label-sm text-light-inverse-on-surface/70">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Hospitality Şablonu</span>
</div>
</footer>
