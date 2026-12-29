<!-- Üst Gezinme Çubuğu -->
  <header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface">
    <div class="mx-auto flex max-w-md items-center justify-between gap-gutter-sm px-gutter-md py-gutter-md">
      <a href="/" class="flex min-w-0 shrink items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-moonpik-coral rounded" aria-label="MoonPik Teknoloji Ana Sayfa">
        <img src="{{ $logo ?? '/studio/stitch/moonpik.svg' }}" alt="MoonPik Teknoloji" class="h-6 w-auto" loading="lazy" decoding="async">
      </a>

      <div class="flex shrink-0 items-center gap-gutter-xs">
        <a href="/iletisim" class="inline-flex items-center justify-center gap-gutter-xs rounded-full bg-moonpik-teal px-3.5 py-2 text-light-on-primary transition-colors duration-state-change hover:bg-light-primary">
          <span class="font-body text-label-lg" data-design-text-token="label-lg">Teklif Al</span>
        </a>

        <button type="button" data-mp-action="action-1" aria-label="Menüyü aç" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface transition-colors duration-state-change hover:border-moonpik-teal">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
        </button>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-md" tabindex="-1" data-mp-anchor="icerik">
@include('studio.stitch.project-data')

    <!-- Hero Başlık Bölümü -->
    <section class="px-gutter-md pt-gutter-xl pb-gutter-lg flex flex-col gap-gutter-md">
      <div class="inline-flex items-center gap-gutter-sm">
        <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">
          ÜRÜN VE ÖZEL YAZILIM STÜDYOSU
        </span>
      </div>

      <h1 class="font-display text-display-lg-mobile text-light-on-surface text-balance" data-design-text-token="display-lg-mobile">{{ $headline }}</h1>

      <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">{{ $intro }}</p>

      <div class="flex flex-col gap-gutter-sm pt-gutter-xs">
        <a href="{{ \App\Support\SiteTheme::safeLink($edited['hero_button_link'] ?? null) ?? '/iletisim' }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-moonpik-teal px-gutter-lg py-3 text-light-on-primary transition-colors duration-state-change hover:bg-light-primary">
          <span class="font-body text-label-lg" data-design-text-token="label-lg">{{ $edited['hero_button_text'] ?? 'Proje teklifi iste' }}</span>
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
        </a>

        <a href="/projeler" class="inline-flex items-center justify-center gap-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-lg py-3 text-light-on-surface transition-colors duration-state-change hover:border-moonpik-teal">
          <span class="font-body text-label-lg" data-design-text-token="label-lg">Projeleri incele</span>
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
        </a>
      </div>
      @if (isset($edited['hero_background']))
            <img class="mp-hero-photo" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($edited['hero_background']) }}" alt="">
          @else
            @include('studio.stitch.brand-scene')
          @endif
    </section>

    <!-- İnteraktif Mobil Vitrin Slide Alanı -->
    @if ($sections->contains('references') && $visibleFeatured->isNotEmpty())
<section class="px-gutter-md pb-section-sm">
      <div class="overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
        <div class="moonpik-showcase-rail">
          @include('studio.stitch.showcase-tabs')
          @include('studio.stitch.showcase-controls')
        </div>

        <!-- Koyu Turkuaz Sahne -->
        <div class="hero-luminous-stage p-gutter-lg text-light-on-primary">
          <div class="hero-grid-overlay pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"></div>
          <div id="mobile-showcase-panel" role="region" aria-labelledby="mobile-showcase-tab-{{ $visibleFeatured->keys()->first() }}" class="relative z-10 flex flex-col gap-gutter-md" @if ($visibleFeatured->keys()->first() >= count(\App\Support\MoonPikStudio::PROJECTS)) hidden @endif>
            <div class="flex items-center justify-between gap-gutter-sm">
              <div class="inline-flex items-center justify-center rounded-lg bg-light-surface-container-lowest px-3 py-1.5">
                <img id="mobile-m-slide-logo" data-mp-id="m-slide-logo" src="/studio/brand-berbergo-beauty.webp" alt="BerberGo Beauty" class="h-7 w-auto object-contain" loading="lazy" decoding="async">
              </div>
              <span id="mobile-m-slide-badge" data-mp-id="m-slide-badge" class="rounded-full border border-light-on-primary-container/30 bg-light-primary/60 px-3 py-1 font-label text-label-sm text-light-on-primary-container">
                SAAS &amp; MOBİL
              </span>
            </div>

            <h2 id="mobile-m-slide-title" data-mp-id="m-slide-title" class="moonpik-showcase-title"><span>Randevu ve</span><span>salon yönetimi</span></h2>

            <p id="mobile-m-slide-desc" data-mp-id="m-slide-desc" class="font-body text-body-md text-light-on-primary-container text-pretty" data-design-text-token="body-md">
              Randevu, paket ve seans takibi, ekip, gelir-gider ve müşteri keşfini bir araya getirir.
            </p>

            @include('studio.stitch.project-stage', ['kind' => 'phone-panel', 'art' => '/studio/stitch/beauty-app.webp', 'alt' => 'BerberGo Beauty işletme paneli ekranı', 'caption' => 'BerberGo Beauty uygulamasından'])

            <div class="grid grid-cols-2 gap-gutter-sm border-t border-light-on-primary-container/20 pt-gutter-md moonpik-mobile-features">
              <div>
                <span id="mobile-m-slide-stat1-val" data-mp-id="m-slide-stat1-val" class="block font-headline text-headline-md text-light-on-primary tabular-nums">7/24</span>
                <span id="mobile-m-slide-stat1-lbl" data-mp-id="m-slide-stat1-lbl" class="font-label text-label-sm text-light-on-primary-container">Online Randevu</span>
              </div>
              <div>
                <span id="mobile-m-slide-stat2-val" data-mp-id="m-slide-stat2-val" class="block font-headline text-headline-md text-light-on-primary tabular-nums">iOS + Android</span>
                <span id="mobile-m-slide-stat2-lbl" data-mp-id="m-slide-stat2-lbl" class="font-label text-label-sm text-light-on-primary-container">Çift Platform</span>
              </div>
            </div>

            <a data-mp-mobile-detail href="/projeler" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-light-primary">
              <span>Projeyi incele</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
          @include('studio.stitch.showcase-owned-panels')
        </div>
      </div>
    </section>
@endif
    @include('studio.published', ['block' => 'showcase'])

    @section('mp-mobile-services')
    @if ($sections->contains('services'))
    <!-- Hizmetlerimiz -->
    <section class="border-t border-light-outline-variant bg-light-surface-container-low px-gutter-md py-section-sm flex flex-col gap-gutter-lg">
      <div class="flex flex-col gap-gutter-sm">
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">HİZMET ALANLARIMIZ</span>
        <h2 class="font-display text-display-md-mobile text-light-on-surface text-balance" data-design-text-token="display-md-mobile">
          {{ $edited['services_section_title'] ?? 'İhtiyaca özel yazılım ve ürün mimarisi.' }}
        </h2>
        @if (isset($edited['services_description']))<p>{{ $edited['services_description'] }}</p>@endif
      </div>

      <div class="grid grid-cols-1 gap-gutter-md">
        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">01 · WEB &amp; SAAS</span>
            <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">language</span>
          </div>
          <h3 class="font-headline text-headline-sm text-light-on-surface">Özel Web Sistemleri ve Çok Kiracılı SaaS</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">Özel alan adı, HTTPS desteği ve merkezi yönetim paneliyle ölçeklenebilir web altyapıları.</p>
        </article>

        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">02 · MOBİL UYGULAMA</span>
            <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">smartphone</span>
          </div>
          <h3 class="font-headline text-headline-sm text-light-on-surface">iOS ve Android Native Deneyimler</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">Anlık push bildirimleri, offline senkronizasyon ve mağaza yayını dahil mobil ürünler.</p>
        </article>

        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">03 · B2B &amp; YAPAY ZEKÂ</span>
            <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">hub</span>
          </div>
          <h3 class="font-headline text-headline-sm text-light-on-surface">Kurumsal Portallar ve AI İş Akışları</h3>
          <p class="font-body text-body-md text-light-on-surface-variant">B2B sipariş, oda/dernek üye sistemleri ve kapalı devre yapay zekâ otomasyonları.</p>
        </article>
      </div>

      <a href="/hizmetler" class="inline-flex items-center justify-center gap-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-lg py-3 font-body text-label-lg text-light-on-surface">
        <span>Tüm hizmet detaylarını incele</span>
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
      </a>
    </section>
    @endif
    @endsection

    @section('mp-mobile-split_slider')
    <!-- Çalışma Süreci -->
    @if ($sections->contains('split_slider'))
<section id="mobile-surec" data-mp-id="surec" class="px-gutter-md py-section-sm flex flex-col gap-gutter-lg">
      <div class="flex flex-col gap-gutter-sm">
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase">ÇALIŞMA SÜRECİ</span>
        <h2 class="font-display text-display-md-mobile text-light-on-surface text-balance" data-design-text-token="display-md-mobile">
          {{ $edited['references_section_title'] ?? 'Net takvim, şeffaf mühendislik.' }}
        </h2>
        @if (isset($edited['references_section_description']))<p>{{ $edited['references_section_description'] }}</p>@endif
      </div>

      <div class="grid grid-cols-1 gap-gutter-md">
        <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md flex items-start gap-gutter-md">
          <span class="font-label text-label-md text-moonpik-coral-dark pt-0.5 tabular-nums">01</span>
          <div>
            <h3 class="font-headline text-title-lg text-light-on-surface">Keşif ve Mimari Planlama</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-1">İş kurallarını, entegrasyonları ve kullanıcı rollerini başlangıçta netleştiririz.</p>
          </div>
        </div>
        <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md flex items-start gap-gutter-md">
          <span class="font-label text-label-md text-moonpik-coral-dark pt-0.5 tabular-nums">02</span>
          <div>
            <h3 class="font-headline text-title-lg text-light-on-surface">Arayüz ve Modüler Geliştirme</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Çalışan ekranları test ortamında birlikte değerlendiririz.</p>
          </div>
        </div>
        <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md flex items-start gap-gutter-md">
          <span class="font-label text-label-md text-moonpik-coral-dark pt-0.5 tabular-nums">03</span>
          <div>
            <h3 class="font-headline text-title-lg text-light-on-surface">Yayın, İzleme ve Sürekli Destek</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Ürünü yayına hazırlarız. Bakım ve yeni modülleri proje kapsamına göre planlarız.</p>
          </div>
        </div>
      </div>
    </section>
@endif
    @endsection

    @section('mp-mobile-references')
    @if ($sections->contains('references'))
      @if (isset($edited['portfolio_section_title']) || isset($edited['portfolio_section_description']))
        <div class="px-gutter-md">
          @if (isset($edited['portfolio_section_title']))<h2 class="font-display text-display-md-mobile">{{ $edited['portfolio_section_title'] }}</h2>@endif
          @if (isset($edited['portfolio_section_description']))<p>{{ $edited['portfolio_section_description'] }}</p>@endif
        </div>
      @endif
      @include('studio.stitch.owned-products')
    @endif
    @endsection

    @section('mp-mobile-cta')
    @if ($sections->contains('cta'))
    <!-- Kapanış CTA -->
    <section class="px-gutter-md pb-section-sm">
      <div class="cta-luminous-band rounded-xl p-gutter-lg text-light-on-primary flex flex-col gap-gutter-md">
        <span class="font-label text-label-md text-light-on-primary-container uppercase">PROJENİZİ BAŞLATIN</span>
        <h2 class="font-display text-display-md-mobile text-light-on-primary text-balance" data-design-text-token="display-md-mobile">
          {{ $edited['cta_title'] ?? 'Fikrinizi çalışan bir ürüne dönüştürelim.' }}
        </h2>
        @if (isset($edited['cta_description']))<p>{{ $edited['cta_description'] }}</p>@endif
        <a href="/iletisim" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-lg py-3 font-body text-label-lg text-light-primary">
          <span>Proje teklifi iste</span>
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
        </a>
      </div>
    </section>
    @endif
    @endsection
    @foreach ($displayOrder as $part)
      @if (in_array($part, ['gallery', 'posts'], true))
        @if ($sections->contains($part))
          @include('studio.published', ['block' => $part])
        @endif
      @else
        @yield('mp-'.$device.'-'.$part)
      @endif
    @endforeach
  </main>

  <!-- Alt Bilgi -->
  @include('studio.stitch.footer')

  <!-- Mobil Gezinme Çekmecesi -->
  <dialog id="mobile-mobile-nav-drawer" data-mp-id="mobile-nav-drawer" aria-labelledby="mobile-mobile-nav-title" class="m-0 ml-auto h-full max-h-none w-80 max-w-full border-l border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl text-light-on-surface backdrop:bg-light-on-surface/50">
    <header class="flex items-center justify-between pb-gutter-lg border-b border-light-outline-variant">
      <h2 id="mobile-mobile-nav-title" data-mp-id="mobile-nav-title" class="font-headline text-title-lg text-light-on-surface">Menü</h2>
      <button type="button" data-mp-action="action-6" aria-label="Menüyü kapat" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav class="flex flex-col gap-gutter-md py-gutter-lg">
      <a href="/" class="font-body text-headline-sm text-moonpik-teal">Ana Sayfa</a>
      <a href="/projeler" class="font-body text-headline-sm text-light-on-surface">Projeler</a>
      <a href="/hizmetler" class="font-body text-headline-sm text-light-on-surface">Hizmetler</a>
      <a href="/sektorler" class="font-body text-headline-sm text-light-on-surface">Sektörler</a>
      <a href="/hakkimizda" class="font-body text-headline-sm text-light-on-surface">Hakkımızda</a>
      <a href="/iletisim" class="font-body text-headline-sm text-light-on-surface">İletişim</a>
      <a href="/iletisim" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span>Proje teklifi iste</span>
      </a>
      @include('studio.top-links', ['drawer'=>true])
    </nav>
  </dialog>
