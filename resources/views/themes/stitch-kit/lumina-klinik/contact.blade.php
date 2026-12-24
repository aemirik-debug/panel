@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<div class="bg-surface-container border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin py-2 flex items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-lg text-on-surface-variant">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs hover:text-primary" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-body-md text-primary">call</span>
<span class="font-label text-label-sm tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif

<span class="inline-flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-body-md text-primary">schedule</span>
<span class="font-label text-label-sm tabular-nums">
@if ($hours = $presentation['hours'] ?? null){{ $hours }}@elseif ($demo)
Pzt – Cmt: 09:00 – 19:00
@endif
</span>
</span>
</div>
<div aria-label="Dil Seçimi" class="inline-flex items-center rounded border border-outline-variant bg-surface-container-lowest p-0.5" role="group">

@if ($english)
<a aria-pressed="true" class="px-2 py-0.5 rounded-sm bg-primary text-on-primary font-label text-label-sm" href="{{ SectorPortal::url('home', language: 'tr') }}">TR</a>
@endif


@if ($english)
<a aria-pressed="false" class="px-2 py-0.5 rounded-sm text-on-surface-variant hover:text-on-surface font-label text-label-sm" href="{{ SectorPortal::url('home', language: 'en') }}">EN</a>
@endif

</div>
</div>
</div>
<header class="sticky top-0 z-40 bg-surface border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin h-20 flex items-center justify-between gap-gutter-md md:gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm shrink-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="inline-flex items-center justify-center w-9 h-9 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">dentistry</span>
</span>
<span class="flex flex-col">
<span class="font-headline text-headline-sm text-on-surface leading-none">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Diş & Estetik Kliniği</span>
</span>

@endif
</a>
@endif

<nav aria-label="Ana Menü" class="hidden md:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['clinical_services']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary" href="{{ $navigation['clinical_services']['url'] ?? null }}">Tedaviler</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary" href="{{ $navigation['people']['url'] ?? null }}">Hekimlerimiz</a>
@endif


@if ($navigation['results']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary" href="{{ $navigation['results']['url'] ?? null }}">Öncesi/Sonrası</a>
@endif


@if ($navigation['articles']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary" href="{{ $navigation['articles']['url'] ?? null }}">Blog</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-primary border-b-2 border-primary py-1" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>

@if ($contactUrl)
<a class="shrink-0 inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-secondary px-gutter-md md:px-gutter-lg py-2.5 rounded transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span class="font-label text-label-lg">Randevu Al</span>
</a>
@endif

</div>
</header>
<main class="flex-1">

<section class="py-section-sm bg-surface-container-low border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-sm">
<h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface" >{{ ($presentation['contact_heading'] ?? null) ?: 'İletişim & Randevu Talebi' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-lg text-on-surface-variant max-w-2xl text-pretty">
            Sorularınız, ön muayene randevunuz veya tedavi teklifi talepleriniz için bizimle doğrudan iletişime geçebilirsiniz.
          </p>
</div>
</section>

<section class="py-section-sm md:py-section">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-start">

<div class="md:col-span-5 flex flex-col gap-gutter-lg">
<div class="grid grid-cols-1 gap-gutter-md">
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
<span class="inline-flex items-center justify-center w-10 h-10 rounded bg-primary-container text-on-primary-container shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">location_on</span>
</span>
<div class="flex flex-col gap-1">
<h2 class="font-title text-title-md text-on-surface">Klinik Adresi</h2>
<p class="font-body text-body-md text-on-surface-variant">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Teşvikiye Mah. Vali Konağı Cad. No: 42, Kat: 3, 34365 Şişli / İstanbul
@endif
</p>
</div>
</div>
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
<span class="inline-flex items-center justify-center w-10 h-10 rounded bg-primary-container text-on-primary-container shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">call</span>
</span>
<div class="flex flex-col gap-1">
<h2 class="font-title text-title-md text-on-surface">Telefon & E-Posta</h2>
<p class="font-body text-body-md text-on-surface tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</p>
<p class="font-body text-body-sm text-on-surface-variant">
@if ($settings?->email){{ $settings->email }}@endif
</p>
</div>
</div>
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
<span class="inline-flex items-center justify-center w-10 h-10 rounded bg-primary-container text-on-primary-container shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">schedule</span>
</span>
<div class="flex flex-col gap-1">
<h2 class="font-title text-title-md text-on-surface">Çalışma Saatleri & Sosyal Medya</h2>
<p class="font-body text-body-md text-on-surface-variant tabular-nums">
@if ($hours = $presentation['hours'] ?? null){{ $hours }}@elseif ($demo)
Pazartesi – Cumartesi: 09:00 – 19:00
@endif
</p>
<div class="flex items-center gap-gutter-md pt-1">



</div>
</div>
</div>
</div>

<div class="bg-surface-container-lowest border border-outline-variant rounded-md overflow-hidden">
<div class="h-60 bg-surface-container flex flex-col items-center justify-center gap-gutter-sm p-gutter-lg text-center">
<span class="inline-flex items-center justify-center w-11 h-11 rounded-full bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">map</span>
</span>
<span class="font-title text-title-md text-on-surface">
@if ($demo)
Nişantaşı Klinik Konumu
@elseif ($settings?->address)
{{ $settings->address }}
@endif
</span>
<span class="font-body text-body-sm text-on-surface-variant">Osmanbey Metro İstasyonuna 4 dk yürüme mesafesi • Vale hizmeti mevcuttur</span>
</div>
</div>
</div>

<div class="md:col-span-7 bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg" id="iletisim-formu">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-md text-on-surface">Online Randevu & Bilgi Formu</h2>
<p class="font-body text-body-md text-on-surface-variant">Tüm alanları doldurarak talebinizi doğrudan klinik koordinasyon ekibimize iletebilirsiniz.</p>
</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs" data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text">
<span class="font-label text-label-md text-on-surface">Ad Soyad *</span>
<input autocomplete="name" class="w-full rounded border border-outline bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant px-gutter-md py-2.5 font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>

<label class="flex flex-col gap-gutter-xs" data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text">
<span class="font-label text-label-md text-on-surface">Telefon veya E-posta *</span>
<input autocomplete="tel" class="w-full rounded border border-outline bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant px-gutter-md py-2.5 font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>


<label class="md:col-span-2 flex items-start gap-gutter-sm cursor-pointer">
<input class="mt-1 rounded border-outline text-primary focus:ring-primary" name="consent" required="" type="checkbox" value="1"/>
<span class="font-body text-body-sm text-on-surface-variant">
<strong class="text-on-surface">KVKK Aydınlatma Metni</strong> kapsamında kişisel verilerimin randevu ve bilgilendirme amacıyla işlenmesini onaylıyorum.
                </span>
</label>
<div class="md:col-span-2 pt-gutter-sm">

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-secondary px-gutter-xl py-3 rounded transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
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

<footer class="bg-surface-container border-t border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
<div class="md:col-span-4 flex flex-col gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center justify-center w-8 h-8 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">dentistry</span>
</span>
<span class="font-headline text-headline-sm text-on-surface">{{ $siteName }}</span>
</div>
<p class="font-body text-body-sm text-on-surface-variant">
@if ($demo)
Nişantaşı’nda dijital diş hekimliği, estetik gülüş tasarımı ve implantoloji alanlarında bilimsel ve şeffaf sağlık hizmeti.
@elseif ($settings?->address)
{{ $settings->address }}
@endif
</p>
</div>
<div class="md:col-span-2 flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-md text-on-surface">Tedaviler</h3>
<ul class="flex flex-col gap-gutter-xs text-on-surface-variant">
<li>
@if ($navigation['clinical_services']['url'] ?? null)
<a class="font-body text-body-sm hover:text-primary" href="{{ $navigation['clinical_services']['url'] ?? null }}">İmplant Tedavisi</a>
@endif
</li>
<li><span class="font-body text-body-sm hover:text-primary">Zirkonyum Kaplama</span></li>
<li><span class="font-body text-body-sm hover:text-primary">Gülüş Tasarımı</span></li>
<li><span class="font-body text-body-sm hover:text-primary">Ortodonti</span></li>
</ul>
</div>
<div class="md:col-span-3 flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-md text-on-surface">Kurumsal</h3>
<ul class="flex flex-col gap-gutter-xs text-on-surface-variant">
<li>
@if (SectorPortal::url('about'))
<a class="font-body text-body-sm hover:text-primary" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif
</li>
<li>
@if ($navigation['people']['url'] ?? null)
<a class="font-body text-body-sm hover:text-primary" href="{{ $navigation['people']['url'] ?? null }}">Hekim Kadromuz</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="font-body text-body-sm hover:text-primary" href="{{ SectorPortal::url('about') }}">Sık Sorulan Sorular</a>
@endif
</li>
<li>
@if ($navigation['articles']['url'] ?? null)
<a class="font-body text-body-sm hover:text-primary" href="{{ $navigation['articles']['url'] ?? null }}">Sağlık Rehberi</a>
@endif
</li>
</ul>
</div>
<div class="md:col-span-3 flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-md text-on-surface">Çalışma Saatleri</h3>
<p class="font-body text-body-sm text-on-surface-variant tabular-nums">
@if ($hours = $presentation['hours'] ?? null){{ $hours }}@elseif ($demo)
Pazartesi – Cumartesi: 09:00 – 19:00
@endif
</p>
<p class="font-body text-body-sm text-on-surface-variant">Pazar: Kapalı</p>
</div>
</div>
<div class="border-t border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin py-gutter-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-sm text-on-surface-variant">
<span class="font-body text-body-sm">© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<div class="flex items-center gap-gutter-lg">
<span class="font-body text-body-sm hover:text-primary">KVKK Aydınlatma Metni</span>
<span class="font-body text-body-sm hover:text-primary">Çerez Politikası</span>
</div>
</div>
</div>
</footer>
</div>
