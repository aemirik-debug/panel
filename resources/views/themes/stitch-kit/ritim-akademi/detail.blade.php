@use('App\Support\SectorPortal')
<header class="sticky top-4 z-50 px-page-margin">
<div class="max-w-7xl mx-auto rounded-full bg-light-surface border border-light-outline-variant shadow-sm px-gutter-md lg:px-gutter-lg py-2.5 lg:py-3 flex flex-wrap items-center justify-between gap-gutter-sm">

@if (SectorPortal::url('home'))
<a class="flex items-center gap-gutter-sm min-w-0" href="{{ SectorPortal::url('home') }}">
@if ($settings?->logo)
<img class="mp-site-logo" src="{{ SectorPortal::image($settings->logo, 480) }}" alt="{{ $siteName }}" width="128" height="48">
@else

<span class="w-9 h-9 lg:w-10 lg:h-10 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
<span aria-hidden="true" class="material-symbols-outlined text-title-lg">music_note</span>
</span>
<span class="font-headline text-title-lg text-light-on-surface">{{ $siteName }}</span>

@endif
</a>
@endif

<nav aria-label="Ana gezinme" class="hidden lg:flex items-center gap-gutter-lg">
@if (($presentation['custom_menu'] ?? false) && $links->isNotEmpty())
@foreach ($links as $link)
<a class="mp-kit-custom-link" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
@endforeach
@else


@if ($navigation['courses']['url'] ?? null)
<a class="font-label text-label-lg text-light-primary" href="{{ $navigation['courses']['url'] ?? null }}">Programlar</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['people']['url'] ?? null }}">Eğitmenler</a>
@endif


@if ($navigation['classes']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['classes']['url'] ?? null }}">Ders Programı</a>
@endif


@if ($navigation['events_program']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['events_program']['url'] ?? null }}">Etkinlikler</a>
@endif


@if ($navigation['photo_sets']['url'] ?? null)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $navigation['photo_sets']['url'] ?? null }}">Galeri</a>
@endif


@if ($contactUrl)
<a class="font-label text-label-lg text-light-on-surface hover:text-light-primary" href="{{ $contactUrl }}">İletişim</a>
@endif


@endif
</nav>

@if ($contactUrl)
<a class="inline-flex items-center justify-center px-gutter-md lg:px-gutter-lg py-2 lg:py-2.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" href="{{ $contactUrl }}">
        Ücretsiz Deneme Dersi
      </a>
@endif

</div>
</header>
<main class="max-w-7xl mx-auto px-page-margin py-section-sm flex flex-col gap-section" id="ust">

<nav aria-label="Sayfa yolu" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">

@if (SectorPortal::url('home'))
<a class="hover:text-light-primary" href="{{ SectorPortal::url('home') }}">Ana Sayfa</a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-body-md">chevron_right</span>

@if ($navigation['courses']['url'] ?? null)
<a class="hover:text-light-primary" href="{{ $navigation['courses']['url'] ?? null }}">Dans Programları</a>
@endif

<span aria-hidden="true" class="material-symbols-outlined text-body-md">chevron_right</span>
<span class="text-light-on-surface font-label text-label-md">Salsa & Bachata</span>
</nav>

<section class="flex flex-col gap-gutter-lg">
<div class="flex flex-col gap-gutter-md max-w-3xl">
<div class="flex flex-wrap items-center gap-gutter-sm">
<span class="px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">Latin Dansları</span>
<span class="px-3 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-label text-label-sm">18+ Yaş • Başlangıç & Orta</span>
</div>
<h1 class="font-display text-display-md text-light-on-surface text-balance">{{ $title }}</h1>
@include('themes.stitch-kit.record-meta')

<p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $description }}</p>
</div>
<img alt="{{ $title }}" class="w-full h-96 object-cover rounded-card border border-light-outline-variant" decoding="async" loading="eager" src="{{ $recordImage ?: asset('studio/sectors/kits/ritim-akademi/c76cb57dad4d56.webp') }}"/>
</section>

<section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

<div class="lg:col-span-8 flex flex-col gap-gutter-xl">
<article class="flex flex-col gap-gutter-sm">
<h2 class="font-headline text-headline-md text-light-on-surface">Genel Bakış</h2>
<p class="font-body text-body-md text-light-on-surface-variant max-w-prose">{{ SectorPortal::copy($record, 'body') ?: $description }}</p>
</article>
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-sm text-light-on-surface">Neler Sunuyoruz & Program Özellikleri</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
<div class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary">schedule</span>
<div>
<div class="font-label text-label-md text-light-on-surface">Ders Süresi</div>
<div class="font-body text-body-sm text-light-on-surface-variant">Haftada 2 gün x 75 dakika</div>
</div>
</div>
<div class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary">groups</span>
<div>
<div class="font-label text-label-md text-light-on-surface">Sınıf Kontenjanı</div>
<div class="font-body text-body-sm text-light-on-surface-variant">Maksimum 16 kişi (Dengeli lider/takipçi)</div>
</div>
</div>
<div class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary">nightlife</span>
<div>
<div class="font-label text-label-md text-light-on-surface">Sosyal Pratik</div>
<div class="font-body text-body-sm text-light-on-surface-variant">Her Cuma 21:00–23:30 ücretsiz pratik</div>
</div>
</div>
<div class="flex items-start gap-gutter-sm">
<span aria-hidden="true" class="material-symbols-outlined text-light-primary">workspace_premium</span>
<div>
<div class="font-label text-label-md text-light-on-surface">Eğitmen</div>
<div class="font-body text-body-sm text-light-on-surface-variant">Kerem Demir & Defne Yılmaz</div>
</div>
</div>
</div>
</article>
<article class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-md text-light-on-surface">Eğitim Süreci ve Avantajlar</h2>
<ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary">check_circle</span><span>Partner getirme zorunluluğu olmadan kayıt imkânı</span></li>
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary">check_circle</span><span>Kaçırılan dersler için paralel sınıflarda telafi desteği</span></li>
<li class="flex items-center gap-gutter-sm"><span aria-hidden="true" class="material-symbols-outlined text-light-primary">check_circle</span><span>Dönem sonu stüdyo ve festival sahne performansları</span></li>
</ul>
</article>

<div class="flex flex-col gap-gutter-md">
<h2 class="font-headline text-headline-sm text-light-on-surface">Stüdyodan Kareler</h2>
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

@if ($navigation['courses']['url'] ?? null)
<a class="self-start inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded-full bg-light-surface-container-low border border-light-outline-variant font-label text-label-md text-light-primary hover:bg-light-surface-container" href="{{ $navigation['courses']['url'] ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">description</span>
<span>2027 Program Broşürünü İncele (PDF)</span>
</a>
@endif

</div>
</div>

<aside class="lg:col-span-4 lg:sticky lg:top-24 rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md shadow-sm" id="hizli-kayit">
<div class="flex flex-col gap-gutter-xs">
<span class="self-start px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">İlk Ders Ücretsiz</span>
<h2 class="font-headline text-headline-sm text-light-on-surface">Randevu / Bilgi İste</h2>

@if ($demo && $module === $primaryModule)
<p class="font-body text-body-sm text-light-on-surface-variant">Salı veya Perşembe akşam grubumuz için hemen yerinizi ayırtın.</p>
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
<input autocomplete="name" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" maxlength="120" name="name" required="" type="text" value="{{ old('name') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Telefon</span>
<input autocomplete="tel" class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" maxlength="40" name="phone" type="tel" value="{{ old('phone') }}"/>
</label>
<label class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Kısa Not</span>
<textarea class="rounded border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus-visible:ring-2 focus-visible:ring-light-primary focus:outline-none" maxlength="3500" name="message" rows="2">{{ old('message') }}</textarea>
</label>

@include('themes.stitch-kit.form-fields', ['hasEmail' => false, 'hasConsent' => false])
<button class="w-full py-3 rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-on-primary-container transition-colors duration-state-change" type="submit">
            Hızlı Kayıt Oluştur
          </button>
</form>
@endif

<div class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">

@if ($settings?->phone)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-on-surface hover:text-light-primary" href="{{ $settings?->phone ? 'tel:'.\Illuminate\Support\Str::of($settings->phone)->replaceMatches('/[^0-9+]/', '') : null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">call</span>
<span>{{ $settings?->phone }}</span>
</a>
@endif


@if ($whatsapp ?? null)
<a class="inline-flex items-center gap-gutter-xs font-label text-label-md text-success hover:underline" href="{{ $whatsapp ?? null }}">
<span aria-hidden="true" class="material-symbols-outlined text-title-md">chat</span>
<span>WhatsApp</span>
</a>
@endif

</div>
</aside>
</section>


@if ($relatedRecords->isNotEmpty())
<section aria-labelledby="related-heading" class="flex flex-col gap-gutter-lg pt-gutter-lg border-t border-light-outline-variant">
<h2 class="font-headline text-headline-md text-light-on-surface" id="related-heading">Diğer Benzer Programlar</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">

@php($rows0 = $relatedRecords)

@if ($item = $rows0->values()->get(0))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-kit-record="">
<div class="flex flex-col gap-gutter-sm">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="self-start font-label text-label-md text-light-primary hover:underline" href="{{ $detailUrl($item) }}">Detayları İncele →</a>
</article>
@endif


@if ($item = $rows0->values()->get(1))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-kit-record="">
<div class="flex flex-col gap-gutter-sm">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="self-start font-label text-label-md text-light-primary hover:underline" href="{{ $detailUrl($item) }}">Detayları İncele →</a>
</article>
@endif


@if ($item = $rows0->values()->get(2))
<article class="rounded-card bg-light-surface-container-low border border-light-outline-variant p-gutter-lg flex flex-col justify-between gap-gutter-md" data-kit-record="">
<div class="flex flex-col gap-gutter-sm">

@if ($item->image)
<img alt="{{ SectorPortal::copy($item, 'title') }}" class="w-full h-44 object-cover rounded" decoding="async" loading="lazy" src="{{ SectorPortal::image($item->image, 960) }}"/>
@endif

<h3 class="font-headline text-title-lg text-light-on-surface">{{ SectorPortal::copy($item, 'title') }}</h3>
<p class="font-body text-body-sm text-light-on-surface-variant">{{ SectorPortal::copy($item, 'summary') }}</p>
</div>
<a class="self-start font-label text-label-md text-light-primary hover:underline" href="{{ $detailUrl($item) }}">Detayları İncele →</a>
</article>
@endif

</div>
</section>
@endif

</main>

<footer class="border-t border-light-outline-variant bg-light-surface-container-low mt-section">
<div class="max-w-7xl mx-auto px-page-margin py-section-sm grid grid-cols-1 md:grid-cols-4 gap-gutter-xl">
<div class="md:col-span-2 flex flex-col gap-gutter-sm">
<span class="font-headline text-title-lg text-light-on-surface">Ritim Akademi — Dans ve Sanat Okulu</span>
<p class="font-body text-body-sm text-light-on-surface-variant max-w-prose">MoonPik CMS altyapısı ile modüler ve yüksek performanslı kurumsal akademi şablonu.</p>
</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Hızlı Bağlantılar</span>

@if ($navigation['courses']['url'] ?? null)
<a class="font-body text-body-sm text-light-on-surface-variant" href="{{ $navigation['courses']['url'] ?? null }}">Programlar</a>
@endif


@if ($navigation['people']['url'] ?? null)
<a class="font-body text-body-sm text-light-on-surface-variant" href="{{ $navigation['people']['url'] ?? null }}">Eğitmenler</a>
@endif

</div>
<div class="flex flex-col gap-gutter-xs">
<span class="font-label text-label-md text-light-on-surface">Çalışma Saatleri</span>
<span class="font-body text-body-sm text-light-on-surface-variant">Hafta İçi: 10:00 – 22:30</span>
</div>
</div>
</footer>
