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
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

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

@endif
</a>
@endif

<nav aria-label="Ana Menü" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Kurumsal</a>
@endif


@if ($navigation['bulletins']['url'] ?? null)
<a class="font-label text-label-lg text-tertiary border-b-2 border-tertiary pb-1" href="{{ $navigation['bulletins']['url'] ?? null }}">Duyurular</a>
@endif


@if (SectorPortal::url('home'))
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ SectorPortal::url('home') }}">Etkinlikler</a>
@endif


@if (SectorPortal::url('home'))
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ SectorPortal::url('home') }}">Mevzuat & Belgeler</a>
@endif


@if ($navigation['bulletins']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $navigation['bulletins']['url'] ?? null }}">Haberler</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-gutter-sm shrink-0">
@include('themes.stitch-kit.anadolu-odasi.menu-toggle')

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-2.5 rounded font-label text-label-lg hover:bg-tertiary transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Üye Başvuru / İletişim</span>
</a>
@endif

</div>
</div>
</div>
</header>
<main class="flex-1">

<section class="bg-surface-container border-b border-outline-variant py-gutter-xl">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-sm">
<h1 class="font-display text-display-lg text-primary">{{ $module === 'bulletins' ? 'Duyurular, Genelgeler ve Projeler' : $title }}</h1>
<p class="font-body text-body-lg text-on-surface-variant max-w-prose">{{ $module === 'bulletins' ? 'Odamız tarafından yayımlanan tüm resmi genelgeler, eğitim duyuruları, destek projeleri ve meclis kararlarını filtreleyerek inceleyin.' : $siteName }}</p>
</div>
</section>

<section class="bg-surface py-section">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">

<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">



<div aria-label="Kategori Filtresi" class="flex flex-wrap items-center gap-gutter-sm" id="filter-pills" role="group">
<span class="filter-pill px-gutter-md py-1.5 rounded-full font-label text-label-lg bg-primary text-on-primary transition-colors duration-state-change" data-cat="Tümü">Tümü</span>
<span class="filter-pill px-gutter-md py-1.5 rounded-full font-label text-label-lg bg-surface text-on-surface border border-outline-variant hover:border-primary transition-colors duration-state-change" data-cat="Genelge">Genelge</span>
<span class="filter-pill px-gutter-md py-1.5 rounded-full font-label text-label-lg bg-surface text-on-surface border border-outline-variant hover:border-primary transition-colors duration-state-change" data-cat="Eğitim">Eğitim</span>
<span class="filter-pill px-gutter-md py-1.5 rounded-full font-label text-label-lg bg-surface text-on-surface border border-outline-variant hover:border-primary transition-colors duration-state-change" data-cat="Toplantı">Toplantı</span>
<span class="filter-pill px-gutter-md py-1.5 rounded-full font-label text-label-lg bg-surface text-on-surface border border-outline-variant hover:border-primary transition-colors duration-state-change" data-cat="Proje">Proje</span>
</div>


</div>


@include('themes.stitch-kit.filters')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch" id="listing-grid">

@php($rows0 = $records->getCollection())

@if ($item = $rows0->values()->get(0))
<article class="listing-card h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="Genelge" data-kit-record="" data-title="2027 Yılı E-Fatura ve E-Arşiv Geçiş Sınırları">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="px-gutter-sm py-0.5 rounded-sm bg-secondary-container text-on-secondary-container font-label text-label-md">Genelge</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">23.12.2026</span>
</div>
<h2 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary" href="{{ $detailUrl($item) }}">Detayları İncele <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="listing-card h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="Eğitim" data-kit-record="" data-title="KOBİ'ler İçin İş Sağlığı ve Hijyen Belgesi Semineri">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="px-gutter-sm py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-md">Eğitim</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">20.12.2026</span>
</div>
<h2 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary" href="{{ $detailUrl($item) }}">Detayları İncele <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="listing-card h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="Toplantı" data-kit-record="" data-title="2027 Esnaf Destek Paketleri ve İstişare Zirvesi">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="px-gutter-sm py-0.5 rounded-sm bg-primary-container text-on-primary-container font-label text-label-md">Toplantı</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">17.12.2026</span>
</div>
<h2 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary" href="{{ $detailUrl($item) }}">Detayları İncele <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(3))
<article class="listing-card h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="Proje" data-kit-record="" data-title="Anadolu Esnaf Dijital Arşiv ve E-Belge Projesi">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="px-gutter-sm py-0.5 rounded-sm bg-gold-container text-on-gold-container font-label text-label-md">Proje</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">12.12.2026</span>
</div>
<h2 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary" href="{{ $detailUrl($item) }}">Detayları İncele <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(4))
<article class="listing-card h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="Genelge" data-kit-record="" data-title="İş Yeri Açma ve Çalışma Ruhsatları Yönetmeliği">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="px-gutter-sm py-0.5 rounded-sm bg-secondary-container text-on-secondary-container font-label text-label-md">Genelge</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">08.12.2026</span>
</div>
<h2 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary" href="{{ $detailUrl($item) }}">Detayları İncele <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(5))
<article class="listing-card h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="Eğitim" data-kit-record="" data-title="E-Ticaret ve Pazaryeri Entegrasyon Atölyesi">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="px-gutter-sm py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-md">Eğitim</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">02.12.2026</span>
</div>
<h2 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary" href="{{ $detailUrl($item) }}">Detayları İncele <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
</div>
</article>
@endif

@foreach ($rows0->slice(6) as $item)
<article class="listing-card h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col justify-between" data-category="Eğitim" data-kit-record="" data-title="E-Ticaret ve Pazaryeri Entegrasyon Atölyesi">
<div>

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="px-gutter-sm py-0.5 rounded-sm bg-success-container text-on-success-container font-label text-label-md">Eğitim</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">02.12.2026</span>
</div>
<h2 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<div class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-outline-variant">
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary hover:text-primary" href="{{ $detailUrl($item) }}">Detayları İncele <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
</div>
</article>
@endforeach

</div>
@include('themes.stitch-kit.pagination')



<div class="bg-surface-container-low border border-outline-variant rounded px-gutter-md py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-sm">
<span class="font-body text-body-sm text-on-surface-variant">
            MoonPik CMS Boş Durum Mesajı: Sonuç bulunamadığında <strong class="text-primary">"Aramanızla eşleşen içerik bulunamadı."</strong> uyarısı otomatik gösterilir.
          </span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">Toplam 6 / 18 Kayıt</span>
</div>


</div>
</section>
</main>

<footer class="bg-primary text-on-primary">
<div class="max-w-7xl mx-auto px-page-margin py-section grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-on-primary">{{ $siteName }}</span>
<p class="font-body text-body-sm text-primary-container text-pretty">5362 sayılı kanun kapsamında esnaf ve sanatkarlarımızın haklarını koruyan resmi meslek kuruluşu.</p>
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
