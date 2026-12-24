@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<header class="bg-light-surface-container-lowest border-b border-light-outline-variant sticky top-0 z-30 px-gutter-md h-16 flex items-center justify-between">

@if (SectorPortal::url('home'))
<a class="inline-flex items-center gap-1 font-label text-label-md text-light-on-surface" href="{{ SectorPortal::url('home') }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">arrow_back</span>
<span>Ana Sayfa</span>
</a>
@endif

<span class="font-headline text-title-md text-light-on-surface">İletişim & Teklif</span>

@if ($settings?->phone)
<a aria-label="Ara" class="w-9 h-9 rounded bg-graphite text-safety-orange flex items-center justify-center" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">call</span>
</a>
@endif

<button type="button" class="kit-menu-fallback" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
</header>
<main class="flex-1 px-gutter-md py-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-primary">30 Dakikada Dönüş</span>
<h1 class="font-display text-display-md-mobile text-light-on-surface" >{{ ($presentation['contact_heading'] ?? null) ?: 'Hızlı Teklif Formu' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="text-body-md text-light-on-surface-variant">Güzergâh ve filo talebinizi iletin, uzman ekibimiz hemen arasın.</p>
</div>


@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-md flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full h-12 rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Firma / Kurum</span>
<input autocomplete="organization" class="w-full h-12 rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="company" type="text" value="{{ old('company') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Telefon veya E-posta</span>
<input autocomplete="tel" class="w-full h-12 rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md text-body-md tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Hizmet Türü</span>
<select class="w-full h-12 rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" name="interest">
<option value="">Şehir İçi & Şehirler Arası Taşımacılık</option>
<option value="Kurumsal Filo Kiralama">Kurumsal Filo Kiralama</option>
<option value="Depolama & Dağıtım">Depolama & Dağıtım</option>
<option value="7/24 Teknik Destek">7/24 Teknik Destek</option>
</select>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Mesaj / Proje Özeti</span>
<textarea class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="4">{{ old('message') }}</textarea>
</label>
<label class="flex items-center gap-gutter-sm cursor-pointer">
<input class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary" name="consent" required="" type="checkbox" value="1"/>
<span class="text-body-sm text-light-on-surface-variant">KVKK Aydınlatma Metni kapsamında verilerimin işlenmesini onaylıyorum.</span>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full h-12 inline-flex items-center justify-center gap-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg cursor-pointer" type="submit">
<span>Gönder</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">send</span>
</button>
</form>
@endif


<div class="bg-graphite text-on-graphite rounded p-gutter-md flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-safety-orange">7/24 Çağrı Merkezi</span>
<span class="font-mono text-title-lg tabular-nums">0850 309 42 10</span>
<span class="text-body-sm text-on-graphite-muted">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
GOSB İhsan Dede Cad. No:114 Gebze / Kocaeli
@endif
</span>
</div>
@include('themes.site.blocks', ['placement' => 'contact'])
</main>
</div>
