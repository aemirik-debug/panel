@use('App\Support\SectorPortal')
<header class="sticky top-4 z-50 px-page-margin">
<div class="max-w-7xl mx-auto rounded-full bg-light-surface border border-light-outline-variant shadow-sm px-gutter-md lg:px-gutter-lg py-2.5 lg:py-3 flex flex-wrap items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm min-w-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">music_note</span>
</span>
<span class="font-headline text-title-lg text-light-on-surface">{{ $siteName }}</span>

@endif
</a>
@endif

<nav aria-label="Ana gezinme" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['courses']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['courses']['url'] ?? null }}">Programlar</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['people']['url'] ?? null }}">Eğitmenler</a>
@endif


@if ($navigation['classes']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['classes']['url'] ?? null }}">Ders Programı</a>
@endif


@if ($navigation['events_program']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['events_program']['url'] ?? null }}">Etkinlikler</a>
@endif


@if ($navigation['photo_sets']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['photo_sets']['url'] ?? null }}">Galeri</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>

@if ($contactUrl)
<a class="inline-flex items-center justify-center px-gutter-md lg:px-gutter-lg py-2 lg:py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $contactUrl }}">
        Ücretsiz Deneme Dersi
      </a>
@endif

</div>
</header>
<main class="max-w-7xl mx-auto px-page-margin py-section-sm flex flex-col gap-section" id="ust">
@if (isset($customPage))
    @include('themes.site.information')
@else


<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
<div class="lg:col-span-6 flex flex-col gap-gutter-md">
<span class="self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">2016'dan Beri Sahnede</span>
<h1 class="font-display text-display-md text-light-on-surface text-balance">{{ ($presentation['about_heading'] ?? null) ?: $page?->title ?: ($demo ? $kit['about_title'] : 'Hakkımızda') }}</h1>
@if ($page?->content)<div class="mp-site-prose mp-site-rich">{!! \Illuminate\Support\Str::sanitizeHtml($page->content) !!}</div>@endif

<p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $page?->excerpt ?: ($demo ? 'Ritim Akademi, Kadıköy Moda\'da 1.200 m²\'lik akustik yalıtımlı dans ve müzik stüdyolarıyla kuruldu. Amacımız yalnızca teknik öğretmek değil, her öğrencinin kendi ifade alanını özgürce keşfedeceği sıcak bir sanat topluluğu yaratmak.' : $heroIntro) }}</p>
</div>
<div class="lg:col-span-6">
<img alt="{{ $siteName }} stüdyo ve fuaye alanı" class="w-full h-80 object-cover rounded-card border border-light-outline-variant" decoding="async" loading="lazy" src="{{ ($page?->featured_image ? SectorPortal::image($page->featured_image, 960) : null) ?: asset('studio/sectors/kits/ritim-akademi/55b028d3cd8c65.webp') }}"/>
</div>
</section>


@if ($demo)
<section aria-label="Akademi istatistikleri" class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
<div class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-display text-display-md text-light-primary tabular-nums">10+</span>
<span class="font-label text-label-md text-light-on-surface">Yıllık Akademi Deneyimi</span>
</div>
<div class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-display text-display-md text-light-primary tabular-nums">1.850</span>
<span class="font-label text-label-md text-light-on-surface">Aktif & Mezun Öğrenci</span>
</div>
<div class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-display text-display-md text-light-primary tabular-nums">6</span>
<span class="font-label text-label-md text-light-on-surface">Profesyonel Stüdyo Salonu</span>
</div>
<div class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-display text-display-md text-light-primary tabular-nums">%98</span>
<span class="font-label text-label-md text-light-on-surface">Öğrenci Memnuniyeti</span>
</div>
</section>
@else
@include('themes.site.metrics')
@endif



@if (isset($navigation['people']) && $people->isNotEmpty())
<section class="flex flex-col gap-gutter-lg">
<h2 class="font-headline text-headline-lg text-light-on-surface">Akademi Yönetim & Sanat Kurulu</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">

@php($rows0 = $people)

@if ($item = $rows0->values()->get(0))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex items-center gap-gutter-md relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-20 h-20 object-cover rounded-full shrink-0" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex items-center gap-gutter-md relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-20 h-20 object-cover rounded-full shrink-0" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex items-center gap-gutter-md relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-20 h-20 object-cover rounded-full shrink-0" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endif

@foreach ($rows0->slice(3) as $item)
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex items-center gap-gutter-md relative" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-20 h-20 object-cover rounded-full shrink-0" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div>
<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-primary">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a aria-label="{{ SectorPortal::copy($item, 'title') }}" class="kit-cover-link" href="{{ $detailUrl($item) }}"></a></article>
@endforeach

</div>
</section>
@endif



@if ($faq->isNotEmpty())
<section class="flex flex-col gap-gutter-lg max-w-3xl" id="sss">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-lg text-light-on-surface">Sık Sorulan Sorular</h2>
<p class="font-body text-body-md text-light-on-surface-variant">Kayıt süreci, deneme dersleri ve stüdyo kuralları hakkında merak edilenler.</p>
</div>
<div class="flex flex-col gap-gutter-md" data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group">

@foreach ($faq as $item)
<details class="group rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg" open="">
<summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none font-body text-title-md text-light-on-surface">
<span>{{ $item->title }}</span>
<span aria-hidden="true" class="material-symbols-outlined text-light-primary transition-transform duration-surface-enter group-open:rotate-180">expand_more</span>
</summary>
<div class="pt-gutter-md mt-gutter-md border-t border-light-outline-variant">
<p class="font-body text-body-md text-light-on-surface-variant">{{ $item->summary }}</p>
</div>
</details>
@endforeach




</div>
</section>
@endif
    @include('themes.site.blocks', ['placement' => 'about'])
@endif
</main>

<footer class="border-t border-light-outline-variant bg-light-surface-container-low mt-section">
<div class="max-w-7xl mx-auto px-page-margin py-section-sm grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
<div class="md:col-span-2 flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-light-on-surface">Ritim Akademi — Dans ve Sanat Okulu</span>
<p class="font-body text-body-sm text-light-on-surface-variant max-w-prose">MoonPik CMS altyapısı ile modüler ve yüksek performanslı kurumsal akademi şablonu.</p>
</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Hızlı Bağlantılar</span>

@if ($navigation['courses']['url'] ?? null)
<a class="font-body text-body-sm text-light-on-surface-variant" href="{{ $navigation['courses']['url'] ?? null }}">Programlar</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-body text-body-sm text-light-on-surface-variant" href="{{ $navigation['people']['url'] ?? null }}">Eğitmenler</a>
@endif

</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Çalışma Saatleri</span>
<span class="font-body text-body-sm text-light-on-surface-variant">Hafta İçi: 10:00 – 22:30</span>
</div>
</div>
</footer>
