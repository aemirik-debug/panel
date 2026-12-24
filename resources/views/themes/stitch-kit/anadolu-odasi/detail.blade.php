@use('App\Support\SectorPortal')
<header class="w-full sticky top-0 z-40 bg-surface">
<div class="bg-primary text-on-primary">
<div class="max-w-7xl mx-auto px-page-margin py-2 flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex flex-wrap items-center gap-gutter-lg">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-primary hover:underline" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">call</span>
<span class="tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif


@if ($settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-md text-on-primary hover:underline" href="{{ $settings?->email ? 'mailto:'.\Illuminate\Support\Str::of($settings->email) : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">mail</span>
<span>{{ $settings?->email }}</span>
</a>
@endif

</div>
<div class="flex items-center gap-gutter-md">
<span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary-container">
<span aria-hidden="true" class="material-symbols-outlined text-[16px]">support_agent</span>
<span class="tabular-nums">Üye Destek Hattı: 444 0 123 (08:30–17:30)</span>
</span>
</div>
</div>
</div>
<div class="border-b border-outline-variant bg-surface">
<div class="max-w-7xl mx-auto px-page-margin min-h-20 py-2 flex flex-wrap items-center justify-between gap-gutter-md">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-md shrink-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="w-11 h-11 rounded bg-primary text-on-primary inline-flex items-center justify-center shrink-0">
<svg aria-hidden="true" fill="none" height="24" viewbox="0 0 24 24" width="24">
<path d="M12 2L3 7V9H21V7L12 2Z" stroke="currentColor" stroke-linejoin="round" stroke-width="1.8"></path>
<path d="M5 10V18M9 10V18M15 10V18M19 10V18" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"></path>
<path d="M3 20H21" stroke="currentColor" stroke-linecap="round" stroke-width="2"></path>
</svg>
</span>
<div class="flex flex-col">
<span class="font-headline text-title-md text-primary leading-tight">{{ $siteName }}</span>
<span class="font-label text-label-md text-on-surface-variant">T.C. Resmi Meslek Kuruluşu</span>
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


@if (SectorPortal::url('about'))
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ SectorPortal::url('about') }}">Kurumsal</a>
@endif


@if ($navigation['bulletins']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $navigation['bulletins']['url'] ?? null }}">Duyurular</a>
@endif


@if (SectorPortal::url('home'))
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ SectorPortal::url('home') }}">Etkinlikler</a>
@endif


@if (SectorPortal::url('home'))
<a class="font-label text-label-lg text-tertiary border-b-2 border-tertiary pb-1" href="{{ SectorPortal::url('home') }}">Mevzuat & Belgeler</a>
@endif


@if ($navigation['bulletins']['url'] ?? null)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $navigation['bulletins']['url'] ?? null }}">Haberler</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-on-surface hover:text-primary transition-colors duration-state-change" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>
<div class="flex items-center gap-gutter-sm shrink-0">
@include('themes.stitch-kit.anadolu-odasi.menu-toggle')

@if ($contactUrl)
<a class="inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-2.5 rounded font-label text-label-lg hover:bg-tertiary transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" href="{{ $contactUrl }}">
<span>Üye Başvuru / İletişim</span>
</a>
@endif

</div>
</div>
</div>
</header>
<main class="flex-1">

<section class="bg-surface-container border-b border-outline-variant py-gutter-xl">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-lg">
<nav aria-label="İçerik Yolu" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-on-surface-variant">

@if (SectorPortal::url('home'))
<a class="hover:text-primary hover:underline" href="{{ SectorPortal::url('home') }}">Ana Sayfa</a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-[16px]">chevron_right</span>

@if ($navigation['member_updates']['url'] ?? null)
<a class="hover:text-primary hover:underline" href="{{ $navigation['member_updates']['url'] ?? null }}">Üye Hizmetleri</a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-[16px]">chevron_right</span>
<span class="text-primary font-semibold">Belge & Evrak Talebi</span>
</nav>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
<div class="lg:col-span-7 flex flex-col gap-gutter-md">
<span class="self-start inline-flex items-center px-gutter-sm py-1 rounded-sm bg-primary-container text-on-primary-container font-label text-label-md" data-component-id="badge-status" data-component-type="badge" data-component-variant="status" role="status">
<span>Dijital Üye Hizmeti</span>
</span>
<h1 class="font-display text-display-lg text-primary text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">{{ $description }}</p>
</div>
<div class="lg:col-span-5">
<img alt="{{ $title }}" class="w-full h-64 object-cover rounded border border-outline-variant shadow-sm" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/anadolu-odasi/e0a598f549dbd5.webp') }}"/>
</div>
</div>
</div>
</section>

<section class="bg-surface py-section border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

<div class="lg:col-span-8 flex flex-col gap-gutter-xl">
<article class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-primary">Genel Bakış</h2>
<p class="font-body text-body-lg text-on-surface-variant text-pretty max-w-prose">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>
</article>
<article class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-primary">Neler Sunuyoruz / Kapsam ve Özellikler</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex flex-col gap-gutter-xs">
<span class="font-title text-title-md text-primary">Oda Kayıt Sureti</span>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant">Üyelik başlangıç tarihi, NACE kodu ve aktiflik durumunu gösteren resmi belge.</p>
@endif

</div>
<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex flex-col gap-gutter-xs">
<span class="font-title text-title-md text-primary">Faaliyet Belgesi</span>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant">Kamu ihaleleri ve KOSGEB / banka kredileri için geçerli güncel faaliyet onayı.</p>
@endif

</div>
<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex flex-col gap-gutter-xs">
<span class="font-title text-title-md text-primary">İhale Durum Belgesi</span>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant">4734 sayılı Kamu İhale Kanunu kapsamındaki ihaleler için borçsuzluk ve sicil yazısı.</p>
@endif

</div>
<div class="bg-surface-container border border-outline-variant rounded p-gutter-md flex flex-col gap-gutter-xs">
<span class="font-title text-title-md text-primary">Karekod Doğrulama</span>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant">5070 sayılı Elektronik İmza Kanunu'na tam uyumlu anlık doğrulama altyapısı.</p>
@endif

</div>
</div>
</article>
<article class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-primary">Başvuru Süreci ve Avantajlar</h2>
<ol class="flex flex-col gap-gutter-sm">
<li class="flex items-start gap-gutter-md p-gutter-md bg-surface border border-outline-variant rounded">
<span class="w-8 h-8 rounded bg-primary text-on-primary font-label text-label-lg inline-flex items-center justify-center shrink-0 tabular-nums">1</span>
<div>
<h3 class="font-title text-title-md text-primary">Bilgi ve Belge Türü Seçimi</h3>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-md text-on-surface-variant">Sağdaki talep formundan veya üye portalından talep ettiğiniz belge türünü seçin.</p>
@endif

</div>
</li>
<li class="flex items-start gap-gutter-md p-gutter-md bg-surface border border-outline-variant rounded">
<span class="w-8 h-8 rounded bg-primary text-on-primary font-label text-label-lg inline-flex items-center justify-center shrink-0 tabular-nums">2</span>
<div>
<h3 class="font-title text-title-md text-primary">Sicil ve Aidat Kontrolü</h3>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-md text-on-surface-variant">Sistemimiz oda sicil kaydınızı saniyeler içinde doğrular ve onay sürecini başlatır.</p>
@endif

</div>
</li>
<li class="flex items-start gap-gutter-md p-gutter-md bg-surface border border-outline-variant rounded">
<span class="w-8 h-8 rounded bg-primary text-on-primary font-label text-label-lg inline-flex items-center justify-center shrink-0 tabular-nums">3</span>
<div>
<h3 class="font-title text-title-md text-primary">E-İmzalı PDF Teslimatı</h3>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-md text-on-surface-variant">Onaylanan belgeniz aynı gün içinde kayıtlı e-posta adresinize ve SMS bağlantısı olarak iletilir.</p>
@endif

</div>
</li>
</ol>
</article>

<div class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-sm text-primary">Hizmet Merkezi ve Eğitimlerden Kareler</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">

@if (SectorPortal::image($record->details['gallery'][0] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-48 object-cover rounded border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][0] ?? null, 960) }}"/>
@endif


@if (SectorPortal::image($record->details['gallery'][1] ?? null, 960))
<img alt="{{ $title }}" class="w-full h-48 object-cover rounded border border-outline-variant" decoding="async" loading="lazy" src="{{ SectorPortal::image($record->details['gallery'][1] ?? null, 960) }}"/>
@endif

</div>
</div>

<div class="bg-surface-container border border-outline-variant rounded p-gutter-lg flex flex-wrap items-center justify-between gap-gutter-md">
<div class="flex items-center gap-gutter-md">
<span class="w-11 h-11 rounded bg-secondary-container text-on-secondary-container inline-flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-[22px]">picture_as_pdf</span>
</span>
<div>
<h3 class="font-title text-title-md text-primary">Dijital Belge Talep Kılavuzu ve Harç Tarifesi (2027)</h3>
<span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">PDF • 840 KB • Resmi Kılavuz</span>
</div>
</div>
<span class="inline-flex items-center gap-gutter-xs bg-surface border border-primary text-primary px-gutter-md py-2.5 rounded font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">download</span>
<span>Kılavuzu İndir</span>
</span>
</div>
</div>

<aside class="lg:col-span-4 lg:sticky lg:top-28">
<div class="bg-surface border border-outline-variant rounded p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
<div class="flex flex-col gap-gutter-xs border-b border-outline-variant pb-gutter-md">
<span class="self-start inline-flex items-center px-gutter-sm py-0.5 rounded-sm bg-gold-container text-on-gold-container font-label text-label-md" data-component-id="badge-warning" data-component-type="badge" data-component-variant="warning" role="status">
<span>Hızlı Üye İşlemi</span>
</span>
<h2 class="font-headline text-headline-sm text-primary">Randevu / Bilgi İste</h2>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-on-surface-variant">Belge talebiniz veya danışmanlık randevunuz için bilgilerinizi bırakın, aynı gün dönüş yapalım.</p>
@endif

</div>

@if ($requestsEnabled && (!isset($record) || (($requestLabel ?? null) && $record->bookable())))
@if ($demo)<p class="kit-muted">Bu örnek form veri göndermez.</p>@endif
<form action="{{ $demo ? '' : (isset($record) ? SectorPortal::url('request', [$definition['path'], $record->slug]) : SectorPortal::url('apply')) }}" class="flex flex-col gap-gutter-md" data-kit-form="" @if ($demo) inert @endif method="post">
@csrf
<input type="text" name="website" hidden tabindex="-1" autocomplete="off">
@include('themes.stitch-kit.form-status')

<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Ad Soyad</span>
<input autocomplete="name" class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Telefon</span>
<input autocomplete="tel" class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-lg text-primary">Kısa Not</span>
<textarea class="w-full rounded border border-outline-variant bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary" maxlength="3500" name="message" rows="3">{{ old('message') }}</textarea>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="w-full inline-flex items-center justify-center gap-gutter-sm bg-primary text-on-primary px-gutter-lg py-3 rounded font-label text-label-lg hover:bg-tertiary transition-colors duration-state-change" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit">
<span>Talep Gönder</span>
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">send</span>
</button>
</form>
@endif

<div class="pt-gutter-md border-t border-outline-variant flex flex-col gap-gutter-xs">

@if ($settings?->phone)
<a class="inline-flex items-center justify-center gap-gutter-sm w-full py-2.5 rounded border border-outline-variant bg-surface-container text-primary font-label text-label-lg hover:bg-primary-container transition-colors duration-state-change" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">call</span>
<span class="tabular-nums">{{ $settings?->phone }}</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="inline-flex items-center justify-center gap-gutter-sm w-full py-2.5 rounded border border-success text-success font-label text-label-lg hover:bg-success-container transition-colors duration-state-change" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-[18px]">chat</span>
<span>WhatsApp Üye Destek</span>
</a>
@endif

</div>
</div>
</aside>
</div>
</section>


@if ($relatedRecords->isNotEmpty())
<section class="bg-surface-container py-section">
<div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
<h2 class="font-headline text-headline-md text-primary">Diğer Benzer Çalışmalar / Hizmetler</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">

@php($rows0 = $relatedRecords)

@if ($item = $rows0->values()->get(0))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary">Detayları İncele <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></span>
</a>
@endif


@if ($item = $rows0->values()->get(1))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary">Detayları İncele <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></span>
</a>
@endif


@if ($item = $rows0->values()->get(2))
<a class="h-full bg-surface border border-outline-variant rounded p-gutter-lg flex flex-col justify-between gap-gutter-md hover:border-primary transition-colors duration-state-change" data-component-id="card-action" data-component-type="card" data-component-variant="action" data-kit-record="" href="{{ $detailUrl($item) }}">
<div class="flex flex-col gap-gutter-sm">
<h3 class="font-title text-title-lg text-primary">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-md text-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-tertiary">Detayları İncele <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></span>
</a>
@endif

</div>
</div>
</section>
@endif

</main>

<footer class="bg-primary text-on-primary">
<div class="max-w-7xl mx-auto px-page-margin py-section grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-xl">
<div class="flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-on-primary">{{ $siteName }}</span>
<p class="font-body text-body-sm text-primary-container text-pretty">
          5362 sayılı kanun kapsamında esnaf ve sanatkarlarımızın haklarını koruyan, şeffaf ve dijital hizmet sunan resmi meslek kuruluşu.
        </p>
</div>
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-lg text-on-primary">Kurumsal</span>
<ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-primary-container">
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Hakkımızda & Tarihçe</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Yönetim Kurulu</a>
@endif
</li>
<li>
@if (SectorPortal::url('about'))
<a class="hover:underline" href="{{ SectorPortal::url('about') }}">Sık Sorulan Sorular</a>
@endif
</li>
<li>
@if ($contactUrl)
<a class="hover:underline" href="{{ $contactUrl }}">İletişim ve Başvuru</a>
@endif
</li>
</ul>
</div>
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-lg text-on-primary">Üye Hizmetleri</span>
<ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-primary-container">
<li>
@if ($navigation['documents']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['documents']['url'] ?? null }}">Belge & Evrak Talebi</a>
@endif
</li>
<li>
@if ($navigation['bulletins']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['bulletins']['url'] ?? null }}">Genelge ve Duyurular</a>
@endif
</li>
<li>
@if ($navigation['member_updates']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['member_updates']['url'] ?? null }}">Mesleki Eğitimler</a>
@endif
</li>
<li>
@if ($navigation['member_updates']['url'] ?? null)
<a class="hover:underline" href="{{ $navigation['member_updates']['url'] ?? null }}">Hukuk Danışmanlığı</a>
@endif
</li>
</ul>
</div>
<div class="flex flex-col gap-gutter-sm">
<span class="font-label text-label-lg text-on-primary">İletişim Bilgileri</span>
<ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-primary-container tabular-nums">
<li>Atatürk Bulvarı No: 142, Çankaya / Ankara</li>
<li>
@if ($settings?->phone){{ $settings->phone }}@endif
</li>
<li>
@if ($settings?->email){{ $settings->email }}@endif
</li>
<li>
@if ($settings?->email){{ $settings->email }}@endif
</li>
</ul>
</div>
</div>
<div class="border-t border-outline">
<div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm font-body text-body-sm text-primary-container">
<span>© {{ now()->year }} {{ $siteName }}. {{ $settings?->footer_text ?: 'Tüm hakları saklıdır.' }}</span>
<span>MoonPik CMS Kurumsal Portal Altyapısı</span>
</div>
</div>
</footer>
