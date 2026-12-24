@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<div class="bg-graphite text-on-graphite border-b border-graphite-elevated">
<div class="max-w-7xl mx-auto px-gutter-lg py-2 flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-lg">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs text-body-sm text-on-graphite hover:text-dark-primary transition-colors duration-state-change tabular-nums" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-safety-orange">support_agent</span>
<span class="font-label text-label-sm uppercase">7/24 Çağrı Hattı:</span>
<span class="font-mono text-mono-md font-semibold">{{ $settings?->phone }}</span>
</a>
@endif

<span class="hidden md:inline-flex items-center gap-gutter-xs text-body-sm text-on-graphite-muted">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">mail</span>
<span>
@if ($settings?->email){{ $settings->email }}@endif
</span>
</span>
</div>
<div class="flex items-center gap-gutter-md text-body-sm text-on-graphite-muted">
<span class="inline-flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-safety-orange">location_on</span>
<span class="font-label text-label-sm uppercase text-on-graphite">Şubeler:</span>
<span>İstanbul (Gebze) • Ankara • İzmir • Mersin</span>
</span>
</div>
</div>
</div>
<header class="bg-light-surface-container-lowest border-b border-light-outline-variant sticky top-0 z-40">
<div class="max-w-7xl mx-auto px-gutter-lg h-20 flex items-center justify-between gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm shrink-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<div class="w-10 h-10 rounded bg-graphite flex items-center justify-center">
<svg aria-hidden="true" class="w-6 h-6 text-safety-orange" fill="none" stroke="currentColor" stroke-width="2.2" viewbox="0 0 24 24">
<path d="M3 17h13V6H3v11z"></path>
<path d="M16 10h4l2 3v4h-6v-7z"></path>
<circle cx="7" cy="17" fill="currentColor" r="2"></circle>
<circle cx="18" cy="17" fill="currentColor" r="2"></circle>
</svg>
</div>
<div class="flex flex-col">
<span class="font-headline text-headline-sm text-light-on-surface leading-none tracking-tight">{{ $siteName }}</span>
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Lojistik & Filo</span>
</div>

@endif
</a>
@endif

<nav aria-label="Ana Navigasyon" class="hidden lg:flex items-center gap-gutter-xl">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['rates']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['rates']['url'] ?? null }}">Hizmetler</a>
@endif


@if ($navigation['fleet']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['fleet']['url'] ?? null }}">Filo / Araçlar</a>
@endif


@if (SectorPortal::url('home'))
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ SectorPortal::url('home') }}">Hizmet Bölgeleri</a>
@endif


@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Kurumsal</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-light-primary" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-gutter-md">

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Hızlı Teklif Al</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
@endif

</div>
</div>
</header>
<main class="flex-1">

<section class="bg-graphite text-on-graphite py-gutter-xl">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-sm">
<span class="font-label text-label-sm uppercase text-safety-orange">7/24 Operasyon & Teklif Merkezi</span>
<h1 class="font-display text-display-md text-on-graphite" >{{ ($presentation['contact_heading'] ?? null) ?: 'İletişim ve Teklif Sayfası' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="text-body-lg text-on-graphite-muted max-w-prose">
            Filo kiralama, şehirler arası yük taşımacılığı ve depo entegrasyonu talepleriniz için doğrudan bölge müdürlüklerimize ulaşın.
          </p>
</div>
</section>

<section class="py-section">
<div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

<div class="lg:col-span-5 flex flex-col gap-gutter-lg">
<div class="grid grid-cols-1 gap-gutter-md">
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex items-start gap-gutter-md">
<div class="w-10 h-10 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">location_on</span>
</div>
<div class="flex flex-col gap-1">
<h2 class="font-title text-title-md text-light-on-surface">Adres (Genel Merkez)</h2>
<p class="text-body-sm text-light-on-surface-variant">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Gebze Organize Sanayi Bölgesi (GOSB), İhsan Dede Cad. No:114, 41400 Gebze / Kocaeli
@endif
</p>
</div>
</div>
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex items-start gap-gutter-md">
<div class="w-10 h-10 rounded bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">call</span>
</div>
<div class="flex flex-col gap-1">
<h2 class="font-title text-title-md text-light-on-surface">Telefon & E-posta</h2>
<span class="font-mono text-mono-md text-light-primary tabular-nums">0850 309 42 10 (7/24 Çağrı Hattı)</span>
<span class="text-body-sm text-light-on-surface-variant">
@if ($settings?->email){{ $settings->email }}@endif
</span>
</div>
</div>
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex items-start gap-gutter-md">
<div class="w-10 h-10 rounded bg-light-surface-container text-light-on-surface flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">schedule</span>
</div>
<div class="flex flex-col gap-1 min-w-0">
<h2 class="font-title text-title-md text-light-on-surface">Çalışma Saatleri & Sosyal Medya</h2>
<p class="text-body-sm text-light-on-surface-variant">
@if ($hours = $presentation['hours'] ?? null){{ $hours }}@elseif ($demo)
Ofis: Pazartesi–Cumartesi 08:30 – 18:30 • Saha & Yol Yardım: 7/24
@endif
</p>
<div class="flex items-center gap-gutter-md pt-1 font-label text-label-sm uppercase text-light-primary">



</div>
</div>
</div>
</div>

<div class="bg-graphite text-on-graphite rounded border border-dark-outline-variant p-gutter-lg flex flex-col justify-between min-h-56">
<div class="flex items-center justify-between">
<span class="font-label text-label-sm uppercase text-safety-orange">Konum Haritası</span>
<span class="font-mono text-mono-md text-on-graphite-muted tabular-nums">
@if ($demo)
40.8245° N, 29.4312° E
@elseif ($settings?->address)
{{ $settings->address }}
@endif
</span>
</div>
<div class="py-gutter-lg flex flex-col items-center justify-center gap-gutter-sm text-center">
<span aria-hidden="true" class="material-symbols-outlined text-display-md text-safety-orange">map</span>
<span class="font-title text-title-md text-on-graphite">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
GOSB Gebze Merkez Lojistik Üssü
@endif
</span>
<span class="text-body-sm text-on-graphite-muted">TEM Otoyolu Gebze Gişeleri 3 km mesafede</span>
</div>
<span class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2 rounded bg-graphite-elevated border border-dark-outline-variant font-label text-label-md text-on-graphite hover:border-safety-orange">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">directions</span>
<span>Yol Tarifi Al</span>
</span>
</div>
</div>

<div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-xl flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs pb-gutter-sm border-b border-light-outline-variant">
<span class="font-label text-label-sm uppercase text-light-primary">MoonPik CMS Teklif Formu</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">Kurumsal Teklif & Bilgi Talebi</h2>
<p class="text-body-md text-light-on-surface-variant">Formu doldurun, ilgili operasyon yöneticimiz aynı gün içinde dönüş yapsın.</p>
</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-3 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Firma / Kurum</span>
<input autocomplete="organization" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-3 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="company" type="text" value="{{ old('company') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Telefon veya E-posta</span>
<input autocomplete="tel" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-3 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">İlgilenilen Hizmet / Konu</span>
<select class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-3 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" name="interest">
<option value="">Şehir İçi & Şehirler Arası Taşımacılık</option>
<option value="Kurumsal Filo Kiralama">Kurumsal Filo Kiralama</option>
<option value="Depolama & Dağıtım">Depolama & Dağıtım</option>
<option value="7/24 Teknik Destek">7/24 Teknik Destek</option>
<option value="Genel Bilgi / İş Birliği">Genel Bilgi / İş Birliği</option>
</select>
</label>
<label class="sm:col-span-2 flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Mesaj / Proje Özeti</span>
<textarea class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-3 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="5">{{ old('message') }}</textarea>
</label>
<label class="sm:col-span-2 flex items-center gap-gutter-sm cursor-pointer pt-gutter-xs">
<input class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary" name="consent" required="" type="checkbox" value="1"/>
<span class="text-body-sm text-light-on-surface-variant">
<strong class="text-light-on-surface">KVKK Aydınlatma Metni</strong>'ni okudum ve kişisel verilerimin teklif değerlendirme sürecinde işlenmesini onaylıyorum.
                </span>
</label>
<div class="sm:col-span-2 pt-gutter-sm">

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change cursor-pointer" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span>Gönder</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">send</span>
</button>
</div>
</form>
@endif

</div>
</div>
</section>
@include('themes.site.blocks', ['placement' => 'contact'])
</main>

<footer class="bg-graphite text-on-graphite border-t border-graphite-elevated">
<div class="max-w-7xl mx-auto px-gutter-lg py-section grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<div class="w-9 h-9 rounded bg-safety-orange flex items-center justify-center text-on-safety-orange font-headline font-extrabold">A</div>
<span class="font-headline text-headline-sm text-on-graphite">ATLAS LOJİSTİK</span>
</div>
<p class="text-body-sm text-on-graphite-muted">250+ özmal araçlık modern filosu ve 81 il dağıtım ağıyla Türkiye'nin güvenilir kurumsal filo ve lojistik çözüm ortağı.</p>
</div>
<div class="flex flex-col gap-gutter-sm">
<h4 class="font-label text-label-sm uppercase text-safety-orange">Hizmetlerimiz</h4>

@if ($navigation['rates']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['rates']['url'] ?? null }}">Şehirler Arası Taşımacılık</a>
@endif


@if (SectorPortal::url('about'))
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ SectorPortal::url('about') }}">Kurumsal Filo Kiralama</a>
@endif


@if ($navigation['rates']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['rates']['url'] ?? null }}">Depolama & Dağıtım</a>
@endif


@if ($navigation['rates']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['rates']['url'] ?? null }}">7/24 Teknik Destek</a>
@endif

</div>
<div class="flex flex-col gap-gutter-sm">
<h4 class="font-label text-label-sm uppercase text-safety-orange">Kurumsal</h4>

@if (SectorPortal::url('about'))
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif


@if ($navigation['fleet']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['fleet']['url'] ?? null }}">Araç Filosu & Projeler</a>
@endif


@if (SectorPortal::url('about'))
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ SectorPortal::url('about') }}">Sık Sorulan Sorular</a>
@endif


@if ($contactUrl)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $contactUrl }}">KVKK Aydınlatma Metni</a>
@endif

</div>
<div class="flex flex-col gap-gutter-sm">
<h4 class="font-label text-label-sm uppercase text-safety-orange">7/24 İletişim</h4>
<span class="font-mono text-mono-md text-on-graphite tabular-nums">0850 309 42 10</span>
<span class="text-body-sm text-on-graphite-muted">
@if ($settings?->email){{ $settings->email }}@endif
</span>
<span class="text-body-sm text-on-graphite-muted">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
GOSB İhsan Dede Cad. No:114 Gebze / Kocaeli
@endif
</span>
</div>
</div>
<div class="border-t border-graphite-elevated">
<div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-body-sm text-on-graphite-muted">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Modüler Şablon Altyapısı</span>
</div>
</div>
</footer>
</div>
