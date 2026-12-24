@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<header class="sticky top-0 z-30 bg-surface border-b border-outline-variant">
<div class="bg-inverse-surface text-inverse-on-surface border-b border-outline">
<div class="max-w-[1280px] mx-auto px-gutter-lg py-2 flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex flex-wrap items-center gap-gutter-lg">

@if ($settings?->phone)
<a class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-inverse-on-surface-muted hover:text-inverse-on-surface tabular-nums" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[15px] text-amber-accent">call</span>
<span>{{ $settings?->phone }}</span>
</a>
@endif


@if ($settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null)
<a class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[15px] text-amber-accent">mail</span>
<span>{{ $settings?->email }}</span>
</a>
@endif

</div>
<div class="flex items-center gap-gutter-md">
<div class="hidden sm:flex items-center gap-gutter-sm">
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-sm bg-on-surface-variant text-inverse-on-surface font-mono text-mono-sm">ISO 9001:2015</span>
<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-sm bg-on-surface-variant text-inverse-on-surface font-mono text-mono-sm">CE</span>
</div>
<div class="flex items-center gap-1 border-l border-outline pl-gutter-md font-mono text-mono-sm">

@if ($english)
<a class="px-1.5 py-0.5 rounded-sm bg-primary text-on-primary" href="{{ SectorPortal::url('home', language: 'tr') }}">TR</a>
@endif


@if ($english)
<a class="px-1.5 py-0.5 rounded-sm text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ SectorPortal::url('home', language: 'en') }}">EN</a>
@endif


</div>
</div>
</div>
</div>
<div class="max-w-[1280px] mx-auto px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-3" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<div class="w-10 h-10 rounded bg-primary flex items-center justify-center text-on-primary">
<svg aria-hidden="true" fill="none" height="22" viewbox="0 0 24 24" width="22">
<path d="M4 5H20V9H14V19H10V9H4V5Z" fill="currentColor"></path>
<rect fill="#D97706" height="6" width="4" x="16" y="13"></rect>
</svg>
</div>
<div class="flex flex-col">
<span class="font-headline text-title-lg text-on-surface leading-tight">{{ $siteName }}</span>
<span class="font-mono text-mono-sm text-on-surface-variant">MAKİNE & ENDÜSTRİ</span>
</div>

@endif
</a>
@endif

<nav aria-label="Ana Menü" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['supplies']['url'] ?? null)
<a class="font-label text-label-lg text-primary border-b-2 border-primary py-1" href="{{ $navigation['supplies']['url'] ?? null }}">Ürünler</a>
@endif


@if ($navigation['expertise']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['expertise']['url'] ?? null }}">Üretim Kapasitesi</a>
@endif


@if ($navigation['certificates']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['certificates']['url'] ?? null }}">Kalite & Belgeler</a>
@endif


@if ($navigation['events_program']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $navigation['events_program']['url'] ?? null }}">Fuarlar</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-on-surface hover:text-primary py-1" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md lg:px-gutter-lg py-2.5 rounded bg-primary text-on-primary font-label text-label-md lg:text-label-lg hover:bg-on-primary-container whitespace-nowrap shrink-0" href="{{ $contactUrl }}">
<span>Teklif İste</span>
</a>
@endif

</div>
</header>
<main class="flex-1">

<section class="bg-surface-container-low border-b border-outline-variant py-section-sm">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<nav aria-label="İçerik Haritası" class="flex items-center gap-2 font-body text-body-md text-on-surface-variant">

@if (SectorPortal::url('home'))
<a class="hover:text-primary" href="{{ SectorPortal::url('home') }}">Ana Sayfa</a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="hover:text-primary">CNC İş Mili & Başlıklar</span>
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="font-label text-label-md text-on-surface">TF-CNC-500X Yüksek Torklu İş Mili Ünitesi</span>
</nav>
<div class="grid grid-cols-12 gap-gutter-xl items-center">
<div class="col-span-7 flex flex-col gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<span class="px-2.5 py-1 rounded-sm bg-primary-container text-on-primary-container font-label text-label-sm">CNC İŞLEME GRUBU</span>
<span class="px-2.5 py-1 rounded-sm bg-surface border border-outline-variant font-mono text-mono-sm text-on-surface tabular-nums">SKU: TF-CNC-500X</span>
</div>
<h1 class="font-headline text-display-lg text-on-surface text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="font-body text-body-lg text-on-surface-variant max-w-prose">{{ $description }}</p>
</div>
<div class="col-span-5 bg-surface border border-outline-variant rounded p-gutter-md">
<img alt="TF-CNC-500X Yüksek Torklu İş Mili Ünitesi" class="w-full h-64 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ asset('studio/sectors/kits/teknoform-sanayi/ca8be5f6d10f44.webp') }}"/>
</div>
</div>
</div>
</section>

<section class="bg-surface py-section">
<div class="max-w-[1280px] mx-auto px-gutter-lg grid grid-cols-12 gap-gutter-xl items-start">

<div class="col-span-8 flex flex-col gap-section-sm">

<div class="flex flex-col gap-gutter-sm">
<h2 class="font-headline text-headline-md text-on-surface">Genel Bakış</h2>
<p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>
</div>

<div class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-on-surface">Teknik Özellikler</h2>
<div class="border border-outline-variant rounded overflow-hidden">
<table class="w-full text-left border-collapse">
<thead class="bg-surface-container-low border-b border-outline-variant">
<tr>
<th class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Parametre</th>
<th class="px-gutter-lg py-3 font-label text-label-md text-on-surface">Değer / Standart</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant font-body text-body-md">
<tr>
<td class="px-gutter-lg py-3 text-on-surface-variant">Maksimum Devir Hızı</td>
<td class="px-gutter-lg py-3 font-mono text-mono-md text-on-surface tabular-nums">18.000 dev/dk (S1 Sürekli)</td>
</tr>
<tr class="bg-surface-container-low">
<td class="px-gutter-lg py-3 text-on-surface-variant">Takım Tutucu Konik</td>
<td class="px-gutter-lg py-3 font-mono text-mono-md text-on-surface">HSK-A63 / ISO 12164-1</td>
</tr>
<tr>
<td class="px-gutter-lg py-3 text-on-surface-variant">Nominal Güç / Tork</td>
<td class="px-gutter-lg py-3 font-mono text-mono-md text-on-surface tabular-nums">28 kW / 145 Nm</td>
</tr>
<tr class="bg-surface-container-low">
<td class="px-gutter-lg py-3 text-on-surface-variant">Eksenel Salgı Toleransı</td>
<td class="px-gutter-lg py-3 font-mono text-mono-md text-primary tabular-nums">≤ 0.002 mm</td>
</tr>
<tr>
<td class="px-gutter-lg py-3 text-on-surface-variant">Soğutma & Yağlama</td>
<td class="px-gutter-lg py-3 font-mono text-mono-md text-on-surface">Kapalı Devre Glikol + Hava/Yağ Sis</td>
</tr>
</tbody>
</table>
</div>
</div>

<div class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-on-surface">Üretim Süreci & Avantajlar</h2>
<div class="grid grid-cols-2 gap-gutter-md">
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex flex-col gap-1.5">
<span class="font-label text-label-md text-primary">01. Dinamik Balans Testi</span>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-md text-on-surface-variant">Her ünite teslimat öncesi ISO 1940 G0.4 sınıfında dinamik balans sertifikası ile test edilir.</p>
@endif

</div>
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex flex-col gap-1.5">
<span class="font-label text-label-md text-primary">02. Hızlı Yedek Parça & Revizyon</span>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-md text-on-surface-variant">Bursa tesisimizde 48 saat içinde rulman değişimi ve servis desteği sağlanır.</p>
@endif

</div>
</div>
</div>

<div class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-on-surface">Ürün Galerisi ve Teknik Doküman</h2>
<div class="grid grid-cols-3 gap-gutter-md">
<div class="border border-primary rounded p-1.5 bg-surface">
<img alt="{{ $title }}" class="w-full h-28 object-cover rounded-sm" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/teknoform-sanayi/ca8be5f6d10f44.webp') }}"/>
</div>
<div class="border border-outline-variant rounded p-1.5 bg-surface">

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-28 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif

</div>
<div class="border border-outline-variant rounded p-1.5 bg-surface">

@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-28 object-cover rounded-sm" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif

</div>
</div>
<div class="bg-surface-container-low border border-outline-variant rounded p-gutter-md flex items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-md">
<span aria-hidden="true" class="material-symbols-outlined text-primary text-[28px]">picture_as_pdf</span>
<div class="flex flex-col">
<span class="font-label text-label-lg text-on-surface">TF-CNC-500X Teknik Katalog & STEP CAD Dosyası</span>
<span class="font-mono text-mono-sm text-on-surface-variant">PDF • 4.2 MB • Revizyon 2027.1</span>
</div>
</div>
<span class="inline-flex items-center gap-1.5 px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-primary">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">download</span>
<span>Teknik PDF İndir</span>
</span>
</div>
</div>
</div>

<aside class="col-span-4 sticky top-28 bg-surface-container-low border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-md" id="hizli-teklif">
<div class="flex flex-col gap-1 border-b border-outline-variant pb-gutter-md">
<span class="font-mono text-mono-sm text-primary">SKU: TF-CNC-500X</span>
<h2 class="font-headline text-headline-md text-on-surface">Hızlı Teklif Al</h2>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-md text-on-surface-variant">Bu ürün için fiyat ve teslimat süresi talep edin.</p>
@endif

</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-1">
<span class="font-label text-label-md text-on-surface">Ad Soyad *</span>
<input autocomplete="name" class="rounded border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-1">
<span class="font-label text-label-md text-on-surface">Telefon *</span>
<input autocomplete="tel" class="rounded border border-outline-variant bg-surface px-3 py-2.5 font-mono text-mono-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-1">
<span class="font-label text-label-md text-on-surface">Kısa Not / Adet</span>
<textarea class="rounded border border-outline-variant bg-surface px-3 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="3500" name="message" rows="3">{{ old('message') }}</textarea>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="w-full inline-flex items-center justify-center gap-2 px-gutter-lg py-3 rounded bg-primary text-on-primary font-label text-label-lg hover:bg-on-primary-container" type="submit">
<span>Teklif İste</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</form>
@endif

<div class="border-t border-outline-variant pt-gutter-md flex flex-col gap-2">

@if ($settings?->phone)
<a class="w-full inline-flex items-center justify-center gap-2 px-gutter-md py-2.5 rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md hover:border-primary" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px] text-primary">call</span>
<span class="font-mono text-mono-sm tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="w-full inline-flex items-center justify-center gap-2 px-gutter-md py-2.5 rounded bg-secondary-container text-on-secondary-container font-label text-label-md hover:opacity-90" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">chat</span>
<span>WhatsApp Mühendislik Hattı</span>
</a>
@endif

</div>
</aside>
</div>
</section>


@if ($relatedRecords->isNotEmpty())
<section class="bg-surface-container-low border-t border-outline-variant py-section">
<div class="max-w-[1280px] mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<h2 class="font-headline text-headline-lg text-on-surface">Diğer Benzer Çalışmalar</h2>
<div class="grid grid-cols-3 gap-gutter-lg items-stretch">

@php($rows0 = $relatedRecords)

@if ($item = $rows0->values()->get(0))
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary" data-kit-record="" href="{{ $detailUrl($item) }}">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-40 object-cover rounded-sm border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<span class="font-mono text-mono-sm text-primary">TF-HYD-240</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary" data-kit-record="" href="{{ $detailUrl($item) }}">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-40 object-cover rounded-sm border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<span class="font-mono text-mono-sm text-primary">TF-RED-880</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col gap-gutter-sm hover:border-primary" data-kit-record="" href="{{ $detailUrl($item) }}">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-40 object-cover rounded-sm border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<span class="font-mono text-mono-sm text-primary">TF-OEM-910</span>
<h3 class="font-headline text-title-lg text-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif

</div>
</div>
</section>
@endif

</main>

<footer class="bg-inverse-surface text-inverse-on-surface border-t border-outline">
<div class="max-w-[1280px] mx-auto px-gutter-lg py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
<div class="md:col-span-4 flex flex-col gap-gutter-sm">
<div class="flex items-center gap-2.5">
<span class="font-headline text-title-lg text-inverse-on-surface">{{ $siteName }}</span>
<span class="font-mono text-mono-sm text-amber-accent">MAKİNE & ENDÜSTRİ</span>
</div>
<p class="font-body text-body-md text-inverse-on-surface-muted">
            2004’ten bu yana yüksek hassasiyetli CNC işleme, hidrolik sistemler ve güç aktarım komponentleri üreticisi.
          </p>
</div>
<div class="md:col-span-2 flex flex-col gap-2">
<h3 class="font-label text-label-md text-inverse-on-surface">Kurumsal</h3>

@if (SectorPortal::url('about'))
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif


@if ($navigation['expertise']['url'] ?? null)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $navigation['expertise']['url'] ?? null }}">Üretim Parkuru</a>
@endif


@if ($navigation['certificates']['url'] ?? null)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $navigation['certificates']['url'] ?? null }}">Kalite Belgeleri</a>
@endif


@if ($navigation['events_program']['url'] ?? null)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $navigation['events_program']['url'] ?? null }}">Fuar Takvimi</a>
@endif

</div>
<div class="md:col-span-3 flex flex-col gap-2">
<h3 class="font-label text-label-md text-inverse-on-surface">Ürün Grupları</h3>
<span class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface">CNC İş Mili Üniteleri</span>
<span class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface">Hidrolik Manifold Blokları</span>
<span class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface">Planeter Dişli & Şaftlar</span>

@if ($contactUrl)
<a class="font-body text-body-md text-inverse-on-surface-muted hover:text-inverse-on-surface" href="{{ $contactUrl }}">Özel Fason İmalat</a>
@endif

</div>
<div class="md:col-span-3 flex flex-col gap-2">
<h3 class="font-label text-label-md text-inverse-on-surface">İhracat & İletişim</h3>
<span class="font-mono text-mono-sm text-inverse-on-surface-muted tabular-nums">
@if ($settings?->phone){{ $settings->phone }}@endif
</span>
<span class="font-mono text-mono-sm text-inverse-on-surface-muted">
@if ($settings?->email){{ $settings->email }}@endif
</span>
<span class="font-body text-body-md text-inverse-on-surface-muted">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
Nilüfer OSB, Bursa / Türkiye
@endif
</span>
</div>
</div>
<div class="border-t border-outline">
<div class="max-w-[1280px] mx-auto px-gutter-lg py-gutter-md flex flex-wrap items-center justify-between gap-2 font-mono text-mono-sm text-inverse-on-surface-muted">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Pro • Vitrin Katalog Şablonu</span>
</div>
</div>
</footer>
</div>
