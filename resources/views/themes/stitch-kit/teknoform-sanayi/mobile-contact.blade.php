@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<header class="sticky top-0 z-20 bg-surface border-b border-outline-variant px-gutter-md py-3 flex items-center justify-between">
<div class="flex items-center gap-2">
<div class="w-8 h-8 rounded bg-primary flex items-center justify-center text-on-primary">
<svg aria-hidden="true" fill="none" height="18" viewbox="0 0 24 24" width="18">
<path d="M4 5H20V9H14V19H10V9H4V5Z" fill="currentColor"></path>
<rect fill="#D97706" height="6" width="4" x="16" y="13"></rect>
</svg>
</div>
<span class="font-headline text-title-md text-on-surface">{{ $siteName }}</span>
</div>
<span class="font-mono text-mono-sm text-primary">İLETİŞİM & TEKLİF</span>
<button type="button" class="kit-menu-fallback" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
</header>
<main class="flex-1 px-gutter-md py-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-1">
<h1 class="font-headline text-display-lg-mobile text-on-surface" >{{ ($presentation['contact_heading'] ?? null) ?: 'Teklif Talebi Oluştur' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-md text-on-surface-variant">Mühendislik ekibimiz 24 saat içinde dönüş yapar.</p>
</div>


@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Ad Soyad *</span>
<input autocomplete="name" class="w-full h-12 rounded border border-outline-variant bg-surface px-3.5 font-body text-body-lg text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Firma / Kurum *</span>
<input class="w-full h-12 rounded border border-outline-variant bg-surface px-3.5 font-body text-body-lg text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="interest" type="text" value="{{ old('interest') }}"/>
</label>
<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Telefon veya E-posta *</span>
<input autocomplete="tel" class="w-full h-12 rounded border border-outline-variant bg-surface px-3.5 font-body text-body-lg text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>

<label class="flex flex-col gap-1.5">
<span class="font-label text-label-md text-on-surface">Proje Özeti *</span>
<textarea class="w-full rounded border border-outline-variant bg-surface p-3.5 font-body text-body-lg text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="3500" name="message" rows="4">{{ old('message') }}</textarea>
</label>
<label class="flex items-start gap-3 py-1">
<input checked="" class="mt-1 w-5 h-5 rounded-sm border-outline-variant text-primary focus:ring-primary" name="consent" required="" type="checkbox" value="1"/>
<span class="font-body text-body-md text-on-surface-variant">KVKK Aydınlatma Metni kapsamında verilerimin işlenmesini onaylıyorum.</span>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full h-12 rounded bg-primary text-on-primary font-label text-label-lg flex items-center justify-center gap-2 hover:bg-on-primary-container" type="submit">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">send</span>
<span>Gönder</span>
</button>
</form>
@endif


<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex flex-col gap-2">
<span class="font-label text-label-md text-on-surface">Fabrika & İhracat</span>
<span class="font-body text-body-md text-on-surface-variant">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Nilüfer OSB 214. Cad. No: 18, Bursa
@endif
</span>
<span class="font-mono text-mono-sm text-primary tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
</div>
@include('themes.site.blocks', ['placement' => 'contact'])
</main>
</div>
