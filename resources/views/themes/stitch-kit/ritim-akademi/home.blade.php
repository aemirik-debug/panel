@use('App\Support\SectorPortal')
<header class="sticky top-4 z-50 px-page-margin">
<div class="max-w-7xl mx-auto rounded-full bg-light-surface border border-light-outline-variant shadow-sm px-gutter-md lg:px-gutter-lg py-2.5 lg:py-3 flex flex-wrap items-center justify-between gap-gutter-sm">
<a class="flex items-center gap-gutter-sm min-w-0" href="#ust">
<span class="w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">music_note</span>
</span>
<span class="font-headline text-title-lg text-light-on-surface">{{ $siteName }}</span>
</a>
<nav aria-label="Ana gezinme" class="hidden lg:flex items-center gap-gutter-lg">
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#programlar">Programlar</a>
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#egitmenler">Eğitmenler</a>
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#ders-programi">Ders Programı</a>
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#etkinlikler">Etkinlikler</a>
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#galeri">Galeri</a>
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#iletisim">İletişim</a>
</nav>

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md lg:px-gutter-lg py-2 lg:py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-on-primary-container" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Ücretsiz Deneme Dersi</span>
</a>
@endif

</div>
</header>
<main class="max-w-7xl mx-auto px-page-margin py-section-sm flex flex-col gap-section-lg" id="ust">

<section aria-labelledby="hero-heading" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center pt-gutter-md">
<div class="lg:col-span-6 flex flex-col items-start gap-gutter-lg">
<span class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md" data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status">
<span aria-hidden="true" class="w-2 h-2 rounded-full bg-coral-accent"></span>
<span>Yeni Dönem Kayıtları Başladı</span>
</span>
<h1 class="font-display text-display-lg text-light-on-surface text-balance" data-component-id="typography-display" data-component-type="typography" data-component-variant="display" id="hero-heading">{{ $heroTitle }}</h1>
<p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-wrap items-center gap-gutter-md">

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-on-primary-container" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Ön Kayıt Oluştur</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">arrow_forward</span>
</a>
@endif

<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-light-surface-container-low text-light-on-surface border border-light-outline-variant font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" href="#programlar">
<span>Programları İncele</span>
</a>
</div>
</div>

<div class="lg:col-span-6 relative grid grid-cols-12 gap-gutter-md items-center">
<div class="col-span-8 relative">
<img alt="{{ $siteName }} modern dans stüdyosunda prova yapan dansçılar" class="w-full h-96 object-cover rounded-card border border-light-outline-variant" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/ritim-akademi/c2e6bbc9663b21.webp') }}"/>
<div class="absolute bottom-4 left-4 rounded-full bg-light-surface border border-light-outline-variant px-gutter-md py-2 shadow-sm flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-lg">auto_awesome</span>
<span class="font-label text-label-md text-light-on-surface tabular-nums">12+ Branş</span>
</div>
</div>
<div class="col-span-4 flex flex-col gap-gutter-md">
<div class="relative">
<img alt="{{ $siteName }} piyano stüdyosunda müzik eğitimi" class="w-full h-64 object-cover rounded-card border border-light-outline-variant" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/ritim-akademi/54c320ed22e14c.webp') }}"/>
</div>
<div class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex items-center gap-gutter-sm">
<span class="w-9 h-9 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">groups</span>
</span>
<span class="font-label text-label-md text-light-on-surface">Her Yaş Grubu</span>
</div>
</div>
</div>
</section>


@if (isset($navigation['courses']) && $sectionRows('courses')->isNotEmpty())
<section aria-labelledby="programs-heading" class="flex flex-col gap-gutter-xl" id="programlar">
<div class="flex flex-wrap items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-light-on-surface" id="programs-heading">Eğitim Programlarımız</h2>
<p class="font-body text-body-md text-light-on-surface-variant">Her seviyeye uygun dans ve müzik branşlarıyla enerjini sahneye taşı.</p>
</div>
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline" href="#programlar">
<span>Tüm Programları Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('courses'))

@if ($item = $rows0->values()->get(0))
<article class="md:col-span-7 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-64 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Başlangıç & Orta</span>
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">18+ Yaş</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-md">
<span class="font-mono text-mono-md text-light-on-surface-variant">Salı & Perşembe • 19:30</span>
<a class="px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="md:col-span-5 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-64 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Tüm Seviyeler</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">15+ Yaş</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-md">
<span class="font-mono text-mono-md text-light-on-surface-variant">Çarşamba • 18:30</span>
<a class="px-gutter-lg py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="md:col-span-4 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Başlangıç</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">4–11 Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant">Hafta Sonu</span>
<a class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(3))
<article class="md:col-span-4 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Orta & İleri</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">12–24 Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant">Cuma • 17:30</span>
<a class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endif


@if ($item = $rows0->values()->get(4))
<article class="md:col-span-4 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Birebir & Grup</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">6+ Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant">Esnek Saatler</span>
<a class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endif

@foreach ($rows0->slice(5) as $item)
<article class="md:col-span-4 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="">
<div class="flex flex-col gap-gutter-md">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-48 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Birebir & Grup</span>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">6+ Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
<span class="font-mono text-mono-md text-light-on-surface-variant">Esnek Saatler</span>
<a class="px-4 py-2 rounded-full bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</footer>
</article>
@endforeach

</div>
</section>
@endif



@if (isset($navigation['passes']) && $sectionRows('passes')->isNotEmpty())
<section aria-labelledby="packages-heading" class="flex flex-col gap-gutter-xl" id="ders-programi">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-light-on-surface" id="packages-heading">Ders Akışı ve Paketler</h2>
<p class="font-body text-body-md text-light-on-surface-variant">Haftalık stüdyo yoğunluğuna göre sana en uygun üyelik modelini seç.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">


@php($rows1 = $sectionRows('passes'))

@if ($item = $rows1->values()->get(0))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-lg" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<div class="flex items-center justify-between">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">Haftada 2 Gün</span>
</div>
<p class="font-display text-headline-lg text-light-on-surface tabular-nums">{{ SectorPortal::copy($item, 'summary') }}</p>
<ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Seçilen 1 ana branşta 8 grup dersi</span></li>
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Cuma açık pratik gecesi girişi</span></li>
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Aylık 1 telafi dersi hakkı</span></li>
</ul>
</div>
<a class="w-full text-center py-3 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Paketi Seç</a>
</article>
@endif



@if ($item = $rows1->values()->get(1))
<article class="rounded-card bg-light-primary-container border border-light-primary p-gutter-lg flex flex-col justify-between gap-gutter-lg" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<div class="flex items-center justify-between">
<h3 class="font-headline text-title-lg text-light-on-primary-container">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="px-3 py-1 rounded-full bg-light-secondary text-light-on-secondary font-label text-label-sm">En Popüler</span>
</div>
<p class="font-display text-headline-lg text-light-on-primary-container tabular-nums">{{ SectorPortal::copy($item, 'summary') }}</p>
<ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-primary-container">
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Haftada 4 gün tüm dans dersleri</span></li>
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Sınırsız stüdyo pratik erişimi</span></li>
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Dönem sonu sahne gösterisi katılımı</span></li>
</ul>
</div>
<a class="w-full text-center py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Hemen Başla</a>
</article>
@endif



@if ($item = $rows1->values()->get(2))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-lg" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<div class="flex items-center justify-between">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">Birebir</span>
</div>
<p class="font-display text-headline-lg text-light-on-surface tabular-nums">{{ SectorPortal::copy($item, 'summary') }}</p>
<ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Kişiye özel müfredat ve esnek takvim</span></li>
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Düğün dansı veya konservatuvar hazırlık</span></li>
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Video analiz ve birebir geri bildirim</span></li>
</ul>
</div>
<a class="w-full text-center py-3 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Randevu Al</a>
</article>
@endif

@foreach ($rows1->slice(3) as $item)
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-lg" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<div class="flex items-center justify-between">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="px-3 py-1 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-sm">Birebir</span>
</div>
<p class="font-display text-headline-lg text-light-on-surface tabular-nums">{{ SectorPortal::copy($item, 'summary') }}</p>
<ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Kişiye özel müfredat ve esnek takvim</span></li>
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Düğün dansı veya konservatuvar hazırlık</span></li>
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-md">check_circle</span><span>Video analiz ve birebir geri bildirim</span></li>
</ul>
</div>
<a class="w-full text-center py-3 rounded-full bg-light-surface text-light-on-surface border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change" href="{{ $detailUrl($item) }}">Randevu Al</a>
</article>
@endforeach

</div>
</section>
@endif



@if (isset($navigation['people']) && $sectionRows('people')->isNotEmpty())
<section aria-labelledby="instructors-heading" class="flex flex-col gap-gutter-xl" id="egitmenler">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-light-on-surface" id="instructors-heading">Eğitmen Kadromuz</h2>
<p class="font-body text-body-md text-light-on-surface-variant">Ulusal ve uluslararası sahnelerde deneyimli, enerjisi yüksek eğitmenlerimizle tanışın.</p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">

@php($rows2 = $sectionRows('people'))

@if ($item = $rows2->values()->get(0))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-md relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-gutter-xs">
<span class="self-start px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Modern Dans</span>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(1))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-md relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-gutter-xs">
<span class="self-start px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Salsa & Bachata</span>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(2))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-md relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-gutter-xs">
<span class="self-start px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Piyano & Solfej</span>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(3))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-md relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-gutter-xs">
<span class="self-start px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Hip-Hop</span>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows2->slice(4) as $item)
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-md relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex flex-col gap-gutter-xs">
<span class="self-start px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Hip-Hop</span>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</section>
@endif



@if (isset($navigation['events_program']) && $sectionRows('events_program')->isNotEmpty())
<section aria-labelledby="events-heading" class="flex flex-col gap-gutter-xl" id="etkinlikler">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-light-on-surface" id="events-heading">Yaklaşan Etkinlikler & Stüdyo Galerisi</h2>
<p class="font-body text-body-md text-light-on-surface-variant">Sahneden, atölyelerden ve stüdyo hayatımızdan en canlı anlar.</p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">

<div class="lg:col-span-5 flex flex-col gap-gutter-md">

@php($rows3 = $sectionRows('events_program'))

@if ($item = $rows3->values()->get(0))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex items-start gap-gutter-md relative" data-kit-record="">
<div class="px-gutter-md py-2 rounded bg-light-primary text-light-on-primary text-center shrink-0">
<div class="font-headline text-title-lg tabular-nums">18</div>
<div class="font-label text-label-sm">OCAK</div>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows3->values()->get(1))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex items-start gap-gutter-md relative" data-kit-record="">
<div class="px-gutter-md py-2 rounded bg-light-secondary text-light-on-secondary text-center shrink-0">
<div class="font-headline text-title-lg tabular-nums">02</div>
<div class="font-label text-label-sm">ŞUBAT</div>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows3->values()->get(2))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex items-start gap-gutter-md relative" data-kit-record="">
<div class="px-gutter-md py-2 rounded bg-light-primary-container text-light-on-primary-container text-center shrink-0">
<div class="font-headline text-title-lg tabular-nums">14</div>
<div class="font-label text-label-sm">ŞUBAT</div>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows3->slice(3) as $item)
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex items-start gap-gutter-md relative" data-kit-record="">
<div class="px-gutter-md py-2 rounded bg-light-primary-container text-light-on-primary-container text-center shrink-0">
<div class="font-headline text-title-lg tabular-nums">14</div>
<div class="font-label text-label-sm">ŞUBAT</div>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>

<div class="lg:col-span-7 grid grid-cols-2 gap-gutter-md" id="galeri">
<img alt="Sahne gösterisi" class="col-span-2 w-full h-52 object-cover rounded-card border border-light-outline-variant" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/ritim-akademi/2717fb2ac6515d.webp') }}"/>
<img alt="{{ $siteName }} stüdyo koridoru" class="w-full h-44 object-cover rounded-card border border-light-outline-variant" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/ritim-akademi/55b028d3cd8c65.webp') }}"/>
<img alt="Hip-Hop atölyesi" class="w-full h-44 object-cover rounded-card border border-light-outline-variant" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/ritim-akademi/724f513a33d0dc.webp') }}"/>
</div>
</div>
</section>
@endif


<section aria-labelledby="register-heading" class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start" id="on-kayit">
<div class="lg:col-span-6 flex flex-col gap-gutter-md">
<span class="self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Ücretsiz Deneme Dersi</span>
<h2 class="font-headline text-headline-lg text-light-on-surface" id="register-heading">Hızlı Ön Kayıt Formu</h2>
<p class="font-body text-body-md text-light-on-surface-variant">Bilgilerini bırak, eğitim koordinatörümüz seni aynı gün arayarak en uygun deneme dersi saatini planlasın.</p>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-md mt-gutter-sm" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Telefon</span>
<input autocomplete="tel" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">İlgilenilen Program</span>
<select class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none" name="interest">
<option value="">Salsa & Bachata</option>
<option value="Modern Dans">Modern Dans</option>
<option value="Çocuk Balesi">Çocuk Balesi</option>
<option value="Hip-Hop">Hip-Hop</option>
<option value="Piyano & Gitar">Piyano & Gitar</option>
</select>
</label>

</div>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="mt-gutter-xs w-full sm:w-auto self-start px-gutter-xl py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" type="submit">
            Deneme Dersi Talep Et
          </button>
</form>
@endif

</div>

<div class="lg:col-span-6 flex flex-col gap-gutter-md" id="iletisim">
<div class="rounded-card bg-light-surface border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-md">
<div class="w-full h-60 rounded bg-light-surface-container flex flex-col items-center justify-center gap-gutter-sm text-center p-gutter-lg">
<span class="w-12 h-12 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">location_on</span>
</span>
<p class="font-headline text-title-lg text-light-on-surface">Moda, Caferağa Mah. Sanat Sok. No: 24</p>
<p class="font-body text-body-sm text-light-on-surface-variant">Kadıköy / İstanbul • Metro & Vapur İskelesine 4 dk</p>
</div>
<div class="flex flex-wrap items-center justify-between gap-gutter-md px-gutter-xs">
<span class="font-body text-body-sm text-light-on-surface-variant">Instagram: @ritimakademi.tr</span>
<span class="font-mono text-mono-md text-light-primary tabular-nums">0216 555 01 92</span>
</div>
</div>
</div>
</section>

@include('themes.stitch-kit.more-modules')
</main>

<footer class="border-t border-light-outline-variant bg-light-surface-container-low mt-section">
<div class="max-w-7xl mx-auto px-page-margin py-section-sm grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
<div class="md:col-span-2 flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-light-on-surface">Ritim Akademi — Dans ve Sanat Okulu</span>
<p class="font-body text-body-sm text-light-on-surface-variant max-w-prose">MoonPik CMS altyapısı ile modüler ve yüksek performanslı kurumsal akademi şablonu.</p>
</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Hızlı Bağlantılar</span>
<a class="font-body text-body-sm text-light-on-surface-variant hover:text-light-primary" href="#programlar">Programlar</a>
<a class="font-body text-body-sm text-light-on-surface-variant hover:text-light-primary" href="#egitmenler">Eğitmenler</a>
<a class="font-body text-body-sm text-light-on-surface-variant hover:text-light-primary" href="#etkinlikler">Etkinlikler</a>
</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Çalışma Saatleri</span>
<span class="font-body text-body-sm text-light-on-surface-variant">Hafta İçi: 10:00 – 22:30</span>
<span class="font-body text-body-sm text-light-on-surface-variant">Hafta Sonu: 09:30 – 21:00</span>
</div>
</div>
</footer>
