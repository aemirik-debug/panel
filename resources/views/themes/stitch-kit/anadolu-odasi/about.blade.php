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
<a class="font-label text-label-lg text-tertiary border-b-2 border-tertiary pb-1" href="{{ SectorPortal::url('about') }}">Kurumsal</a>
@endif


@if ($navigation['bulletins']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $navigation['bulletins']['url'] ?? null }}">Duyurular</a>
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
@if (isset($customPage))
    @include('themes.site.information')
@else


<section class="bg-surface py-section border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
<div class="lg:col-span-6 flex flex-col gap-gutter-md">
<span class="self-start inline-flex items-center px-gutter-sm py-1 rounded-sm bg-primary-container text-on-primary-container font-label text-label-md" data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status">
<span>Kurumsal Tarihçe ve Misyon</span>
</span>
<h1 class="font-display text-display-lg text-primary text-balance">{{ ($presentation['about_heading'] ?? null) ?: $page?->title ?: ($demo ? $kit['about_title'] : 'Hakkımızda') }}</h1>
@if ($page?->content)<div class="mp-site-prose mp-site-rich">{!! \Illuminate\Support\Str::sanitizeHtml($page->content) !!}</div>@endif

<p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">{{ $page?->excerpt ?: ($demo ? 'Anadolu Esnaf ve Meslek Odası, 5362 sayılı Esnaf ve Sanatkarlar Meslek Kuruluşları Kanunu çerçevesinde üyelerinin mesleki haklarını korumak, eğitim ve belgelendirme süreçlerini şeffaf biçimde yürütmek amacıyla kurulmuştur.' : $heroIntro) }}</p>
<p class="font-body text-body-md text-on-surface-variant text-pretty max-w-prose">
            2027 vizyonumuz doğrultusunda tüm oda sicil, faaliyet belgesi, hukuk danışmanlığı ve eğitim başvurularını tek bir erişilebilir dijital portal üzerinden üyelerimizin hizmetine sunuyoruz.
          </p>
</div>
<div class="lg:col-span-6">
<img alt="{{ $siteName }} Hizmet Binası" class="w-full h-80 object-cover rounded border border-outline-variant shadow-sm" decoding="async" loading="lazy" src="{{ ($page?->featured_image ? SectorPortal::image($page->featured_image, 960) : null) ?: asset('studio/sectors/kits/anadolu-odasi/33151408fa8967.webp') }}"/>
</div>
</div>
</section>


@if ($demo)
<section class="bg-primary text-on-primary py-gutter-xl">
<div class="max-w-7xl mx-auto px-page-margin grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs border-l border-outline pl-gutter-md">
<span class="font-display text-display-lg text-on-primary tabular-nums">14.850+</span>
<span class="font-body text-body-md text-primary-container">Kayıtlı Aktif Üye</span>
</div>
<div class="flex flex-col gap-gutter-xs border-l border-outline pl-gutter-md">
<span class="font-display text-display-lg text-on-primary tabular-nums">58 Yıl</span>
<span class="font-body text-body-md text-primary-container">Kurumsal Tecrübe</span>
</div>
<div class="flex flex-col gap-gutter-xs border-l border-outline pl-gutter-md">
<span class="font-display text-display-lg text-on-primary tabular-nums">42</span>
<span class="font-body text-body-md text-primary-container">Aktif Meslek Komitesi</span>
</div>
<div class="flex flex-col gap-gutter-xs border-l border-outline pl-gutter-md">
<span class="font-display text-display-lg text-on-primary tabular-nums">%98</span>
<span class="font-body text-body-md text-primary-container">Dijital Belge Memnuniyeti</span>
</div>
</div>
</section>
@else
@include('themes.site.metrics')
@endif



@if (isset($navigation['people']) && $people->isNotEmpty())
<section class="bg-surface-container py-section border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-primary">Yönetim Kurulu</h2>
<p class="font-body text-body-md text-on-surface-variant">Odamızın stratejik kararlarını yürüten seçilmiş yönetim kurulu üyelerimiz.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows0 = $people)

@if ($item = $rows0->values()->get(0))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-64 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-tertiary">Yönetim Kurulu Başkanı</span>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-64 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-tertiary">Başkan Vekili</span>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-64 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-tertiary">Genel Sekreter</span>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows0->slice(3) as $item)
<article class="bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-64 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<span class="font-label text-label-md text-tertiary">Genel Sekreter</span>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</div>
</section>
@endif



@if ($faq->isNotEmpty())
<section class="bg-surface py-section">
<div class="max-w-4xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-gutter-xs text-center">
<h2 class="font-headline text-headline-lg text-primary">Sık Sorulan Sorular</h2>
<p class="font-body text-body-md text-on-surface-variant">Üyelik, belge talebi ve aidat işlemleri hakkında en çok merak edilen konular.</p>
</div>
<div class="flex flex-col gap-gutter-sm" data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group">

@foreach ($faq as $item)
<details class="group bg-surface border border-outline-variant rounded overflow-hidden" open="">
<summary class="flex items-center justify-between gap-gutter-md px-gutter-lg py-gutter-md cursor-pointer list-none hover:bg-surface-container-low transition-colors duration-state-change">
<span class="font-title text-title-md text-primary">{{ $item->title }}</span>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-primary transition-transform duration-state-change group-open:rotate-180">expand_more</span>
</summary>
<div class="px-gutter-lg pb-gutter-md pt-gutter-xs border-t border-outline-variant bg-surface-container-low">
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
