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

<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#hizmet-agi">Hizmet Bölgeleri</a>

@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Kurumsal</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ $contactUrl }}">İletişim</a>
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

<section class="bg-graphite text-on-graphite relative overflow-hidden">
<div class="max-w-7xl mx-auto px-gutter-lg py-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
<div class="lg:col-span-7 flex flex-col gap-gutter-lg">
<div class="inline-flex items-center gap-gutter-sm self-start px-3 py-1.5 rounded-sm bg-graphite-elevated border border-dark-outline-variant">
<span aria-hidden="true" class="w-2 h-2 rounded-full bg-safety-orange"></span>
<span class="font-label text-label-sm uppercase text-on-graphite">MoonPik CMS • Operasyonel Filo Şablonu</span>
</div>
@if ($presentation['hero_kicker'] ?? null)<p class="mp-site-kicker">{{ $presentation['hero_kicker'] }}</p>@endif
<h1 class="font-display text-display-lg text-on-graphite text-balance">{{ $heroTitle }}</h1>
<p class="text-body-lg text-on-graphite-muted max-w-prose text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">

@if ($heroButtonUrl || ($contactUrl))
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $heroButtonUrl ?: ($contactUrl) }}">
<span>{{ $heroButtonLabel ?: "Teklif İsteyin" }}</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">request_quote</span>
</a>
@endif


@if ($settings?->phone)
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded bg-graphite-elevated border border-dark-outline-variant text-on-graphite font-label text-label-lg hover:bg-dark-surface-container transition-colors duration-state-change tabular-nums" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg text-safety-orange">call</span>
<span>Hemen Arayın</span>
</a>
@endif

</div>
</div>
<div class="lg:col-span-5">
<div class="rounded-lg overflow-hidden border border-dark-outline-variant bg-graphite-elevated">
<img alt="{{ $siteName }} modern tır ve filo merkezi" class="w-full h-80 lg:h-96 object-cover" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/atlas-lojistik/116481768d60c0.webp') }}"/>
</div>
</div>
</div>

<div class="bg-graphite-elevated border-t border-dark-outline-variant">
<div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md grid grid-cols-2 lg:grid-cols-4 gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-safety-orange text-headline-sm">verified_user</span>
<span class="font-label text-label-md text-on-graphite">Tam Kapsamlı Yük Sigortası</span>
</div>
<div class="flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-safety-orange text-headline-sm">gps_fixed</span>
<span class="font-label text-label-md text-on-graphite">7/24 Uydu & Araç Takibi</span>
</div>
<div class="flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-safety-orange text-headline-sm">ac_unit</span>
<span class="font-label text-label-md text-on-graphite">Soğuk Zincir (-24°C) Altyapısı</span>
</div>
<div class="flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-safety-orange text-headline-sm">schedule</span>
<span class="font-label text-label-md text-on-graphite">4 Saatte İkame Araç Garantisi</span>
</div>
</div>
</div>
</section>
@include('themes.site.blocks', ['placement' => 'home_top'])



@php($kitNativeSlots = ['rates', 'fleet', 'bulletins'])
@php($kitOrderedSlots = $orderedSlots($kitNativeSlots))
@include('themes.stitch-kit.'.$theme.'.sections.'.$kitOrderedSlots[0])




@include('themes.stitch-kit.'.$theme.'.sections.'.$kitOrderedSlots[1])



<section class="bg-graphite text-on-graphite py-section" id="hizmet-agi">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-safety-orange">Ölçülebilir Performans</span>
<h2 class="font-headline text-headline-lg text-on-graphite">Hizmet Ağı ve Rakamlar</h2>
</div>
<p class="text-body-md text-on-graphite-muted max-w-md">
              14 bölgesel aktarma merkezi ve kesintisiz telemetri altyapısı ile her sevkiyatta tam şeffaflık.
            </p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
<div class="bg-graphite-elevated border border-dark-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-display text-display-md text-safety-orange tabular-nums">81 İl</span>
<span class="font-title text-title-md text-on-graphite">81 İle Teslimat</span>
<span class="text-body-sm text-on-graphite-muted">Tüm Türkiye'de düzenli hat seferleri</span>
</div>
<div class="bg-graphite-elevated border border-dark-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-display text-display-md text-on-graphite tabular-nums">250+</span>
<span class="font-title text-title-md text-on-graphite">250+ Araçlık Filo</span>
<span class="text-body-sm text-on-graphite-muted">Ortalama 2.4 yaş Euro 6 özmal parkur</span>
</div>
<div class="bg-graphite-elevated border border-dark-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-display text-display-md text-safety-orange tabular-nums">%99.4</span>
<span class="font-title text-title-md text-on-graphite">%99.4 Zamanında Teslim</span>
<span class="text-body-sm text-on-graphite-muted">SLA sözleşmeli operasyonel doğruluk</span>
</div>
<div class="bg-graphite-elevated border border-dark-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-display text-display-md text-on-graphite tabular-nums">7/24</span>
<span class="font-title text-title-md text-on-graphite">7/24 Canlı Takip</span>
<span class="text-body-sm text-on-graphite-muted">Anlık GPS, ısı ve teslimat portalı</span>
</div>
</div>
</div>
</section>


@include('themes.stitch-kit.'.$theme.'.sections.'.$kitOrderedSlots[2])



<section class="py-section bg-light-surface-container-low border-t border-light-outline-variant" id="hizli-teklif">
<div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">

<div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-xl flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-primary">30 Dakikada Yanıt</span>
<h2 class="font-headline text-headline-lg text-light-on-surface">Hızlı Teklif & Operasyon Talebi</h2>
<p class="text-body-md text-light-on-surface-variant">Güzergâh ve yük bilgilerinizi paylaşın, filo uzmanlarımız size özel fiyatlandırmayı iletsin.</p>
</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Firma</span>
<input autocomplete="organization" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="company" type="text" value="{{ old('company') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Telefon</span>
<input autocomplete="tel" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Hizmet Türü</span>
<select class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" name="interest">
<option value="">Şehir İçi & Şehirler Arası Taşımacılık</option>
<option value="Kurumsal Filo Kiralama">Kurumsal Filo Kiralama</option>
<option value="Depolama & Dağıtım">Depolama & Dağıtım</option>
<option value="7/24 Teknik Destek / Yol Yardım">7/24 Teknik Destek / Yol Yardım</option>
</select>
</label>
<label class="md:col-span-2 flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Güzergâh / Detay</span>
<textarea class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="3">{{ old('message') }}</textarea>
</label>
<div class="md:col-span-2 pt-gutter-xs">

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change cursor-pointer" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span>Teklif Talebini Gönder</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">send</span>
</button>
</div>
</form>
@endif

</div>

<div class="lg:col-span-5 flex flex-col gap-gutter-lg">
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md">
<h3 class="font-headline text-headline-sm text-light-on-surface">Bölge Müdürlükleri</h3>
<div class="flex flex-col gap-gutter-md text-body-sm">
<div class="pb-gutter-sm border-b border-light-outline-variant">
<div class="font-title text-title-md text-light-on-surface">İstanbul Genel Merkez & Gebze Hub</div>
<div class="text-light-on-surface-variant">GOSB İhsan Dede Cad. No:114, Gebze / Kocaeli</div>
<div class="font-mono text-mono-md text-light-primary tabular-nums pt-1">0262 650 42 10</div>
</div>
<div class="pb-gutter-sm border-b border-light-outline-variant">
<div class="font-title text-title-md text-light-on-surface">Ankara Lojistik Üssü</div>
<div class="text-light-on-surface-variant">Saray Mah. Atom Cad. No:48, Kahramankazan / Ankara</div>
<div class="font-mono text-mono-md text-light-primary tabular-nums pt-1">0312 815 30 40</div>
</div>
<div>
<div class="font-title text-title-md text-light-on-surface">İzmir & Ege Bölge</div>
<div class="text-light-on-surface-variant">Kemalpaşa OSB Ankara Asfaltı No:22, İzmir</div>
<div class="font-mono text-mono-md text-light-primary tabular-nums pt-1">0232 877 19 80</div>
</div>
</div>
</div>

<div class="bg-graphite text-on-graphite rounded border border-dark-outline-variant p-gutter-lg flex flex-col justify-between min-h-48 relative overflow-hidden">
<div class="flex items-center justify-between">
<span class="font-label text-label-sm uppercase text-safety-orange">Canlı Lojistik Koridoru</span>
<span class="px-2 py-0.5 rounded-sm bg-graphite-elevated font-mono text-mono-md text-on-graphite tabular-nums">14 Merkez</span>
</div>
<div class="py-gutter-lg flex items-center justify-center gap-gutter-lg">
<div class="flex flex-col items-center gap-1">
<span class="w-3 h-3 rounded-full bg-safety-orange"></span>
<span class="font-label text-label-sm">İSTANBUL</span>
</div>
<div class="h-0.5 w-16 bg-dark-outline-variant"></div>
<div class="flex flex-col items-center gap-1">
<span class="w-3 h-3 rounded-full bg-safety-orange"></span>
<span class="font-label text-label-sm">ANKARA</span>
</div>
<div class="h-0.5 w-16 bg-dark-outline-variant"></div>
<div class="flex flex-col items-center gap-1">
<span class="w-3 h-3 rounded-full bg-cobalt"></span>
<span class="font-label text-label-sm">İZMİR</span>
</div>
</div>

@if ($contactUrl)
<a class="font-label text-label-md text-on-graphite hover:text-safety-orange inline-flex items-center gap-gutter-xs self-start" href="{{ $contactUrl }}">
<span>Harita ve Tüm Şubeleri Gör</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">open_in_new</span>
</a>
@endif

</div>
</div>
</div>
</section>

@include('themes.site.extra-modules', ['nativeModules' => $kitNativeSlots ?? []])
@include('themes.site.blocks', ['placement' => 'home_bottom'])
@if ($presentation['show_module_index'] ?? true)
    @include('themes.stitch-kit.more-modules')
@endif
</main>

<footer class="bg-graphite text-on-graphite border-t border-graphite-elevated">
<div class="max-w-7xl mx-auto px-gutter-lg py-section grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<div class="w-9 h-9 rounded bg-safety-orange flex items-center justify-center text-on-safety-orange font-headline font-extrabold">A</div>
<span class="font-headline text-headline-sm text-on-graphite">ATLAS LOJİSTİK</span>
</div>
<p class="text-body-sm text-on-graphite-muted">
            250+ özmal araçlık modern filosu ve 81 il dağıtım ağıyla Türkiye'nin güvenilir kurumsal filo ve lojistik çözüm ortağı.
          </p>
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
