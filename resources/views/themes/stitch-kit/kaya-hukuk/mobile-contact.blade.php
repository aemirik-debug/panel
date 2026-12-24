@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant px-gutter-md h-16 flex items-center justify-between">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-2.5" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<svg aria-hidden="true" class="shrink-0" fill="none" height="30" viewbox="0 0 36 36" width="30">
<rect fill="#111D2E" height="36" rx="4" width="36"></rect>
<path d="M11 10V26M11 18L19 10M14.5 14.5L20.5 26" stroke="#FDFDFB" stroke-linecap="square" stroke-width="1.75"></path>
<path d="M25 10V26" stroke="#8B6B3D" stroke-linecap="square" stroke-width="1.75"></path>
</svg>
<span class="font-headline text-title-sm text-on-surface">{{ $siteName }}</span>

@endif
</a>
@endif

<button aria-expanded="false" aria-label="Menü" class="w-9 h-9 rounded border border-outline-variant flex items-center justify-center" data-kit-menu-toggle="" type="button">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">menu</span>
</button>
</header>
<main class="flex-1 px-gutter-md py-8 flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-secondary uppercase tracking-wider">İletişim & Teklif</span>
<h1 class="font-headline text-display-lg-mobile text-on-surface text-balance" >{{ ($presentation['contact_heading'] ?? null) ?: 'Danışmanlık Talebi Oluşturun' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-md text-on-surface-variant text-pretty">
          Talebiniz 1 iş günü içinde ilgili ortağımız tarafından yanıtlanır.
        </p>
</div>


@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Ad Soyad *</span>
<input autocomplete="name" class="w-full min-h-[48px] rounded border border-outline-variant bg-surface px-4 py-3 font-body text-body-md text-on-surface" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Firma / Kurum</span>
<input autocomplete="organization" class="w-full min-h-[48px] rounded border border-outline-variant bg-surface px-4 py-3 font-body text-body-md text-on-surface" maxlength="120" name="company" type="text" value="{{ old('company') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Telefon veya E-posta *</span>
<input autocomplete="tel" class="w-full min-h-[48px] rounded border border-outline-variant bg-surface px-4 py-3 font-body text-body-md text-on-surface" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">İlgilenilen Hizmet / Konu</span>
<select class="w-full min-h-[48px] rounded border border-outline-variant bg-surface px-4 py-3 font-body text-body-md text-on-surface" name="interest">
<option value="">01 · Şirketler Hukuku</option>
<option value="02 · İş Hukuku">02 · İş Hukuku</option>
<option value="03 · Gayrimenkul Hukuku">03 · Gayrimenkul Hukuku</option>
<option value="04 · Sözleşmeler">04 · Sözleşmeler</option>
<option value="05 · Vergi & İdare">05 · Vergi & İdare</option>
<option value="06 · Fikri Mülkiyet">06 · Fikri Mülkiyet</option>
</select>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Mesaj / Proje Özeti *</span>
<textarea class="w-full rounded border border-outline-variant bg-surface px-4 py-3 font-body text-body-md text-on-surface" maxlength="3500" name="message" rows="4">{{ old('message') }}</textarea>
</label>
<label class="flex items-start gap-3 py-1 cursor-pointer">
<input class="w-5 h-5 mt-0.5 rounded border-outline-variant text-primary focus:ring-secondary" name="consent" required="" type="checkbox" value="1"/>
<span class="font-body text-body-sm text-on-surface-variant">
            KVKK Aydınlatma Metni kapsamında verilerimin işlenmesini onaylıyorum.
          </span>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full min-h-[52px] rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change cursor-pointer" type="submit">
<span>Gönder</span>
</button>
</form>
@endif


<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex flex-col gap-2">
<div class="flex items-center gap-2">
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-secondary">location_on</span>
<span class="font-title text-title-sm text-on-surface">Levent Merkez Ofis</span>
</div>
<p class="font-body text-body-sm text-on-surface-variant">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Büyükdere Cad. No: 185, Kat: 14, Beşiktaş / İstanbul
@endif
</p>
<p class="font-body text-body-sm text-on-surface-variant tabular-nums">
@if ($settings?->email){{ $settings->email }}@endif
</p>
</div>
@include('themes.site.blocks', ['placement' => 'contact'])
</main>
</div>
