@use('App\Support\SectorPortal')
<div class="min-h-screen flex flex-col">

<div class="bg-surface-container border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin py-2 flex items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-lg text-on-surface-variant">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs hover:text-primary transition-colors duration-state-change" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-body-md text-primary">call</span>
<span class="font-label text-label-sm tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif

<span class="inline-flex items-center gap-gutter-xs">
<span aria-hidden="true" class="material-symbols-outlined text-body-md text-primary">schedule</span>
<span class="font-label text-label-sm tabular-nums">Pzt – Cmt: 09:00 – 19:00</span>
</span>
</div>
<div aria-label="Dil Seçimi" class="inline-flex items-center rounded border border-outline-variant bg-surface-container-lowest p-0.5" role="group">

@if ($english)
<a aria-pressed="true" class="px-2 py-0.5 rounded-sm bg-primary text-on-primary font-label text-label-sm" href="{{ SectorPortal::url('home', language: 'tr') }}">TR</a>
@endif


@if ($english)
<a aria-pressed="false" class="px-2 py-0.5 rounded-sm text-on-surface-variant hover:text-on-surface font-label text-label-sm" href="{{ SectorPortal::url('home', language: 'en') }}">EN</a>
@endif

</div>
</div>
</div>
<header class="sticky top-0 z-40 bg-surface border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin h-20 flex items-center justify-between gap-gutter-md md:gap-gutter-lg">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm shrink-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="inline-flex items-center justify-center w-9 h-9 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">dentistry</span>
</span>
<span class="flex flex-col">
<span class="font-headline text-headline-sm text-on-surface leading-none">{{ $siteName }}</span>
<span class="font-label text-label-sm text-on-surface-variant">Diş & Estetik Kliniği</span>
</span>

@endif
</a>
@endif

<nav aria-label="Ana Menü" class="hidden md:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['clinical_services']['url'] ?? null)
<a class="font-label text-label-lg text-primary border-b-2 border-primary py-1" href="{{ $navigation['clinical_services']['url'] ?? null }}">Tedaviler</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change" href="{{ $navigation['people']['url'] ?? null }}">Hekimlerimiz</a>
@endif


@if ($navigation['results']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change" href="{{ $navigation['results']['url'] ?? null }}">Öncesi/Sonrası</a>
@endif


@if ($navigation['articles']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change" href="{{ $navigation['articles']['url'] ?? null }}">Blog</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>

@if ($contactUrl)
<a class="shrink-0 inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-secondary px-gutter-md md:px-gutter-lg py-2.5 rounded transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span class="font-label text-label-lg">Randevu Al</span>
</a>
@endif

</div>
</header>
<main class="flex-1">

<section class="pt-gutter-xl pb-section-sm border-b border-outline-variant bg-surface-container-low">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-lg">
<nav aria-label="Sayfa Yolu" data-component-id="breadcrumb-standard" data-component-type="breadcrumb" data-component-variant="standard">
<ol class="flex flex-wrap items-center gap-gutter-sm text-on-surface-variant">
<li class="inline-flex items-center gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="hover:text-primary transition-colors duration-state-change" href="{{ SectorPortal::url('home') }}"><span class="font-body text-body-sm">Ana Sayfa</span></a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-body-md">chevron_right</span>
</li>
<li class="inline-flex items-center gap-gutter-sm">

@if ($navigation['clinical_services']['url'] ?? null)
<a class="hover:text-primary transition-colors duration-state-change" href="{{ $navigation['clinical_services']['url'] ?? null }}"><span class="font-body text-body-sm">Tedaviler</span></a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-body-md">chevron_right</span>
</li>
<li aria-current="page" class="text-on-surface font-medium">
<span class="font-body text-body-sm">İmplant Tedavisi</span>
</li>
</ol>
</nav>
<div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-center">
<div class="md:col-span-6 flex flex-col gap-gutter-md">
<span class="self-start px-gutter-md py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">Cerrahi & İmplantoloji</span>
<h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $description }}</p>
</div>
<div class="md:col-span-6">
<div class="rounded-md overflow-hidden border border-outline-variant bg-surface-container">
<img alt="{{ $title }}" class="w-full h-64 md:h-80 object-cover" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/lumina-klinik/3a1354395c002a.webp') }}"/>
</div>
</div>
</div>
</div>
</section>

<section class="py-section-sm md:py-section border-b border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-start">

<div class="md:col-span-8 flex flex-col gap-section-sm">

<div class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-on-surface">Genel Bakış</h2>
<p class="font-body text-body-lg text-on-surface-variant max-w-prose text-pretty">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>
</div>

<div class="flex flex-col gap-gutter-md pt-gutter-lg border-t border-outline-variant">
<h2 class="font-headline text-headline-md text-on-surface">Neler Sunuyoruz & Klinik Standartlar</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg text-primary">check_circle</span>
<div class="flex flex-col gap-1">
<span class="font-title text-title-md text-on-surface">İsviçre & Alman Menşeli İmplantlar</span>
<span class="font-body text-body-sm text-on-surface-variant">Uluslararası sertifikalı ve ömür boyu üretici garantili sistemler.</span>
</div>
</div>
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg text-primary">check_circle</span>
<div class="flex flex-col gap-1">
<span class="font-title text-title-md text-on-surface">3D Cerrahi Rehber</span>
<span class="font-body text-body-sm text-on-surface-variant">Dikişsiz (flapless) uygulama imkanı ile minimum şişlik ve hızlı iyileşme.</span>
</div>
</div>
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg text-primary">check_circle</span>
<div class="flex flex-col gap-1">
<span class="font-title text-title-md text-on-surface">Aynı Gün Geçici Diş</span>
<span class="font-body text-body-sm text-on-surface-variant">Uygun kemik yoğunluğunda estetik bölgede immediat yükleme protokolü.</span>
</div>
</div>
<div class="bg-surface-container border border-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg text-primary">check_circle</span>
<div class="flex flex-col gap-gutter-sm">
<span class="font-title text-title-md text-on-surface">Sedasyon Seçeneği</span>
<span class="font-body text-body-sm text-on-surface-variant">Diş hekimi kaygısı olan hastalar için anestezi uzmanı eşliğinde konforlu işlem.</span>
</div>
</div>
</div>
</div>

<div class="flex flex-col gap-gutter-md pt-gutter-lg border-t border-outline-variant">
<h2 class="font-headline text-headline-md text-on-surface">Tedavi Süreci</h2>
<div class="flex flex-col gap-gutter-md">
<div class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
<span class="font-label text-label-md px-2.5 py-1 rounded bg-primary-container text-on-primary-container tabular-nums shrink-0">Aşama 1</span>
<div class="flex flex-col gap-1">
<h3 class="font-title text-title-md text-on-surface">3D Tomografi ve Dijital Planlama</h3>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-md text-on-surface-variant">Kemik hacmi ölçülür, sinir ve sinüs komşulukları analiz edilerek size özel tedavi planı oluşturulur.</p>
@endif

</div>
</div>
<div class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
<span class="font-label text-label-md px-2.5 py-1 rounded bg-primary-container text-on-primary-container tabular-nums shrink-0">Aşama 2</span>
<div class="flex flex-col gap-1">
<h3 class="font-title text-title-md text-on-surface">Konforlu İmplant Yerleştirme</h3>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-md text-on-surface-variant">Lokal anestezi altında tek implant için yaklaşık 20–30 dakika süren ağrısız cerrahi işlem.</p>
@endif

</div>
</div>
<div class="bg-surface-container-lowest border border-outline-variant rounded-md p-gutter-lg flex items-start gap-gutter-md">
<span class="font-label text-label-md px-2.5 py-1 rounded bg-primary-container text-on-primary-container tabular-nums shrink-0">Aşama 3</span>
<div class="flex flex-col gap-1">
<h3 class="font-title text-title-md text-on-surface">Kalıcı Zirkonyum / Porselen Üst Yapı</h3>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-md text-on-surface-variant">Kemik kaynaşması tamamlandığında dijital ölçü ile doğal dişinizden ayırt edilemeyen protez uygulanır.</p>
@endif

</div>
</div>
</div>
</div>

<div class="flex flex-col gap-gutter-md pt-gutter-lg border-t border-outline-variant">
<h2 class="font-headline text-headline-md text-on-surface">Klinik Görselleri & Bilgilendirme</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-36 object-cover rounded-md border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-36 object-cover rounded-md border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][2] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-36 object-cover rounded-md border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][2] ?? null, 960) }}"/>
@endif

</div>

@if ($navigation['documents']['url'] ?? null)
<a class="self-start inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded border border-outline bg-surface-container-lowest hover:bg-surface-container text-on-surface transition-colors duration-state-change" href="{{ $navigation['documents']['url'] ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-primary">description</span>
<span class="font-label text-label-lg">İmplant Hasta Bilgilendirme Broşürü (PDF, 1.4 MB)</span>
</a>
@endif

</div>
</div>

<aside class="md:col-span-4 md:sticky md:top-28 bg-surface-container border border-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-md" id="hizli-randevu">
<div class="flex flex-col gap-gutter-xs">
<h2 class="font-headline text-headline-sm text-on-surface">Randevu / Bilgi İste</h2>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant">İmplant tedavisi ve fiyatlandırma hakkında ön değerlendirme için bilgilerinizi bırakın.</p>
@endif

</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs" data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text">
<span class="font-label text-label-md text-on-surface">Ad Soyad</span>
<input autocomplete="name" class="w-full rounded border border-outline bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant px-gutter-md py-2.5 font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs" data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text">
<span class="font-label text-label-md text-on-surface">Telefon</span>
<input autocomplete="tel" class="w-full rounded border border-outline bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant px-gutter-md py-2.5 font-body text-body-md focus:border-primary focus:ring-1 focus:ring-primary" inputmode="numeric" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>


@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary hover:bg-secondary px-gutter-md py-3 rounded transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span class="font-label text-label-lg">Ücretsiz Ön Değerlendirme</span>
</button>
</form>
@endif

<div class="pt-gutter-md border-t border-outline-variant flex flex-col gap-gutter-sm">

@if ($settings?->phone)
<a class="inline-flex items-center justify-center gap-gutter-sm w-full py-2.5 rounded border border-outline bg-surface-container-lowest hover:bg-surface-container-high text-on-surface transition-colors duration-state-change" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md text-primary">call</span>
<span class="font-label text-label-lg tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="inline-flex items-center justify-center gap-gutter-sm w-full py-2.5 rounded bg-primary-container text-on-primary-container hover:bg-secondary-container transition-colors duration-state-change" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">chat</span>
<span class="font-label text-label-lg">WhatsApp Danışma</span>
</a>
@endif

</div>
</aside>
</div>
</section>


@if ($relatedRecords->isNotEmpty())
<section class="py-section-sm md:py-section bg-surface-container-low">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin flex flex-col gap-gutter-xl">
<h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">Diğer Benzer Tedaviler</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows0 = $relatedRecords)

@if ($item = $rows0->values()->get(0))
<a class="group bg-surface-container-lowest border border-outline-variant hover:border-primary rounded-md p-gutter-lg flex flex-col gap-gutter-sm transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="group bg-surface-container-lowest border border-outline-variant hover:border-primary rounded-md p-gutter-lg flex flex-col gap-gutter-sm transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="group bg-surface-container-lowest border border-outline-variant hover:border-primary rounded-md p-gutter-lg flex flex-col gap-gutter-sm transition-colors duration-state-change" data-component-id="card-interactive" data-component-type="card" data-component-variant="interactive" data-kit-record="" href="{{ $detailUrl($item) }}">
<h3 class="font-headline text-headline-sm text-on-surface group-hover:text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</a>
@endif

</div>
</div>
</section>
@endif

</main>

<footer class="bg-surface-container border-t border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
<div class="md:col-span-4 flex flex-col gap-gutter-md">
<div class="flex items-center gap-gutter-sm">
<span class="inline-flex items-center justify-center w-8 h-8 rounded bg-primary text-on-primary">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">dentistry</span>
</span>
<span class="font-headline text-headline-sm text-on-surface">{{ $siteName }}</span>
</div>
<p class="font-body text-body-sm text-on-surface-variant">Nişantaşı’nda dijital diş hekimliği, estetik gülüş tasarımı ve implantoloji alanlarında bilimsel ve şeffaf sağlık hizmeti.</p>
</div>
<div class="md:col-span-2 flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-md text-on-surface">Tedaviler</h3>
<ul class="flex flex-col gap-gutter-xs text-on-surface-variant">
<li>
@if ($navigation['clinical_services']['url'] ?? null)
<a class="font-body text-body-sm hover:text-primary" href="{{ $navigation['clinical_services']['url'] ?? null }}">İmplant Tedavisi</a>
@endif
</li>
<li><span class="font-body text-body-sm hover:text-primary">Zirkonyum Kaplama</span></li>
<li><span class="font-body text-body-sm hover:text-primary">Gülüş Tasarımı</span></li>
<li><span class="font-body text-body-sm hover:text-primary">Ortodonti</span></li>
</ul>
</div>
<div class="md:col-span-3 flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-md text-on-surface">Kurumsal</h3>
<ul class="flex flex-col gap-gutter-xs text-on-surface-variant">
<li>
@if (SectorPortal::url('about'))
<a class="font-body text-body-sm hover:text-primary" href="{{ SectorPortal::url('about') }}">Hakkımızda</a>
@endif
</li>
<li>
@if ($navigation['people']['url'] ?? null)
<a class="font-body text-body-sm hover:text-primary" href="{{ $navigation['people']['url'] ?? null }}">Hekim Kadromuz</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="font-body text-body-sm hover:text-primary" href="{{ SectorPortal::url('about') }}">Sık Sorulan Sorular</a>
@endif
</li>
<li>
@if ($navigation['articles']['url'] ?? null)
<a class="font-body text-body-sm hover:text-primary" href="{{ $navigation['articles']['url'] ?? null }}">Sağlık Rehberi</a>
@endif
</li>
</ul>
</div>
<div class="md:col-span-3 flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-md text-on-surface">Çalışma Saatleri</h3>
<p class="font-body text-body-sm text-on-surface-variant tabular-nums">Pazartesi – Cumartesi: 09:00 – 19:00</p>
<p class="font-body text-body-sm text-on-surface-variant">Pazar: Kapalı</p>
</div>
</div>
<div class="border-t border-outline-variant">
<div class="max-w-[1200px] mx-auto px-page-margin-mobile md:px-page-margin py-gutter-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-sm text-on-surface-variant">
<span class="font-body text-body-sm">© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<div class="flex items-center gap-gutter-lg">
<span class="font-body text-body-sm hover:text-primary">KVKK Aydınlatma Metni</span>
<span class="font-body text-body-sm hover:text-primary">Çerez Politikası</span>
</div>
</div>
</div>
</footer>
</div>
