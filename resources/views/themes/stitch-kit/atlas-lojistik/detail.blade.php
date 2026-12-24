@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<div class="bg-graphite text-on-graphite border-b border-graphite-elevated">
<div class="max-w-7xl mx-auto px-gutter-lg py-2 flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-lg">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs text-body-sm text-on-graphite hover:text-dark-primary transition-colors duration-state-change tabular-nums" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-safety-orange">support_agent</span>
<span class="font-label text-label-sm uppercase">7/24 Çağrı Hattı:</span>
<span class="font-mono text-mono-md font-semibold">{{ $settings?->phone }}</span>
</a>
@endif

<span class="hidden md:inline-flex items-center gap-gutter-xs text-body-sm text-on-graphite-muted">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">mail</span>
<span>
@if ($settings?->email){{ $settings->email }}@endif
</span>
</span>
</div>
<div class="flex items-center gap-gutter-md text-body-sm text-on-graphite-muted">
<span class="inline-flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-safety-orange">location_on</span>
<span class="font-label text-label-sm uppercase text-on-graphite">Şubeler:</span>
<span>İstanbul (Gebze) • Ankara • İzmir • Mersin</span>
</span>
</div>
</div>
</div>
<header class="bg-light-surface-container-lowest border-b border-light-outline-variant sticky top-0 z-40">
<div class="max-w-7xl mx-auto px-gutter-lg h-20 flex items-center justify-between gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm shrink-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<div class="w-10 h-10 rounded bg-graphite flex items-center justify-center">
<svg aria-hidden="true" class="w-6 h-6 text-safety-orange" fill="none" stroke="currentColor" stroke-width="2.2" viewbox="0 0 24 24">
<path d="M3 17h13V6H3v11z"></path>
<path d="M16 10h4l2 3v4h-6v-7z"></path>
<circle cx="7" cy="17" fill="currentColor" r="2"></circle>
<circle cx="18" cy="17" fill="currentColor" r="2"></circle>
</svg>
</div>
<div class="flex flex-col">
<span class="font-headline text-headline-sm text-light-on-surface leading-none tracking-tight">{{ $siteName }}</span>
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Lojistik & Filo</span>
</div>

@endif
</a>
@endif

<nav aria-label="Ana Navigasyon" class="hidden lg:flex items-center gap-gutter-xl">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['rates']['url'] ?? null)
<a class="font-label text-label-lg text-light-primary" href="{{ $navigation['rates']['url'] ?? null }}">Hizmetler</a>
@endif


@if ($navigation['fleet']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ $navigation['fleet']['url'] ?? null }}">Filo / Araçlar</a>
@endif


@if (SectorPortal::url('home'))
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ SectorPortal::url('home') }}">Hizmet Bölgeleri</a>
@endif


@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Kurumsal</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary transition-colors duration-state-change" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-gutter-md">

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Hızlı Teklif Al</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">arrow_forward</span>
</a>
@endif

</div>
</div>
</header>
<main class="flex-1">

<section class="bg-graphite text-on-graphite py-gutter-xl border-b border-dark-outline-variant">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-md">
<nav aria-label="İçerik Haritası" class="flex items-center gap-gutter-xs text-body-sm text-on-graphite-muted">

@if (SectorPortal::url('home'))
<a class="hover:text-on-graphite" href="{{ SectorPortal::url('home') }}">Ana Sayfa</a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-title-md">chevron_right</span>

@if ($navigation['fleet']['url'] ?? null)
<a class="hover:text-on-graphite" href="{{ $navigation['fleet']['url'] ?? null }}">Hizmetler & Filo</a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-title-md">chevron_right</span>
<span class="text-on-graphite">Soğuk Zincir & Frigorifik Taşımacılık</span>
</nav>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center pt-gutter-sm">
<div class="lg:col-span-7 flex flex-col gap-gutter-md">
<span class="inline-flex items-center self-start px-2.5 py-1 rounded-sm bg-safety-orange text-on-safety-orange font-label text-label-sm uppercase">SOĞUK ZİNCİR ÇÖZÜMLERİ</span>
<h1 class="font-display text-display-md text-on-graphite text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="text-body-lg text-on-graphite-muted max-w-prose">{{ $description }}</p>
</div>
<div class="lg:col-span-5">
<img alt="{{ $title }}" class="w-full h-64 object-cover rounded border border-dark-outline-variant" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/atlas-lojistik/f69dc58b04a21b.webp') }}"/>
</div>
</div>
</div>
</section>

<section class="py-section">
<div class="max-w-7xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

<div class="lg:col-span-8 flex flex-col gap-gutter-xl">
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-xl flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-light-on-surface">Genel Bakış</h2>
<p class="text-body-lg text-light-on-surface-variant text-pretty">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>
</div>
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-xl flex flex-col gap-gutter-lg">
<h2 class="font-headline text-headline-md text-light-on-surface">Neler Sunuyoruz / Teknik Özellikler</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Sıcaklık Aralığı</span>
<span class="font-mono text-title-lg text-light-on-surface tabular-nums">-24°C / +18°C Çift Rejim</span>
</div>
<div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Yükleme Kapasitesi</span>
<span class="font-mono text-title-lg text-light-on-surface tabular-nums">33 Euro Palet / 24.000 kg</span>
</div>
<div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">Sertifikasyon</span>
<span class="font-mono text-title-lg text-light-on-surface">ATP / FRC & Pharma GDP</span>
</div>
<div class="p-gutter-md rounded bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
<span class="font-label text-label-sm uppercase text-light-on-surface-variant">İzleme & Güvenlik</span>
<span class="font-mono text-title-lg text-light-on-surface">Kapı Sensörü + Canlı Portal</span>
</div>
</div>
</div>
<div class="bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-xl flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-light-on-surface">Operasyonel Süreç ve Avantajlar</h2>
<ul class="flex flex-col gap-gutter-sm text-body-md text-light-on-surface-variant">
<li class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary shrink-0">check_circle</span>
<span>Ön soğutma doğrulaması ile yükleme öncesi dorse içi ideal ısının garanti altına alınması.</span>
</li>
<li class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary shrink-0">check_circle</span>
<span>Çift şoförlü ekspres hatlarda 81 ile maksimum 24–36 saat içinde kesintisiz varış.</span>
</li>
<li class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary shrink-0">check_circle</span>
<span>Teslimat anında dijital termograf çıktısı ve e-İrsaliye arşivi.</span>
</li>
</ul>
</div>

<div class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-light-on-surface">Filo & Tesis Görselleri</h2>
<div class="grid grid-cols-3 gap-gutter-md">

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-32 object-cover rounded border border-light-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-32 object-cover rounded border border-light-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][2] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-32 object-cover rounded border border-light-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][2] ?? null, 960) }}"/>
@endif

</div>
<div class="p-gutter-lg rounded bg-light-surface-container-low border border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-md">
<span aria-hidden="true" class="material-symbols-outlined text-headline-md text-light-primary">picture_as_pdf</span>
<div>
<div class="font-title text-title-md text-light-on-surface">2027 Soğuk Zincir Teknik Şartname & Filo Kataloğu</div>
<div class="text-body-sm text-light-on-surface-variant font-mono tabular-nums">PDF Dokümanı • 2.4 MB</div>
</div>
</div>

@if ($navigation['documents']['url'] ?? null)
<a class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant font-label text-label-md text-light-on-surface hover:border-light-primary" href="{{ $navigation['documents']['url'] ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">download</span>
<span>Broşürü İndir</span>
</a>
@endif

</div>
</div>
</div>

<aside class="lg:col-span-4 lg:sticky lg:top-24 bg-light-surface-container-lowest border border-light-outline-variant rounded p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
<div class="flex flex-col gap-gutter-xs pb-gutter-sm border-b border-light-outline-variant">
<span class="font-label text-label-sm uppercase text-light-primary">Hızlı Operasyon Masası</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">Hızlı Teklif Al</h3>

@if ($demo && $module === $primaryModule)
<p class="text-body-sm text-light-on-surface-variant">Bu hizmet paketi için size özel fiyat ve araç müsaitliği bilgisi alın.</p>
@endif

</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Telefon</span>
<input autocomplete="tel" class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Kısa Not</span>
<textarea class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2.5 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="3">{{ old('message') }}</textarea>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change cursor-pointer" type="submit">
<span>Teklif İste</span>
<span aria-hidden="true" class="material-symbols-outlined text-title-md">send</span>
</button>
</form>
@endif

<div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-gutter-sm">

@if ($settings?->phone)
<a class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-graphite text-on-graphite font-label text-label-md hover:bg-graphite-elevated tabular-nums" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-safety-orange">call</span>
<span>{{ $settings?->phone }}</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-label text-label-md hover:border-light-primary" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-success">chat</span>
<span>WhatsApp Operasyon Hattı</span>
</a>
@endif

</div>
</aside>
</div>
</section>


@if ($relatedRecords->isNotEmpty())
<section class="py-section bg-light-surface-container-low border-t border-light-outline-variant">
<div class="max-w-7xl mx-auto px-gutter-lg flex flex-col gap-gutter-lg">
<h2 class="font-headline text-headline-lg text-light-on-surface">Diğer Benzer Çalışmalar / Hizmetler</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows0 = $relatedRecords)

@if ($item = $rows0->values()->get(0))
<a class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-primary">Şehir İçi Dağıtım</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-tertiary">Depolama</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="h-full bg-light-surface-container-lowest border border-light-outline-variant rounded overflow-hidden flex flex-col hover:border-light-primary transition-colors duration-state-change" data-kit-record="" href="{{ $detailUrl($item) }}">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<div class="p-gutter-lg flex flex-col gap-gutter-xs">
<span class="font-label text-label-sm uppercase text-light-primary">Filo Kiralama</span>
<h3 class="font-headline text-headline-sm text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="text-body-sm text-light-on-surface-variant text-balance">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
</a>
@endif

</div>
</div>
</section>
@endif

</main>

<footer class="bg-graphite text-on-graphite border-t border-graphite-elevated">
<div class="max-w-7xl mx-auto px-gutter-lg py-section grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<div class="w-9 h-9 rounded bg-safety-orange flex items-center justify-center text-on-safety-orange font-headline font-extrabold">A</div>
<span class="font-headline text-headline-sm text-on-graphite">ATLAS LOJİSTİK</span>
</div>
<p class="text-body-sm text-on-graphite-muted">250+ özmal araçlık modern filosu ve 81 il dağıtım ağıyla Türkiye'nin güvenilir kurumsal filo ve lojistik çözüm ortağı.</p>
</div>
<div class="flex flex-col gap-gutter-sm">
<h4 class="font-label text-label-sm uppercase text-safety-orange">Hizmetlerimiz</h4>

@if ($navigation['rates']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['rates']['url'] ?? null }}">Şehirler Arası Taşımacılık</a>
@endif


@if (SectorPortal::url('about'))
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ SectorPortal::url('about') }}">Kurumsal Filo Kiralama</a>
@endif


@if ($navigation['rates']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['rates']['url'] ?? null }}">Depolama & Dağıtım</a>
@endif


@if ($navigation['rates']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['rates']['url'] ?? null }}">7/24 Teknik Destek</a>
@endif

</div>
<div class="flex flex-col gap-gutter-sm">
<h4 class="font-label text-label-sm uppercase text-safety-orange">Kurumsal</h4>

@if (SectorPortal::url('about'))
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif


@if ($navigation['fleet']['url'] ?? null)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $navigation['fleet']['url'] ?? null }}">Araç Filosu & Projeler</a>
@endif


@if (SectorPortal::url('about'))
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ SectorPortal::url('about') }}">Sık Sorulan Sorular</a>
@endif


@if ($contactUrl)
<a class="text-body-sm text-on-graphite-muted hover:text-on-graphite" href="{{ $contactUrl }}">KVKK Aydınlatma Metni</a>
@endif

</div>
<div class="flex flex-col gap-gutter-sm">
<h4 class="font-label text-label-sm uppercase text-safety-orange">7/24 İletişim</h4>
<span class="font-mono text-mono-md text-on-graphite tabular-nums">0850 309 42 10</span>
<span class="text-body-sm text-on-graphite-muted">
@if ($settings?->email){{ $settings->email }}@endif
</span>
<span class="text-body-sm text-on-graphite-muted">
@if ($settings?->address){{ $settings->address }}@elseif ($demo)
GOSB İhsan Dede Cad. No:114 Gebze / Kocaeli
@endif
</span>
</div>
</div>
<div class="border-t border-graphite-elevated">
<div class="max-w-7xl mx-auto px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm text-body-sm text-on-graphite-muted">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Modüler Şablon Altyapısı</span>
</div>
</div>
</footer>
</div>
