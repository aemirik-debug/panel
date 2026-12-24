@use('App\Support\SectorPortal')
<header class="sticky top-4 z-50 px-page-margin">
<div class="max-w-7xl mx-auto rounded-full bg-light-surface border border-light-outline-variant shadow-sm px-gutter-md lg:px-gutter-lg py-2.5 lg:py-3 flex flex-wrap items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm min-w-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">music_note</span>
</span>
<span class="font-headline text-title-lg text-light-on-surface">{{ $siteName }}</span>

@endif
</a>
@endif

<nav aria-label="Ana gezinme" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['courses']['url'] ?? null)
<a class="font-label text-label-lg text-light-primary" href="{{ $navigation['courses']['url'] ?? null }}">Programlar</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['people']['url'] ?? null }}">Eğitmenler</a>
@endif


@if ($navigation['classes']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['classes']['url'] ?? null }}">Ders Programı</a>
@endif


@if ($navigation['events_program']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['events_program']['url'] ?? null }}">Etkinlikler</a>
@endif


@if ($navigation['photo_sets']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['photo_sets']['url'] ?? null }}">Galeri</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>

@if ($contactUrl)
<a class="inline-flex items-center justify-center px-gutter-md lg:px-gutter-lg py-2 lg:py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $contactUrl }}">
        Ücretsiz Deneme Dersi
      </a>
@endif

</div>
</header>
<main class="max-w-7xl mx-auto px-page-margin py-section-sm flex flex-col gap-gutter-xl" id="ust">

<section class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-xl flex flex-col gap-gutter-sm">
<span class="self-start px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">MoonPik CMS Kataloğu</span>
<h1 class="font-display text-display-md text-light-on-surface">{{ $module === 'courses' ? 'Programlar, Atölyeler ve Etkinlikler' : $title }}</h1>
<p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">{{ $module === 'courses' ? 'İlgi alanınıza, yaş grubunuza ve seviyenize uygun tüm akademi programlarını filtreleyerek keşfedin.' : $siteName }}</p>
</section>


@include('themes.stitch-kit.filters')


<section aria-label="Program listesi" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows0 = $records->getCollection())

@if ($item = $rows0->values()->get(0))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Dans</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">18+ Yaş</span>
</div>
<h2 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="self-start px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Dans</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">15+ Yaş</span>
</div>
<h2 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="self-start px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Çocuk</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">4–11 Yaş</span>
</div>
<h2 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="self-start px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</article>
@endif


@if ($item = $rows0->values()->get(3))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Dans</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">12–24 Yaş</span>
</div>
<h2 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="self-start px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</article>
@endif


@if ($item = $rows0->values()->get(4))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Müzik</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">6+ Yaş</span>
</div>
<h2 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="self-start px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</article>
@endif


@if ($item = $rows0->values()->get(5))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Etkinlik</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">02 Şubat 2027</span>
</div>
<h2 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="self-start px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Bilet & Bilgi</a>
</article>
@endif

@foreach ($rows0->slice(6) as $item)
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Etkinlik</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">02 Şubat 2027</span>
</div>
<h2 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="self-start px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Bilet & Bilgi</a>
</article>
@endforeach

</section>
@include('themes.stitch-kit.pagination')




<section aria-label="Boş durum örneği" class="rounded-card bg-light-surface-container-low border border-dashed border-light-outline-variant p-gutter-lg flex items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-md">
<span aria-hidden="true" class="material-symbols-outlined text-light-on-surface-variant text-headline-sm">search_off</span>
<div>
<p class="font-label text-label-lg text-light-on-surface">Aramanızla eşleşen içerik bulunamadı.</p>
<p class="font-body text-body-sm text-light-on-surface-variant">MoonPik CMS filtreleme sonucu boş döndüğünde gösterilen sistem durumu mesajı.</p>
</div>
</div>
<span class="px-4 py-2 rounded-full bg-light-surface border border-light-outline-variant font-label text-label-md text-light-on-surface shrink-0">Filtreleri Temizle</span>
</section>
</main>

<footer class="border-t border-light-outline-variant bg-light-surface-container-low mt-section">
<div class="max-w-7xl mx-auto px-page-margin py-section-sm grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
<div class="md:col-span-2 flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-light-on-surface">Ritim Akademi — Dans ve Sanat Okulu</span>
<p class="font-body text-body-sm text-light-on-surface-variant max-w-prose">MoonPik CMS altyapısı ile modüler ve yüksek performanslı kurumsal akademi şablonu.</p>
</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Hızlı Bağlantılar</span>

@if ($navigation['courses']['url'] ?? null)
<a class="font-body text-body-sm text-light-on-surface-variant" href="{{ $navigation['courses']['url'] ?? null }}">Programlar</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-body text-body-sm text-light-on-surface-variant" href="{{ $navigation['people']['url'] ?? null }}">Eğitmenler</a>
@endif

</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Çalışma Saatleri</span>
<span class="font-body text-body-sm text-light-on-surface-variant">Hafta İçi: 10:00 – 22:30</span>
</div>
</div>
</footer>
