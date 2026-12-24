@use('App\Support\SectorPortal')
@if (isset($navigation['articles']) && $sectionRows('articles')->isNotEmpty())
<section data-mp-section-layout="{{ $sectionSettings['articles']['layout'] ?? '' }}" class="bg-surface-container py-section border-b border-outline-variant" id="yayinlar">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-2">
<span class="font-label text-label-md text-on-secondary-container uppercase tracking-wider">Bilgi Bankası</span>
<h2 class="font-headline text-headline-lg text-on-surface text-balance">{{ $managedHeading('articles', 'Yayınlar, Mevzuat Notları & Sık Sorulan Sorular') }}</h2>
@if ($customDescription = $managedDescription('articles'))<p class="mp-section-description">{{ $customDescription }}</p>@endif

</div>

@if ($navigation['articles']['url'] ?? null)
<a class="font-label text-label-lg text-primary hover:text-secondary inline-flex items-center gap-1.5 transition-colors duration-state-change" href="{{ $navigation['articles']['url'] ?? null }}">
<span>Tüm Yayınları Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
@endif

</div>
<div data-mp-managed-grid class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows2 = $sectionRows('articles'))

@if ($item = $rows2->values()->get(0))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container-high overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<span class="font-label text-label-md text-secondary">Şirketler Hukuku · 18 Aralık 2026</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(1))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container-high overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<span class="font-label text-label-md text-secondary">Sözleşmeler · 11 Aralık 2026</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows2->values()->get(2))
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container-high overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<span class="font-label text-label-md text-secondary">Gayrimenkul · 02 Aralık 2026</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows2->slice(3) as $item)
<article class="h-full bg-surface border border-outline-variant rounded overflow-hidden flex flex-col relative" data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" data-kit-record="">
<div class="aspect-video bg-surface-container-high overflow-hidden">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-full object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
<span class="font-label text-label-md text-secondary">Gayrimenkul · 02 Aralık 2026</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant text-pretty">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>

<div class="bg-surface border border-outline-variant rounded p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
<h3 class="font-headline text-headline-sm text-on-surface">Sık Sorulan Sorular</h3>

<div class="flex flex-col divide-y divide-outline-variant border border-outline-variant rounded bg-surface overflow-hidden px-gutter-md" data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group">
<details class="group" open="">
<summary class="flex items-center justify-between gap-gutter-md py-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface">
<span>Kurumsal hukuk danışmanlığı hizmeti hangi kapsamlarda sunulmaktadır?</span>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary group-open:rotate-180 transition-transform duration-state-change">expand_more</span>
</summary>
<div class="pb-gutter-md">
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Şirketinizin günlük ticari faaliyetleri için sürekli aylık danışmanlık (retainer) modelinin yanı sıra birleşme, devralma veya dava süreçlerine özel proje bazlı hukuki destek sunmaktayız.
                  </p>
</div>
</details>
<details class="group">
<summary class="flex items-center justify-between gap-gutter-md py-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface">
<span>İlk görüşme ve ön değerlendirme süreci nasıl işlemektedir?</span>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary group-open:rotate-180 transition-transform duration-state-change">expand_more</span>
</summary>
<div class="pb-gutter-md">
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Danışmanlık talebiniz ulaştıktan sonra en geç 1 iş günü içinde ilgili alan ortağımız tarafından dönüş yapılır ve İstanbul ofisimizde veya çevrimiçi ortamda gizlilik esaslı ön görüşme gerçekleştirilir.
                  </p>
</div>
</details>
<details class="group">
<summary class="flex items-center justify-between gap-gutter-md py-gutter-md cursor-pointer list-none font-title text-title-md text-on-surface">
<span>Yurt dışı bağlantılı sözleşme ve tahkim süreçlerini yürütüyor musunuz?</span>
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary group-open:rotate-180 transition-transform duration-state-change">expand_more</span>
</summary>
<div class="pb-gutter-md">
<p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Evet. ICC, ISTAC ve UNCITRAL tahkim kurallarına tabi uluslararası uyuşmazlıklarda ve sınır ötesi sözleşmelerde Türkçe, İngilizce ve Almanca temsil sağlıyoruz.
                  </p>
</div>
</details>
</div>
</div>
</div>
</section>
@endif
