@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col pb-24">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant px-gutter-md h-16 flex items-center justify-between">

@if (SectorPortal::url('home'))
<a class="inline-flex items-center gap-1.5 font-label text-label-md text-on-surface" href="{{ SectorPortal::url('home') }}">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">arrow_back</span>
<span>Geri</span>
</a>
@endif

<span class="font-headline text-title-sm text-on-surface">{{ $siteName }}</span>
<button aria-expanded="false" aria-label="Menü" class="w-9 h-9 rounded border border-outline-variant flex items-center justify-center" data-kit-menu-toggle="" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">menu</span>
</button>
</header>
<main class="flex-1 flex flex-col">

<section class="bg-surface-container border-b border-outline-variant px-gutter-md py-6 flex flex-col gap-3">
<nav aria-label="İçerik yolu" class="font-body text-body-sm text-on-surface-variant flex items-center gap-1.5 flex-wrap">
<span>Ana Sayfa</span>
<span aria-hidden="true" class="material-symbols-outlined text-[14px]">chevron_right</span>
<span>Uzmanlık</span>
<span aria-hidden="true" class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-on-surface font-bold">Şirketler Hukuku</span>
</nav>
<span class="inline-flex self-start px-2.5 py-0.5 rounded bg-secondary-container text-on-secondary-container font-label text-label-sm">01 · Kurumsal</span>
<h1 class="font-headline text-display-lg-mobile text-on-surface text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $description }}</p>
</section>

<section aria-label="Galeri" class="px-gutter-md py-6 bg-surface border-b border-outline-variant">
<div class="flex gap-3 overflow-x-auto pb-2 snap-x">
<img alt="{{ $title }}" class="w-72 aspect-video object-cover rounded border border-outline-variant shrink-0 snap-start" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/kaya-hukuk/bf068b8f80e732.webp') }}"/>

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-72 aspect-video object-cover rounded border border-outline-variant shrink-0 snap-start" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-72 aspect-video object-cover rounded border border-outline-variant shrink-0 snap-start" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif

</div>
</section>

<section class="px-gutter-md py-8 flex flex-col gap-6">
<div class="flex flex-col gap-2">
<h2 class="font-headline text-headline-lg-mobile text-on-surface">Genel Bakış</h2>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>
</div>
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex flex-col gap-3">
<h3 class="font-headline text-title-lg text-on-surface">Neler Sunuyoruz</h3>
<ul class="flex flex-col gap-2.5">
<li class="flex items-start gap-2">
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Şirket kuruluşu ve şube açılışları</span>
</li>
<li class="flex items-start gap-2">
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Due Diligence ve hisse devir sözleşmeleri</span>
</li>
<li class="flex items-start gap-2">
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Genel kurul ve yönetim kurulu kararları</span>
</li>
</ul>
</div>
<span class="w-full py-3 px-4 rounded border border-outline-variant bg-surface-container flex items-center justify-center gap-2 font-label text-label-lg text-on-surface">
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary">download</span>
<span>Hizmet Broşürünü İndir (PDF)</span>
</span>
</section>
</main>

<div class="fixed bottom-0 inset-x-0 z-40 bg-surface border-t border-outline-variant p-gutter-md flex items-center gap-3">

@if ($settings?->phone)
<a aria-label="Telefonla Ara" class="w-12 h-12 rounded border border-primary text-primary flex items-center justify-center shrink-0" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">call</span>
</a>
@endif


@if ($contactUrl)
<a class="flex-1 py-3 rounded bg-primary text-on-primary text-center font-label text-label-lg" href="{{ (($requestLabel ?? null) && !$demo) ? '#mobil-kayit-talebi' : $contactUrl }}">
<span>Randevu / Bilgi İste</span>
</a>
@endif

</div>
</div>
