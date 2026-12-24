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
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="{{ $navigation['articles']['url'] ?? null }}">Yayınlar & Mevzuat</a>
@endif


@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-secondary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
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
@if (isset($customPage))
    @include('themes.site.information')
@else


<section class="bg-surface-container border-b border-outline-variant py-16">
<div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
<div class="lg:col-span-6 flex flex-col gap-gutter-md">
<span class="font-label text-label-md text-on-secondary-container uppercase tracking-wider">2001’den Bugüne Kurumsal Miras</span>
<h1 class="font-headline text-display-lg text-on-surface text-balance">{{ ($presentation['about_heading'] ?? null) ?: $page?->title ?: ($demo ? $kit['about_title'] : 'Hakkımızda') }}</h1>
@if ($page?->content)<div class="mp-site-prose mp-site-rich">{!! \Illuminate\Support\Str::sanitizeHtml($page->content) !!}</div>@endif

<p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $page?->excerpt ?: ($demo ? '2001 yılında İstanbul’da kurulan Kaya & Ortakları Hukuk ve Danışmanlık; sanayi, finans, enerji ve gayrimenkul sektörlerinde faaliyet gösteren lider kuruluşlara etik ilkelerden ödün vermeden hizmet sunmaktadır.' : $heroIntro) }}</p>
<p class="font-body text-body-md text-on-surface-variant text-pretty">
              Butik ortaklık yapımız sayesinde her müvekkilimize doğrudan sorumlu ortak düzeyinde erişim, hızlı karar alma ve uluslararası standartlarda sözleşme kalitesi garanti ediyoruz.
            </p>
</div>
<div class="lg:col-span-6">
<div class="rounded overflow-hidden border border-outline-variant bg-surface">
<img alt="{{ $siteName }} Kurumsal Toplantı Salonu" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ ($page?->featured_image ? SectorPortal::image($page->featured_image, 960) : null) ?: asset('studio/sectors/kits/kaya-hukuk/f6de22fcaf2ff0.webp') }}"/>
</div>
</div>
</div>
</section>


@if ($demo)
<section class="bg-primary text-on-primary py-12">
<div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
<div class="flex flex-col gap-1 border-l-2 border-secondary pl-4">
<span class="font-headline text-headline-lg text-on-primary tabular-nums">25+ Yıl</span>
<span class="font-body text-body-sm text-on-primary-container">Kesintisiz Avukatlık & Danışmanlık</span>
</div>
<div class="flex flex-col gap-1 border-l-2 border-secondary pl-4">
<span class="font-headline text-headline-lg text-on-primary tabular-nums">340+</span>
<span class="font-body text-body-sm text-on-primary-container">Sürekli Danışmanlık Verilen Kurum</span>
</div>
<div class="flex flex-col gap-1 border-l-2 border-secondary pl-4">
<span class="font-headline text-headline-lg text-on-primary tabular-nums">18 Uzman</span>
<span class="font-body text-body-sm text-on-primary-container">Ortak ve Kıdemli Avukat Kadrosu</span>
</div>
<div class="flex flex-col gap-1 border-l-2 border-secondary pl-4">
<span class="font-headline text-headline-lg text-on-primary tabular-nums">%96</span>
<span class="font-body text-body-sm text-on-primary-container">Uzlaşma ve Yargı Başarı Oranı</span>
</div>
</div>
</section>
@else
@include('themes.site.metrics')
@endif



@if (isset($navigation['people']) && $people->isNotEmpty())
<section class="py-section bg-surface border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-2">
<span class="font-label text-label-md text-secondary uppercase tracking-wider">Liderlik</span>
<h2 class="font-headline text-headline-lg text-on-surface">Yönetici Ortaklarımız</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows0 = $people)

@if ($item = $rows0->values()->get(0))
<article class="h-full bg-surface-container-low border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">
<div class="aspect-[3/4] overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Kurucu Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="h-full bg-surface-container-low border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">
<div class="aspect-[3/4] overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Yönetici Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant text-balance">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="h-full bg-surface-container-low border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">
<div class="aspect-[3/4] overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows0->slice(3) as $item)
<article class="h-full bg-surface-container-low border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">
<div class="aspect-[3/4] overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover object-top" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-1">
<span class="font-label text-label-md text-secondary">Ortak</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</div>
</section>
@endif



@if ($faq->isNotEmpty())
<section class="py-section bg-surface-container">
<div class="max-w-4xl mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-2 text-center">
<span class="font-label text-label-md text-on-secondary-container uppercase tracking-wider">Merak Edilenler</span>
<h2 class="font-headline text-headline-lg text-on-surface">Sık Sorulan Sorular</h2>
</div>
<div class="flex flex-col divide-y divide-outline-variant border border-outline-variant rounded bg-surface overflow-hidden" data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group">

@foreach ($faq as $item)
<details class="group" open="">
<summary class="flex items-center justify-between gap-gutter-md p-gutter-lg cursor-pointer list-none font-title text-title-md text-on-surface">
<span>{{ $item->title }}</span>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary group-open:rotate-180 transition-transform duration-state-change">expand_more</span>
</summary>
<div class="px-gutter-lg pb-gutter-lg">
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
