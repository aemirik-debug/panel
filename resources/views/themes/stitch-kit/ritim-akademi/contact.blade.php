@use('App\Support\SectorPortal')
<header class="sticky top-4 z-50 px-page-margin">
<div class="max-w-7xl mx-auto rounded-full bg-light-surface border border-light-outline-variant shadow-sm px-gutter-md lg:px-gutter-lg py-2.5 lg:py-3 flex flex-wrap items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm min-w-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">music_note</span>
</span>
<span class="font-headline text-title-lg text-light-on-surface">{{ $siteName }}</span>

@endif
</a>
@endif

<nav aria-label="Ana gezinme" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['courses']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['courses']['url'] ?? null }}">Programlar</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['people']['url'] ?? null }}">Eğitmenler</a>
@endif


@if ($navigation['classes']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['classes']['url'] ?? null }}">Ders Programı</a>
@endif


@if ($navigation['events_program']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['events_program']['url'] ?? null }}">Etkinlikler</a>
@endif


@if ($navigation['photo_sets']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['photo_sets']['url'] ?? null }}">Galeri</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-light-primary" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>

@if ($contactUrl)
<a class="inline-flex items-center justify-center px-gutter-md lg:px-gutter-lg py-2 lg:py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $contactUrl }}">
        Ücretsiz Deneme Dersi
      </a>
@endif

</div>
</header>
<main class="max-w-7xl mx-auto px-page-margin py-section-sm flex flex-col gap-gutter-xl" id="ust">
<section class="flex flex-col gap-gutter-xs max-w-2xl">
<span class="self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Bize Ulaşın</span>
<h1 class="font-display text-display-md text-light-on-surface" >{{ ($presentation['contact_heading'] ?? null) ?: 'İletişim ve Teklif Sayfası' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-lg text-light-on-surface-variant">Bireysel kayıtlar, kurumsal etkinlikler veya stüdyo kiralama talepleriniz için bizimle iletişime geçin.</p>
</section>
<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

<div class="lg:col-span-5 flex flex-col gap-gutter-md">
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary">call</span>
<h2 class="font-label text-label-md text-light-on-surface">Telefon</h2>
<p class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">0216 555 01 92</p>
</article>
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary">mail</span>
<h2 class="font-label text-label-md text-light-on-surface">E-posta</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">
@if ($settings?->email){{ $settings->email }}@endif
</p>
</article>
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary">schedule</span>
<h2 class="font-label text-label-md text-light-on-surface">Çalışma Saatleri</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">Pzt–Paz: 09:30 – 22:30</p>
</article>
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary">share</span>
<h2 class="font-label text-label-md text-light-on-surface">Sosyal Medya</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">@ritimakademi.tr</p>
</article>
</div>
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-md">
<div class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary">location_on</span>
<div>
<h2 class="font-label text-label-md text-light-on-surface">Stüdyo Adresi</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Caferağa Mah. Sanat Sok. No: 24, Moda, Kadıköy / İstanbul
@endif
</p>
</div>
</div>
<div class="w-full h-56 rounded bg-light-surface-container flex flex-col items-center justify-center gap-gutter-xs text-center p-gutter-md">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary text-headline-md">map</span>
<span class="font-label text-label-md text-light-on-surface">Moda Stüdyo Konumu</span>
<span class="font-body text-body-sm text-light-on-surface-variant">Kadıköy Metro & Vapur İskelesine 4 dk yürüme mesafesi</span>
</div>
</article>
</div>

<div class="lg:col-span-7 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-xl" id="form-alani">
<h2 class="font-headline text-headline-sm text-light-on-surface mb-gutter-md">MoonPik CMS Talep & Bilgi Formu</h2>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Firma / Kurum (Opsiyonel)</span>
<input autocomplete="organization" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" maxlength="120" name="company" type="text" value="{{ old('company') }}"/>
</label>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Telefon veya E-posta</span>
<input autocomplete="tel" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">İlgilenilen Hizmet / Konu</span>
<select class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" name="interest">
<option value="">Ücretsiz Deneme Dersi</option>
<option value="Salsa & Bachata Kaydı">Salsa & Bachata Kaydı</option>
<option value="Çocuk Balesi / Gençlik Grupları">Çocuk Balesi / Gençlik Grupları</option>
<option value="Kurumsal Dans & Ritim Atölyesi">Kurumsal Dans & Ritim Atölyesi</option>
<option value="Stüdyo Kiralama & İş Birliği">Stüdyo Kiralama & İş Birliği</option>
</select>
</label>
</div>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Mesaj / Proje Özeti</span>
<textarea class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-3 font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="4">{{ old('message') }}</textarea>
</label>
<label class="flex items-start gap-gutter-sm cursor-pointer">
<input checked="" class="mt-1 rounded border-light-outline-variant text-light-primary focus:ring-light-primary" name="consent" required="" type="checkbox" value="1"/>
<span class="font-body text-body-sm text-light-on-surface-variant">KVKK Aydınlatma Metni kapsamında iletişim bilgilerimin Ritim Akademi tarafından değerlendirilmesini onaylıyorum.</span>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="self-start px-gutter-xl py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" type="submit">
            Gönder
          </button>
</form>
@endif

</div>
</section>
@include('themes.site.blocks', ['placement' => 'contact'])
</main>

<footer class="border-t border-light-outline-variant bg-light-surface-container-low mt-section">
<div class="max-w-7xl mx-auto px-page-margin py-section-sm grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
<div class="md:col-span-2 flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-light-on-surface">Ritim Akademi — Dans ve Sanat Okulu</span>
<p class="font-body text-body-sm text-light-on-surface-variant max-w-prose">MoonPik CMS altyapısı ile modüler ve yüksek performanslı kurumsal akademi şablonu.</p>
</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Hızlı Bağlantılar</span>

@if ($navigation['courses']['url'] ?? null)
<a class="font-body text-body-sm text-light-on-surface-variant" href="{{ $navigation['courses']['url'] ?? null }}">Programlar</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-body text-body-sm text-light-on-surface-variant" href="{{ $navigation['people']['url'] ?? null }}">Eğitmenler</a>
@endif

</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Çalışma Saatleri</span>
<span class="font-body text-body-sm text-light-on-surface-variant">Hafta İçi: 10:00 – 22:30</span>
</div>
</div>
</footer>
