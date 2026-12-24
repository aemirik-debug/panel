@use('App\Support\SectorPortal')
<header class="sticky top-0 z-50 bg-light-surface text-light-on-surface border-b border-light-outline-variant">
<div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-3 sm:gap-6">

@if (SectorPortal::url('home'))
<a class="flex flex-col leading-tight min-w-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="font-headline text-headline-sm tracking-tight">{{ $siteName }}</span>
<span class="font-body text-label-sm text-light-on-surface-variant truncate">Butik Otel & Restoran</span>

@endif
</a>
@endif

<nav aria-label="Ana Menü" class="hidden lg:flex items-center gap-7">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['rooms']['url'] ?? null)
<a class="font-body text-label-lg text-light-primary" href="{{ $navigation['rooms']['url'] ?? null }}">Odalar</a>
@endif


@if ($navigation['dining']['url'] ?? null)
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['dining']['url'] ?? null }}">Restoran & Menü</a>
@endif


@if ($navigation['tours']['url'] ?? null)
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['tours']['url'] ?? null }}">Deneyimler</a>
@endif


@if (SectorPortal::url('about'))
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Hakkımızda & SSS</a>
@endif


@if ($contactUrl)
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ $contactUrl }}">Konum & İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-2 sm:gap-4 shrink-0">
<div aria-label="Dil Seçimi" class="hidden sm:inline-flex items-center rounded border border-light-outline-variant p-0.5 text-label-sm" role="group">

@if ($english)
<a class="px-2.5 py-1 rounded-sm bg-light-primary text-light-on-primary font-body text-label-sm" href="{{ SectorPortal::url('home', language: 'tr') }}">TR</a>
@endif


@if ($english)
<a class="px-2.5 py-1 rounded-sm text-light-on-surface-variant font-body text-label-sm" href="{{ SectorPortal::url('home', language: 'en') }}">EN</a>
@endif

</div>

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:opacity-90 transition-opacity duration-state-change shrink-0" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span class="font-body text-label-lg whitespace-nowrap">Rezervasyon Talebi</span>
</a>
@endif

</div>
</div>
</header>
<main class="max-w-7xl mx-auto px-6 py-10">

<nav aria-label="Sayfa Yolu" class="flex items-center gap-2 text-label-sm text-light-on-surface-variant mb-8">

@if (SectorPortal::url('home'))
<a class="hover:text-light-primary" href="{{ SectorPortal::url('home') }}">Ana Sayfa</a>
@endif

<span aria-hidden="true">></span>

@if ($navigation['rooms']['url'] ?? null)
<a class="hover:text-light-primary" href="{{ $navigation['rooms']['url'] ?? null }}">Odalar</a>
@endif

<span aria-hidden="true">></span>
<span class="text-light-on-surface font-medium">Mavi Taş Süit</span>
</nav>

<header class="flex flex-col gap-4 pb-8 border-b border-light-outline-variant mb-8">
<div class="flex flex-wrap items-center gap-3">
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-sm">Deniz Manzaralı Süit</span>
<span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">35 m² · 2 Kişilik · Kahvaltı Dahil</span>
</div>
<h1 class="font-headline text-headline-lg text-light-on-surface text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="font-body text-body-lg text-light-on-surface-variant max-w-3xl text-pretty">{{ $description }}</p>
</header>

<div class="mb-12">
<div class="overflow-hidden rounded border border-light-outline-variant mb-4">
<img alt="{{ $title }}" class="w-full h-[460px] object-cover" decoding="async" id="main-gallery-img" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/mavi-tas-otel/8a192f21827188.webp') }}"/>
</div>
<div class="grid grid-cols-3 sm:grid-cols-4 gap-4 max-w-xl">
<span class="overflow-hidden rounded border-2 border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-20 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif

</span>
<span class="overflow-hidden rounded border border-light-outline-variant hover:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">

@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-20 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif

</span>
<span class="overflow-hidden rounded border border-light-outline-variant hover:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">

@if (SectorPortal::image($record->details['gallery'][2] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-20 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][2] ?? null, 960) }}"/>
@endif

</span>
</div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start pb-16 border-b border-light-outline-variant">

<div class="lg:col-span-7 flex flex-col gap-10">
<section class="flex flex-col gap-3">
<h2 class="font-headline text-headline-md text-light-on-surface">Genel Bakış</h2>
<p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>
</section>
<section class="flex flex-col gap-4">
<h2 class="font-headline text-headline-md text-light-on-surface">Neler Sunuyoruz & Oda Özellikleri</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary">king_bed</span>
<span class="font-body text-body-md text-light-on-surface">King Size Ortopedik Yatak</span>
</div>
<div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary">balcony</span>
<span class="font-body text-body-md text-light-on-surface">Özel Deniz Manzaralı Balkon</span>
</div>
<div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary">coffee_maker</span>
<span class="font-body text-body-md text-light-on-surface">Nespresso & Bitki Çayı İstasyonu</span>
</div>
<div class="p-4 rounded bg-light-surface-container-low border border-light-outline-variant flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary">wifi</span>
<span class="font-body text-body-md text-light-on-surface">Yüksek Hızlı Fiber Wi-Fi</span>
</div>
</div>
</section>
<section class="flex flex-col gap-3">
<h2 class="font-headline text-headline-md text-light-on-surface">Konaklama Avantajları</h2>

@if ($demo && $module === $primaryModule)
<ul class="flex flex-col gap-2.5 text-body-md text-light-on-surface-variant list-disc pl-5">
<li>Zeytin avlusunda yöresel ürünlerden oluşan serpme Ege kahvaltısı dahildir.</li>
<li>Mavi Taş Restoran akşam servisinde öncelikli teras masa rezervasyonu.</li>
<li>İzmir Adnan Menderes Havalimanı'ndan özel VIP transfer imkânı (isteğe bağlı).</li>
</ul>
@endif

</section>
<div class="p-5 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-wrap items-center justify-between gap-4">
<div class="flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-light-on-primary-container">picture_as_pdf</span>
<div class="flex flex-col">
<span class="font-body text-title-md text-light-on-surface">Oda & Hizmet Kataloğu</span>
<span class="font-mono text-mono-sm text-light-on-surface-variant">PDF · 2.4 MB · 2027 Sezonu</span>
</div>
</div>
<span class="px-4 py-2 rounded border border-light-outline text-light-on-surface hover:bg-light-surface font-body text-label-lg">
            Broşürü İndir
          </span>
</div>
</div>

<aside class="lg:col-span-5 lg:sticky lg:top-28 p-8 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-6">
<div class="flex items-baseline justify-between pb-4 border-b border-light-outline-variant">
<div class="flex flex-col">
<span class="font-body text-label-sm text-light-on-surface-variant">Başlangıç Fiyatı</span>
<span class="font-headline text-headline-md text-light-on-surface tabular-nums">₺9.400 <span class="font-body text-body-md text-light-on-surface-variant">/ gece</span></span>
</div>
<span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-body text-label-sm">Müsait</span>
</div>
<div class="flex flex-col gap-1">
<h3 class="font-headline text-headline-sm text-light-on-surface">Hızlı Bilgi & Teklif Al</h3>
<p class="font-body text-body-md text-light-on-surface-variant">
            Seçtiğiniz tarihler için özel teklif ve müsaitlik durumunu öğrenin.
          </p>
</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-4" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Telefon</span>
<input autocomplete="tel" class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Kısa Not</span>
<textarea class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="2">{{ old('message') }}</textarea>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded bg-light-primary text-light-on-primary hover:opacity-90 transition-opacity duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span class="font-body text-label-lg">Teklif & Müsaitlik İste</span>
</button>
</form>
@endif

<div class="pt-4 border-t border-light-outline-variant flex items-center justify-between gap-4 text-label-lg">

@if ($settings?->phone)
<a class="inline-flex items-center gap-1.5 text-light-on-surface hover:underline" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">call</span>
<span>{{ $settings?->phone }}</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="inline-flex items-center gap-1.5 text-light-secondary hover:underline" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">chat</span>
<span>WhatsApp</span>
</a>
@endif

</div>
</aside>
</div>


@if ($relatedRecords->isNotEmpty())
<section class="pt-14 pb-8">
<h2 class="font-headline text-headline-md text-light-on-surface mb-8">Diğer Benzer Odalar & Hizmetler</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">

@php($rows0 = $relatedRecords)

@if ($item = $rows0->values()->get(0))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-6 flex flex-col flex-1 gap-3">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Bahçe Teraslı · 28 m²</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<a class="mt-auto pt-3 inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Odayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-6 flex flex-col flex-1 gap-3">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Özel Havuzlu · 52 m²</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<a class="mt-auto pt-3 inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Odayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="flex flex-col bg-light-surface-container-low border border-light-outline-variant rounded overflow-hidden h-full" data-kit-record="">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full aspect-[4/3] object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-6 flex flex-col flex-1 gap-3">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Deneyim · Tam Gün</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<a class="mt-auto pt-3 inline-flex items-center gap-1 font-body text-label-lg text-light-on-primary-container hover:underline" href="{{ $detailUrl($item) }}">
<span>Rotayı İncele</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
</div>
</article>
@endif

</div>
</section>
@endif

</main>

<footer class="bg-light-inverse-surface text-light-inverse-on-surface py-16 border-t border-light-outline-variant mt-12">
<div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-light-inverse-on-surface/15">
<div class="md:col-span-5 flex flex-col gap-3">
<span class="font-headline text-headline-md">{{ $siteName }}</span>
<p class="font-body text-body-md text-light-inverse-on-surface/80 max-w-md">
          Ege'nin dinginliğinde zanaatkâr misafirperverlik, taş mimari ve mevsimsel gastronomi.
        </p>
</div>
<div class="md:col-span-3 flex flex-col gap-3">
<span class="font-body text-label-lg">Keşfet</span>
<ul class="flex flex-col gap-2 text-body-md text-light-inverse-on-surface/80">
<li>
@if ($navigation['rooms']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['rooms']['url'] ?? null }}">Odalar & Süitler</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Hakkımızda & SSS</a>
@endif
</li>
<li>
@if ($contactUrl)
<a class="hover:underline" href="{{ $contactUrl }}">İletişim & Teklif</a>
@endif
</li>
</ul>
</div>
<div class="md:col-span-4 flex flex-col gap-3">
<span class="font-body text-label-lg">İletişim</span>
<p class="font-body text-body-md text-light-inverse-on-surface/80">
@if ($settings?->email){{ $settings->email }}@endif
<br/>
@if ($settings?->phone){{ $settings->phone }}@endif
<br/>Alaçatı, Çeşme / İzmir
        </p>
</div>
</div>
<div class="max-w-7xl mx-auto px-6 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-label-sm text-light-inverse-on-surface/70">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Hospitality Şablonu</span>
</div>
</footer>
