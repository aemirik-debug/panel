@use('App\Support\SectorPortal')
<header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant px-mobile-margin py-3 flex items-center justify-between gap-gutter-sm">
<a class="flex items-center gap-gutter-xs" href="#mobile-ust">
<span class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">music_note</span>
</span>
<span class="font-headline text-title-lg text-light-on-surface">{{ $siteName }}</span>
</a>
<button aria-expanded="false" aria-label="Menüyü aç" class="w-11 h-11 rounded-full bg-light-surface-container-low border border-light-outline-variant flex items-center justify-center text-light-on-surface" data-kit-menu-toggle="" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">menu</span>
</button>
</header>


<main class="px-mobile-margin py-gutter-lg flex flex-col gap-gutter-xl" id="mobile-ust">

<section class="flex flex-col gap-gutter-md">
<span class="self-start px-3 py-1.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Yeni Dönem Kayıtları Başladı</span>
<h1 class="font-display text-display-lg-mobile text-light-on-surface text-balance">{{ $heroTitle }}</h1>
<p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-col gap-gutter-sm">

@if ($contactUrl)
<a class="w-full text-center py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg" href="{{ $contactUrl }}">Ön Kayıt Oluştur</a>
@endif

<a class="w-full text-center py-3.5 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-label text-label-lg" href="#mobile-programlar">Programları İncele</a>
</div>
<div class="relative mt-gutter-xs">
<img alt="{{ $siteName }} stüdyo" class="w-full h-56 object-cover rounded-card border border-light-outline-variant" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/ritim-akademi/c2e6bbc9663b21.webp') }}"/>
<div class="absolute bottom-3 left-3 rounded-full bg-light-surface border border-light-outline-variant px-3 py-1.5 flex items-center gap-gutter-xs">
<span class="font-label text-label-sm text-light-on-surface tabular-nums">12+ Branş • Her Yaş Grubu</span>
</div>
</div>
</section>


@if (isset($navigation['courses']) && $sectionRows('courses')->isNotEmpty())
<section class="flex flex-col gap-gutter-md" id="mobile-programlar">
<h2 class="font-headline text-headline-lg-mobile text-light-on-surface">Eğitim Programlarımız</h2>

@php($rows0 = $sectionRows('courses'))

@if ($item = $rows0->values()->get(0))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-sm" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-2.5 py-0.5 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">Başlangıç & Orta</span>
<span class="px-2.5 py-0.5 rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface font-label text-label-sm">18+ Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a class="w-full text-center py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-sm" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="flex items-center gap-gutter-xs">
<span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Çocuk</span>
<span class="px-2.5 py-0.5 rounded-full bg-light-surface border border-light-outline-variant text-light-on-surface font-label text-label-sm">4–11 Yaş</span>
</div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
<a class="w-full text-center py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $detailUrl($item) }}">Detay & Kayıt</a>
</article>
@endif

</section>
@endif


@include('themes.stitch-kit.more-modules')
</main>

<nav aria-label="Hızlı iletişim çubuğu" class="fixed bottom-0 inset-x-0 z-50 bg-light-surface border-t border-light-outline-variant px-mobile-margin py-2.5 grid grid-cols-3 gap-gutter-xs">

@if ($settings?->phone)
<a class="flex items-center justify-center gap-1 py-2.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-md text-light-on-surface" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">call</span>
<span>Ara</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="flex items-center justify-center gap-1 py-2.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-md text-success" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">chat</span>
<span>WhatsApp</span>
</a>
@endif


@if ($contactUrl)
<a class="flex items-center justify-center py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-md" href="{{ $contactUrl }}">
<span>Teklif Al</span>
</a>
@endif

</nav>
