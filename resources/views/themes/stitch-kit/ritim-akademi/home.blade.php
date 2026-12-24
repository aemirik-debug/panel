@use('App\Support\SectorPortal')
<header class="sticky top-4 z-50 px-page-margin">
<div class="max-w-7xl mx-auto rounded-full bg-light-surface border border-light-outline-variant shadow-sm px-gutter-md lg:px-gutter-lg py-2.5 lg:py-3 flex flex-wrap items-center justify-between gap-gutter-sm">
<a class="flex items-center gap-gutter-sm min-w-0" href="#ust">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">music_note</span>
</span>
<span class="font-headline text-title-lg text-light-on-surface">{{ $siteName }}</span>

@endif
</a>
<nav aria-label="Ana gezinme" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else

<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#programlar">Programlar</a>
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#egitmenler">Eğitmenler</a>
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#ders-programi">Ders Programı</a>
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#etkinlikler">Etkinlikler</a>
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#galeri">Galeri</a>
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="#iletisim">İletişim</a>

@endif
</nav>

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md lg:px-gutter-lg py-2 lg:py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-on-primary-container" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Ücretsiz Deneme Dersi</span>
</a>
@endif

</div>
</header>
<main class="max-w-7xl mx-auto px-page-margin py-section-sm flex flex-col gap-section-lg" id="ust">

<section aria-labelledby="hero-heading" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center pt-gutter-md">
<div class="lg:col-span-6 flex flex-col items-start gap-gutter-lg">
<span class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md" data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status">
<span aria-hidden="true" class="w-2 h-2 rounded-full bg-coral-accent"></span>
<span>Yeni Dönem Kayıtları Başladı</span>
</span>
@if ($presentation['hero_kicker'] ?? null)<p class="mp-site-kicker">{{ $presentation['hero_kicker'] }}</p>@endif
<h1 class="font-display text-display-lg text-light-on-surface text-balance" data-component-id="typography-display" data-component-type="typography" data-component-variant="display" id="hero-heading">{{ $heroTitle }}</h1>
<p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">{{ $heroIntro }}</p>
<div class="flex flex-wrap items-center gap-gutter-md">

@if ($heroButtonUrl || ($contactUrl))
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-on-primary-container" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $heroButtonUrl ?: ($contactUrl) }}">
<span>{{ $heroButtonLabel ?: "Ön Kayıt Oluştur" }}</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">arrow_forward</span>
</a>
@endif

<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-light-surface-container-low text-light-on-surface border border-light-outline-variant font-label text-label-lg transition-colors duration-state-change hover:bg-light-surface-container" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" href="#programlar">
<span>Programları İncele</span>
</a>
</div>
</div>

<div class="lg:col-span-6 relative grid grid-cols-12 gap-gutter-md items-center">
<div class="col-span-8 relative">
<img alt="{{ $siteName }} modern dans stüdyosunda prova yapan dansçılar" class="w-full h-96 object-cover rounded-card border border-light-outline-variant" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/ritim-akademi/c2e6bbc9663b21.webp') }}"/>
<div class="absolute bottom-4 left-4 rounded-full bg-light-surface border border-light-outline-variant px-gutter-md py-2 shadow-sm flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary text-title-lg">auto_awesome</span>
<span class="font-label text-label-md text-light-on-surface tabular-nums">12+ Branş</span>
</div>
</div>
<div class="col-span-4 flex flex-col gap-gutter-md">
<div class="relative">
<img alt="{{ $siteName }} piyano stüdyosunda müzik eğitimi" class="w-full h-64 object-cover rounded-card border border-light-outline-variant" decoding="async" fetchpriority="high" loading="eager" src="{{ $heroImage ?: asset('studio/sectors/kits/ritim-akademi/54c320ed22e14c.webp') }}"/>
</div>
<div class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex items-center gap-gutter-sm">
<span class="w-9 h-9 rounded-full bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">groups</span>
</span>
<span class="font-label text-label-md text-light-on-surface">Her Yaş Grubu</span>
</div>
</div>
</div>
</section>
@include('themes.site.blocks', ['placement' => 'home_top'])



@php($kitNativeSlots = ['courses', 'passes', 'people', 'events_program'])
@php($kitOrderedSlots = $orderedSlots($kitNativeSlots))
@include('themes.stitch-kit.'.$theme.'.sections.'.$kitOrderedSlots[0])




@include('themes.stitch-kit.'.$theme.'.sections.'.$kitOrderedSlots[1])




@include('themes.stitch-kit.'.$theme.'.sections.'.$kitOrderedSlots[2])




@include('themes.stitch-kit.'.$theme.'.sections.'.$kitOrderedSlots[3])



<section aria-labelledby="register-heading" class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start" id="on-kayit">
<div class="lg:col-span-6 flex flex-col gap-gutter-md">
<span class="self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Ücretsiz Deneme Dersi</span>
<h2 class="font-headline text-headline-lg text-light-on-surface" id="register-heading">Hızlı Ön Kayıt Formu</h2>
<p class="font-body text-body-md text-light-on-surface-variant">Bilgilerini bırak, eğitim koordinatörümüz seni aynı gün arayarak en uygun deneme dersi saatini planlasın.</p>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-md mt-gutter-sm" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Telefon</span>
<input autocomplete="tel" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">İlgilenilen Program</span>
<select class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary-container focus:outline-none" name="interest">
<option value="">Salsa & Bachata</option>
<option value="Modern Dans">Modern Dans</option>
<option value="Çocuk Balesi">Çocuk Balesi</option>
<option value="Hip-Hop">Hip-Hop</option>
<option value="Piyano & Gitar">Piyano & Gitar</option>
</select>
</label>

</div>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="mt-gutter-xs w-full sm:w-auto self-start px-gutter-xl py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" type="submit">
            Deneme Dersi Talep Et
          </button>
</form>
@endif

</div>

<div class="lg:col-span-6 flex flex-col gap-gutter-md" id="iletisim">
<div class="rounded-card bg-light-surface border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-md">
<div class="w-full h-60 rounded bg-light-surface-container flex flex-col items-center justify-center gap-gutter-sm text-center p-gutter-lg">
<span class="w-12 h-12 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined text-headline-sm">location_on</span>
</span>
<p class="font-headline text-title-lg text-light-on-surface">Moda, Caferağa Mah. Sanat Sok. No: 24</p>
<p class="font-body text-body-sm text-light-on-surface-variant">Kadıköy / İstanbul • Metro & Vapur İskelesine 4 dk</p>
</div>
<div class="flex flex-wrap items-center justify-between gap-gutter-md px-gutter-xs">
<span class="font-body text-body-sm text-light-on-surface-variant">Instagram: @ritimakademi.tr</span>
<span class="font-mono text-mono-md text-light-primary tabular-nums">0216 555 01 92</span>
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

<footer class="border-t border-light-outline-variant bg-light-surface-container-low mt-section">
<div class="max-w-7xl mx-auto px-page-margin py-section-sm grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
<div class="md:col-span-2 flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-light-on-surface">Ritim Akademi — Dans ve Sanat Okulu</span>
<p class="font-body text-body-sm text-light-on-surface-variant max-w-prose">MoonPik CMS altyapısı ile modüler ve yüksek performanslı kurumsal akademi şablonu.</p>
</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Hızlı Bağlantılar</span>
<a class="font-body text-body-sm text-light-on-surface-variant hover:text-light-primary" href="#programlar">Programlar</a>
<a class="font-body text-body-sm text-light-on-surface-variant hover:text-light-primary" href="#egitmenler">Eğitmenler</a>
<a class="font-body text-body-sm text-light-on-surface-variant hover:text-light-primary" href="#etkinlikler">Etkinlikler</a>
</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Çalışma Saatleri</span>
<span class="font-body text-body-sm text-light-on-surface-variant">Hafta İçi: 10:00 – 22:30</span>
<span class="font-body text-body-sm text-light-on-surface-variant">Hafta Sonu: 09:30 – 21:00</span>
</div>
</div>
</footer>
