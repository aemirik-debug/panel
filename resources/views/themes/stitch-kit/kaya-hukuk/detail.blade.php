@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<header class="sticky top-0 z-40 bg-surface border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-gutter-lg h-20 flex items-center justify-between gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-3 shrink-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<svg aria-hidden="true" class="shrink-0" fill="none" height="36" viewbox="0 0 36 36" width="36">
<rect fill="#111D2E" height="36" rx="4" width="36"></rect>
<path d="M11 10V26M11 18L19 10M14.5 14.5L20.5 26" stroke="#FDFDFB" stroke-linecap="square" stroke-width="1.75"></path>
<path d="M25 10V26" stroke="#8B6B3D" stroke-linecap="square" stroke-width="1.75"></path>
</svg>
<div class="flex flex-col">
<span class="font-headline text-title-lg text-on-surface leading-tight">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Hukuk ve Danışmanlık</span>
</div>

@endif
</a>
@endif

<nav aria-label="Ana gezinme" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['expertise']['url'] ?? null)
<a class="font-label text-label-lg text-secondary transition-colors duration-state-change" href="{{ $navigation['expertise']['url'] ?? null }}">Uzmanlık Alanları</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="{{ $navigation['people']['url'] ?? null }}">Ekibimiz</a>
@endif


@if ($navigation['articles']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="{{ $navigation['articles']['url'] ?? null }}">Yayınlar & Mevzuat</a>
@endif


@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-gutter-sm shrink-0">
<span class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded border border-primary text-primary bg-surface hover:bg-primary hover:text-on-primary transition-colors duration-state-change" data-component-id="button-accent" data-component-type="button" data-component-variant="secondary">
<span class="font-label text-label-lg">Görüşme Talep Et</span>
</span>
</div>
</div>
</header>
<main class="flex-1">

<section class="bg-surface-container border-b border-outline-variant py-12">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-lg">

<nav aria-label="İçerik yolu" data-component-id="breadcrumb-standard" data-component-type="breadcrumb" data-component-variant="standard">
<ol class="flex flex-wrap items-center gap-2 font-body text-body-sm text-on-surface-variant">
<li class="flex items-center gap-2">

@if (SectorPortal::url('home'))
<a class="hover:text-secondary transition-colors duration-state-change" href="{{ SectorPortal::url('home') }}"><span>Ana Sayfa</span></a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
</li>
<li class="flex items-center gap-2">

@if ($navigation['expertise']['url'] ?? null)
<a class="hover:text-secondary transition-colors duration-state-change" href="{{ $navigation['expertise']['url'] ?? null }}"><span>Uzmanlık Alanları</span></a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
</li>
<li aria-current="page" class="text-on-surface">
<span class="font-label text-label-md">Şirketler Hukuku</span>
</li>
</ol>
</nav>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
<div class="lg:col-span-7 flex flex-col gap-gutter-md">
<div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded bg-secondary-container text-on-secondary-container">
<span class="font-label text-label-md uppercase tracking-wider">01 · Kurumsal Danışmanlık</span>
</div>
<h1 class="font-headline text-display-lg text-on-surface text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">{{ $description }}</p>
</div>
<div class="lg:col-span-5">
<div class="rounded overflow-hidden border border-outline-variant bg-surface">
<img alt="{{ $title }}" class="w-full aspect-video object-cover" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/kaya-hukuk/bf068b8f80e732.webp') }}"/>
</div>
</div>
</div>
</div>
</section>

<section class="py-section bg-surface border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

<div class="lg:col-span-8 flex flex-col gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm">
<h2 class="font-headline text-headline-md text-on-surface">Genel Bakış</h2>
<p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>
</div>
<div class="flex flex-col gap-gutter-md bg-surface-container-low border border-outline-variant rounded p-gutter-lg">
<h2 class="font-headline text-headline-sm text-on-surface">Neler Sunuyoruz</h2>
<ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<li class="flex items-start gap-2.5">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Şirket kuruluşu, şube ve irtibat bürosu açılışları</span>
</li>
<li class="flex items-start gap-2.5">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Hukuki durum tespiti (Due Diligence) raporlaması</span>
</li>
<li class="flex items-start gap-2.5">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Pay sahipleri (SHA) ve hisse devir sözleşmeleri</span>
</li>
<li class="flex items-start gap-2.5">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Genel kurul ve yönetim kurulu kararlarının hazırlanması</span>
</li>
<li class="flex items-start gap-2.5">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Bölünme, tür değiştirme ve tasfiye süreçleri</span>
</li>
<li class="flex items-start gap-2.5">
<span aria-hidden="true" class="material-symbols-outlined text-[20px] text-secondary mt-0.5">check_circle</span>
<span class="font-body text-body-md text-on-surface">Yönetici sorumluluk sigortası ve uyum denetimi</span>
</li>
</ul>
</div>
<div class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-sm text-on-surface">Çalışma Sürecimiz ve Avantajlar</h2>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
<div class="border border-outline-variant rounded p-gutter-md bg-surface">
<span class="font-label text-label-md text-secondary tabular-nums">ADIM 01</span>
<h3 class="font-title text-title-md text-on-surface mt-1">Risk Analizi</h3>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant mt-1">Mevcut ortaklık yapısı ve ticari sözleşmelerin kapsamlı incelenmesi.</p>
@endif

</div>
<div class="border border-outline-variant rounded p-gutter-md bg-surface">
<span class="font-label text-label-md text-secondary tabular-nums">ADIM 02</span>
<h3 class="font-title text-title-md text-on-surface mt-1">Yapılandırma</h3>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant mt-1">Vergi ve ticaret hukuku açısından en verimli hukuki modelin kurgulanması.</p>
@endif

</div>
<div class="border border-outline-variant rounded p-gutter-md bg-surface">
<span class="font-label text-label-md text-secondary tabular-nums">ADIM 03</span>
<h3 class="font-title text-title-md text-on-surface mt-1">Uygulama & Temsil</h3>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant mt-1">Ticaret sicili, Rekabet Kurumu ve noter süreçlerinin eksiksiz tamamlanması.</p>
@endif

</div>
</div>
</div>

<div class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-sm text-on-surface">Ofis & Çalışma Ortamımızdan Görseller</h2>
<div class="grid grid-cols-3 gap-gutter-md">

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-full aspect-video object-cover rounded border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-full aspect-video object-cover rounded border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][2] ?? null, 960))
<img alt="{{ $title }}" class="w-full aspect-video object-cover rounded border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][2] ?? null, 960) }}"/>
@endif

</div>
</div>
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md bg-surface-container border border-outline-variant rounded p-gutter-lg">
<div class="flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[28px] text-secondary">picture_as_pdf</span>
<div>
<h3 class="font-title text-title-md text-on-surface">2027 Şirketler Hukuku Hizmet Broşürü (PDF)</h3>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant text-balance">Kapsam, süreç takvimi ve referans özetleri · 1.4 MB</p>
@endif

</div>
</div>
<span class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded bg-primary text-on-primary hover:bg-primary-container transition-colors duration-state-change cursor-pointer shrink-0" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">download</span>
<span class="font-label text-label-lg">Broşürü İndir</span>
</span>
</div>
</div>

<aside class="lg:col-span-4 lg:sticky lg:top-28">
<article class="bg-surface-container border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md" data-component-id="card-action" data-component-type="card" data-component-variant="action">
<header class="border-b border-outline-variant pb-gutter-sm">
<span class="font-label text-label-md text-on-secondary-container uppercase tracking-wider">Uzman Ekiple Görüşün</span>
<h2 class="font-headline text-headline-sm text-on-surface mt-1">Randevu / Bilgi İste</h2>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant text-balance mt-1">Şirketler Hukuku departmanımız 1 iş günü içinde dönüş yapar.</p>
@endif

</header>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-sm" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-1">
<span class="font-label text-label-md text-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1">
<span class="font-label text-label-md text-on-surface">Telefon</span>
<input autocomplete="tel" class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-1">
<span class="font-label text-label-md text-on-surface">Kısa Not</span>
<textarea class="w-full rounded border border-outline-variant bg-surface px-3 py-2 font-body text-body-md text-on-surface" maxlength="3500" name="message" rows="3">{{ old('message') }}</textarea>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="w-full mt-2 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-primary text-on-primary hover:bg-primary-container transition-colors duration-state-change cursor-pointer" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span class="font-label text-label-lg">Hızlı Teklif Al</span>
</button>
</form>
@endif

<footer class="border-t border-outline-variant pt-gutter-sm flex flex-col gap-2">

@if ($settings?->phone)
<a class="flex items-center justify-between px-3 py-2 rounded bg-surface border border-outline-variant hover:border-secondary transition-colors duration-state-change" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span class="flex items-center gap-2 font-label text-label-md text-on-surface">
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary">call</span>
                    Doğrudan Ara
                  </span>
<span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="flex items-center justify-between px-3 py-2 rounded bg-surface border border-outline-variant hover:border-secondary transition-colors duration-state-change" href="{{ $whatsapp ?? null }}">
<span class="flex items-center gap-2 font-label text-label-md text-on-surface">
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary">chat</span>
                    WhatsApp Kurumsal Hat
                  </span>
<span aria-hidden="true" class="material-symbols-outlined text-[16px] text-on-surface-variant">open_in_new</span>
</a>
@endif

</footer>
</article>
</aside>
</div>
</section>


@if ($relatedRecords->isNotEmpty())
<section class="py-section bg-surface-container">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<h2 class="font-headline text-headline-md text-on-surface">Diğer Benzer Çalışmalar / Hizmetler</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows0 = $relatedRecords)

@if ($item = $rows0->values()->get(0))
<a class="group h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-sm hover:border-secondary transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary tabular-nums">04</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary">İncele →</span>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="group h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-sm hover:border-secondary transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary tabular-nums">05</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary">İncele →</span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="group h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-sm hover:border-secondary transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-1">
<span class="font-label text-label-md text-secondary tabular-nums">02</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant mt-1">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="font-label text-label-sm text-primary group-hover:text-secondary">İncele →</span>
</a>
@endif

</div>
</div>
</section>
@endif

</main>

<footer class="bg-primary text-on-primary border-t border-primary-container">
<div class="max-w-7xl mx-auto px-gutter-lg py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-on-primary">{{ $siteName }}</span>
<p class="font-body text-body-sm text-on-primary-container">İstanbul Barosu’na kayıtlı bağımsız avukatlık ve hukuki danışmanlık ortaklığı. MoonPik CMS Kurumsal Klasik şablonu.</p>
</div>
<div class="flex flex-col gap-2">
<h3 class="font-label text-label-md text-secondary-container uppercase tracking-wider mb-1">Uzmanlık Alanları</h3>
<span class="font-body text-body-sm text-on-primary-container hover:text-on-primary">Şirketler Hukuku</span>
<span class="font-body text-body-sm text-on-primary-container hover:text-on-primary">İş Hukuku</span>
<span class="font-body text-body-sm text-on-primary-container hover:text-on-primary">Gayrimenkul Hukuku</span>
<span class="font-body text-body-sm text-on-primary-container hover:text-on-primary">Sözleşmeler & Tahkim</span>
</div>
<div class="flex flex-col gap-2">
<h3 class="font-label text-label-md text-secondary-container uppercase tracking-wider mb-1">Kurumsal</h3>

@if (SectorPortal::url('about'))
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="{{ $navigation['people']['url'] ?? null }}">Ekibimiz</a>
@endif


@if ($navigation['articles']['url'] ?? null)
<a class="font-body text-body-sm text-on-primary-container hover:text-on-primary" href="{{ $navigation['articles']['url'] ?? null }}">Yayınlar & Mevzuat</a>
@endif

<span class="font-body text-body-sm text-on-primary-container hover:text-on-primary">KVKK Aydınlatma Metni</span>
</div>
<div class="flex flex-col gap-2">
<h3 class="font-label text-label-md text-secondary-container uppercase tracking-wider mb-1">İletişim</h3>
<p class="font-body text-body-sm text-on-primary-container">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Büyükdere Cad. No: 185, Levent, Beşiktaş / İstanbul
@endif
</p>
<p class="font-body text-body-sm text-on-primary-container tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</p>
<p class="font-body text-body-sm text-on-primary-container">
@if ($settings?->email){{ $settings->email }}@endif
</p>
</div>
</div>
<div class="border-t border-primary-container">
<div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
<span class="font-body text-body-sm text-on-primary-container">© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span class="font-label text-label-sm text-on-primary-container">Pazartesi – Cuma · 09:00 – 18:30</span>
</div>
</div>
</footer>
</div>
