@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col pb-20">

<header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md py-3 flex items-center justify-between gap-2">

@if ($navigation['supplies']['url'] ?? null)
<a class="inline-flex items-center gap-1 font-label text-label-md text-on-surface" href="{{ $navigation['supplies']['url'] ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">arrow_back</span>
<span>Katalog</span>
</a>
@endif

<span class="font-mono text-mono-sm text-primary">TF-CNC-500X</span>
<button aria-label="Paylaş" class="w-9 h-9 rounded border border-outline-variant flex items-center justify-center text-on-surface" data-kit-share="" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">share</span>
</button>
<button type="button" class="kit-menu-fallback" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
</header>
<main class="flex-1 flex flex-col gap-gutter-lg px-gutter-md py-gutter-md">

<div class="flex flex-col gap-2">
<div class="flex gap-gutter-sm overflow-x-auto snap-x snap-mandatory pb-1">
<div class="w-full shrink-0 snap-center border border-outline-variant rounded overflow-hidden">
<img alt="TF-CNC-500X Görünüm 1" class="w-full h-56 object-cover" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/teknoform-sanayi/ca8be5f6d10f44.webp') }}"/>
</div>
<div class="w-full shrink-0 snap-center border border-outline-variant rounded overflow-hidden">
<img alt="{{ $title }}" class="w-full h-56 object-cover" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/teknoform-sanayi/acfd7a489b9801.webp') }}"/>
</div>
</div>
<div class="flex items-center justify-center gap-1.5">
<span class="w-5 h-1.5 rounded-full bg-primary"></span>
<span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
<span class="w-1.5 h-1.5 rounded-full bg-outline-variant"></span>
</div>
</div>

<div class="flex flex-col gap-2">
<span class="inline-flex self-start px-2.5 py-0.5 rounded-sm bg-primary-container text-on-primary-container font-label text-label-sm">CNC İŞLEME GRUBU</span>
<h1 class="font-headline text-display-lg-mobile text-on-surface">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="kit-detail-copy">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>

<p class="font-body text-body-md text-on-surface-variant">{{ $description }}</p>
</div>

<div class="border border-outline-variant rounded overflow-hidden">
<div class="bg-surface-container-low px-gutter-md py-2.5 border-b border-outline-variant font-label text-label-md text-on-surface">Teknik Özellikler</div>
<div class="divide-y divide-outline-variant font-body text-body-md">
<div class="px-gutter-md py-2.5 flex items-center justify-between">
<span class="text-on-surface-variant">Devir Hızı</span>
<span class="font-mono text-mono-sm text-on-surface tabular-nums">18.000 dev/dk</span>
</div>
<div class="px-gutter-md py-2.5 flex items-center justify-between bg-surface-container-low">
<span class="text-on-surface-variant">Konik Arayüz</span>
<span class="font-mono text-mono-sm text-on-surface">HSK-A63</span>
</div>
<div class="px-gutter-md py-2.5 flex items-center justify-between">
<span class="text-on-surface-variant">Güç / Tork</span>
<span class="font-mono text-mono-sm text-on-surface tabular-nums">28 kW / 145 Nm</span>
</div>
<div class="px-gutter-md py-2.5 flex items-center justify-between bg-surface-container-low">
<span class="text-on-surface-variant">Salgı Toleransı</span>
<span class="font-mono text-mono-sm text-primary tabular-nums">≤ 0.002 mm</span>
</div>
</div>
</div>

<span class="w-full py-3 rounded border border-outline-variant bg-surface-container-low flex items-center justify-center gap-2 font-label text-label-lg text-on-surface">
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-primary">picture_as_pdf</span>
<span>Teknik PDF İndir (4.2 MB)</span>
</span>
</main>

<div class="fixed bottom-0 left-0 right-0 z-30 bg-surface border-t border-outline-variant px-gutter-md py-3 flex items-center gap-2">

@if ($settings?->phone)
<a aria-label="Hemen Ara" class="w-12 h-11 rounded border border-outline-variant flex items-center justify-center text-primary" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">call</span>
</a>
@endif


@if ($contactUrl)
<a class="flex-1 h-11 rounded bg-primary text-on-primary flex items-center justify-center font-label text-label-lg" href="{{ (($requestLabel ?? null) && !$demo) ? '#mobil-kayit-talebi' : $contactUrl }}">
        Hızlı Teklif Al
      </a>
@endif

</div>
</div>
