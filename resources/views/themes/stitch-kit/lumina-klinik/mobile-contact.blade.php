@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
<div class="px-page-margin-mobile h-16 flex items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="inline-flex items-center justify-center w-8 h-8 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">dentistry</span>
</span>
<span class="font-headline text-headline-sm text-on-surface">{{ $siteName }}</span>

@endif
</a>
@endif

<button aria-expanded="false" aria-label="Menüyü Aç" class="inline-flex items-center justify-center w-10 h-10 rounded border border-outline-variant bg-surface-container-lowest text-on-surface" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" data-kit-menu-toggle="" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">menu</span>
</button>
</div>
</header>
<main class="flex-1 px-page-margin-mobile py-gutter-xl flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<h1 class="font-headline text-display-lg-mobile text-on-surface" >{{ ($presentation['contact_heading'] ?? null) ?: 'İletişim & Randevu' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-md text-on-surface-variant">Formu doldurun, aynı gün içinde sizi arayalım.</p>
</div>


@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-on-surface">Ad Soyad *</span>
<input autocomplete="name" class="w-full rounded border border-outline bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant px-gutter-md py-3 font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-on-surface">Telefon veya E-posta *</span>
<input autocomplete="tel" class="w-full rounded border border-outline bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant px-gutter-md py-3 font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>


<label class="flex items-start gap-gutter-sm cursor-pointer">
<input class="mt-1 rounded border-outline text-primary focus:ring-primary" name="consent" required="" type="checkbox" value="1"/>
<span class="font-body text-body-sm text-on-surface-variant">
            KVKK Aydınlatma Metni kapsamında verilerimin işlenmesini onaylıyorum.
          </span>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary py-3.5 rounded" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span class="font-label text-label-lg">Gönder</span>
</button>
</form>
@endif


<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-md flex flex-col gap-gutter-sm">
<div class="flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-primary">location_on</span>
<span class="font-body text-body-sm text-on-surface">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Vali Konağı Cad. No: 42, Nişantaşı / İstanbul
@endif
</span>
</div>
<div class="flex items-center gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-primary">call</span>
<span class="font-body text-body-sm text-on-surface tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
</div>
</div>
@include('themes.site.blocks', ['placement' => 'contact'])
</main>
</div>
