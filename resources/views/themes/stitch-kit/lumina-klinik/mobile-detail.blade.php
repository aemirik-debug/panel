@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col pb-24">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
<div class="px-page-margin-mobile h-16 flex items-center justify-between gap-gutter-sm">

@if ($navigation['clinical_services']['url'] ?? null)
<a class="inline-flex items-center gap-1 text-on-surface font-label text-label-lg" href="{{ $navigation['clinical_services']['url'] ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">arrow_back</span>
<span>Tedaviler</span>
</a>
@endif

<span class="font-headline text-headline-sm text-on-surface">{{ $siteName }}</span>
<button aria-expanded="false" aria-label="Menü" class="inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant bg-surface-container-lowest text-on-surface" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" data-kit-menu-toggle="" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">menu</span>
</button>
</div>
</header>
<main class="flex-1 px-page-margin-mobile py-gutter-lg flex flex-col gap-gutter-lg">

<nav aria-label="Sayfa Yolu">
<ol class="flex flex-wrap items-center gap-1.5 text-on-surface-variant">
<li class="font-body text-body-sm">Ana Sayfa</li>
<li aria-hidden="true"><span class="material-symbols-outlined text-body-sm">chevron_right</span></li>
<li class="font-body text-body-sm">Tedaviler</li>
<li aria-hidden="true"><span class="material-symbols-outlined text-body-sm">chevron_right</span></li>
<li aria-current="page" class="font-body text-body-sm text-on-surface font-medium">İmplant</li>
</ol>
</nav>

<div class="flex flex-col gap-gutter-sm">
<span class="self-start px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Cerrahi & İmplantoloji</span>
<h1 class="font-headline text-display-lg-mobile text-on-surface text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $description }}</p>
</div>

<div class="flex flex-col gap-gutter-xs">
<div aria-label="Tedavi Görselleri" class="flex gap-gutter-md overflow-x-auto snap-x snap-mandatory pb-2">
<img alt="{{ $title }}" class="w-80 shrink-0 h-52 object-cover rounded-md border border-outline-variant snap-start" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/lumina-klinik/3a1354395c002a.webp') }}"/>

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-80 shrink-0 h-52 object-cover rounded-md border border-outline-variant snap-start" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-80 shrink-0 h-52 object-cover rounded-md border border-outline-variant snap-start" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif

</div>
<span class="font-label text-label-sm text-on-surface-variant">Görselleri görmek için yana kaydırın</span>
</div>

<section class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-outline-variant">
<h2 class="font-headline text-headline-md text-on-surface">Genel Bakış</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>
</section>
<section class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-outline-variant">
<h2 class="font-headline text-headline-md text-on-surface">Tedavi Süreci</h2>
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-md flex flex-col gap-1">
<span class="font-label text-label-sm text-primary">1. Aşama</span>
<h3 class="font-title text-title-md text-on-surface">3D Tomografi & Planlama</h3>
<p class="font-body text-body-sm text-on-surface-variant">Kemik hacmi analiz edilerek size özel cerrahi rehber hazırlanır.</p>
</div>
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-md flex flex-col gap-1">
<span class="font-label text-label-sm text-primary">2. Aşama</span>
<h3 class="font-title text-title-md text-on-surface">Ağrısız İmplant Uygulaması</h3>
<p class="font-body text-body-sm text-on-surface-variant">Lokal anestezi altında 20–30 dakikada konforlu yerleştirme.</p>
</div>
</section>
</main>

<div class="fixed bottom-0 inset-x-0 z-40 bg-surface-container-lowest border-t border-outline-variant px-page-margin-mobile py-3">

@if ($contactUrl)
<a class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary py-3 rounded" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ (($requestLabel ?? null) && !$demo) ? '#mobil-kayit-talebi' : $contactUrl }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">calendar_month</span>
<span class="font-label text-label-lg">Randevu / Bilgi İste</span>
</a>
@endif

</div>
</div>
