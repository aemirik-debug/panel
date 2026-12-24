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
<a class="font-body text-label-lg hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['rooms']['url'] ?? null }}">Odalar</a>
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
<a class="font-body text-label-lg text-light-primary" href="{{ $contactUrl }}">Konum & İletişim</a>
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
<main>

<section class="bg-light-surface-container-low border-b border-light-outline-variant py-14">
<div class="max-w-7xl mx-auto px-6 flex flex-col gap-3">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Bize Ulaşın</span>
<h1 class="font-headline text-headline-lg text-light-on-surface" >{{ ($presentation['contact_heading'] ?? null) ?: 'İletişim & Rezervasyon Teklifi' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl text-pretty">
          Bireysel konaklama, özel grup organizasyonları, düğün/davet veya restoran rezervasyonu için ekibimizle doğrudan iletişime geçebilirsiniz.
        </p>
</div>
</section>

<section class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

<div class="lg:col-span-5 flex flex-col gap-6">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-4">
<div class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex items-start gap-4">
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary mt-0.5">location_on</span>
<div class="flex flex-col gap-1">
<span class="font-body text-label-lg text-light-on-surface">Adres</span>
<span class="font-body text-body-md text-light-on-surface-variant">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Hacımemiş Mah. Taş Evler Sok. No: 24, Alaçatı / Çeşme, İzmir
@endif
</span>
</div>
</div>
<div class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex items-start gap-4">
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary mt-0.5">call</span>
<div class="flex flex-col gap-1">
<span class="font-body text-label-lg text-light-on-surface">Telefon & E-posta</span>
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
<span class="font-body text-body-md text-light-on-surface-variant">
@if ($settings?->email){{ $settings->email }}@endif
</span>
</div>
</div>
<div class="p-6 rounded bg-light-surface-container-low border border-light-outline-variant flex items-start gap-4">
<span aria-hidden="true" class="material-symbols-outlined text-light-secondary mt-0.5">schedule</span>
<div class="flex flex-col gap-1">
<span class="font-body text-label-lg text-light-on-surface">Çalışma Saatleri & Sosyal Medya</span>
<span class="font-body text-body-md text-light-on-surface-variant">
@if ($hours = $presentation['hours'] ?? null){{ $hours }}@elseif ($demo)
Resepsiyon: 7/24 · Restoran: 18:30 – 23:30
@endif
</span>
<span class="font-body text-label-sm text-light-on-primary-container">@mavitasalacati · Instagram / Facebook</span>
</div>
</div>
</div>

<div class="rounded overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
<div class="p-5 flex items-center justify-between border-b border-light-outline-variant">
<span class="font-body text-title-md text-light-on-surface">
@if ($demo)
Alaçatı Harita Konumu
@elseif ($settings?->address)
{{ $settings->address }}
@endif
</span>
<span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
@if ($demo)
38.282° N, 26.377° E
@elseif ($settings?->address)
{{ $settings->address }}
@endif
</span>
</div>
<div class="relative h-64 bg-light-surface-container flex flex-col items-center justify-center p-6 text-center gap-3">
<div class="w-12 h-12 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined">pin_drop</span>
</div>
<p class="font-body text-body-md text-light-on-surface max-w-xs">
              Mavi Taş Butik Otel & Restoran — Alaçatı Merkez'e 4 dk yürüme mesafesinde.
            </p>
<span class="inline-flex items-center gap-1.5 px-4 py-2 rounded bg-light-surface border border-light-outline text-light-on-surface hover:bg-light-surface-container-low font-body text-label-lg">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">directions</span>
<span>Haritada Aç</span>
</span>
</div>
</div>
</div>

<div class="lg:col-span-7 p-8 sm:p-10 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-6">
<div class="flex flex-col gap-1">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">MoonPik CMS Talep Formu</span>
<h2 class="font-headline text-headline-md text-light-on-surface">Bilgi ve Teklif Formu</h2>
</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-5" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Firma / Kurum (Opsiyonel)</span>
<input autocomplete="organization" class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="company" type="text" value="{{ old('company') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Telefon veya E-posta</span>
<input autocomplete="email" class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="254" name="email" required="" type="email" value="{{ old('email') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">İlgilenilen Hizmet / Konu</span>
<select class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" name="interest">
<option value="">Oda & Süit Rezervasyonu</option>
<option value="Restoran Masa Rezervasyonu">Restoran Masa Rezervasyonu</option>
<option value="Özel Tekne Turu / Deneyim">Özel Tekne Turu / Deneyim</option>
<option value="Kurumsal Toplantı & Davet">Kurumsal Toplantı & Davet</option>
</select>
</label>
<label class="sm:col-span-2 flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Mesaj / Proje Özeti</span>
<textarea class="w-full px-4 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="4">{{ old('message') }}</textarea>
</label>
<label class="sm:col-span-2 flex items-start gap-3 cursor-pointer">
<input class="mt-1 rounded border-light-outline text-light-primary focus:ring-light-primary" name="consent" required="" type="checkbox" value="1"/>
<span class="font-body text-body-md text-light-on-surface-variant">
              KVKK Aydınlatma Metni kapsamında kişisel verilerimin talebime yanıt verilmesi amacıyla işlenmesini onaylıyorum.
            </span>
</label>
<div class="sm:col-span-2 pt-2">

@include('themes.stitch-kit.form-fields', ['hasEmail' => true, 'hasConsent' => true])
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-10 py-3.5 rounded bg-light-primary text-light-on-primary hover:opacity-90 transition-opacity duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span class="font-body text-label-lg">Gönder</span>
</button>
</div>
</form>
@endif

</div>
</section>
@include('themes.site.blocks', ['placement' => 'contact'])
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
