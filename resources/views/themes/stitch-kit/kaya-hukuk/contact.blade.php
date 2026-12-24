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
<a class="font-label text-label-lg text-on-surface hover:text-secondary transition-colors duration-state-change" href="{{ $navigation['expertise']['url'] ?? null }}">Uzmanlık Alanları</a>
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
<a class="font-label text-label-lg text-secondary transition-colors duration-state-change" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-gutter-sm shrink-0">
<a class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded border border-primary text-primary bg-surface hover:bg-primary hover:text-on-primary transition-colors duration-state-change" data-component-id="button-accent" data-component-type="button" data-component-variant="secondary" href="#form">
<span class="font-label text-label-lg">Görüşme Talep Et</span>
</a>
</div>
</div>
</header>
<main class="flex-1">
<section class="bg-surface-container border-b border-outline-variant py-14">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-sm">
<span class="font-label text-label-md text-on-secondary-container uppercase tracking-wider">Kurumsal İletişim</span>
<h1 class="font-headline text-display-lg text-on-surface text-balance" >{{ ($presentation['contact_heading'] ?? null) ?: 'İletişim ve Teklif Sayfası' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-lg text-on-surface-variant max-w-2xl text-pretty">
            Hukuki danışmanlık, kurumsal sözleşme incelemesi veya ön görüşme talepleriniz için bizimle doğrudan iletişime geçebilirsiniz.
          </p>
</div>
</section>
<section class="py-section bg-surface" id="form">
<div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

<div class="lg:col-span-5 flex flex-col gap-gutter-md">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-gutter-md">
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-start gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[22px] text-secondary mt-0.5">location_on</span>
<div>
<h2 class="font-title text-title-sm text-on-surface">Adres</h2>
<p class="font-body text-body-sm text-on-surface-variant mt-0.5">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Büyükdere Cad. No: 185, Kat: 14, Levent, 34394 Beşiktaş / İstanbul
@endif
</p>
</div>
</div>
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-start gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[22px] text-secondary mt-0.5">call</span>
<div>
<h2 class="font-title text-title-sm text-on-surface">Telefon</h2>
<p class="font-body text-body-sm text-on-surface-variant tabular-nums mt-0.5">
@if ($settings?->phone){{ $settings->phone }}@endif
</p>
</div>
</div>
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-start gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[22px] text-secondary mt-0.5">mail</span>
<div>
<h2 class="font-title text-title-sm text-on-surface">E-posta</h2>
<p class="font-body text-body-sm text-on-surface-variant mt-0.5">
@if ($settings?->email){{ $settings->email }}@endif
</p>
</div>
</div>
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-start gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[22px] text-secondary mt-0.5">schedule</span>
<div>
<h2 class="font-title text-title-sm text-on-surface">Çalışma Saatleri</h2>
<p class="font-body text-body-sm text-on-surface-variant mt-0.5">
@if ($hours = $presentation['hours'] ?? null){{ $hours }}@elseif ($demo)
Pazartesi – Cuma: 09:00 – 18:30
@endif
</p>
</div>
</div>
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-3">
<div class="flex items-center gap-3">
<span aria-hidden="true" class="material-symbols-outlined text-[22px] text-secondary">public</span>
<div>
<h2 class="font-title text-title-sm text-on-surface">Sosyal Medya</h2>
<p class="font-body text-body-sm text-on-surface-variant">LinkedIn · X (Kurumsal)</p>
</div>
</div>

</div>
</div>

<div class="h-56 rounded border border-outline-variant bg-surface-container flex flex-col items-center justify-center gap-2 p-gutter-md text-center">
<span aria-hidden="true" class="material-symbols-outlined text-[32px] text-primary">map</span>
<span class="font-title text-title-sm text-on-surface">Kaya & Ortakları — Levent Merkez Ofis</span>
<span class="font-body text-body-sm text-on-surface-variant">
@if ($demo)
41.0812° K, 29.0114° D · M2 Levent İstasyonu Çıkışı
@elseif ($settings?->address)
{{ $settings->address }}
@endif
</span>
<span class="mt-1 px-3 py-1.5 rounded border border-outline-variant bg-surface font-label text-label-md text-primary hover:border-secondary">Yol Tarifi Al</span>
</div>
</div>

<div class="lg:col-span-7">

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="bg-surface-container border border-outline-variant rounded p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<div class="border-b border-outline-variant pb-gutter-sm">
<h2 class="font-headline text-headline-md text-on-surface">MoonPik CMS Danışmanlık & Teklif Formu</h2>
<p class="font-body text-body-sm text-on-surface-variant mt-1">Tüm alanlar avukat-müvekkil gizliliği kapsamında değerlendirilir.</p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Ad Soyad *</span>
<input autocomplete="name" class="w-full rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Firma / Kurum</span>
<input autocomplete="organization" class="w-full rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="company" type="text" value="{{ old('company') }}"/>
</label>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Telefon veya E-posta *</span>
<input autocomplete="tel" class="w-full rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">İlgilenilen Hizmet / Konu *</span>
<select class="w-full rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary" name="interest">
<option value="">01 · Şirketler Hukuku & Birleşme</option>
<option value="02 · İş ve Sosyal Güvenlik Hukuku">02 · İş ve Sosyal Güvenlik Hukuku</option>
<option value="03 · Gayrimenkul Hukuku">03 · Gayrimenkul Hukuku</option>
<option value="04 · Ticari Sözleşmeler">04 · Ticari Sözleşmeler</option>
<option value="05 · Vergi & İdare Hukuku">05 · Vergi & İdare Hukuku</option>
<option value="06 · Fikri Mülkiyet Hukuku">06 · Fikri Mülkiyet Hukuku</option>
<option value="Sürekli Kurumsal Danışmanlık Teklifi">Sürekli Kurumsal Danışmanlık Teklifi</option>
</select>
</label>
</div>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Mesaj / Proje Özeti *</span>
<textarea class="w-full rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary" maxlength="3500" name="message" rows="5">{{ old('message') }}</textarea>
</label>
<label class="flex items-center gap-2.5 cursor-pointer pt-1">
<input class="rounded border-outline-variant text-primary focus:ring-secondary shrink-0" name="consent" required="" type="checkbox" value="1"/>
<span class="font-body text-body-sm text-on-surface-variant">
<strong class="text-on-surface">KVKK Aydınlatma Metni</strong>’ni okudum ve iletişim bilgilerimin danışmanlık talebimin yanıtlanması amacıyla işlenmesini onaylıyorum.
                </span>
</label>
<div class="pt-2">

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded bg-primary text-on-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary transition-colors duration-state-change cursor-pointer" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span class="font-label text-label-lg">Gönder</span>
</button>
</div>
</form>
@endif

</div>
</div>
</section>
@include('themes.site.blocks', ['placement' => 'contact'])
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
<span class="font-label text-label-sm text-on-primary-container">
@if ($hours = $presentation['hours'] ?? null){{ $hours }}@elseif ($demo)
Pazartesi – Cuma · 09:00 – 18:30
@endif
</span>
</div>
</div>
</footer>
</div>
