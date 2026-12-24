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
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['rooms']['url'] ?? null }}">Odalar</a>
@endif


@if ($navigation['dining']['url'] ?? null)
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['dining']['url'] ?? null }}">Restoran & Menü</a>
@endif


@if ($navigation['tours']['url'] ?? null)
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['tours']['url'] ?? null }}">Deneyimler</a>
@endif


@if (SectorPortal::url('about'))
<a class="font-body text-label-lg text-light-primary" href="{{ SectorPortal::url('about') }}">Hakkımızda & SSS</a>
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
@if (isset($customPage))
    @include('themes.site.information')
@else


<section class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
<div class="lg:col-span-6 flex flex-col gap-6">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Hikayemiz & Mimari Miras</span>
<h1 class="font-headline text-headline-lg text-light-on-surface text-balance">{{ ($presentation['about_heading'] ?? null) ?: $page?->title ?: ($demo ? $kit['about_title'] : 'Hakkımızda') }}</h1>
@if ($page?->content)<div class="mp-site-prose mp-site-rich">{!! \Illuminate\Support\Str::sanitizeHtml($page->content) !!}</div>@endif

<p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $page?->excerpt ?: ($demo ? '2014 yılında aslına sadık kalınarak restore edilen 120 yıllık mavi taş konağımız, Alaçatı\'nın rüzgârını ve zeytinliklerin sessizliğini koruyarak misafirlerine ev sıcaklığında bir sığınak sunar.' : $heroIntro) }}</p>
<p class="font-body text-body-md text-light-on-surface-variant text-pretty">
          Sürdürülebilir yerel tarımı destekleyen mutfağımız ve yalnızca 18 odadan oluşan ölçeğimizle kalabalıktan uzak, nitelikli bir konaklama kültürü inşa ediyoruz.
        </p>
</div>
<div class="lg:col-span-6 overflow-hidden rounded border border-light-outline-variant">
<img alt="Butik otelin taş mimarisi" class="w-full aspect-[16/10] object-cover" decoding="async" loading="lazy" src="{{ ($page?->featured_image ? SectorPortal::image($page->featured_image, 960) : null) ?: asset('studio/sectors/kits/mavi-tas-otel/40cf4355367da6.webp') }}"/>
</div>
</section>


@if ($demo)
<section class="bg-light-surface-container-low border-y border-light-outline-variant py-12">
<div class="max-w-7xl mx-auto px-6 grid grid-cols-2 lg:grid-cols-4 gap-8">
<div class="flex flex-col gap-1">
<span class="font-headline text-headline-lg text-light-on-primary-container tabular-nums">18 Oda</span>
<span class="font-body text-label-lg text-light-on-surface">Butik Konaklama</span>
<span class="font-body text-body-md text-light-on-surface-variant">Özgün taş ve keten tasarım</span>
</div>
<div class="flex flex-col gap-1">
<span class="font-headline text-headline-lg text-light-on-primary-container tabular-nums">2014</span>
<span class="font-body text-label-lg text-light-on-surface">Kuruluş Yılı</span>
<span class="font-body text-body-md text-light-on-surface-variant">12 yıllık Ege misafirperverliği</span>
</div>
<div class="flex flex-col gap-1">
<span class="font-headline text-headline-lg text-light-on-primary-container tabular-nums">4.9 / 5</span>
<span class="font-body text-label-lg text-light-on-surface">Misafir Memnuniyeti</span>
<span class="font-body text-body-md text-light-on-surface-variant">640+ doğrulanmış değerlendirme</span>
</div>
<div class="flex flex-col gap-1">
<span class="font-headline text-headline-lg text-light-on-primary-container tabular-nums">%100</span>
<span class="font-body text-label-lg text-light-on-surface">Yerel Üretici</span>
<span class="font-body text-body-md text-light-on-surface-variant">Urla & Çeşme mevsimsel hasat</span>
</div>
</div>
</section>
@else
@include('themes.site.metrics')
@endif



@if (isset($navigation['people']) && $people->isNotEmpty())
<section class="max-w-7xl mx-auto px-6 py-16 border-b border-light-outline-variant">
<div class="flex flex-col gap-2 max-w-2xl mb-10">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Ekibimiz</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">Mavi Taş'ın Arkasındaki İsimler</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl">

@php($rows0 = $people)

@if ($item = $rows0->values()->get(0))
<article class="flex flex-col sm:flex-row gap-6 p-6 rounded bg-light-surface-container-low border border-light-outline-variant items-center relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-36 h-44 object-cover rounded shrink-0" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-2">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Genel Müdür & Ev Sahibi</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="flex flex-col sm:flex-row gap-6 p-6 rounded bg-light-surface-container-low border border-light-outline-variant items-center relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-36 h-44 object-cover rounded shrink-0" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-2">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Baş Şef</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows0->slice(2) as $item)
<article class="flex flex-col sm:flex-row gap-6 p-6 rounded bg-light-surface-container-low border border-light-outline-variant items-center relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-36 h-44 object-cover rounded shrink-0" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-2">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Baş Şef</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</section>
@endif



@if ($faq->isNotEmpty())
<section class="max-w-4xl mx-auto px-6 py-16">
<div class="flex flex-col gap-2 mb-10">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Bilmeniz Gerekenler</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">Sık Sorulan Sorular</h2>
</div>

<div class="divide-y divide-light-outline-variant border-y border-light-outline-variant" data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group">

@foreach ($faq as $item)
<details class="group py-5" open="">
<summary class="flex items-center justify-between gap-4 cursor-pointer list-none">
<span class="font-body text-title-md text-light-on-surface">{{ $item->title }}</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-primary transition-transform duration-state-change group-open:rotate-180">expand_more</span>
</summary>
<div class="pt-3 pr-8">
<p class="font-body text-body-md text-light-on-surface-variant">{{ $item->summary }}</p>
</div>
</details>
@endforeach




</div>
</section>
@endif
    @include('themes.site.blocks', ['placement' => 'about'])
@endif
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
