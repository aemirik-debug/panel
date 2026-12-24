@use('App\Support\SectorPortal')
<header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant px-4 h-16 flex items-center justify-between gap-3">

@if (SectorPortal::url('home'))
<a class="inline-flex items-center gap-1.5 text-light-on-surface font-body text-label-lg" href="{{ SectorPortal::url('home') }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_back</span>
<span>Ana Sayfa</span>
</a>
@endif

<span class="font-headline text-headline-sm text-light-on-surface">{{ $siteName }}</span>
<span class="w-10"></span>
<button type="button" class="kit-menu-fallback" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
</header>
<main class="px-4 py-8 flex flex-col gap-8">
<header class="flex flex-col gap-2">
<span class="font-body text-label-sm uppercase tracking-wider text-light-secondary">Bize Ulaşın</span>
<h1 class="font-headline text-headline-lg-mobile text-light-on-surface" >{{ ($presentation['contact_heading'] ?? null) ?: 'İletişim & Teklif Formu' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-md text-light-on-surface-variant text-pretty">
        Talebinizi iletin, 2 saat içinde size özel müsaitlik ve teklif ile dönüş yapalım.
      </p>
</header>


@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-5 p-5 rounded bg-light-surface-container-low border border-light-outline-variant" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full px-4 py-3.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Telefon veya E-posta</span>
<input autocomplete="tel" class="w-full px-4 py-3.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">İlgilenilen Hizmet / Konu</span>
<select class="w-full px-4 py-3.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" name="interest">
<option value="">Oda & Süit Rezervasyonu</option>
<option value="Restoran Masa Rezervasyonu">Restoran Masa Rezervasyonu</option>
<option value="Özel Tekne Turu">Özel Tekne Turu</option>
<option value="Kurumsal Etkinlik">Kurumsal Etkinlik</option>
</select>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-body text-label-lg text-light-on-surface">Mesaj / Talep Özeti</span>
<textarea class="w-full px-4 py-3.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="4">{{ old('message') }}</textarea>
</label>
<label class="flex items-start gap-3 cursor-pointer">
<input class="mt-1 w-5 h-5 rounded border-light-outline text-light-primary focus:ring-light-primary" name="consent" required="" type="checkbox" value="1"/>
<span class="font-body text-body-md text-light-on-surface-variant">
          KVKK Aydınlatma Metni kapsamında iletişim izni veriyorum.
        </span>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full inline-flex items-center justify-center px-6 py-4 rounded bg-light-primary text-light-on-primary font-body text-label-lg" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
        Gönder
      </button>
</form>
@endif


<section class="p-5 rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
<span class="font-body text-label-lg text-light-on-surface">Doğrudan İletişim</span>
<span class="font-mono text-mono-sm text-light-on-surface tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
<span class="font-body text-body-md text-light-on-surface-variant">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Hacımemiş Mah. Taş Evler Sok. No: 24, Alaçatı / İzmir
@endif
</span>
</section>
@include('themes.site.blocks', ['placement' => 'contact'])
</main>
