@use('App\Support\SectorPortal')
<header class="w-full sticky top-0 z-30 bg-surface border-b border-outline-variant px-gutter-md h-16 flex items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary" href="{{ SectorPortal::url('home') }}">
<span aria-hidden="true" class="material-symbols-outlined text-[20px]">arrow_back</span>
<span>Ana Sayfa</span>
</a>
@endif

<span class="font-title text-title-md text-primary">İletişim & Başvuru</span>
<span class="w-16"></span>
<button type="button" class="kit-menu-fallback" data-kit-menu-toggle aria-expanded="false" aria-label="Menüyü aç">☰</button>
</header>
<main class="flex-1 px-gutter-md py-gutter-lg flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-xs">
<h1 class="font-display text-display-lg-mobile text-primary" >{{ ($presentation['contact_heading'] ?? null) ?: 'Bize Ulaşın' }}</h1>
@if ($intro = $presentation['contact_intro'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif

<p class="font-body text-body-md text-on-surface-variant">
        Üyelik ve belge talepleriniz için formu doldurun, aynı gün dönüş yapalım.
      </p>
</div>

<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex flex-col gap-gutter-xs">
<div class="flex items-center gap-gutter-sm font-label text-label-lg text-primary tabular-nums">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">call</span>
<span>
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
</div>
<span class="font-body text-body-sm text-on-surface-variant">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Atatürk Bulvarı No: 142, Kızılay / Ankara
@endif
</span>
</div>


@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Ad Soyad</span>
<input autocomplete="name" class="w-full h-12 rounded border border-outline-variant bg-surface px-gutter-md font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Firma / Kurum</span>
<input autocomplete="organization" class="w-full h-12 rounded border border-outline-variant bg-surface px-gutter-md font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="company" type="text" value="{{ old('company') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Telefon veya E-posta</span>
<input autocomplete="tel" class="w-full h-12 rounded border border-outline-variant bg-surface px-gutter-md font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">İlgilenilen Hizmet / Konu</span>
<select class="w-full h-12 rounded border border-outline-variant bg-surface px-gutter-md font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary" name="interest">
<option value="">Yeni Üyelik Başvurusu</option>
<option value="Belge & Evrak Talebi">Belge & Evrak Talebi</option>
<option value="Hukuk Danışmanlığı">Hukuk Danışmanlığı</option>
<option value="Mesleki Eğitimler">Mesleki Eğitimler</option>
</select>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Mesaj / Proje Özeti</span>
<textarea class="w-full rounded border border-outline-variant bg-surface p-gutter-md font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="3500" name="message" rows="4">{{ old('message') }}</textarea>
</label>
<div class="flex items-start gap-gutter-sm">
<input class="mt-1 w-5 h-5 rounded-sm border-outline-variant text-primary focus:ring-primary" id="mobile-mobil-kvkk" name="consent" required="" type="checkbox" value="1"/>
<label class="font-body text-body-sm text-on-surface-variant" for="mobile-mobil-kvkk">
          KVKK aydınlatma metnini okudum ve iletişim bilgilerimin işlenmesini onaylıyorum.
        </label>
</div>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => true])
<button class="w-full h-12 inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary rounded font-label text-label-lg" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span>Gönder</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">send</span>
</button>
</form>
@endif
@include('themes.site.blocks', ['placement' => 'contact'])
</main>
