@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
<div class="bg-inverse-surface text-inverse-on-surface border-b border-outline">
<div class="max-w-[1280px] mx-auto px-gutter-lg py-2 flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex flex-wrap items-center gap-gutter-lg">

@if ($settings?->phone)
<a class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-inverse-on-surface-muted hover:text-inverse-on-surface tabular-nums" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[15px] text-amber-accent">call</span>
<span>{{ $settings?->phone }}</span>
</a>
@endif


@if ($settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null)
<a class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[15px] text-amber-accent">mail</span>
<span>{{ $settings?->email }}</span>
</a>
@endif

</div>
<div class="flex items-center gap-gutter-md">
<div class="hidden sm:flex items-center gap-gutter-sm">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-sm bg-on-surface-variant text-inverse-on-surface font-mono text-mono-sm">ISO 9001:2015</span>
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-sm bg-on-surface-variant text-inverse-on-surface font-mono text-mono-sm">CE</span>
</div>
<div class="flex items-center gap-1 border-l border-outline pl-gutter-md font-mono text-mono-sm">

@if ($english)
<a class="px-1.5 py-0.5 rounded-sm bg-primary text-on-primary" href="{{ SectorPortal::url('home', language: 'tr') }}">TR</a>
@endif


@if ($english)
<a class="px-1.5 py-0.5 rounded-sm text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ SectorPortal::url('home', language: 'en') }}">EN</a>
@endif


</div>
</div>
</div>
</div>
<div class="max-w-[1280px] mx-auto px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-3" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<div class="w-10 h-10 rounded bg-primary flex items-center justify-center text-on-primary">
<svg aria-hidden="true" fill="none" height="22" viewbox="0 0 24 24" width="22">
<path d="M4 5H20V9H14V19H10V9H4V5Z" fill="currentColor"></path>
<rect fill="#D97706" height="6" width="4" x="16" y="13"></rect>
</svg>
</div>
<div class="flex flex-col">
<span class="font-headline text-title-lg text-on-surface leading-tight">{{ $siteName }}</span>
<span class="font-mono text-mono-sm text-on-surface-variant">MAKİNE & ENDÜSTRİ</span>
</div>

@endif
</a>
@endif

<nav aria-label="Ana Menü" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['supplies']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['supplies']['url'] ?? null }}">Ürünler</a>
@endif


@if ($navigation['expertise']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['expertise']['url'] ?? null }}">Üretim Kapasitesi</a>
@endif


@if ($navigation['certificates']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['certificates']['url'] ?? null }}">Kalite & Belgeler</a>
@endif


@if ($navigation['events_program']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['events_program']['url'] ?? null }}">Fuarlar</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-primary border-b-2 border-primary py-1" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md lg:px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-md lg:text-label-lg hover:bg-on-primary-container whitespace-nowrap shrink-0" href="{{ $contactUrl }}">
<span>Teklif İste</span>
</a>
@endif

</div>
</header>
<main class="flex-1">

<section class="bg-surface-container-low border-b border-outline-variant py-section-sm">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-mono text-mono-sm text-primary">İHRACAT & MÜHENDİSLİK MASASI</span>
<h1 class="font-headline text-display-lg text-on-surface" >{{ ($presentation['contact_heading'] ?? null) ?: 'İletişim ve Teklif Sayfası' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-lg text-on-surface-variant max-w-prose">
            Bursa fabrikamızla doğrudan iletişime geçin veya projeniz için resmi B2B teklif talebi oluşturun.
          </p>
</div>
</section>

<section class="bg-surface py-section" id="form">
<div class="max-w-[1280px] mx-auto px-gutter-lg grid grid-cols-12 gap-gutter-xl items-start">

<div class="col-span-5 flex flex-col gap-gutter-md">
<div class="grid grid-cols-1 gap-gutter-sm">
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-start gap-gutter-md">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[22px] mt-0.5">location_on</span>
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-md text-on-surface">Fabrika Adresi</span>
<span class="font-body text-body-md text-on-surface-variant">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Nilüfer Organize Sanayi Bölgesi, 214. Cadde No: 18, 16140 Bursa / Türkiye
@endif
</span>
</div>
</div>
<div class="grid grid-cols-2 gap-gutter-sm">
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex flex-col gap-1">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[20px]">call</span>
<span class="font-label text-label-md text-on-surface">Telefon</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
</div>
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex flex-col gap-1">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[20px]">mail</span>
<span class="font-label text-label-md text-on-surface">E-posta</span>
<span class="font-mono text-mono-sm text-on-surface-variant">
@if ($settings?->email){{ $settings->email }}@endif
</span>
</div>
</div>
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[20px]">schedule</span>
<div class="flex flex-col">
<span class="font-label text-label-md text-on-surface">Çalışma Saatleri</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">
@if ($hours = $presentation['hours'] ?? null){{ $hours }}@elseif ($demo)
Pzt – Cum: 08:30 – 18:00
@endif
</span>
</div>
</div>
<div class="flex items-center gap-gutter-sm">


</div>
</div>
</div>

<div class="border border-outline-variant rounded overflow-hidden bg-surface-container">
<div class="h-60 relative flex flex-col items-center justify-center gap-2 p-gutter-md">
<div class="bg-surface border border-outline-variant rounded px-gutter-md py-2.5 flex items-center gap-2">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[20px]">pin_drop</span>
<span class="font-mono text-mono-sm text-on-surface">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
TeknoForm A.Ş. • Nilüfer OSB, Bursa
@endif
</span>
</div>
<span class="font-mono text-mono-sm text-on-surface-variant">
@if ($demo)
40.2284° N, 28.9431° E
@elseif ($settings?->address)
{{ $settings->address }}
@endif
</span>
</div>
</div>
</div>

<div class="col-span-7 bg-surface-container-low border border-outline-variant rounded p-gutter-xl">
<div class="border-b border-outline-variant pb-gutter-md mb-gutter-lg">
<h2 class="font-headline text-headline-md text-on-surface">MoonPik CMS Teklif ve Bilgi Formu</h2>
<p class="font-body text-body-md text-on-surface-variant">Zorunlu alanları doldurarak talebinizi doğrudan ilgili mühendislik departmanına iletin.</p>
</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="grid grid-cols-2 gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Ad Soyad *</span>
<input autocomplete="name" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Firma / Kurum *</span>
<input class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="interest" type="text" value="{{ old('interest') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Telefon veya E-posta *</span>
<input autocomplete="tel" class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>

<label class="col-span-2 flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Mesaj / Proje Özeti *</span>
<textarea class="rounded border border-outline-variant bg-surface px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="3500" name="message" rows="5">{{ old('message') }}</textarea>
</label>
<label class="col-span-2 flex items-start gap-2.5 pt-1 cursor-pointer">
<input checked="" class="mt-1 rounded-sm border-outline-variant text-primary focus:ring-primary" name="consent" required="" type="checkbox" value="1"/>
<span class="font-body text-body-md text-on-surface-variant">
                  6698 sayılı <strong class="font-label text-on-surface">KVKK Aydınlatma Metni</strong> kapsamında kişisel verilerimin teklif ve iletişim süreçleri için işlenmesini onaylıyorum.
                </span>
</label>
<div class="col-span-2 pt-2">

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full inline-flex items-center justify-center gap-2 px-gutter-xl py-3.5 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-on-primary-container" type="submit">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">send</span>
<span>Gönder</span>
</button>
</div>
</form>
@endif

</div>
</div>
</section>
@include('themes.site.blocks', ['placement' => 'contact'])
</main>

<footer class="bg-inverse-surface text-inverse-on-surface border-t border-outline">
<div class="max-w-[1280px] mx-auto px-gutter-lg py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
<div class="md:col-span-4 flex flex-col gap-gutter-sm">
<div class="flex items-center gap-2.5">
<span class="font-headline text-title-lg text-inverse-on-surface">{{ $siteName }}</span>
<span class="font-mono text-mono-sm text-amber-accent">MAKİNE & ENDÜSTRİ</span>
</div>
<p class="font-body text-body-md text-inverse-on-surface-muted">
            2004’ten bu yana yüksek hassasiyetli CNC işleme, hidrolik sistemler ve güç aktarım komponentleri üreticisi.
          </p>
</div>
<div class="md:col-span-2 flex flex-col gap-2">
<h3 class="font-label text-label-md text-inverse-on-surface">Kurumsal</h3>

@if (SectorPortal::url('about'))
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif


@if ($navigation['expertise']['url'] ?? null)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $navigation['expertise']['url'] ?? null }}">Üretim Parkuru</a>
@endif


@if ($navigation['certificates']['url'] ?? null)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $navigation['certificates']['url'] ?? null }}">Kalite Belgeleri</a>
@endif


@if ($navigation['events_program']['url'] ?? null)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $navigation['events_program']['url'] ?? null }}">Fuar Takvimi</a>
@endif

</div>
<div class="md:col-span-3 flex flex-col gap-2">
<h3 class="font-label text-label-md text-inverse-on-surface">Ürün Grupları</h3>
<span class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface">CNC İş Mili Üniteleri</span>
<span class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface">Hidrolik Manifold Blokları</span>
<span class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface">Planeter Dişli & Şaftlar</span>

@if ($contactUrl)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $contactUrl }}">Özel Fason İmalat</a>
@endif

</div>
<div class="md:col-span-3 flex flex-col gap-2">
<h3 class="font-label text-label-md text-inverse-on-surface">İhracat & İletişim</h3>
<span class="font-mono text-mono-sm text-inverse-on-surface-muted tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
<span class="font-mono text-mono-sm text-inverse-on-surface-muted">
@if ($settings?->email){{ $settings->email }}@endif
</span>
<span class="font-body text-body-md text-inverse-on-surface-muted">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Nilüfer OSB, Bursa / Türkiye
@endif
</span>
</div>
</div>
<div class="border-t border-outline">
<div class="max-w-[1280px] mx-auto px-gutter-lg py-gutter-md flex flex-wrap items-center justify-between gap-2 font-mono text-mono-sm text-inverse-on-surface-muted">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Pro • Vitrin Katalog Şablonu</span>
</div>
</div>
</footer>
</div>
