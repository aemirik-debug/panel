@use('App\Support\SectorPortal')
<header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant px-mobile-margin py-3 flex items-center justify-between">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-xs" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">music_note</span>
</span>
<span class="font-headline text-title-lg text-light-on-surface">{{ $siteName }}</span>

@endif
</a>
@endif


@if ($settings?->phone)
<a class="px-3 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-sm text-light-primary" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">Bizi Ara</a>
@endif

<button type="button" class="kit-menu-fallback" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
</header>
<main class="px-mobile-margin py-gutter-lg flex flex-col gap-gutter-lg" id="mobile-ust">
<section class="flex flex-col gap-gutter-xs">
<span class="self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Hızlı İletişim</span>
<h1 class="font-display text-display-md-mobile text-light-on-surface" >{{ ($presentation['contact_heading'] ?? null) ?: 'Ön Kayıt & Bilgi Formu' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-md text-light-on-surface-variant">Bilgilerinizi bırakın, aynı gün içinde sizi arayalım.</p>
</section>


@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full h-12 rounded border border-light-outline-variant bg-light-surface px-gutter-md font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Telefon veya E-posta</span>
<input autocomplete="tel" class="w-full h-12 rounded border border-light-outline-variant bg-light-surface px-gutter-md font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">İlgilenilen Program</span>
<select class="w-full h-12 rounded border border-light-outline-variant bg-light-surface px-gutter-md font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" name="interest">
<option value="">Ücretsiz Deneme Dersi</option>
<option value="Salsa & Bachata">Salsa & Bachata</option>
<option value="Modern Dans">Modern Dans</option>
<option value="Çocuk Balesi">Çocuk Balesi</option>
<option value="Piyano & Gitar">Piyano & Gitar</option>
</select>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Mesajınız</span>
<textarea class="w-full rounded border border-light-outline-variant bg-light-surface p-gutter-md font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="3">{{ old('message') }}</textarea>
</label>
<label class="flex items-start gap-gutter-sm">
<input checked="" class="mt-1 w-5 h-5 rounded border-light-outline-variant text-light-primary focus:ring-light-primary" name="consent" required="" type="checkbox" value="1"/>
<span class="font-body text-body-sm text-light-on-surface-variant">KVKK Aydınlatma Metni'ni okudum, onaylıyorum.</span>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full py-3.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg" type="submit">
        Gönder
      </button>
</form>
@endif


<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary">location_on</span>
<div>
<h2 class="font-label text-label-md text-light-on-surface">Moda Stüdyo</h2>
<p class="font-body text-body-sm text-light-on-surface-variant">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Caferağa Mah. Sanat Sok. No: 24, Kadıköy
@endif
</p>
</div>
</article>
@include('themes.site.blocks', ['placement' => 'contact'])
</main>
