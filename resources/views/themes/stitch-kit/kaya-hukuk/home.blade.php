@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<header class="sticky top-0 z-40 bg-surface border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-gutter-lg h-20 flex items-center justify-between gap-gutter-lg">
<a class="flex items-center gap-3 shrink-0" href="#top">
<svg aria-hidden="true" class="shrink-0" fill="none" height="36" viewbox="0 0 36 36" width="36">
<rect fill="#111D2E" height="36" rx="4" width="36"></rect>
<path d="M11 10V26M11 18L19 10M14.5 14.5L20.5 26" stroke="#FDFDFB" stroke-linecap="square" stroke-width="1.75"></path>
<path d="M25 10V26" stroke="#8B6B3D" stroke-linecap="square" stroke-width="1.75"></path>
</svg>
<div class="flex flex-col">
<span class="font-headline text-title-lg text-on-surface leading-tight">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Hukuk ve Danışmanlık</span>
</div>
</a>
<nav aria-label="Ana gezinme" class="hidden lg:flex items-center gap-gutter-lg">
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="#uzmanlik-alanlari">Uzmanlık Alanları</a>
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="#ekibimiz">Ekibimiz</a>
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="#yayinlar">Yayınlar & Mevzuat</a>
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="#hakkimizda">Hakkımızda</a>
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="#iletisim">İletişim</a>
</nav>
<div class="flex items-center gap-gutter-sm shrink-0">

<a class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded border border-primary text-primary bg-surface hover:bg-primary hover:text-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-state-change" data-component-id="button-accent" data-component-type="button" data-component-variant="secondary" href="#iletisim">
<span class="font-label text-label-lg">Görüşme Talep Et</span>
</a>
</div>
</div>
</header>
<main class="flex-1" id="top">

<section class="relative bg-primary overflow-hidden">
<img alt="{{ $siteName }} Hukuk ve Danışmanlık Merkez Ofisi" class="absolute inset-0 w-full h-full object-cover opacity-35" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/kaya-hukuk/2d9abb46142709.webp') }}"/>
<div class="relative z-10 max-w-7xl mx-auto px-gutter-lg py-24 lg:py-32">
<div class="max-w-3xl flex flex-col gap-gutter-lg">
<div class="inline-flex items-center gap-2 border-l-2 border-secondary pl-3">
<span class="font-label text-label-md text-secondary-container uppercase tracking-wider">Kurumsal Hukuk & Stratejik Danışmanlık</span>
</div>
<h1 class="font-headline text-display-lg text-on-primary text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-lg text-on-primary-container max-w-prose text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-wrap items-center gap-gutter-md pt-2">

<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded bg-secondary text-on-secondary hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-on-primary transition-opacity duration-state-change" data-component-id="button-accent" data-component-type="button" data-component-variant="secondary" href="#iletisim">
<span class="font-label text-label-lg">Danışmanlık Al</span>
</a>

<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded border border-on-primary-container text-on-primary bg-primary/60 hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-state-change" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" href="#uzmanlik-alanlari">
<span class="font-label text-label-lg">Uzmanlık Alanlarımız</span>
</a>
</div>
</div>
</div>
</section>


@if (isset($navigation['expertise']) && $sectionRows('expertise')->isNotEmpty())
<section class="bg-surface py-section border-b border-outline-variant" id="uzmanlik-alanlari">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md border-b border-outline-variant pb-gutter-lg">
<div class="flex flex-col gap-2 max-w-2xl">
<span class="font-label text-label-md text-secondary uppercase tracking-wider">Faaliyet Alanları</span>
<h2 class="font-headline text-headline-lg text-on-surface text-balance">Uzmanlık Alanlarımız</h2>
</div>
<p class="font-body text-body-md text-on-surface-variant max-w-md text-pretty">
              Her biri alanında uzman ortaklarımız liderliğinde altı temel hukuk disiplininde bütüncül danışmanlık sağlıyoruz.
            </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('expertise'))

@if ($item = $rows0->values()->get(0))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">01</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">02</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">03</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif


@if ($item = $rows0->values()->get(3))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">04</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif


@if ($item = $rows0->values()->get(4))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">05</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif


@if ($item = $rows0->values()->get(5))
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">06</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endif

@foreach ($rows0->slice(6) as $item)
<a class="group h-full bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-secondary transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-secondary tabular-nums">06</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-secondary transition-colors duration-state-change">arrow_forward</span>
</div>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary transition-colors duration-state-change">Detaylı İncele</span>
</a>
@endforeach

</div>
</div>
</section>
@endif


<section class="bg-surface-container py-section border-b border-outline-variant" id="hakkimizda">
<div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
<div class="lg:col-span-6 flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-2">
<span class="font-label text-label-md text-on-secondary-container uppercase tracking-wider">Kurumsal Kültür</span>
<h2 class="font-headline text-headline-lg text-on-surface text-balance">Yaklaşımımız</h2>
</div>
<p class="font-body text-body-lg text-on-surface-variant text-pretty">
              Kaya & Ortakları olarak hukuki uyuşmazlıkları yalnızca ortaya çıktıktan sonra çözmeyi değil, ticari karar alma aşamasında riskleri öngörerek müvekkillerimize güvenli bir hareket alanı sağlamayı ilke ediniyoruz.
            </p>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-2 border-t border-outline-variant">
<div class="flex flex-col gap-1">
<span class="font-headline text-headline-md text-primary tabular-nums">25+ Yıl</span>
<span class="font-body text-body-sm text-on-surface-variant">Kurumsal Hukuk Tecrübesi</span>
</div>
<div class="flex flex-col gap-1">
<span class="font-headline text-headline-md text-primary tabular-nums">340+</span>
<span class="font-body text-body-sm text-on-surface-variant">Aktif Kurumsal Müvekkil</span>
</div>
<div class="flex flex-col gap-1">
<span class="font-headline text-headline-md text-primary tabular-nums">3 Dil</span>
<span class="font-body text-body-sm text-on-surface-variant">TR, EN ve DE Hukuki Temsil</span>
</div>
</div>
<div class="flex flex-col gap-gutter-sm">
<div class="flex items-start gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary mt-0.5">verified</span>
<p class="font-body text-body-md text-on-surface">
<strong class="font-bold">Önleyici Hukuk Disiplini:</strong> Sözleşme ve uyum denetimleriyle uyuşmazlık maliyetlerini en aza indiririz.
                </p>
</div>
<div class="flex items-start gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary mt-0.5">balance</span>
<p class="font-body text-body-md text-on-surface">
<strong class="font-bold">Doğrudan Ortak Katılımı:</strong> Her dosya, ilgili uzmanlık alanından sorumlu ortağın gözetiminde yürütülür.
                </p>
</div>
</div>
</div>
<div class="lg:col-span-6">
<div class="rounded overflow-hidden border border-outline-variant bg-surface">
<img alt="{{ $siteName }} Yönetim Kurulu ve Müvekkil Toplantı Salonu" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/kaya-hukuk/f6de22fcaf2ff0.webp') }}"/>
</div>
</div>
</div>
</section>


@if (isset($navigation['people']) && $sectionRows('people')->isNotEmpty())
<section class="bg-surface py-section border-b border-outline-variant" id="ekibimiz">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-2">
<span class="font-label text-label-md text-secondary uppercase tracking-wider">Yönetici Ortaklar</span>
<h2 class="font-headline text-headline-lg text-on-surface text-balance">Ekibimiz</h2>
</div>
<p class="font-body text-body-md text-on-surface-variant max-w-md text-pretty">
              İstanbul Barosu’na kayıtlı, ulusal ve uluslararası projelerde görev almış kıdemli hukuk kadromuz.
            </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">


@php($rows1 = $sectionRows('people'))

@if ($item = $rows1->values()->get(0))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-[3/4] bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-md flex-1">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Kurucu Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Profili İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
@endif



@if ($item = $rows1->values()->get(1))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-[3/4] bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-md flex-1">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Yönetici Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Profili İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
@endif



@if ($item = $rows1->values()->get(2))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-[3/4] bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-md flex-1">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Profili İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
@endif

@foreach ($rows1->slice(3) as $item)
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-[3/4] bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-md flex-1">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1.5 font-label text-label-lg text-primary hover:text-secondary transition-colors duration-state-change" href="{{ $detailUrl($item) }}">
<span>Profili İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</article>
@endforeach

</div>
</div>
</section>
@endif



@if (isset($navigation['articles']) && $sectionRows('articles')->isNotEmpty())
<section class="bg-surface-container py-section border-b border-outline-variant" id="yayinlar">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-2">
<span class="font-label text-label-md text-on-secondary-container uppercase tracking-wider">Bilgi Bankası</span>
<h2 class="font-headline text-headline-lg text-on-surface text-balance">Yayınlar, Mevzuat Notları & Sık Sorulan Sorular</h2>
</div>

@if ($navigation['articles']['url'] ?? null)
<a class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1.5 transition-colors duration-state-change" href="{{ $navigation['articles']['url'] ?? null }}">
<span>Tüm Yayınları Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
@endif

</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows2 = $sectionRows('articles'))

@if ($item = $rows2->values()->get(0))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container-high overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<span class="font-label text-label-md text-secondary">Şirketler Hukuku · 18 Aralık 2026</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(1))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container-high overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<span class="font-label text-label-md text-secondary">Sözleşmeler · 11 Aralık 2026</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(2))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container-high overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<span class="font-label text-label-md text-secondary">Gayrimenkul · 02 Aralık 2026</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows2->slice(3) as $item)
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container-high overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<span class="font-label text-label-md text-secondary">Gayrimenkul · 02 Aralık 2026</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>

<div class="bg-surface border border-outline-variant rounded p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
<h3 class="font-headline text-headline-sm text-on-surface">Sık Sorulan Sorular</h3>

<div class="flex flex-col divide-y divide-outline-variant border border-outline-variant rounded bg-surface overflow-hidden px-gutter-md" data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group">
<details class="group" open="">
<summary class="flex items-center justify-between gap-gutter-md py-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface">
<span>Kurumsal hukuk danışmanlığı hizmeti hangi kapsamlarda sunulmaktadır?</span>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary group-open:rotate-180 transition-transform duration-state-change">expand_more</span>
</summary>
<div class="pb-gutter-md">
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Şirketinizin günlük ticari faaliyetleri için sürekli aylık danışmanlık (retainer) modelinin yanı sıra birleşme, devralma veya dava süreçlerine özel proje bazlı hukuki destek sunmaktayız.
                  </p>
</div>
</details>
<details class="group">
<summary class="flex items-center justify-between gap-gutter-md py-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface">
<span>İlk görüşme ve ön değerlendirme süreci nasıl işlemektedir?</span>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary group-open:rotate-180 transition-transform duration-state-change">expand_more</span>
</summary>
<div class="pb-gutter-md">
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Danışmanlık talebiniz ulaştıktan sonra en geç 1 iş günü içinde ilgili alan ortağımız tarafından dönüş yapılır ve İstanbul ofisimizde veya çevrimiçi ortamda gizlilik esaslı ön görüşme gerçekleştirilir.
                  </p>
</div>
</details>
<details class="group">
<summary class="flex items-center justify-between gap-gutter-md py-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface">
<span>Yurt dışı bağlantılı sözleşme ve tahkim süreçlerini yürütüyor musunuz?</span>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary group-open:rotate-180 transition-transform duration-state-change">expand_more</span>
</summary>
<div class="pb-gutter-md">
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Evet. ICC, ISTAC ve UNCITRAL tahkim kurallarına tabi uluslararası uyuşmazlıklarda ve sınır ötesi sözleşmelerde Türkçe, İngilizce ve Almanca temsil sağlıyoruz.
                  </p>
</div>
</details>
</div>
</div>
</div>
</section>
@endif


<section class="bg-surface py-section" id="iletisim">
<div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
<div class="lg:col-span-5 flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-2">
<span class="font-label text-label-md text-secondary uppercase tracking-wider">İletişim & Randevu</span>
<h2 class="font-headline text-headline-lg text-on-surface text-balance">Danışmanlık Talebi</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                Hukuki değerlendirme veya kurumsal görüşme talebiniz için formu doldurabilirsiniz.
              </p>
</div>
<div class="bg-surface-container border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
<div class="flex items-start gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary mt-0.5">location_on</span>
<div>
<h3 class="font-title text-title-sm text-on-surface">İstanbul Merkez Ofis</h3>
<p class="font-body text-body-sm text-on-surface-variant">Büyükdere Cad. No: 185, Kat: 14, Levent, 34394 Beşiktaş / İstanbul</p>
</div>
</div>
<div class="flex items-start gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary mt-0.5">call</span>
<div>
<h3 class="font-title text-title-sm text-on-surface">Telefon & E-posta</h3>
<p class="font-body text-body-sm text-on-surface-variant tabular-nums">
@if ($settings?->email){{ $settings->email }}@endif
</p>
</div>
</div>

<div class="h-44 rounded border border-outline-variant bg-surface-container-high flex flex-col items-center justify-center gap-2 text-on-surface-variant">
<span aria-hidden="true" class="material-symbols-outlined text-[28px] text-primary">map</span>
<span class="font-label text-label-md text-on-surface">Levent İş Merkezi · Harita Konumu</span>
<span class="font-body text-body-sm text-on-surface-variant">M2 Levent Metro Çıkışı (2 dk yürüme)</span>
</div>
</div>
</div>
<div class="lg:col-span-7">

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="bg-surface-container-low border border-outline-variant rounded p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Firma / Kurum</span>
<input autocomplete="organization" class="w-full rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="company" type="text" value="{{ old('company') }}"/>
</label>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">İletişim (Telefon veya E-posta)</span>
<input autocomplete="tel" class="w-full rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Konu</span>
<select class="w-full rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary" name="interest">
<option value="">Şirketler Hukuku</option>
<option value="İş Hukuku">İş Hukuku</option>
<option value="Gayrimenkul Hukuku">Gayrimenkul Hukuku</option>
<option value="Sözleşmeler Hukuku">Sözleşmeler Hukuku</option>
<option value="Vergi & İdare Hukuku">Vergi & İdare Hukuku</option>
<option value="Fikri Mülkiyet Hukuku">Fikri Mülkiyet Hukuku</option>
</select>
</label>
</div>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Kısa Açıklama</span>
<textarea class="w-full rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary" maxlength="3500" name="message" rows="4">{{ old('message') }}</textarea>
</label>
<div class="pt-2">

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3 rounded bg-primary text-on-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-state-change cursor-pointer" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span class="font-label text-label-lg">Görüşme Talebini Gönder</span>
</button>
</div>
</form>
@endif

</div>
</div>
</section>

@include('themes.stitch-kit.more-modules')
</main>

<footer class="bg-primary text-on-primary border-t border-primary-container">
<div class="max-w-7xl mx-auto px-gutter-lg py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-on-primary">{{ $siteName }}</span>
<p class="font-body text-body-sm text-on-primary-container text-pretty">
            İstanbul Barosu’na kayıtlı bağımsız avukatlık ve hukuki danışmanlık ortaklığı. MoonPik CMS Kurumsal Klasik şablonu.
          </p>
</div>
<div class="flex flex-col gap-2">
<h3 class="font-label text-label-md text-secondary-container uppercase tracking-wider mb-1">Uzmanlık Alanları</h3>
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="#uzmanlik-alanlari">Şirketler Hukuku</a>
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="#uzmanlik-alanlari">İş Hukuku</a>
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="#uzmanlik-alanlari">Gayrimenkul Hukuku</a>
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="#uzmanlik-alanlari">Sözleşmeler & Tahkim</a>
</div>
<div class="flex flex-col gap-2">
<h3 class="font-label text-label-md text-secondary-container uppercase tracking-wider mb-1">Kurumsal</h3>
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="#hakkimizda">Hakkımızda</a>
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="#ekibimiz">Ekibimiz</a>
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="#yayinlar">Yayınlar & Mevzuat</a>
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="#iletisim">KVKK Aydınlatma Metni</a>
</div>
<div class="flex flex-col gap-2">
<h3 class="font-label text-label-md text-secondary-container uppercase tracking-wider mb-1">İletişim</h3>
<p class="font-body text-body-sm text-on-primary-container">Büyükdere Cad. No: 185, Levent, Beşiktaş / İstanbul</p>
<p class="font-body text-body-sm text-on-primary-container tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</p>
<p class="font-body text-body-sm text-on-primary-container">
@if ($settings?->email){{ $settings->email }}@endif
</p>
</div>
</div>
<div class="border-t border-primary-container">
<div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
<span class="font-body text-body-sm text-on-primary-container">© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span class="font-label text-label-sm text-on-primary-container">Pazartesi – Cuma · 09:00 – 18:30</span>
</div>
</div>
</footer>
</div>
