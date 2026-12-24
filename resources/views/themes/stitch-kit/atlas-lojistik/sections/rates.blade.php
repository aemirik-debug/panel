@use('App\Support\SectorPortal')
@if (isset($navigation['rates']) && $sectionRows('rates')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['rates']['layout'] ?? '' }}" class="py-section bg-light-surface">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-primary">Operasyonel Çözümler</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">{{ $managedHeading('rates', 'Hizmetlerimiz') }}</h2>
@if ($customDescription = $managedDescription('rates'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>

@if ($navigation['rates']['url'] ?? null)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline" href="{{ $navigation['rates']['url'] ?? null }}">
<span>Tüm Hizmetleri İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">chevron_right</span>
</a>
@endif

</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">


@php($rows0 = $sectionRows('rates'))

@if ($item = $rows0->values()->get(0))
<article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<div class="w-12 h-12 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined text-headline-md">local_shipping</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<ul class="flex flex-col gap-gutter-xs text-body-sm text-light-on-surface-variant">
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Komple (FTL) ve parsiyel (LTL) yükleme</span>
</li>
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>81 ilde planlı ekspres teslimat</span>
</li>
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Anlık e-İrsaliye ve teslimat kanıtı</span>
</li>
</ul>
</div>
<a class="font-label text-label-md text-light-primary inline-flex items-center gap-gutter-xs hover:underline" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endif



@if ($item = $rows0->values()->get(1))
<article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<div class="w-12 h-12 rounded bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined text-headline-md">directions_car</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<ul class="flex flex-col gap-gutter-xs text-body-sm text-light-on-surface-variant">
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>12–48 ay esnek operasyonel kiralama</span>
</li>
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Periyodik bakım, kasko ve MTV dahil</span>
</li>
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Yakıt ve OGS/HGS tek fatura yönetimi</span>
</li>
</ul>
</div>
<a class="font-label text-label-md text-light-primary inline-flex items-center gap-gutter-xs hover:underline" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endif



@if ($item = $rows0->values()->get(2))
<article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<div class="w-12 h-12 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined text-headline-md">warehouse</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<ul class="flex flex-col gap-gutter-xs text-body-sm text-light-on-surface-variant">
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>45.000 m² raf ve soğuk hava deposu</span>
</li>
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Barkodlu WMS stok ve sipariş takibi</span>
</li>
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Cross-docking ve paletleme hizmeti</span>
</li>
</ul>
</div>
<a class="font-label text-label-md text-light-primary inline-flex items-center gap-gutter-xs hover:underline" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endif



@if ($item = $rows0->values()->get(3))
<article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<div class="w-12 h-12 rounded bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined text-headline-md">build_circle</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<ul class="flex flex-col gap-gutter-xs text-body-sm text-light-on-surface-variant">
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Mobil yol yardım ve çekici filosu</span>
</li>
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Anlaşmalı 180+ yetkili servis ağı</span>
</li>
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Kesintisiz operasyon için ikame araç</span>
</li>
</ul>
</div>
<a class="font-label text-label-md text-light-primary inline-flex items-center gap-gutter-xs hover:underline" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endif

@foreach ($rows0->slice(4) as $item)
<article class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="flex flex-col gap-gutter-md">
<div class="w-12 h-12 rounded bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined text-headline-md">build_circle</span>
</div>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<ul class="flex flex-col gap-gutter-xs text-body-sm text-light-on-surface-variant">
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Mobil yol yardım ve çekici filosu</span>
</li>
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Anlaşmalı 180+ yetkili servis ağı</span>
</li>
<li class="flex items-start gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-light-primary shrink-0">check</span>
<span>Kesintisiz operasyon için ikame araç</span>
</li>
</ul>
</div>
<a class="font-label text-label-md text-light-primary inline-flex items-center gap-gutter-xs hover:underline" href="{{ $detailUrl($item) }}">
<span>Detaylı Bilgi</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</article>
@endforeach

</div>
</div>
</section>
@endif
