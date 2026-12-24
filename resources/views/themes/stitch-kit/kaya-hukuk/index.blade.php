@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<header class="sticky top-0 z-40 bg-surface border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-gutter-lg h-20 flex items-center justify-between gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-3 shrink-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<svg aria-hidden="true" class="shrink-0" fill="none" height="36" viewbox="0 0 36 36" width="36">
<rect fill="#111D2E" height="36" rx="4" width="36"></rect>
<path d="M11 10V26M11 18L19 10M14.5 14.5L20.5 26" stroke="#FDFDFB" stroke-linecap="square" stroke-width="1.75"></path>
<path d="M25 10V26" stroke="#8B6B3D" stroke-linecap="square" stroke-width="1.75"></path>
</svg>
<div class="flex flex-col">
<span class="font-headline text-title-lg text-on-surface leading-tight">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Hukuk ve Danışmanlık</span>
</div>

@endif
</a>
@endif

<nav aria-label="Ana gezinme" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['expertise']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="{{ $navigation['expertise']['url'] ?? null }}">Uzmanlık Alanları</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="{{ $navigation['people']['url'] ?? null }}">Ekibimiz</a>
@endif


@if ($navigation['articles']['url'] ?? null)
<a class="font-label text-label-lg text-secondary transition-colors duration-state-change" href="{{ $navigation['articles']['url'] ?? null }}">Yayınlar & Mevzuat</a>
@endif


@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-gutter-sm shrink-0">
<span class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded border border-primary text-primary bg-surface hover:bg-primary hover:text-on-primary transition-colors duration-state-change" data-component-id="button-accent" data-component-type="button" data-component-variant="secondary">
<span class="font-label text-label-lg">Görüşme Talep Et</span>
</span>
</div>
</div>
</header>
<main class="flex-1">

<section class="bg-surface-container border-b border-outline-variant py-14">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-sm">
<span class="font-label text-label-md text-on-secondary-container uppercase tracking-wider">Hukuki Değerlendirmeler</span>
<h1 class="font-headline text-display-lg text-on-surface text-balance">{{ $module === 'articles' ? 'Yayınlar ve Mevzuat Notları' : $title }}</h1>
<p class="font-body text-body-lg text-on-surface-variant max-w-2xl text-pretty">{{ $module === 'articles' ? 'Güncel Resmî Gazete düzenlemeleri, Yargıtay içtihatları ve sektörel hukuk bültenlerimiz.' : $siteName }}</p>
</div>
</section>

<section class="py-section bg-surface">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">

<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">

<div aria-label="Kategori filtreleri" class="flex flex-wrap items-center gap-2" role="group">
<span class="px-3.5 py-1.5 rounded bg-primary text-on-primary font-label text-label-md cursor-pointer">Tümü</span>
<span class="px-3.5 py-1.5 rounded border border-outline-variant bg-surface text-on-surface hover:border-secondary font-label text-label-md cursor-pointer">Şirketler Hukuku</span>
<span class="px-3.5 py-1.5 rounded border border-outline-variant bg-surface text-on-surface hover:border-secondary font-label text-label-md cursor-pointer">İş Hukuku</span>
<span class="px-3.5 py-1.5 rounded border border-outline-variant bg-surface text-on-surface hover:border-secondary font-label text-label-md cursor-pointer">Sözleşmeler</span>
<span class="px-3.5 py-1.5 rounded border border-outline-variant bg-surface text-on-surface hover:border-secondary font-label text-label-md cursor-pointer">Gayrimenkul</span>
<span class="px-3.5 py-1.5 rounded border border-outline-variant bg-surface text-on-surface hover:border-secondary font-label text-label-md cursor-pointer">Vergi & İdare</span>
</div>

</div>


@include('themes.stitch-kit.filters')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows0 = $records->getCollection())

@if ($item = $rows0->values()->get(0))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-sm flex-1">
<div class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-secondary">Şirketler Hukuku · 18 Aralık 2026</span>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="font-label text-label-md text-primary hover:text-secondary pt-2" href="{{ $detailUrl($item) }}">Devamını Oku →</a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-sm flex-1">
<div class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-secondary">Sözleşmeler · 11 Aralık 2026</span>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="font-label text-label-md text-primary hover:text-secondary pt-2" href="{{ $detailUrl($item) }}">Devamını Oku →</a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-sm flex-1">
<div class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-secondary">Gayrimenkul · 02 Aralık 2026</span>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="font-label text-label-md text-primary hover:text-secondary pt-2" href="{{ $detailUrl($item) }}">Devamını Oku →</a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(3))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-sm flex-1">
<div class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-secondary">İş Hukuku · 24 Kasım 2026</span>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-sm text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="font-label text-label-md text-primary hover:text-secondary pt-2" href="{{ $detailUrl($item) }}">Devamını Oku →</a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(4))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-sm flex-1">
<div class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-secondary">Vergi & İdare · 15 Kasım 2026</span>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="font-label text-label-md text-primary hover:text-secondary pt-2" href="{{ $detailUrl($item) }}">Devamını Oku →</a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(5))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-sm flex-1">
<div class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-secondary">Şirketler Hukuku · 04 Kasım 2026</span>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="font-label text-label-md text-primary hover:text-secondary pt-2" href="{{ $detailUrl($item) }}">Devamını Oku →</a>
</div>
</article>
@endif

@foreach ($rows0->slice(6) as $item)
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col justify-between gap-gutter-sm flex-1">
<div class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-secondary">Şirketler Hukuku · 04 Kasım 2026</span>
<h2 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="font-label text-label-md text-primary hover:text-secondary pt-2" href="{{ $detailUrl($item) }}">Devamını Oku →</a>
</div>
</article>
@endforeach

</div>
@include('themes.stitch-kit.pagination')


<div class="bg-surface-container-low border border-dashed border-outline-variant rounded p-gutter-lg flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
<div class="flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[24px] text-secondary">info</span>
<div>
<p class="font-title text-title-sm text-on-surface">Aramanızla eşleşen içerik bulunamadı.</p>
<p class="font-body text-body-sm text-on-surface-variant">MoonPik CMS boş arama durumu örneği — filtreleri temizleyerek tüm yayınlara dönebilirsiniz.</p>
</div>
</div>
<span class="px-4 py-2 rounded border border-primary text-primary font-label text-label-md hover:bg-primary hover:text-on-primary transition-colors duration-state-change cursor-pointer">
              Filtreleri Sıfırla
            </span>
</div>


</div>
</section>
</main>

<footer class="bg-primary text-on-primary border-t border-primary-container">
<div class="max-w-7xl mx-auto px-gutter-lg py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-on-primary">{{ $siteName }}</span>
<p class="font-body text-body-sm text-on-primary-container">İstanbul Barosu’na kayıtlı bağımsız avukatlık ve hukuki danışmanlık ortaklığı. MoonPik CMS Kurumsal Klasik şablonu.</p>
</div>
<div class="flex flex-col gap-2">
<h3 class="font-label text-label-md text-secondary-container uppercase tracking-wider mb-1">Uzmanlık Alanları</h3>
<span class="font-body text-body-sm text-on-primary-container hover:text-on-primary">Şirketler Hukuku</span>
<span class="font-body text-body-sm text-on-primary-container hover:text-on-primary">İş Hukuku</span>
<span class="font-body text-body-sm text-on-primary-container hover:text-on-primary">Gayrimenkul Hukuku</span>
<span class="font-body text-body-sm text-on-primary-container hover:text-on-primary">Sözleşmeler & Tahkim</span>
</div>
<div class="flex flex-col gap-2">
<h3 class="font-label text-label-md text-secondary-container uppercase tracking-wider mb-1">Kurumsal</h3>

@if (SectorPortal::url('about'))
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="{{ $navigation['people']['url'] ?? null }}">Ekibimiz</a>
@endif


@if ($navigation['articles']['url'] ?? null)
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="{{ $navigation['articles']['url'] ?? null }}">Yayınlar & Mevzuat</a>
@endif

<span class="font-body text-body-sm text-on-primary-container hover:text-on-primary">KVKK Aydınlatma Metni</span>
</div>
<div class="flex flex-col gap-2">
<h3 class="font-label text-label-md text-secondary-container uppercase tracking-wider mb-1">İletişim</h3>
<p class="font-body text-body-sm text-on-primary-container">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Büyükdere Cad. No: 185, Levent, Beşiktaş / İstanbul
@endif
</p>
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
