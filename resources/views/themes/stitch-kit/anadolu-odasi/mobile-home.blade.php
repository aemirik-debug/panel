@use('App\Support\SectorPortal')
<header class="w-full sticky top-0 z-30 bg-surface border-b border-outline-variant">
<div class="bg-primary text-on-primary px-gutter-md py-1.5 flex items-center justify-between">

@if ($settings?->phone)
<a class="inline-flex items-center gap-1 font-label text-label-md text-on-primary tabular-nums" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[14px]">call</span>
<span>{{ $settings?->phone }}</span>
</a>
@endif

<span class="font-label text-label-md text-primary-container">Üye Destek Hattı</span>
</div>
<div class="px-gutter-md h-16 flex items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm min-w-0" href="{{ SectorPortal::url('home') }}">
<span class="w-9 h-9 rounded bg-primary text-on-primary inline-flex items-center justify-center shrink-0">
<svg aria-hidden="true" fill="none" height="20" viewbox="0 0 24 24" width="20">
<path d="M12 2L3 7V9H21V7L12 2Z" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"></path>
<path d="M5 10V18M9 10V18M15 10V18M19 10V18" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"></path>
<path d="M3 20H21" stroke="currentColor" stroke-linecap="round" stroke-width="2"></path>
</svg>
</span>
<div class="flex flex-col min-w-0">
<span class="font-headline text-label-lg text-primary leading-tight">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Kurumsal Portal</span>
</div>
</a>
@endif

<button aria-expanded="false" aria-label="Menüyü Aç" class="w-10 h-10 rounded border border-outline-variant bg-surface text-primary inline-flex items-center justify-center shrink-0" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" data-kit-menu-toggle="" id="mobile-open-drawer-btn" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-[22px]">menu</span>
</button>
</div>
</header>


<main class="flex-1">

<section class="bg-surface px-gutter-md py-gutter-xl flex flex-col gap-gutter-md">
<span class="self-start px-gutter-sm py-1 rounded bg-surface-container border border-outline-variant font-label text-label-md text-primary">T.C. Resmi Meslek Kuruluşu</span>
<h1 class="font-display text-display-lg-mobile text-primary text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-col gap-gutter-sm">

@if ($navigation['bulletins']['url'] ?? null)
<a class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary py-3 rounded font-label text-label-lg" href="{{ $navigation['bulletins']['url'] ?? null }}">Güncel Duyurular</a>
@endif


@if ($navigation['member_updates']['url'] ?? null)
<a class="w-full inline-flex items-center justify-center gap-gutter-sm bg-surface text-primary border border-primary py-3 rounded font-label text-label-lg" href="{{ $navigation['member_updates']['url'] ?? null }}">Oda Hizmetleri</a>
@endif

</div>
<img alt="Oda Hizmet Binası" class="w-full h-48 object-cover rounded border border-outline-variant" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/anadolu-odasi/33151408fa8967.webp') }}"/>
</section>

<section class="bg-secondary-container border-y border-outline-variant px-gutter-md py-gutter-md flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm">
<span class="px-gutter-sm py-0.5 rounded-sm bg-secondary text-on-secondary font-label text-label-sm">Son Duyuru</span>
<span class="font-mono text-mono-sm text-on-secondary-container tabular-nums">23.12.2026</span>
</div>
<p class="font-title text-title-md text-on-secondary-container">
        2027 Yılı 1. Dönem Mesleki Yeterlilik ve Sicil Yenileme Başvuruları Başlamıştır.
      </p>
</section>


@if (isset($navigation['member_updates']) && $sectionRows('member_updates')->isNotEmpty())
<section class="bg-surface-container px-gutter-md py-gutter-xl flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-primary">Üye Hizmetleri</h2>
<div class="grid grid-cols-1 gap-gutter-sm">

@php($rows0 = $sectionRows('member_updates'))

@if ($item = $rows0->values()->get(0))
<a class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-center gap-gutter-md">
<span class="w-10 h-10 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">description</span>
</span>
<div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-center gap-gutter-md">
<span class="w-10 h-10 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">badge</span>
</span>
<div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline">chevron_right</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="bg-surface border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-gutter-md" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex items-center gap-gutter-md">
<span class="w-10 h-10 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[20px]">gavel</span>
</span>
<div>
<h3 class="font-title text-title-md text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</div>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-outline">chevron_right</span>
</a>
@endif

</div>
</section>
@endif


@include('themes.stitch-kit.more-modules')
</main>

<div class="fixed bottom-0 inset-x-0 z-30 bg-surface border-t border-outline-variant px-gutter-md py-2.5 grid grid-cols-3 gap-gutter-sm shadow-sm">

@if ($settings?->phone)
<a class="inline-flex items-center justify-center gap-1 py-2 rounded border border-outline-variant bg-surface-container text-primary font-label text-label-md" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">call</span>
<span>Ara</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="inline-flex items-center justify-center gap-1 py-2 rounded border border-success bg-success-container text-on-success-container font-label text-label-md" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">chat</span>
<span>WhatsApp</span>
</a>
@endif


@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-1 py-2 rounded bg-primary text-on-primary font-label text-label-md" href="{{ $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">edit_document</span>
<span>Teklif Al</span>
</a>
@endif

</div>
