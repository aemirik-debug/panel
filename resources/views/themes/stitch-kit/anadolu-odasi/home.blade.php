@use('App\Support\SectorPortal')
<header class="w-full sticky top-0 z-40 bg-surface">

<div class="bg-primary text-on-primary">
<div class="max-w-7xl mx-auto px-page-margin py-2 flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex flex-wrap items-center gap-gutter-lg">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-primary hover:underline" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">call</span>
<span class="tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif


@if ($settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-primary hover:underline" href="{{ $settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">mail</span>
<span>{{ $settings?->email }}</span>
</a>
@endif

</div>
<div class="flex items-center gap-gutter-md">
<span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">support_agent</span>
<span class="tabular-nums">Üye Destek Hattı: 444 0 123 (08:30–17:30)</span>
</span>
</div>
</div>
</div>

<div class="border-b border-outline-variant bg-surface">
<div class="max-w-7xl mx-auto px-page-margin min-h-20 py-2 flex flex-wrap items-center justify-between gap-gutter-md">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-md shrink-0" href="{{ SectorPortal::url('home') }}">
<span class="w-11 h-11 rounded bg-primary text-on-primary inline-flex items-center justify-center shrink-0">
<svg aria-hidden="true" fill="none" height="24" viewbox="0 0 24 24" width="24">
<path d="M12 2L3 7V9H21V7L12 2Z" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"></path>
<path d="M5 10V18M9 10V18M15 10V18M19 10V18" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"></path>
<path d="M3 20H21" stroke="currentColor" stroke-linecap="round" stroke-width="2"></path>
</svg>
</span>
<div class="flex flex-col">
<span class="font-headline text-title-md text-primary leading-tight">{{ $siteName }}</span>
<span class="font-label text-label-md text-on-surface-variant">T.C. Resmi Meslek Kuruluşu</span>
</div>
</a>
@endif

<nav aria-label="Ana Menü" class="hidden lg:flex items-center gap-gutter-lg">

@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Kurumsal</a>
@endif


@if ($navigation['bulletins']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $navigation['bulletins']['url'] ?? null }}">Duyurular</a>
@endif

<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="#etkinlikler">Etkinlikler</a>
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="#belgeler">Mevzuat & Belgeler</a>

@if ($navigation['bulletins']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $navigation['bulletins']['url'] ?? null }}">Haberler</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $contactUrl }}">İletişim</a>
@endif

</nav>
<div class="flex items-center gap-gutter-sm shrink-0">


@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-2.5 rounded font-label text-label-lg hover:bg-tertiary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors duration-state-change ease-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Üye Başvuru / İletişim</span>
</a>
@endif

</div>
</div>
</div>
</header>
<main class="flex-1">

<section class="bg-surface py-section">
<div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
<div class="lg:col-span-6 flex flex-col gap-gutter-lg">
<div class="inline-flex items-center gap-gutter-sm self-start px-gutter-md py-1.5 rounded bg-surface-container border border-outline-variant">
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-primary">verified</span>
<span class="font-label text-label-md text-primary">1968'den Beri Güvenilir Kurumsal Temsil</span>
</div>
<h1 class="font-display text-display-lg text-primary text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">{{ $heroIntro }}</p>
<div class="flex flex-wrap items-center gap-gutter-md">


@if ($navigation['bulletins']['url'] ?? null)
<a class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-3 rounded font-label text-label-lg hover:bg-tertiary transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $navigation['bulletins']['url'] ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">campaign</span>
<span>Güncel Duyurular</span>
</a>
@endif


<a class="inline-flex items-center justify-center gap-gutter-sm bg-surface text-primary border border-primary px-gutter-lg py-3 rounded font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" href="#hizmetler">
<span>Oda Hizmetleri</span>
</a>
</div>
</div>
<div class="lg:col-span-6">
<div class="bg-surface-container border border-outline-variant rounded p-gutter-sm shadow-sm">
<img alt="{{ $siteName }} Genel Merkez Binası" class="w-full h-80 object-cover rounded-sm" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/anadolu-odasi/33151408fa8967.webp') }}"/>
<div class="px-gutter-md py-gutter-sm flex items-center justify-between gap-gutter-md">
<span class="font-label text-label-md text-primary">Anadolu Esnaf ve Meslek Odası Hizmet Binası</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">14.850+ Kayıtlı Üye</span>
</div>
</div>
</div>
</div>
</section>

<section aria-label="Son Duyuru" class="bg-secondary-container border-y border-outline-variant">
<div class="max-w-7xl mx-auto px-page-margin py-3 flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex flex-wrap items-center gap-gutter-md">

<span class="inline-flex items-center gap-gutter-xs px-gutter-sm py-1 rounded-sm bg-secondary text-on-secondary font-label text-label-md" data-component-id="badge-error" data-component-type="badge" data-component-variant="error" role="status">
<span aria-hidden="true" class="material-symbols-outlined text-[14px]">notifications_active</span>
<span>Son Duyuru</span>
</span>
<span class="font-mono text-mono-sm text-on-secondary-container tabular-nums">23.12.2026</span>
<p class="font-body text-body-md text-on-secondary-container font-semibold">
            2027 Yılı 1. Dönem Mesleki Yeterlilik ve Sicil Yenileme Başvuruları Dijital Portalda Başlamıştır.
          </p>
</div>

@if ($navigation['member_updates']['url'] ?? null)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-secondary hover:underline shrink-0" href="{{ $navigation['member_updates']['url'] ?? null }}">
<span>Detayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
@endif

</div>
</section>


@if (isset($navigation['bulletins']) && $sectionRows('bulletins')->isNotEmpty())
<section class="bg-surface-container py-section border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-wrap items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-primary">Duyurular ve Haberler</h2>
<p class="font-body text-body-md text-on-surface-variant">Odamızdan en güncel resmi genelgeler, eğitim duyuruları ve sektör haberleri.</p>
</div>

@if ($navigation['bulletins']['url'] ?? null)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary transition-colors duration-state-change" href="{{ $navigation['bulletins']['url'] ?? null }}">
<span>Tüm Duyuruları Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
@endif

</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('bulletins'))

@if ($item = $rows0->values()->get(0))
<article class="lg:col-span-5 bg-surface border border-outline-variant rounded overflow-hidden shadow-sm flex flex-col justify-between" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-56 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-1 rounded-sm bg-primary-container text-on-primary-container font-label text-label-md" data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status">
<span>Toplantı</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">22 Aralık 2026</span>
</div>
<h3 class="font-headline text-headline-sm text-primary text-balance">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary" href="{{ $detailUrl($item) }}">
<span>Haberi İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</article>
@endif


<div class="lg:col-span-7 bg-surface border border-outline-variant rounded divide-y divide-outline-variant flex flex-col">

@if ($item = $rows0->values()->get(1))
<a class="p-gutter-lg flex items-start justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-start gap-gutter-md">
<div class="w-14 h-14 rounded bg-surface-container border border-outline-variant flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-md text-primary tabular-nums">23</span>
<span class="font-label text-label-md text-on-surface-variant">Ara</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-secondary-container text-on-secondary-container font-label text-label-md" data-component-id="badge-error" data-component-type="badge" data-component-variant="error" role="status">
<span>Genelge</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">No: 2026/114</span>
</div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline shrink-0 mt-1">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="p-gutter-lg flex items-start justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-start gap-gutter-md">
<div class="w-14 h-14 rounded bg-surface-container border border-outline-variant flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-md text-primary tabular-nums">20</span>
<span class="font-label text-label-md text-on-surface-variant">Ara</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-md" data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status">
<span>Eğitim</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Ücretsiz Katılım</span>
</div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline shrink-0 mt-1">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(3))
<a class="p-gutter-lg flex items-start justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-start gap-gutter-md">
<div class="w-14 h-14 rounded bg-surface-container border border-outline-variant flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-md text-primary tabular-nums">17</span>
<span class="font-label text-label-md text-on-surface-variant">Ara</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-primary-container text-on-primary-container font-label text-label-md" data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status">
<span>Toplantı</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Genel Kurul</span>
</div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline shrink-0 mt-1">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(4))
<a class="p-gutter-lg flex items-start justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-start gap-gutter-md">
<div class="w-14 h-14 rounded bg-surface-container border border-outline-variant flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-md text-primary tabular-nums">14</span>
<span class="font-label text-label-md text-on-surface-variant">Ara</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-secondary-container text-on-secondary-container font-label text-label-md" data-component-id="badge-error" data-component-type="badge" data-component-variant="error" role="status">
<span>Genelge</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">No: 2026/108</span>
</div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline shrink-0 mt-1">chevron_right</span>
</a>
@endif

@foreach ($rows0->slice(5) as $item)
<a class="p-gutter-lg flex items-start justify-between gap-gutter-md hover:bg-surface-container-low transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-start gap-gutter-md">
<div class="w-14 h-14 rounded bg-surface-container border border-outline-variant flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-md text-primary tabular-nums">14</span>
<span class="font-label text-label-md text-on-surface-variant">Ara</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-secondary-container text-on-secondary-container font-label text-label-md" data-component-id="badge-error" data-component-type="badge" data-component-variant="error" role="status">
<span>Genelge</span>
</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">No: 2026/108</span>
</div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline shrink-0 mt-1">chevron_right</span>
</a>
@endforeach

</div>
</div>
</div>
</section>
@endif



@if (isset($navigation['member_updates']) && $sectionRows('member_updates')->isNotEmpty())
<section class="bg-surface py-section border-b border-outline-variant" id="hizmetler">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-primary">Üye Hizmetleri ve Hızlı Erişim</h2>
<p class="font-body text-body-md text-on-surface-variant">Üyelerimizin en sık başvurduğu oda hizmetlerine tek tıkla ulaşın.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows1 = $sectionRows('member_updates'))

@if ($item = $rows1->values()->get(0))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">badge</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows1->values()->get(1))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">description</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows1->values()->get(2))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">school</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows1->values()->get(3))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">gavel</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows1->values()->get(4))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">menu_book</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows1->values()->get(5))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">payments</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif

@foreach ($rows1->slice(6) as $item)
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary hover:bg-surface-container-low transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<header class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[22px]">payments</span>
</span>
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
</header>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endforeach

</div>
</div>
</section>
@endif



@if (isset($navigation['events_program']) && $sectionRows('events_program')->isNotEmpty())
<section class="bg-surface-container py-section border-b border-outline-variant" id="etkinlikler">
<div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">

<div class="lg:col-span-6 flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-md text-primary">Etkinlik Takvimi</h2>
<p class="font-body text-body-md text-on-surface-variant">Yaklaşan seminer, genel kurul ve mesleki eğitim takvimi.</p>
</div>
<div class="flex flex-col gap-gutter-md">

@php($rows2 = $sectionRows('events_program'))

@if ($item = $rows2->values()->get(0))
<article class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center gap-gutter-md relative" data-kit-record="">
<div class="w-16 h-16 rounded bg-primary text-on-primary flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-lg tabular-nums">28</span>
<span class="font-label text-label-md">Aralık</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-on-surface-variant">
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">schedule</span> 14:00 – 16:30</span>
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">location_on</span> Oda Konferans Salonu</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(1))
<article class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center gap-gutter-md relative" data-kit-record="">
<div class="w-16 h-16 rounded bg-primary text-on-primary flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-lg tabular-nums">06</span>
<span class="font-label text-label-md">Ocak</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-on-surface-variant">
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">schedule</span> 10:30 – 12:30</span>
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">videocam</span> Çevrimiçi (Zoom)</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(2))
<article class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center gap-gutter-md relative" data-kit-record="">
<div class="w-16 h-16 rounded bg-primary text-on-primary flex flex-col items-center justify-center shrink-0">
<span class="font-headline text-title-lg tabular-nums">15</span>
<span class="font-label text-label-md">Ocak</span>
</div>
<div class="flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-on-surface-variant">
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">schedule</span> 13:30 – 17:00</span>
<span class="inline-flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[16px]">location_on</span> Ankara Ticaret Merkezi</span>
</div>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

</div>
</div>

<div class="lg:col-span-6 flex flex-col gap-gutter-lg">
<div class="flex items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-md text-primary">Yönetim Kurulu</h2>
<p class="font-body text-body-md text-on-surface-variant">Odamızı temsil eden seçilmiş yönetim kadromuz.</p>
</div>

@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-tertiary hover:text-primary shrink-0" href="{{ SectorPortal::url('about') }}">Tüm Kadro</a>
@endif

</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-stretch">

@if ($item = $rows2->values()->get(3))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-md flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(4))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-md flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(5))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-md flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows2->slice(6) as $item)
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-md flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</div>
</div>
</section>
@endif


<section class="bg-surface py-section border-b border-outline-variant" id="belgeler">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-primary">Tüzük, Formlar ve Belgeler</h2>
<p class="font-body text-body-md text-on-surface-variant">Resmi başvuru formları, oda tüzüğü ve güncel yönetmelikleri PDF olarak indirebilirsiniz.</p>
</div>
<div class="bg-surface border border-outline-variant rounded divide-y divide-outline-variant">
<div class="p-gutter-lg flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-md">
<span class="w-10 h-10 rounded bg-secondary-container text-on-secondary-container inline-flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
</span>
<div class="flex flex-col gap-0.5">
<h3 class="font-title text-title-md text-primary">Anadolu Esnaf ve Meslek Odası Ana Tüzüğü (2027 Güncel)</h3>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">PDF • 1.4 MB • Belge Kodu: TZ-2027</span>
</div>
</div>
<span class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-primary text-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">download</span>
<span>PDF İndir</span>
</span>
</div>
<div class="p-gutter-lg flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-md">
<span class="w-10 h-10 rounded bg-secondary-container text-on-secondary-container inline-flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
</span>
<div class="flex flex-col gap-0.5">
<h3 class="font-title text-title-md text-primary">Yeni Üye Kayıt ve Sicil Başvuru Formu</h3>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">PDF • 420 KB • Belge Kodu: FRM-01</span>
</div>
</div>
<span class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-primary text-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">download</span>
<span>PDF İndir</span>
</span>
</div>
<div class="p-gutter-lg flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-md">
<span class="w-10 h-10 rounded bg-secondary-container text-on-secondary-container inline-flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
</span>
<div class="flex flex-col gap-0.5">
<h3 class="font-title text-title-md text-primary">2027 Yılı Oda Aidat ve Belge Harç Tarifesi</h3>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">PDF • 680 KB • Belge Kodu: TRF-2027</span>
</div>
</div>
<span class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded border border-primary text-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">download</span>
<span>PDF İndir</span>
</span>
</div>
</div>
</div>
</section>

<section class="bg-surface-container py-section">
<div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">

<div class="lg:col-span-7 bg-surface border border-outline-variant rounded p-gutter-xl flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-md text-primary">Üye Talep ve Öneri Formu</h2>
<p class="font-body text-body-md text-on-surface-variant">Görüş, öneri ve belge taleplerinizi doğrudan oda sekreterliğine iletebilirsiniz.</p>
</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs" data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text">
<span class="font-label text-label-lg text-primary">Ad Soyad</span>
<input autocomplete="name" class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs" data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text">
<span class="font-label text-label-lg text-primary">Üye / İşletme Adı</span>
<input autocomplete="organization" class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="company" type="text" value="{{ old('company') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs" data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text">
<span class="font-label text-label-lg text-primary">Telefon</span>
<input autocomplete="tel" class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Konu</span>
<select class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary" name="interest">
<option value="">Üyelik & Sicil İşlemleri</option>
<option value="Belge & Evrak Talebi">Belge & Evrak Talebi</option>
<option value="Hukuk Danışmanlığı">Hukuk Danışmanlığı</option>
<option value="Görüş ve Öneri">Görüş ve Öneri</option>
</select>
</label>
<label class="sm:col-span-2 flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Mesaj</span>
<textarea class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="3500" name="message" rows="3">{{ old('message') }}</textarea>
</label>
<div class="sm:col-span-2 pt-gutter-xs">

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-xl py-3 rounded font-label text-label-lg hover:bg-tertiary transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span>Mesajı Gönder</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">send</span>
</button>
</div>
</form>
@endif

</div>

<div class="lg:col-span-5 flex flex-col gap-gutter-lg">
<div class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
<h3 class="font-headline text-headline-sm text-primary">Resmi İletişim ve Adres</h3>
<div class="flex flex-col gap-gutter-sm font-body text-body-md text-on-surface-variant">
<p class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-primary shrink-0 mt-0.5">location_on</span>
<span>Atatürk Bulvarı No: 142, Kat: 3, Kızılay / Çankaya, 06420 Ankara</span>
</p>
<p class="flex items-center gap-gutter-sm tabular-nums">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-primary shrink-0">call</span>
<span>
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
</p>
<p class="flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-primary shrink-0">schedule</span>
<span>Hafta İçi: 08:30 – 17:30</span>
</p>
</div>
</div>
<div class="flex-1 min-h-[220px] bg-surface border border-outline-variant rounded p-gutter-md flex flex-col justify-between bg-surface-container-low">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-primary">Kızılay Hizmet Merkezi Konumu</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">39.9208° N, 32.8541° E</span>
</div>
<div class="my-gutter-md flex-1 rounded border border-outline-variant bg-surface flex flex-col items-center justify-center gap-gutter-xs p-gutter-lg text-center">
<span class="w-12 h-12 rounded-full bg-secondary-container text-secondary inline-flex items-center justify-center">
<span class="material-symbols-outlined text-[26px]">location_on</span>
</span>
<span class="font-title text-title-md text-primary">Anadolu Esnaf ve Meslek Odası</span>
<span class="font-body text-body-sm text-on-surface-variant">Kızılay Metro İstasyonu 200m Mesafede</span>
</div>

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-xs w-full py-2 rounded border border-primary text-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change" href="{{ $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">directions</span>
<span>Detaylı Konum ve İletişim</span>
</a>
@endif

</div>
</div>
</div>
</section>

@include('themes.stitch-kit.more-modules')
</main>

<footer class="bg-primary text-on-primary">
<div class="max-w-7xl mx-auto px-page-margin py-section grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-on-primary">{{ $siteName }}</span>
<p class="font-body text-body-sm text-primary-container text-pretty">
          5362 sayılı kanun kapsamında esnaf ve sanatkarlarımızın haklarını koruyan, şeffaf ve dijital hizmet sunan resmi meslek kuruluşu.
        </p>
</div>
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-lg text-on-primary">Kurumsal</span>
<ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-primary-container">
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Hakkımızda & Tarihçe</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Yönetim Kurulu</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Sık Sorulan Sorular</a>
@endif
</li>
<li>
@if ($contactUrl)
<a class="hover:underline" href="{{ $contactUrl }}">İletişim ve Başvuru</a>
@endif
</li>
</ul>
</div>
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-lg text-on-primary">Üye Hizmetleri</span>
<ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-primary-container">
<li>
@if ($navigation['documents']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['documents']['url'] ?? null }}">Belge & Evrak Talebi</a>
@endif
</li>
<li>
@if ($navigation['bulletins']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['bulletins']['url'] ?? null }}">Genelge ve Duyurular</a>
@endif
</li>
<li>
@if ($navigation['member_updates']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['member_updates']['url'] ?? null }}">Mesleki Eğitimler</a>
@endif
</li>
<li>
@if ($navigation['member_updates']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['member_updates']['url'] ?? null }}">Hukuk Danışmanlığı</a>
@endif
</li>
</ul>
</div>
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-lg text-on-primary">İletişim Bilgileri</span>
<ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-primary-container tabular-nums">
<li>Atatürk Bulvarı No: 142, Çankaya / Ankara</li>
<li>
@if ($settings?->phone){{ $settings->phone }}@endif
</li>
<li>
@if ($settings?->email){{ $settings->email }}@endif
</li>
<li>
@if ($settings?->email){{ $settings->email }}@endif
</li>
</ul>
</div>
</div>
<div class="border-t border-outline">
<div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm font-body text-body-sm text-primary-container">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Kurumsal Portal Altyapısı</span>
</div>
</div>
</footer>
