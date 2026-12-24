@use('App\Support\SectorPortal')
<header class="w-full sticky top-0 z-40 bg-surface">
<div class="bg-primary text-on-primary">
<div class="max-w-7xl mx-auto px-page-margin py-2 flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex flex-wrap items-center gap-gutter-lg">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-primary hover:underline" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">call</span>
<span class="tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif


@if ($settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-primary hover:underline" href="{{ $settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">mail</span>
<span>{{ $settings?->email }}</span>
</a>
@endif

</div>
<div class="flex items-center gap-gutter-md">
<span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">support_agent</span>
<span class="tabular-nums">
@if ($hours = $presentation['hours'] ?? null){{ $hours }}@elseif ($demo)
Üye Destek Hattı: 444 0 123 (08:30–17:30)
@endif
</span>
</span>
</div>
</div>
</div>
<div class="border-b border-outline-variant bg-surface">
<div class="max-w-7xl mx-auto px-page-margin min-h-20 py-2 flex flex-wrap items-center justify-between gap-gutter-md">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-md shrink-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="w-11 h-11 rounded bg-primary text-on-primary inline-flex items-center justify-center shrink-0">
<svg aria-hidden="true" fill="none" height="24" viewbox="0 0 24 24" width="24">
<path d="M12 2L3 7V9H21V7L12 2Z" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"></path>
<path d="M5 10V18M9 10V18M15 10V18M19 10V18" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"></path>
<path d="M3 20H21" stroke="currentColor" stroke-linecap="round" stroke-width="2"></path>
</svg>
</span>
<div class="flex flex-col">
<span class="font-headline text-title-md text-primary leading-tight">{{ $siteName }}</span>
<span class="font-label text-label-md text-on-surface-variant">T.C. Resmi Meslek Kuruluşu</span>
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


@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Kurumsal</a>
@endif


@if ($navigation['bulletins']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $navigation['bulletins']['url'] ?? null }}">Duyurular</a>
@endif


@if (SectorPortal::url('home'))
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ SectorPortal::url('home') }}">Etkinlikler</a>
@endif


@if (SectorPortal::url('home'))
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ SectorPortal::url('home') }}">Mevzuat & Belgeler</a>
@endif


@if ($navigation['bulletins']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $navigation['bulletins']['url'] ?? null }}">Haberler</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-tertiary border-b-2 border-tertiary pb-1" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-gutter-sm shrink-0">
@include('themes.stitch-kit.anadolu-odasi.menu-toggle')

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-2.5 rounded font-label text-label-lg hover:bg-tertiary transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Üye Başvuru / İletişim</span>
</a>
@endif

</div>
</div>
</div>
</header>
<main class="flex-1">

<section class="bg-surface-container border-b border-outline-variant py-gutter-xl">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-sm">
<h1 class="font-display text-display-lg text-primary" >{{ ($presentation['contact_heading'] ?? null) ?: 'İletişim ve Başvuru Merkezi' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-lg text-on-surface-variant max-w-prose">
          Üyelik kaydı, belge talebi, hukuk danışmanlığı randevusu veya kurumsal iş birliği talepleriniz için bizimle doğrudan iletişime geçebilirsiniz.
        </p>
</div>
</section>

<section class="bg-surface py-section">
<div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

<div class="lg:col-span-5 flex flex-col gap-gutter-lg">
<div class="grid grid-cols-1 gap-gutter-md">
<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex items-start gap-gutter-md">
<span class="w-10 h-10 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">location_on</span>
</span>
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-md text-on-surface-variant">Adres</span>
<span class="font-title text-title-md text-primary">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Atatürk Bulvarı No: 142, Kat: 3, Kızılay / Çankaya, 06420 Ankara
@endif
</span>
</div>
</div>
<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex items-start gap-gutter-md">
<span class="w-10 h-10 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">call</span>
</span>
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-md text-on-surface-variant">Telefon & Üye Destek</span>
<span class="font-title text-title-md text-primary tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
</div>
</div>
<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex items-start gap-gutter-md">
<span class="w-10 h-10 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">mail</span>
</span>
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-md text-on-surface-variant">E-Posta ve KEP</span>
<span class="font-title text-title-md text-primary">
@if ($settings?->email){{ $settings->email }}@endif
</span>
<span class="font-mono text-mono-sm text-on-surface-variant">
@if ($settings?->email){{ $settings->email }}@endif
</span>
</div>
</div>
<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex items-start gap-gutter-md">
<span class="w-10 h-10 rounded bg-primary-container text-on-primary-container inline-flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">schedule</span>
</span>
<div class="flex flex-col gap-0.5">
<span class="font-label text-label-md text-on-surface-variant">Çalışma Saatleri</span>
<span class="font-title text-title-md text-primary tabular-nums">
@if ($hours = $presentation['hours'] ?? null){{ $hours }}@elseif ($demo)
Pazartesi – Cuma: 08:30 – 17:30
@endif
</span>
</div>
</div>
<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-gutter-md">
<span class="font-label text-label-lg text-primary">Sosyal Medya</span>
<div class="flex items-center gap-gutter-sm">



</div>
</div>
</div>

<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex flex-col gap-gutter-sm">
<div class="flex items-center justify-between">
<span class="font-label text-label-md text-primary">Oda Merkezi Harita Konumu</span>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">
@if ($demo)
39.9208° N, 32.8541° E
@elseif ($settings?->address)
{{ $settings->address }}
@endif
</span>
</div>
<div class="h-52 rounded border border-outline-variant bg-surface flex flex-col items-center justify-center gap-gutter-xs p-gutter-lg text-center">
<span class="w-12 h-12 rounded-full bg-secondary-container text-secondary inline-flex items-center justify-center">
<span class="material-symbols-outlined text-[26px]">location_on</span>
</span>
<span class="font-title text-title-md text-primary">{{ $siteName }} · Genel merkez</span>
<span class="font-body text-body-sm text-on-surface-variant">Kızılay Metro İstasyonu Güney Çıkışı Karşısı</span>
</div>
</div>
</div>

<div class="lg:col-span-7 bg-surface border border-outline-variant rounded p-gutter-xl shadow-sm flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-md">
<h2 class="font-headline text-headline-md text-primary">Başvuru ve İletişim Formu</h2>
<p class="font-body text-body-md text-on-surface-variant">Formu eksiksiz doldurarak ilgili birime doğrudan talep oluşturabilirsiniz.</p>
</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Ad Soyad</span>
<input autocomplete="name" class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Firma / Kurum</span>
<input class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="interest" type="text" value="{{ old('interest') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Telefon veya E-posta</span>
<input autocomplete="tel" class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>

<label class="sm:col-span-2 flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Mesaj / Proje Özeti</span>
<textarea class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="3500" name="message" rows="5">{{ old('message') }}</textarea>
</label>
<div class="sm:col-span-2 flex items-start gap-gutter-sm pt-gutter-xs">
<input class="mt-1 rounded-sm border-outline-variant text-primary focus:ring-primary" id="kvkk-check" name="consent" required="" type="checkbox" value="1"/>
<label class="font-body text-body-sm text-on-surface-variant" for="kvkk-check">
                6698 sayılı Kişisel Verilerin Korunması Kanunu (KVKK) kapsamında aydınlatma metnini okudum ve iletişim bilgilerimin yalnızca talebimin yanıtlanması amacıyla işlenmesini onaylıyorum.
              </label>
</div>
<div class="sm:col-span-2 pt-gutter-sm">

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-xl py-3 rounded font-label text-label-lg hover:bg-tertiary transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span>Gönder</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">send</span>
</button>
</div>
</form>
@endif

</div>
</div>
</section>
@include('themes.site.blocks', ['placement' => 'contact'])
</main>

<footer class="bg-primary text-on-primary">
<div class="max-w-7xl mx-auto px-page-margin py-section grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-on-primary">{{ $siteName }}</span>
<p class="font-body text-body-sm text-primary-container text-pretty">5362 sayılı kanun kapsamında esnaf ve sanatkarlarımızın haklarını koruyan resmi meslek kuruluşu.</p>
</div>
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-lg text-on-primary">Kurumsal</span>
<ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-primary-container">
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Hakkımızda & Tarihçe</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Yönetim Kurulu</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Sık Sorulan Sorular</a>
@endif
</li>
<li>
@if ($contactUrl)
<a class="hover:underline" href="{{ $contactUrl }}">İletişim ve Başvuru</a>
@endif
</li>
</ul>
</div>
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-lg text-on-primary">Üye Hizmetleri</span>
<ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-primary-container">
<li>
@if ($navigation['documents']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['documents']['url'] ?? null }}">Belge & Evrak Talebi</a>
@endif
</li>
<li>
@if ($navigation['bulletins']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['bulletins']['url'] ?? null }}">Genelge ve Duyurular</a>
@endif
</li>
<li>
@if ($navigation['member_updates']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['member_updates']['url'] ?? null }}">Mesleki Eğitimler</a>
@endif
</li>
<li>
@if ($navigation['member_updates']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['member_updates']['url'] ?? null }}">Hukuk Danışmanlığı</a>
@endif
</li>
</ul>
</div>
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-lg text-on-primary">İletişim Bilgileri</span>
<ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-primary-container tabular-nums">
<li>Atatürk Bulvarı No: 142, Çankaya / Ankara</li>
<li>
@if ($settings?->phone){{ $settings->phone }}@endif
</li>
<li>
@if ($settings?->email){{ $settings->email }}@endif
</li>
<li>
@if ($settings?->email){{ $settings->email }}@endif
</li>
</ul>
</div>
</div>
<div class="border-t border-outline">
<div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm font-body text-body-sm text-primary-container">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Kurumsal Portal Altyapısı</span>
</div>
</div>
</footer>
