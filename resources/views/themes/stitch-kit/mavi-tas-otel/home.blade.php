@use('App\Support\SectorPortal')
<header class="fixed top-0 inset-x-0 z-50 transition-colors duration-surface-enter bg-light-scrim/60 text-light-on-primary border-b border-light-on-primary/15" id="site-header">
<div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-3 sm:gap-6">

@if (SectorPortal::url('home'))
<a class="flex flex-col leading-tight min-w-0" href="{{ SectorPortal::url('home') }}">
<span class="font-headline text-headline-sm tracking-tight">{{ $siteName }}</span>
<span class="font-body text-label-sm opacity-85 truncate">Butik Otel & Restoran</span>
</a>
@endif

<nav aria-label="Ana Menü" class="hidden lg:flex items-center gap-7">
<a class="font-body text-label-lg hover:opacity-75 transition-opacity duration-state-change" href="#odalar">Odalar</a>
<a class="font-body text-label-lg hover:opacity-75 transition-opacity duration-state-change" href="#restoran">Restoran & Menü</a>
<a class="font-body text-label-lg hover:opacity-75 transition-opacity duration-state-change" href="#deneyimler">Deneyimler</a>
<a class="font-body text-label-lg hover:opacity-75 transition-opacity duration-state-change" href="#galeri">Galeri</a>
<a class="font-body text-label-lg hover:opacity-75 transition-opacity duration-state-change" href="#iletisim">Konum & İletişim</a>
</nav>
<div class="flex items-center gap-2 sm:gap-4 shrink-0">
<div aria-label="Dil Seçimi" class="hidden sm:inline-flex items-center rounded border border-current/25 p-0.5 text-label-sm" role="group">

@if ($english)
<a class="px-2.5 py-1 rounded-sm bg-light-primary text-light-on-primary font-body text-label-sm" href="{{ SectorPortal::url('home', language: 'tr') }}">TR</a>
@endif


@if ($english)
<a class="px-2.5 py-1 rounded-sm opacity-80 hover:opacity-100 font-body text-label-sm" href="{{ SectorPortal::url('home', language: 'en') }}">EN</a>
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

<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
<img alt="Ege Denizi manzaralı otel terası" class="absolute inset-0 w-full h-full object-cover" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/mavi-tas-otel/60c5a92c210bf8.webp') }}"/>
<div class="absolute inset-0 bg-gradient-to-b from-light-scrim/65 via-light-scrim/55 to-light-scrim/75"></div>
<div class="relative z-10 max-w-4xl mx-auto px-6 text-center text-light-on-primary pt-16 flex flex-col items-center gap-6">
<span class="font-body text-label-sm uppercase tracking-widest px-3.5 py-1.5 rounded-full border border-light-on-primary/35 bg-light-scrim/30">
          Alaçatı · Ege Kıyısı · 2027 Sezonu
        </span>
<h1 class="font-headline text-display-lg text-balance" data-component-id="typography-display" data-component-type="typography" data-component-variant="display">{{ $heroTitle }}</h1>
<p class="font-body text-body-lg text-light-on-primary/90 max-w-2xl text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-wrap items-center justify-center gap-4 pt-2">
<a class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded border border-light-on-primary bg-light-scrim/30 text-light-on-primary hover:bg-light-on-primary hover:text-light-on-surface transition-colors duration-state-change" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" href="#odalar">
<span class="font-body text-label-lg">Odaları Keşfet</span>
</a>

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-light-primary text-light-on-primary hover:opacity-90 transition-opacity duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span class="font-body text-label-lg">Rezervasyon İste</span>
</a>
@endif

</div>
</div>
</section>


@if (isset($navigation['rooms']) && $sectionRows('rooms')->isNotEmpty())
<section class="py-section-lg max-w-7xl mx-auto px-6" id="odalar">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-8 border-b border-light-outline-variant mb-12">
<div class="flex flex-col gap-2 max-w-2xl">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Konaklama Koleksiyonu</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">Odalarımız</h2>
<p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
            Doğal taş duvarlar, keten dokular ve gün ışığını içeri alan yüksek pencerelerle kurgulanmış dingin yaşam alanları.
          </p>
</div>

@if ($navigation['rooms']['url'] ?? null)
<a class="inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:underline shrink-0" href="{{ $navigation['rooms']['url'] ?? null }}">
<span>Tüm Odaları Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
@endif

</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">


@php($rows0 = $sectionRows('rooms'))

@if ($item = $rows0->values()->get(0))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="aspect-[4/3] w-full overflow-hidden bg-light-surface-container">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Deniz Manzaralı · 35 m² · 2 Kişilik</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺9.400 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Odayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="aspect-[4/3] w-full overflow-hidden bg-light-surface-container">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Bahçe Teraslı · 28 m² · 2 Kişilik</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺7.200 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Odayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="aspect-[4/3] w-full overflow-hidden bg-light-surface-container">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Özel Havuzlu · 52 m² · 3 Kişilik</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺14.800 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Odayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endif

@foreach ($rows0->slice(3) as $item)
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="aspect-[4/3] w-full overflow-hidden bg-light-surface-container">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-6 flex flex-col flex-1 gap-4">
<header class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Özel Havuzlu · 52 m² · 3 Kişilik</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ SectorPortal::copy($item, 'summary') }}</p>
<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4">
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">₺14.800 / gece</span>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Odayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</div>
</article>
@endforeach

</div>
</section>
@endif


<section class="py-section-lg bg-light-surface-container-low border-y border-light-outline-variant" id="restoran">
<div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
<div class="lg:col-span-6 overflow-hidden rounded border border-light-outline-variant">
<img alt="Zeytin ağaçları altında Mavi Taş Restoran akşam yemeği" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/mavi-tas-otel/754fada2eaff11.webp') }}"/>
</div>
<div class="lg:col-span-6 flex flex-col gap-6">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Topraktan Sofraya · Akşam Servisi</span>
<h2 class="font-headline text-headline-lg text-light-on-surface text-balance">Restoran & Lezzetler</h2>
<p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
            Urla ve Alaçatı çevresindeki küçük üreticilerden günlük olarak tedarik edilen otlar, erken hasat zeytinyağları ve odun ateşinde pişen Ege deniz ürünleri ile her mevsim yenilenen tadım menüsü.
          </p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-4 border-y border-light-outline-variant">
<div class="flex flex-col gap-1">
<span class="font-body text-title-md text-light-on-surface">Odun Ateşinde Levrek</span>
<span class="font-body text-body-md text-light-on-surface-variant">Rezene, kapari çiçeği ve limon kabuğu yağı ile</span>
</div>
<div class="flex flex-col gap-1">
<span class="font-body text-title-md text-light-on-surface">Közde Enginar Kalbi</span>
<span class="font-body text-body-md text-light-on-surface-variant">Keçi tulumu kreması ve taze kekik eşliğinde</span>
</div>
</div>
<div class="flex flex-wrap items-center gap-4">

@if ($navigation['rooms']['url'] ?? null)
<a class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded bg-light-secondary text-light-on-secondary hover:opacity-90 transition-opacity duration-state-change" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" href="{{ $navigation['rooms']['url'] ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">restaurant_menu</span>
<span class="font-body text-label-lg">Dijital Menüyü Gör</span>
</a>
@endif


@if ($contactUrl)
<a class="font-body text-label-lg text-light-on-primary-container hover:underline px-2 py-2" href="{{ $contactUrl }}">
              Masa Rezervasyonu Yap
            </a>
@endif

</div>
</div>
</div>
</section>


@if (isset($navigation['offers']) && $sectionRows('offers')->isNotEmpty())
<section class="py-section-lg max-w-7xl mx-auto px-6" id="deneyimler">
<div class="flex flex-col gap-2 max-w-2xl mb-12">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Özel Seçkiler</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">Dönemsel Fırsatlar & Deneyimler</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">

@php($rows1 = $sectionRows('offers'))

@if ($item = $rows1->values()->get(0))
<article class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-6" data-kit-record="">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">%15 Avantaj</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-primary-container">calendar_month</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Detayları İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endif


@if ($item = $rows1->values()->get(1))
<article class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-6" data-kit-record="">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-sm">3 Gece Paket</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary">favorite</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Paketi İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endif


@if ($item = $rows1->values()->get(2))
<article class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-6" data-kit-record="">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">Özel Rota</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-primary-container">sailing</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Rotayı Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endif

@foreach ($rows1->slice(3) as $item)
<article class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-6" data-kit-record="">
<div class="flex flex-col gap-3">
<div class="flex items-center justify-between gap-2">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">Özel Rota</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-on-primary-container">sailing</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Rotayı Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endforeach

</div>
</section>
@endif


<section class="py-section-lg border-t border-light-outline-variant max-w-7xl mx-auto px-6" id="galeri">
<div class="flex flex-col gap-2 max-w-2xl mb-10">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Mavi Taş'tan Kareler</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">Galeri & Misafir Yorumları</h2>
</div>
<div class="grid grid-cols-1 md:grid-cols-12 gap-6 mb-14">
<div class="md:col-span-7 overflow-hidden rounded border border-light-outline-variant">
<img alt="Ege koylarında gün batımı tekne turu" class="w-full h-80 object-cover" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/mavi-tas-otel/3722bc722b6a8c.webp') }}"/>
</div>
<div class="md:col-span-5 overflow-hidden rounded border border-light-outline-variant">
<img alt="Zeytin ağaçlı taş avlu" class="w-full h-80 object-cover" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/mavi-tas-otel/51a4261de06832.webp') }}"/>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
<blockquote class="p-8 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-4">
<p class="font-headline text-headline-sm text-light-on-surface italic">
            “Sabahları zeytin ağaçlarının sesiyle uyanıp akşam terasta yediğimiz enginar ve deniz levreğini uzun süre unutamayacağız.”
          </p>
<footer class="flex items-center justify-between pt-4 border-t border-light-outline-variant">
<span class="font-body text-label-lg text-light-on-surface">Defne & Kerem Yılmaz</span>
<span class="font-mono text-mono-sm text-light-on-surface-variant">İstanbul · Temmuz</span>
</footer>
</blockquote>
<blockquote class="p-8 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-4">
<p class="font-headline text-headline-sm text-light-on-surface italic">
            “Abartısız ama her detayı özenle düşünülmüş gerçek bir butik otel. Taş mimarinin serinliği ve ekibin ilgisi kusursuzdu.”
          </p>
<footer class="flex items-center justify-between pt-4 border-t border-light-outline-variant">
<span class="font-body text-label-lg text-light-on-surface">Selin Arslan</span>
<span class="font-mono text-mono-sm text-light-on-surface-variant">Ankara · Eylül</span>
</footer>
</blockquote>
</div>
</section>

<section class="py-section-lg bg-light-surface-container-low border-t border-light-outline-variant" id="iletisim">
<div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

<div class="lg:col-span-7 p-8 rounded bg-light-surface border border-light-outline-variant flex flex-col gap-6">
<div class="flex flex-col gap-2">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">MoonPik Rezervasyon Modülü</span>
<h2 class="font-headline text-headline-md text-light-on-surface">Rezervasyon Talebi Oluşturun</h2>
<p class="font-body text-body-md text-light-on-surface-variant">
              Talebinizi iletin, misafir ilişkileri ekibimiz 2 saat içinde size özel müsaitlik ve fiyat teklifiyle dönüş yapsın.
            </p>
</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-5" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Telefon / E-posta</span>
<input autocomplete="tel" class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>

<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Kişi Sayısı</span>
<select class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" name="interest">
<option value="">2 Yetişkin</option>
<option value="2 Yetişkin, 1 Çocuk">2 Yetişkin, 1 Çocuk</option>
<option value="3 Yetişkin">3 Yetişkin</option>
<option value="Özel Grup / Etkinlik">Özel Grup / Etkinlik</option>
</select>
</label>
<label class="sm:col-span-2 flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Not</span>
<textarea class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="3">{{ old('message') }}</textarea>
</label>
<div class="sm:col-span-2 pt-2">

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded bg-light-primary text-light-on-primary hover:opacity-90 transition-opacity duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span class="font-body text-label-lg">Rezervasyon Talebini Gönder</span>
</button>
</div>
</form>
@endif

</div>

<div class="lg:col-span-5 flex flex-col gap-6">
<div class="p-8 rounded bg-light-surface border border-light-outline-variant flex flex-col gap-5">
<h3 class="font-headline text-headline-md text-light-on-surface">Konum & Ulaşım</h3>
<p class="font-body text-body-md text-light-on-surface-variant">
              Hacımemiş Mahallesi, Taş Evler Sokak No: 24, Alaçatı / Çeşme, İzmir
            </p>
<div class="flex flex-col gap-3 py-4 border-y border-light-outline-variant">
<div class="flex items-center justify-between">
<span class="font-body text-body-md text-light-on-surface-variant">İzmir Adnan Menderes Havalimanı</span>
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">55 dk</span>
</div>
<div class="flex items-center justify-between">
<span class="font-body text-body-md text-light-on-surface-variant">Alaçatı Marina</span>
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">8 dk</span>
</div>
</div>
<div class="flex flex-wrap items-center gap-4">

@if ($contactUrl)
<a class="inline-flex items-center gap-2 px-5 py-2.5 rounded border border-light-outline text-light-on-surface hover:bg-light-surface-container-low font-body text-label-lg" href="{{ $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">directions</span>
<span>Yol Tarifi Al</span>
</a>
@endif

<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
</div>
</div>
</div>
</div>
</section>

@include('themes.stitch-kit.more-modules')
</main>

<footer class="bg-light-inverse-surface text-light-inverse-on-surface py-16 border-t border-light-outline-variant">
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
<br/>
          Alaçatı, Çeşme / İzmir
        </p>
</div>
</div>
<div class="max-w-7xl mx-auto px-6 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-label-sm text-light-inverse-on-surface/70">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Hospitality Şablonu</span>
</div>
</footer>
