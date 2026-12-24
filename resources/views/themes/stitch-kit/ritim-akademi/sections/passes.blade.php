@use('App\Support\SectorPortal')
@if (isset($navigation['passes']) && $sectionRows('passes')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['passes']['layout'] ?? '' }}" aria-labelledby="packages-heading" class="flex flex-col gap-gutter-xl" id="ders-programi">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-light-on-surface" id="packages-heading">{{ $managedHeading('passes', 'Ders Akışı ve Paketler') }}</h2>
<p class="font-body text-body-md text-light-on-surface-variant">{{ $managedDescription('passes') ?: "Haftalık stüdyo yoğunluğuna göre sana en uygun üyelik modelini seç." }}</p>
</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">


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
