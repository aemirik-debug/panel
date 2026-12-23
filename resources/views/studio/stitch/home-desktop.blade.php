<!-- Üst Gezinme Çubuğu -->
  <header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-gutter-sm sm:gap-gutter-lg px-gutter-md sm:px-page-margin py-gutter-md">
      <a href="/" class="flex min-w-0 shrink items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-moonpik-coral rounded" aria-label="MoonPik Teknoloji Ana Sayfa">
        <img src="{{ $logo ?? '/studio/stitch/moonpik.svg' }}" alt="MoonPik Teknoloji" class="h-6 sm:h-9 w-auto" loading="lazy" decoding="async">
      </a>

      <nav aria-label="Ana menü" class="hidden md:flex items-center gap-gutter-xl">
        <a href="/projeler" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Projeler</span>
        </a>
        <a href="/hizmetler" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Hizmetler</span>
        </a>
        <a href="/sektorler" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Sektörler</span>
        </a>
        <a href="{{ $sections->contains('split_slider') ? '#surec' : '/hakkimizda' }}" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Süreç</span>
        </a>
        <a href="/iletisim" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">İletişim</span>
        </a>
      </nav>

      <div class="flex shrink-0 items-center gap-gutter-xs sm:gap-gutter-sm">
        <!-- COMPONENT: button-with-icon -->
        <a href="{{ $sections->contains('cta') ? '#teklif-al' : '/iletisim' }}" class="inline-flex items-center justify-center gap-gutter-xs sm:gap-gutter-sm rounded-full bg-moonpik-teal px-3.5 py-2 sm:px-gutter-lg sm:py-2.5 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-moonpik-coral focus-visible:ring-offset-2 whitespace-nowrap">
          <span class="font-body text-label-lg" data-design-text-token="label-lg">Proje teklifi iste</span>
          <span class="material-symbols-outlined text-title-lg hidden sm:inline-block" aria-hidden="true">arrow_outward</span>
        </a>

        <button type="button" data-mp-action="action-1" aria-label="Menüyü aç" class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface transition-colors duration-state-change hover:border-moonpik-teal">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
        </button>
      </div>
    </div>
  </header>

  <main tabindex="-1" data-mp-anchor="icerik">
@include('studio.stitch.project-data')

    <!-- Hero: Üst Editorial Başlık + Tam Genişlikte 4 Projeli Amiral Gemisi Vitrini -->
    <section class="mx-auto max-w-7xl px-page-margin pt-section-sm pb-section-lg lg:pt-gutter-xl lg:pb-section-lg">
      <!-- Üst Katman: Ana Mesaj & Stüdyo Özeti -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end pb-section-sm">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
          <div class="inline-flex items-center gap-gutter-sm">
            <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
            <span class="font-label text-label-md text-moonpik-coral-dark uppercase tracking-wider" data-design-text-token="label-md">
              MOONPİK TEKNOLOJİ · YAZILIM &amp; ÜRÜN STÜDYOSU
            </span>
          </div>

          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">{{ $headline }}</h1>

          <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose" data-design-text-token="body-lg">{{ $intro }}</p>

          <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
            <!-- COMPONENT: button-primary -->
            <a href="{{ $showProjectLinks ? '#projeler' : '/projeler' }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-moonpik-teal px-gutter-lg py-3 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-moonpik-coral focus-visible:ring-offset-2">
              <span class="font-body text-label-lg" data-design-text-token="label-lg">Projeleri keşfet</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_downward</span>
            </a>

            <!-- COMPONENT: button-secondary -->
            <a href="{{ $sections->contains('cta') ? '#teklif-al' : '/iletisim' }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-lg py-3 text-light-on-surface transition-colors duration-state-change ease-state-change hover:border-moonpik-teal hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-moonpik-coral focus-visible:ring-offset-2">
              <span class="font-body text-label-lg" data-design-text-token="label-lg">Proje teklifi iste</span>
            </a>
          </div>
        </div>

        <!-- Sağ Üst: Stüdyo Metrik Kartı -->
        <div class="lg:col-span-5">
          @include('studio.stitch.brand-scene')
          <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
              <span class="font-label text-label-sm text-light-on-surface-variant uppercase" data-design-text-token="label-sm">MÜHENDİSLİK VE ÜRÜN KAPSAMI</span>
              <span class="rounded-full bg-moonpik-coral-soft px-2.5 py-0.5 font-label text-label-sm text-moonpik-coral-dark tabular-nums">MOONPİK</span>
            </div>
            <div class="grid grid-cols-3 gap-gutter-md">
              <div class="flex flex-col gap-1">
                <span class="font-headline text-headline-md text-moonpik-teal tabular-nums" data-design-text-token="headline-md">{{ $visibleFeatured->count() }}</span>
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Ürün ve kurum projesi</span>
              </div>
              <div class="flex flex-col gap-1 border-l border-light-outline-variant pl-gutter-md">
                <span class="font-headline text-headline-md text-moonpik-teal tabular-nums" data-design-text-token="headline-md">Yazılım</span>
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Yazılım Çözümü</span>
              </div>
              <div class="flex flex-col gap-1 border-l border-light-outline-variant pl-gutter-md">
                <span class="font-headline text-headline-md text-moonpik-teal tabular-nums" data-design-text-token="headline-md">Mobil / Web</span>
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Çoklu Platform</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      @if ($sections->contains('references') && $featureProjects->keys()->intersect(array_keys(\App\Support\MoonPikStudio::PROJECTS))->isNotEmpty())
<!-- Alt Katman: Dengeli Genişlikte Amiral Gemisi 4 Proje Vitrini -->
      <div class="mx-auto max-w-6xl rounded-xl border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden">
        <!-- Üst Vitrin Kontrol Çubuğu: Orijinal Logolu 4 Sekme + Önceki/Sonraki -->
        <div class="flex flex-col lg:flex-row lg:items-stretch border-b border-light-outline-variant bg-light-surface-container-low">
          <div class="grid grid-cols-2 lg:grid-cols-4 flex-1 divide-y lg:divide-y-0 lg:divide-x divide-light-outline-variant" role="tablist" aria-label="Öne çıkan projeler">
            @if ($featureProjects->has('berbergo-beauty'))<button type="button" role="tab" aria-selected="{{ $visibleFeatured->first() === 'berbergo-beauty' ? 'true' : 'false' }}" data-mp-action="action-2" data-hero-tab="0" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-moonpik-coral bg-light-surface-container-lowest transition-colors duration-state-change">
              <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
                <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
              </div>
              <div class="flex min-w-0 flex-col">
                <span class="hero-tab-eyebrow font-label text-label-sm text-moonpik-coral-dark tabular-nums" data-design-text-token="label-sm">01 · MOBİL &amp; CRM</span>
                <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">BerberGo Beauty</span>
              </div>
            </button>@endif

            @if ($featureProjects->has('berbergo-store'))<button type="button" role="tab" aria-selected="{{ $visibleFeatured->first() === 'berbergo-store' ? 'true' : 'false' }}" data-mp-action="action-3" data-hero-tab="1" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
              <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
                <img src="/studio/stitch/berbergo-store-logo.png" alt="BerberGo Store logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
              </div>
              <div class="flex min-w-0 flex-col">
                <span class="hero-tab-eyebrow font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">02 · B2B MAĞAZA</span>
                <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">BerberGo Store</span>
              </div>
            </button>@endif

            @if ($featureProjects->has('moonpik-panel'))<button type="button" role="tab" aria-selected="{{ $visibleFeatured->first() === 'moonpik-panel' ? 'true' : 'false' }}" data-mp-action="action-4" data-hero-tab="2" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
              <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
                <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
              </div>
              <div class="flex min-w-0 flex-col">
                <span class="hero-tab-eyebrow font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">03 · ÇOK KİRACILI SAAS</span>
                <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">MoonPik Web</span>
              </div>
            </button>@endif

            @if ($featureProjects->has('istanbul-erkek-berberleri-odasi'))<button type="button" role="tab" aria-selected="{{ $visibleFeatured->first() === 'istanbul-erkek-berberleri-odasi' ? 'true' : 'false' }}" data-mp-action="action-5" data-hero-tab="3" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
              <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
                <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İstanbul Erkek Berberleri Odası logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
              </div>
              <div class="flex min-w-0 flex-col">
                <span class="hero-tab-eyebrow font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">04 · KURUMSAL PORTAL</span>
                <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">İst. Berberler Odası</span>
              </div>
            </button>@endif
          </div>

          <!-- Önceki / Sonraki Kontrolü -->
          <div class="flex items-center justify-between lg:justify-end gap-gutter-sm border-t lg:border-t-0 lg:border-l border-light-outline-variant px-gutter-md py-gutter-sm lg:py-0">
            <span class="font-label text-label-sm text-light-on-surface-variant lg:hidden">VİTRİN GEZİNTİSİ</span>
            <div class="flex items-center gap-gutter-sm">
              <button type="button" data-mp-action="action-6" aria-label="Önceki proje" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface transition-colors duration-state-change hover:border-moonpik-teal">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
              </button>
              <span id="hero-slide-counter" data-mp-id="hero-slide-counter" class="font-label text-label-sm text-light-on-surface-variant tabular-nums px-1">01 / 04</span>
              <button type="button" data-mp-action="action-7" aria-label="Sonraki proje" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface transition-colors duration-state-change hover:border-moonpik-teal">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Işıltılı Sahne Alanı -->
        <div class="hero-luminous-stage overflow-hidden p-gutter-md sm:p-gutter-lg lg:p-gutter-xl text-light-on-primary">
          <div class="hero-grid-overlay pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>

          <!-- PROJE 0: BerberGo Beauty (Salon Komuta Kartı + Gerçek Uygulama Ekranlı Akıllı Telefon) -->
          <div data-hero-panel="0" class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center" @if (! $featureProjects->has('berbergo-beauty')) data-project-excluded @endif>
            <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
              <div class="flex flex-wrap items-center gap-gutter-md">
                <div class="flex h-16 items-center justify-center rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest px-gutter-md py-1.5">
                  <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty resmi logosu" class="h-full w-auto object-contain" loading="lazy" decoding="async">
                </div>
                <span class="rounded-full border border-light-on-primary/30 bg-light-on-primary/10 px-3 py-1 font-label text-label-sm text-light-on-primary-container" data-design-text-token="label-sm">
                  KENDİ ÜRÜNÜMÜZ · CANLI
                </span>
              </div>

              <div class="flex flex-col gap-gutter-sm">
                <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-primary text-balance" data-design-text-token="headline-lg">
                  BerberGo Beauty
                </h2>
                <p class="font-body text-body-md text-light-on-primary-container text-pretty" data-design-text-token="body-md">
                  Berber, kuaför, güzellik salonu, lazer epilasyon merkezi ve tırnak stüdyoları için randevu ve salon yönetimi. Randevu, müşteri, paket, kalan seans, ekip ve gelir-gider tek panelde; müşteriler Keşfet&#39;te bulur, işletmeler hikâye paylaşır ve kampanya oluşturur.
                </p>
              </div>

              <div class="grid grid-cols-3 gap-gutter-sm">
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Yönetim</span>
                  <span class="font-body text-label-lg text-light-on-primary">Randevu &amp; Seans</span>
                </div>
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Büyüme</span>
                  <span class="font-body text-label-lg text-light-on-primary">Keşfet &amp; Hikâye</span>
                </div>
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Finans</span>
                  <span class="font-body text-label-lg text-light-on-primary">Gelir-Gider</span>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="https://berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-moonpik-teal transition-colors duration-state-change hover:bg-moonpik-coral-soft">
                  <span data-design-text-token="label-lg">Siteyi Ziyaret Et</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">open_in_new</span>
                </a>
                <button type="button" data-mp-action="action-8" class="inline-flex items-center gap-gutter-xs rounded-full border border-light-on-primary/40 px-gutter-lg py-2.5 font-body text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-on-primary/10">
                  <span data-design-text-token="label-lg">Projeyi İncele</span>
                </button>
              </div>
            </div>

            <!-- Sağ: Amiral Gemisi Akıllı Telefon Çerçevesi + Salon Komuta Kartı -->
            <div class="lg:col-span-7">
              <div class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-lg items-center">
                <!-- Sol Katman: Salon Komuta & Performans Kartı -->
                <div class="sm:col-span-6 order-2 sm:order-1 flex flex-col gap-gutter-sm rounded-xl border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-md text-light-on-surface">
                  <div class="flex items-center justify-between border-b border-light-outline-variant pb-2">
                    <span class="font-label text-label-sm text-moonpik-teal uppercase">İŞLETME PANELİ ÖZETİ</span>
                    <span class="rounded-full bg-light-secondary-container px-2.5 py-0.5 font-label text-label-sm text-light-on-secondary-container">Canlı</span>
                  </div>
                  <div class="relative overflow-hidden rounded-lg">
                    <img src="/studio/salon.webp" alt="BerberGo Beauty salon stüdyosu" class="h-28 w-full object-cover" loading="lazy" decoding="async">
                    <div class="absolute inset-x-0 bottom-0 bg-moonpik-teal/95 px-3 py-1.5 text-light-on-primary flex items-baseline justify-between">
                      <span class="font-label text-label-sm">ÖRNEK İŞLETME PANELİ</span>
                      <span class="font-headline text-title-lg tabular-nums">Gelir ve gider</span>
                    </div>
                  </div>
                  <div class="flex flex-col gap-2">
                    <div class="flex items-center justify-between rounded-lg border border-light-outline-variant bg-light-surface p-2">
                      <div>
                        <span class="font-body text-label-lg text-light-on-surface block">Örnek müşteri</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">Lazer Paket · 4 / 8 Kalan Seans</span>
                      </div>
                      <span class="font-label text-label-sm text-moonpik-teal tabular-nums">14:30</span>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border border-light-outline-variant bg-light-surface p-2">
                      <div>
                        <span class="font-body text-label-lg text-light-on-surface block">Keşfet &amp; Kampanya</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">Hikâye yayında · 10 bekleyen işlem</span>
                      </div>
                      <span class="material-symbols-outlined text-title-lg text-moonpik-coral-dark" aria-hidden="true">campaign</span>
                    </div>
                  </div>
                </div>

                <!-- Sağ Katman: Gerçek Uygulama Ekran Görüntülü Akıllı Telefon -->
                <div class="sm:col-span-6 order-1 sm:order-2 relative flex justify-center py-1">
                  <div class="device-spotlight-halo pointer-events-none absolute -inset-3 rounded-full" aria-hidden="true"></div>
                  <div class="relative w-52 sm:w-56 rounded-xl border-4 border-light-on-surface bg-light-on-surface p-1.5">
                    <div class="overflow-hidden rounded-lg bg-light-surface-container-lowest">
                      <!-- Temiz Üst Telefon Durum Çubuğu -->
                      <div class="flex items-center justify-between bg-light-surface-container-lowest px-2.5 py-1 border-b border-light-outline-variant/40">
                        <span class="font-label text-label-sm text-light-on-surface tabular-nums">09:41</span>
                        <div class="h-2.5 w-12 rounded-full bg-light-on-surface" aria-hidden="true"></div>
                        <div class="flex items-center gap-0.5 text-light-on-surface">
                          <span class="material-symbols-outlined text-label-md" aria-hidden="true">signal_cellular_alt</span>
                          <span class="material-symbols-outlined text-label-md" aria-hidden="true">wifi</span>
                          <span class="material-symbols-outlined text-label-md" aria-hidden="true">battery_full</span>
                        </div>
                      </div>
                      <!-- Kırpılmış ve Hikâyeleri Flu Hale Getirilmiş Gerçek BerberGo Beauty Ekran Görüntüsü -->
                      <div class="aspect-[9/18] w-full overflow-hidden bg-light-surface-container-lowest">
                        <img src="/studio/stitch/beauty-app.png" alt="BerberGo Beauty İşletme Paneli mobil uygulama ekranı" class="h-full w-full object-cover object-center" loading="lazy" decoding="async">
                      </div>
                      <!-- Temiz Alt Home Göstergesi -->
                      <div class="flex items-center justify-center bg-light-surface-container-lowest py-1">
                        <div class="h-1 w-16 rounded-full bg-light-on-surface/25" aria-hidden="true"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- PROJE 1: BerberGo Store (B2B Tedarik Kartı + Gerçek Android Mağaza Ekranı) -->
          <div data-hero-panel="1" hidden class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center" @if (! $featureProjects->has('berbergo-store')) data-project-excluded @endif>
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
              <div class="flex flex-wrap items-center gap-gutter-md">
                <div class="flex h-14 items-center justify-center rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest px-gutter-md py-2">
                  <img src="/studio/stitch/berbergo-store-logo.png" alt="BerberGo Store resmi logosu" class="h-full w-auto object-contain" loading="lazy" decoding="async">
                </div>
                <span class="rounded-full border border-light-on-primary/30 bg-light-on-primary/10 px-3 py-1 font-label text-label-sm text-light-on-primary-container" data-design-text-token="label-sm">
                  KENDİ ÜRÜNÜMÜZ · B2B MAĞAZA
                </span>
              </div>

              <div class="flex flex-col gap-gutter-sm">
                <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-primary text-balance" data-design-text-token="headline-lg">
                  BerberGo Store
                </h2>
                <p class="font-body text-body-md text-light-on-primary-container text-pretty" data-design-text-token="body-md">
                  Salonların profesyonel ürün tedarik ettiği Android mobil mağaza. Hızlı ürün keşfi, toplu sipariş yönetimi, stok takibi ve Premium üyeliğe özel kademeli fiyatlandırma altyapısı.
                </p>
              </div>

              <div class="grid grid-cols-3 gap-gutter-sm">
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Platform</span>
                  <span class="font-body text-label-lg text-light-on-primary">Android Store</span>
                </div>
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Fiyatlandırma</span>
                  <span class="font-body text-label-lg text-light-on-primary">Premium Özel</span>
                </div>
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Sipariş</span>
                  <span class="font-body text-label-lg text-light-on-primary">Toptan Tedarik</span>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="https://store.berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-moonpik-teal transition-colors duration-state-change hover:bg-moonpik-coral-soft">
                  <span data-design-text-token="label-lg">Siteyi Ziyaret Et</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">open_in_new</span>
                </a>
                <button type="button" data-mp-action="action-9" class="inline-flex items-center gap-gutter-xs rounded-full border border-light-on-primary/40 px-gutter-lg py-2.5 font-body text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-on-primary/10">
                  <span data-design-text-token="label-lg">Projeyi İncele</span>
                </button>
              </div>
            </div>

            <div class="lg:col-span-7">
              <div class="grid grid-cols-1 sm:grid-cols-12 gap-gutter-md items-center">
                <!-- Sol Katman: B2B Tedarik & Premium Baremi Kartı -->
                <div class="sm:col-span-6 order-2 sm:order-1 flex flex-col gap-gutter-sm rounded-xl border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-md text-light-on-surface">
                  <div class="flex items-center justify-between border-b border-light-outline-variant pb-2">
                    <span class="font-label text-label-sm text-moonpik-teal uppercase">B2B TEDARİK ALTYAPISI</span>
                    <span class="rounded-full bg-moonpik-coral-soft px-2.5 py-0.5 font-label text-label-sm text-moonpik-coral-dark">Esnafa Özel</span>
                  </div>
                  <img src="/studio/pazaryeri.webp" alt="BerberGo Store profesyonel bakım ürünleri" class="h-28 w-full rounded-lg object-cover" loading="lazy" decoding="async">
                  <div class="rounded-lg bg-moonpik-coral-soft p-2.5 border border-moonpik-coral/30">
                    <span class="font-label text-label-sm text-moonpik-coral-dark block">PREMİUM ÜYE BAREMİ</span>
                    <span class="font-body text-label-lg text-light-on-surface">Premium Üyelere Özel Fiyatlar</span>
                  </div>
                  <div class="flex items-center justify-between rounded-lg border border-light-outline-variant bg-light-surface p-2">
                    <span class="font-body text-body-sm text-light-on-surface">Aynı Gün Kargo &amp; E-Fatura</span>
                    <span class="font-label text-label-sm text-moonpik-teal tabular-nums">İlk Görüşme</span>
                  </div>
                </div>

                <!-- Sağ Katman: Gerçek BerberGo Store Ekran Görüntülü Akıllı Telefon -->
                <div class="sm:col-span-6 order-1 sm:order-2 relative flex justify-center py-1">
                  <div class="device-spotlight-halo pointer-events-none absolute -inset-3 rounded-full" aria-hidden="true"></div>
                  <div class="relative w-52 sm:w-56 rounded-xl border-4 border-light-on-surface bg-light-on-surface p-1.5">
                    <div class="overflow-hidden rounded-lg bg-light-surface-container-lowest">
                      <!-- Temiz Üst Telefon Durum Çubuğu -->
                      <div class="flex items-center justify-between bg-light-surface-container-lowest px-2.5 py-1 border-b border-light-outline-variant/40">
                        <span class="font-label text-label-sm text-light-on-surface tabular-nums">09:41</span>
                        <div class="h-2.5 w-12 rounded-full bg-light-on-surface" aria-hidden="true"></div>
                        <div class="flex items-center gap-0.5 text-light-on-surface">
                          <span class="material-symbols-outlined text-label-md" aria-hidden="true">signal_cellular_alt</span>
                          <span class="material-symbols-outlined text-label-md" aria-hidden="true">wifi</span>
                          <span class="material-symbols-outlined text-label-md" aria-hidden="true">battery_full</span>
                        </div>
                      </div>
                      <!-- Kırpılmış Gerçek BerberGo Store Ekran Görüntüsü -->
                      <div class="aspect-[9/18] w-full overflow-hidden bg-light-surface-container-lowest">
                        <img src="/studio/stitch/store-app.png" alt="BerberGo Store mobil mağaza ana sayfası" class="h-full w-full object-cover object-center" loading="lazy" decoding="async">
                      </div>
                      <!-- Temiz Alt Home Göstergesi -->
                      <div class="flex items-center justify-center bg-light-surface-container-lowest py-1">
                        <div class="h-1 w-16 rounded-full bg-light-on-surface/25" aria-hidden="true"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- PROJE 2: MoonPik Web Yönetim Sistemi (Çok Kiracılı SaaS Kontrol Kulesi) -->
          <div data-hero-panel="2" hidden class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center" @if (! $featureProjects->has('moonpik-panel')) data-project-excluded @endif>
            <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
              <div class="flex flex-wrap items-center gap-gutter-md">
                <div class="flex h-16 items-center justify-center rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest px-gutter-md py-2.5">
                  <img src="/studio/stitch/moonpik.svg" alt="MoonPik resmi logosu" class="h-full w-auto object-contain" loading="lazy" decoding="async">
                </div>
                <span class="rounded-full border border-light-on-primary/30 bg-light-on-primary/10 px-3 py-1 font-label text-label-sm text-light-on-primary-container" data-design-text-token="label-sm">
                  KENDİ ÜRÜNÜMÜZ · SAAS ALTYAPISI
                </span>
              </div>

              <div class="flex flex-col gap-gutter-sm">
                <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-primary text-balance" data-design-text-token="headline-lg">
                  MoonPik Web Yönetim Sistemi
                </h2>
                <p class="font-body text-body-md text-light-on-primary-container text-pretty" data-design-text-token="body-md">
                  Birden fazla kurumsal siteyi veya sektör portalını tek merkezden çalıştıran SaaS altyapısı. Merkezi teknik durum ve alan adı yönetimi; müşteri kendi panelinden sayfa ve içerik yönetir, kendi alan adıyla hızlıca yayına geçer.
                </p>
              </div>

              <div class="grid grid-cols-3 gap-gutter-sm">
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Mimari</span>
                  <span class="font-body text-label-lg text-light-on-primary">Çok Kiracılı</span>
                </div>
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Alan Adı</span>
                  <span class="font-body text-label-lg text-light-on-primary">Özel Domain</span>
                </div>
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Kurulum</span>
                  <span class="font-body text-label-lg text-light-on-primary">Sektör Paketi</span>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-gutter-sm">
                <button type="button" data-mp-action="action-10" class="inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-moonpik-teal transition-colors duration-state-change hover:bg-moonpik-coral-soft">
                  <span data-design-text-token="label-lg">Projeyi İncele</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
                </button>
              </div>
            </div>

            <div class="lg:col-span-7 relative">
              <div class="device-spotlight-halo pointer-events-none absolute -inset-4 rounded-xl" aria-hidden="true"></div>
              <div class="relative rounded-xl border-2 border-light-on-primary/30 bg-light-surface-container-lowest overflow-hidden text-light-on-surface">
                <!-- Tarayıcı Pencere Çerçevesi -->
                <div class="flex items-center justify-between border-b border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2">
                  <div class="flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-moonpik-coral"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-light-outline-variant"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-moonpik-teal"></span>
                  </div>
                  <div class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-3 py-0.5 font-label text-label-sm text-light-on-surface-variant">
                    kontrol.moonpik.com
                  </div>
                  <span class="rounded-full bg-light-secondary-container px-2.5 py-0.5 font-label text-label-sm text-light-on-secondary-container tabular-nums">18 Aktif Portal</span>
                </div>
                <div class="p-gutter-md">
                  <img src="/studio/crm.webp" alt="MoonPik Web çok kiracılı SaaS mimarisi" class="h-36 w-full rounded-lg object-cover mb-3" loading="lazy" decoding="async">
                  <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface p-2.5">
                      <p class="font-body text-body-sm font-semibold text-light-on-surface">adamdansakademi.com</p>
                      <span class="font-label text-label-sm text-light-on-surface-variant block mt-0.5">Dans Okulu · SSL Aktif</span>
                      <span class="mt-2 inline-block rounded-full bg-light-secondary-container px-2 py-0.5 font-label text-label-sm text-light-on-secondary-container tabular-nums">99.9%</span>
                    </div>
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface p-2.5">
                      <p class="font-body text-body-sm font-semibold text-light-on-surface">kentemlakportali.com</p>
                      <span class="font-label text-label-sm text-light-on-surface-variant block mt-0.5">Emlak · 142 İlan</span>
                      <span class="mt-2 inline-block rounded-full bg-light-secondary-container px-2 py-0.5 font-label text-label-sm text-light-on-secondary-container">Yayında</span>
                    </div>
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface p-2.5">
                      <p class="font-body text-body-sm font-semibold text-light-on-surface">kuzeyhaberajansi.com</p>
                      <span class="font-label text-label-sm text-light-on-surface-variant block mt-0.5">Haber · 6 Editör</span>
                      <span class="mt-2 inline-block rounded-full bg-moonpik-coral-soft px-2 py-0.5 font-label text-label-sm text-moonpik-coral-dark">Güncel</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- PROJE 3: İstanbul Erkek Berberleri Odası (Kurumsal Portal + Mobil Uygulama) -->
          <div data-hero-panel="3" hidden class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center" @if (! $featureProjects->has('istanbul-erkek-berberleri-odasi')) data-project-excluded @endif>
            <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
              <div class="flex flex-wrap items-center gap-gutter-md">
                <div class="flex h-16 items-center justify-center rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest px-gutter-md py-1.5">
                  <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İstanbul Erkek Berberleri Odası resmi logosu" class="h-full w-auto object-contain" loading="lazy" decoding="async">
                </div>
                <span class="rounded-full bg-moonpik-coral px-3 py-1 font-label text-label-sm text-light-on-primary" data-design-text-token="label-sm">
                  GELİŞTİRME AŞAMASINDA
                </span>
              </div>

              <div class="flex flex-col gap-gutter-sm">
                <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-primary text-balance" data-design-text-token="headline-lg">
                  İstanbul Erkek Berberleri Odası
                </h2>
                <p class="font-body text-body-md text-light-on-primary-container text-pretty" data-design-text-token="body-md">
                  Kurum için geliştirilen modern kurumsal web sitesi ve mobil uygulamalar. Kurumsal bilgiler, resmi duyurular ve doğrudan üyeye ulaşan dijital hizmetler tek ekosistemde toplanıyor.
                </p>
              </div>

              <div class="grid grid-cols-3 gap-gutter-sm">
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Web</span>
                  <span class="font-body text-label-lg text-light-on-primary">Kurumsal Portal</span>
                </div>
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">Mobil</span>
                  <span class="font-body text-label-lg text-light-on-primary">iOS &amp; Android</span>
                </div>
                <div class="rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-sm">
                  <span class="font-label text-label-sm text-light-on-primary-container block">İletişim</span>
                  <span class="font-body text-label-lg text-light-on-primary">Üye Duyuruları</span>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-gutter-sm">
                <button type="button" data-mp-action="action-11" class="inline-flex items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-moonpik-teal transition-colors duration-state-change hover:bg-moonpik-coral-soft">
                  <span data-design-text-token="label-lg">Projeyi İncele</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
                </button>
              </div>
            </div>

            <div class="lg:col-span-7 relative">
              <div class="device-spotlight-halo pointer-events-none absolute -inset-4 rounded-xl" aria-hidden="true"></div>
              <div class="relative rounded-xl border-2 border-light-on-primary/30 bg-light-surface-container-lowest overflow-hidden text-light-on-surface">
                <div class="flex items-center justify-between border-b border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2">
                  <div class="flex items-center gap-2">
                    <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İEBO" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
                    <span class="font-label text-label-sm text-moonpik-teal font-semibold">Kurumsal Portal &amp; Üye Uygulaması</span>
                  </div>
                  <span class="rounded-full bg-moonpik-coral-soft px-2.5 py-0.5 font-label text-label-sm text-moonpik-coral-dark">Geliştirme aşamasında</span>
                </div>
                <div class="p-gutter-md">
                  <img src="/studio/haber.webp" alt="İstanbul Erkek Berberleri Odası kurumsal portal" class="h-36 w-full rounded-lg object-cover mb-3" loading="lazy" decoding="async">
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface p-2.5">
                      <span class="font-label text-label-sm text-moonpik-coral-dark block">RESMİ DUYURULAR</span>
                      <p class="font-body text-body-sm font-semibold text-light-on-surface mt-0.5">Tarife, Mevzuat ve Eğitim Bildirimleri</p>
                    </div>
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface p-2.5">
                      <span class="font-label text-label-sm text-moonpik-teal block">DİJİTAL HİZMETLER</span>
                      <p class="font-body text-body-sm font-semibold text-light-on-surface mt-0.5">Üyeye Doğrudan Mobil Erişim</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
@endif
    </section>

    <!-- Hizmetlerimiz (9 Somut Hizmet ve Çıktı) -->
    @if ($sections->contains('services'))<section id="hizmetler" data-mp-id="hizmetler" class="border-t border-light-outline-variant bg-light-surface-container-low">
      <div class="mx-auto max-w-7xl px-page-margin py-section-lg">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg mb-section-sm">
          <div class="flex flex-col gap-gutter-sm max-w-2xl">
            <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">HİZMETLERİMİZ</span>
            <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
              İhtiyacınıza göre kurgulanan yazılım çözümleri.
            </h2>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty" data-design-text-token="body-md">
            Her hizmet doğrudan iş sonucuna odaklanır; ilgili örneği inceleyebilir veya doğrudan teklif formuna geçebilirsiniz.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
          <!-- 1 -->
          <article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change hover:border-moonpik-teal">
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="material-symbols-outlined text-headline-md text-moonpik-teal" aria-hidden="true">language</span>
                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">01</span>
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Kurumsal web siteleri ve portallar</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Yönetim panelli; sayfalar, duyurular ve referansların teknik bilgi gerekmeden kolayca düzenlenebildiği yapılar.
              </p>
            </div>
            <a href="{{ $sections->contains('cta') ? '#teklif-al' : '/iletisim' }}" data-mp-action="action-12" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
              <span data-design-text-token="label-lg">Teklif iste</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </a>
          </article>

          <!-- 2 -->
          <article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change hover:border-moonpik-teal">
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="material-symbols-outlined text-headline-md text-moonpik-teal" aria-hidden="true">smartphone</span>
                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">02</span>
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Mobil uygulamalar (Android &amp; iOS)</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Müşteri uygulamaları, online randevu, üyelik, anlık bildirim ve mobil alışveriş deneyimleri.
              </p>
            </div>
            <a href="{{ $showProjectLinks ? '#projeler' : '/projeler' }}" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
              <span data-design-text-token="label-lg">BerberGo örneğini gör</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </a>
          </article>

          <!-- 3 -->
          <article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change hover:border-moonpik-teal">
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="material-symbols-outlined text-headline-md text-moonpik-teal" aria-hidden="true">dashboard_customize</span>
                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">03</span>
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">CRM ve işletme yönetimi</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Müşteri kayıtları, ekip planlaması, randevu, görev takibi ve gelir-gider yönetimi tek panelde.
              </p>
            </div>
            <a href="{{ $sections->contains('cta') ? '#teklif-al' : '/iletisim' }}" data-mp-action="action-13" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
              <span data-design-text-token="label-lg">Teklif iste</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </a>
          </article>

          <!-- 4 -->
          <article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change hover:border-moonpik-teal">
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="material-symbols-outlined text-headline-md text-moonpik-teal" aria-hidden="true">storefront</span>
                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">04</span>
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">E-ticaret, pazaryeri ve ürün tedariki</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                BerberGo Store örneğinde katalog, sipariş ve üyeliğe özel fiyatlandırma aynı akışta yer alıyor.
              </p>
            </div>
            <a href="/projeler/berbergo-store" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
              <span data-design-text-token="label-lg">BerberGo Store&#39;u incele</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </a>
          </article>

          <!-- 5 -->
          <article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change hover:border-moonpik-teal">
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="material-symbols-outlined text-headline-md text-moonpik-teal" aria-hidden="true">hub</span>
                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">05</span>
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Çok kiracılı SaaS sistemleri</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Tek yazılım altyapısı üzerinden birden fazla işletmeye özel panel, alan adı ve rol yetkileri sunan sistemler.
              </p>
            </div>
            <a href="{{ $showProjectLinks ? '#projeler' : '/projeler' }}" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
              <span data-design-text-token="label-lg">MoonPik Web&#39;i gör</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </a>
          </article>

          <!-- 6 -->
          <article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change hover:border-moonpik-teal">
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="material-symbols-outlined text-headline-md text-moonpik-teal" aria-hidden="true">school</span>
                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">06</span>
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Eğitim platformları ve Akademi</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                BerberGo Akademi örneğinde eğitim içerikleri ve katılımcı yönetimi bir arada.
              </p>
            </div>
            <a href="{{ $sections->contains('cta') ? '#teklif-al' : '/iletisim' }}" data-mp-action="action-14" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
              <span data-design-text-token="label-lg">Teklif iste</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </a>
          </article>

          <!-- 7 -->
          <article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change hover:border-moonpik-teal">
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="material-symbols-outlined text-headline-md text-moonpik-teal" aria-hidden="true">newspaper</span>
                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">07</span>
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Haber ve içerik portalları</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Kategoriler, editör ve yazar yönetimi, planlı yayın akışı, duyurular ve hızlı içerik arama altyapısı.
              </p>
            </div>
            <a href="#sektorler" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
              <span data-design-text-token="label-lg">Sektör kurgusunu gör</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </a>
          </article>

          <!-- 8 -->
          <article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change hover:border-moonpik-teal">
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="material-symbols-outlined text-headline-md text-moonpik-teal" aria-hidden="true">sports_esports</span>
                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">08</span>
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Mobil oyunlar</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Oyun fikrinin tasarlanması, akıcı oynanış mekanikleri, özgün arayüz ve Android &amp; iOS mobil geliştirme.
              </p>
            </div>
            <a href="{{ $sections->contains('cta') ? '#teklif-al' : '/iletisim' }}" data-mp-action="action-15" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
              <span data-design-text-token="label-lg">Teklif iste</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </a>
          </article>

          <!-- 9 -->
          <article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-moonpik-teal bg-light-surface-container-lowest p-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="material-symbols-outlined text-headline-md text-moonpik-coral-dark" aria-hidden="true">neurology</span>
                <span class="rounded-full bg-moonpik-coral-soft px-2.5 py-0.5 font-label text-label-sm text-moonpik-coral-dark" data-design-text-token="label-sm">OTOMASYON</span>
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Yapay zekâ ve iş otomasyonu</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Belgelerden bilgi çıkarma, gelen talepleri sınıflandırma, içerik taslağı üretme ve tekrar eden işlerin otomasyonu.
              </p>
            </div>
            <a href="{{ $sections->contains('cta') ? '#teklif-al' : '/iletisim' }}" data-mp-action="action-16" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
              <span data-design-text-token="label-lg">Otomasyon teklifi iste</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </a>
          </article>
        </div>
      </div>
    </section>@endif

    <!-- Sektöre Göre Neler Kurulabilir? -->
    <section id="sektorler" data-mp-id="sektorler" class="mx-auto max-w-7xl px-page-margin py-section-lg">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg mb-section-sm">
        <div class="flex flex-col gap-gutter-sm max-w-2xl">
          <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">SEKTÖR SENARYOLARI</span>
          <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
            Sektöre göre neler kurulabilir?
          </h2>
        </div>
        <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty" data-design-text-token="body-md">
          Kendi sektörünüzü seçin; hangi modüllerin ve ekranların sizin için kurulabileceğini hemen görün.
        </p>
      </div>

      <!-- Etkileşimli Sektör Seçici Sekmeleri -->
      <div class="flex flex-wrap items-center gap-gutter-sm mb-gutter-lg" role="tablist" aria-label="Sektör senaryoları">
        <button type="button" role="tab" aria-selected="true" data-mp-action="action-17" data-sector-tab="0" class="inline-flex items-center gap-gutter-xs rounded-full border border-moonpik-teal bg-moonpik-teal px-gutter-md py-2 font-label text-label-md text-light-on-primary transition-colors duration-state-change">
          <span data-design-text-token="label-md">Dans okulu</span>
        </button>
        <button type="button" role="tab" aria-selected="false" data-mp-action="action-18" data-sector-tab="1" class="inline-flex items-center gap-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2 font-label text-label-md text-light-on-surface-variant hover:border-moonpik-teal hover:text-light-on-surface transition-colors duration-state-change">
          <span data-design-text-token="label-md">Emlak ofisi</span>
        </button>
        <button type="button" role="tab" aria-selected="false" data-mp-action="action-19" data-sector-tab="2" class="inline-flex items-center gap-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2 font-label text-label-md text-light-on-surface-variant hover:border-moonpik-teal hover:text-light-on-surface transition-colors duration-state-change">
          <span data-design-text-token="label-md">Haber kuruluşu</span>
        </button>
        <button type="button" role="tab" aria-selected="false" data-mp-action="action-20" data-sector-tab="3" class="inline-flex items-center gap-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2 font-label text-label-md text-light-on-surface-variant hover:border-moonpik-teal hover:text-light-on-surface transition-colors duration-state-change">
          <span data-design-text-token="label-md">Oda ve meslek kuruluşu</span>
        </button>
        <button type="button" role="tab" aria-selected="false" data-mp-action="action-21" data-sector-tab="4" class="inline-flex items-center gap-gutter-xs rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-2 font-label text-label-md text-light-on-surface-variant hover:border-moonpik-teal hover:text-light-on-surface transition-colors duration-state-change">
          <span data-design-text-token="label-md">Güzellik ve bakım işletmesi</span>
        </button>
      </div>

      <!-- Aktif Sektör Senaryo Kartı -->
      <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span id="sector-eyebrow" data-mp-id="sector-eyebrow" class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">SEKTÖR KURGUSU · DANS OKULU</span>
            <h3 id="sector-title" data-mp-id="sector-title" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface" data-design-text-token="headline-lg">
              Dans okulu için uçtan uca sınıf ve seans yönetimi
            </h3>
            <p id="sector-desc" data-mp-id="sector-desc" class="font-body text-body-lg text-light-on-surface-variant" data-design-text-token="body-lg">
              Ders programı, eğitmenler, sınıf kayıtları, paketler ve seans takibi tek yönetim panelinde toplanır; öğrenciler mobil veya web üzerinden kolayca ders ayırtır.
            </p>
            <div class="pt-gutter-xs">
              <a href="{{ $sections->contains('cta') ? '#teklif-al' : '/iletisim' }}" id="sector-cta" data-mp-id="sector-cta" data-mp-action="action-22" data-quote-topic="Dans okulu yazılımı" class="inline-flex items-center gap-gutter-sm rounded-full bg-moonpik-teal px-gutter-lg py-2.5 font-body text-label-lg text-light-on-primary hover:bg-light-primary">
                <span data-design-text-token="label-lg">Bu yapı için teklif iste</span>
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md" id="sector-modules" data-mp-id="sector-modules">
            <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md">
              <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">calendar_month</span>
              <p class="font-body text-label-lg text-light-on-surface mt-1">Ders Programı</p>
              <p class="font-body text-body-sm text-light-on-surface-variant mt-0.5">Haftalık salon ve grup takvimi</p>
            </div>
            <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md">
              <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">groups</span>
              <p class="font-body text-label-lg text-light-on-surface mt-1">Eğitmenler &amp; Kayıtlar</p>
              <p class="font-body text-body-sm text-light-on-surface-variant mt-0.5">Sınıf kontenjan ve yoklama</p>
            </div>
            <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md">
              <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">confirmation_number</span>
              <p class="font-body text-label-lg text-light-on-surface mt-1">Paket &amp; Seans</p>
              <p class="font-body text-body-sm text-light-on-surface-variant mt-0.5">Kalan ders hakkı ve yenileme</p>
            </div>
            <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md">
              <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">payments</span>
              <p class="font-body text-label-lg text-light-on-surface mt-1">Ödeme &amp; Rapor</p>
              <p class="font-body text-body-sm text-light-on-surface-variant mt-0.5">Üyelik ve eğitmen hak edişi</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Ürünlerimiz ve Referanslar -->
    @if ($sections->contains('references'))@if ($featureProjects->isNotEmpty())<section id="projeler" data-mp-id="projeler" class="border-y border-light-outline-variant bg-light-surface-container-low">
      <div class="mx-auto max-w-7xl px-page-margin py-section-lg">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg mb-section-sm">
          <div class="flex flex-col gap-gutter-sm max-w-2xl">
            <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">ÜRÜNLERİMİZ VE REFERANSLAR</span>
            <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
              Kendi geliştirdiğimiz ürünler ve kurum çalışmaları.
            </h2>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-md" data-design-text-token="body-md">
            Her proje kartını tıklayarak ihtiyacın, kurulan çözümün ve ilgili hizmetlerin detaylarını inceleyebilirsiniz.
          </p>
        </div>

        <!-- Kendi Ürünlerimiz -->
        <div class="mb-section-sm">
          <div class="flex items-center gap-gutter-sm mb-gutter-lg">
            <span class="h-2 w-2 rounded-sm bg-moonpik-teal" aria-hidden="true"></span>
            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Kendi Ürünlerimiz</h3>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            <!-- BerberGo Beauty -->
            @if ($featureProjects->has('berbergo-beauty'))
<article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl transition-colors duration-state-change hover:border-moonpik-teal">
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="font-label text-label-md text-moonpik-teal uppercase" data-design-text-token="label-md">KENDİ ÜRÜNÜMÜZ</span>
                  <span class="rounded-full bg-light-secondary-container px-2.5 py-0.5 font-label text-label-sm text-light-on-secondary-container" data-design-text-token="label-sm">Yayında</span>
                </div>
                <h4 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">{{ $featureProjects->get('berbergo-beauty')->title }}</h4>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                  Berber, kuaför, güzellik salonu, lazer epilasyon merkezi ve tırnak stüdyoları için randevu, paket, seans, ekip ve gelir-gider yönetimi. Keşfet, hikâye ve kampanya modülleriyle.
                </p>
              </div>
              <div class="flex items-center justify-between pt-gutter-md border-t border-light-outline-variant">
                <a href="https://berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
                  <span data-design-text-token="label-lg">Siteye git</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">open_in_new</span>
                </a>
                <button type="button" data-mp-action="action-8" class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-surface hover:text-moonpik-teal">
                  <span data-design-text-token="label-lg">Detayı incele</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
                </button>
              </div>
            </article>
@endif

            <!-- BerberGo Store -->
            @if ($featureProjects->has('berbergo-store'))
<article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl transition-colors duration-state-change hover:border-moonpik-teal">
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="font-label text-label-md text-moonpik-teal uppercase" data-design-text-token="label-md">KENDİ ÜRÜNÜMÜZ</span>
                  <span class="rounded-full bg-light-secondary-container px-2.5 py-0.5 font-label text-label-sm text-light-on-secondary-container" data-design-text-token="label-sm">Android</span>
                </div>
                <h4 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">{{ $featureProjects->get('berbergo-store')->title }}</h4>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                  Salonların profesyonel kozmetik ve ekipman tedarik ettiği Android mobil mağaza. Ürün keşfi, kolay sipariş ve Premium üyeliğe özel fiyatlandırma.
                </p>
              </div>
              <div class="flex items-center justify-between pt-gutter-md border-t border-light-outline-variant">
                <a href="https://store.berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
                  <span data-design-text-token="label-lg">Siteye git</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">open_in_new</span>
                </a>
                <button type="button" data-mp-action="action-9" class="inline-flex items-center gap-1 font-body text-label-lg text-light-on-surface hover:text-moonpik-teal">
                  <span data-design-text-token="label-lg">Detayı incele</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
                </button>
              </div>
            </article>
@endif

            <!-- MoonPik Web Yönetim Sistemi -->
            @if ($featureProjects->has('moonpik-panel'))
<article class="flex flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl transition-colors duration-state-change hover:border-moonpik-teal">
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <span class="font-label text-label-md text-moonpik-teal uppercase" data-design-text-token="label-md">KENDİ ÜRÜNÜMÜZ</span>
                  <span class="rounded-full bg-light-secondary-container px-2.5 py-0.5 font-label text-label-sm text-light-on-secondary-container" data-design-text-token="label-sm">SaaS</span>
                </div>
                <h4 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">{{ $featureProjects->get('moonpik-panel')->title }}</h4>
                <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                  Birden fazla kurumsal siteyi veya sektör portalını tek merkezden çalıştıran SaaS altyapısı. Alan adı, teknik takip ve müşteri yönetim paneli bir arada.
                </p>
              </div>
              <div class="flex items-center justify-end pt-gutter-md border-t border-light-outline-variant">
                <button type="button" data-mp-action="action-10" class="inline-flex items-center gap-1 font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
                  <span data-design-text-token="label-lg">Detayı incele</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
                </button>
              </div>
            </article>
@endif
          </div>
        </div>

        <!-- Yürütülen Kurum Çalışması -->
        <div>
          <div class="flex items-center gap-gutter-sm mb-gutter-lg">
            <span class="h-2 w-2 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
            <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Yürütülen Kurum Çalışması</h3>
          </div>

          @if ($featureProjects->has('istanbul-erkek-berberleri-odasi'))
<article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg transition-colors duration-state-change hover:border-moonpik-teal">
            <div class="flex flex-col gap-gutter-sm max-w-3xl">
              <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="font-label text-label-md text-light-on-surface-variant uppercase" data-design-text-token="label-md">KURUMSAL REFERANS</span>
                <span class="rounded-full bg-moonpik-coral-soft px-3 py-0.5 font-label text-label-sm text-moonpik-coral-dark" data-design-text-token="label-sm">Geliştirme aşamasında</span>
              </div>
              <h4 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">{{ $featureProjects->get('istanbul-erkek-berberleri-odasi')->title }}</h4>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Kurumsal web sitesi ve mobil uygulamalar kapsamında; kurumsal bilgiler, duyurular ve doğrudan üyeye ulaşan dijital hizmetler tek bir çatı altında geliştirilmektedir.
              </p>
            </div>
            <button type="button" data-mp-action="action-11" class="inline-flex shrink-0 items-center gap-gutter-xs rounded-full border border-moonpik-teal px-gutter-lg py-2.5 font-body text-label-lg text-moonpik-teal hover:bg-moonpik-teal hover:text-light-on-primary transition-colors duration-state-change self-start lg:self-auto">
              <span data-design-text-token="label-lg">Çalışma detayını gör</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </button>
          </article>
@endif
        </div>
      </div>
    </section>@endif@endif

    <!-- Nasıl Çalışıyoruz? (4 Adımlı Süreç) -->
    @if ($sections->contains('split_slider'))<section id="surec" data-mp-id="surec" class="mx-auto max-w-7xl px-page-margin py-section-lg">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg mb-section-sm">
        <div class="flex flex-col gap-gutter-sm max-w-2xl">
          <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">NASIL ÇALIŞIYORUZ?</span>
          <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
            Net, şeffaf ve sürdürülebilir 4 adımlı teslimat.
          </h2>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm border-t-2 border-moonpik-teal pt-gutter-md">
          <span class="font-label text-label-md text-moonpik-coral-dark tabular-nums" data-design-text-token="label-md">ADIM 01</span>
          <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">İş ihtiyacını birlikte netleştiririz</h3>
          <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
            Çözmek istediğiniz problemi, kullanıcı rollerini ve öncelikli hedefleri ilk görüşmede somutlaştırırız.
          </p>
        </div>

        <div class="flex flex-col gap-gutter-sm border-t-2 border-light-outline-variant pt-gutter-md">
          <span class="font-label text-label-md text-light-on-surface-variant tabular-nums" data-design-text-token="label-md">ADIM 02</span>
          <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Tasarımı prototipte gösteririz</h3>
          <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
            Kodlamaya geçmeden önce ekran akışlarını ve arayüz dilini etkileşimli prototip üzerinde birlikte onaylarız.
          </p>
        </div>

        <div class="flex flex-col gap-gutter-sm border-t-2 border-light-outline-variant pt-gutter-md">
          <span class="font-label text-label-md text-light-on-surface-variant tabular-nums" data-design-text-token="label-md">ADIM 03</span>
          <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Sistemi geliştirip test ederiz</h3>
          <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
            Web, mobil ve yönetim paneli katmanlarını güvenli, hızlı ve ölçeklenebilir şekilde geliştirip test ederiz.
          </p>
        </div>

        <div class="flex flex-col gap-gutter-sm border-t-2 border-light-outline-variant pt-gutter-md">
          <span class="font-label text-label-md text-light-on-surface-variant tabular-nums" data-design-text-token="label-md">ADIM 04</span>
          <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Yayına alır ve kullanım için teslim ederiz</h3>
          <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
            Canlıya aldıktan sonra kendi yönetim panelinizden içerik ve operasyonunuzu bağımsızca sürdürebilirsiniz.
          </p>
        </div>
      </div>
    </section>@endif

    <!-- Kapanış CTA & Satır İçi Proje Teklif Formu -->
    @if ($sections->contains('cta'))<section id="teklif-al" data-mp-id="teklif-al" class="mx-auto max-w-7xl px-page-margin pb-section-lg">
      <div class="cta-luminous-band rounded-xl p-gutter-xl lg:p-section-sm text-light-on-primary">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <!-- Sol: Başlık ve Açıklama -->
          <div class="lg:col-span-5 flex flex-col gap-gutter-md">
            <div class="inline-flex items-center gap-gutter-sm">
              <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
              <span class="font-label text-label-md text-light-on-primary-container uppercase" data-design-text-token="label-md">PROJE TEKLİF FORMU</span>
            </div>
            <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-primary text-balance" data-design-text-token="display-md">
              Aklınızdaki projeyi birlikte netleştirelim.
            </h2>
            <p class="font-body text-body-lg text-light-on-primary-container text-pretty" data-design-text-token="body-lg">
              İşinizi, çözmek istediğiniz problemi ve hangi örneğin size yakın geldiğini paylaşın. Size uygun yapıyı birlikte belirleyelim.
            </p>
          </div>

          <!-- Sağ: Temiz Satır İçi Teklif Formu -->
          <form method="post" action="{{ route('contact.store') }}" id="inline-quote-form" data-mp-id="inline-quote-form" class="lg:col-span-7 rounded-xl bg-light-surface-container-lowest p-gutter-xl text-light-on-surface flex flex-col gap-gutter-md">
@csrf
<input type="hidden" name="_studio_quote" value="1">
@include('studio.stitch.form-feedback')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Ad</span>
                <input name="name" type="text" required placeholder="Adınız Soyadınız" class="rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-moonpik-teal focus:ring-moonpik-teal" value="{{ old('name') }}">
              </label>
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Firma</span>
                <input name="company" type="text" required placeholder="Firma veya Kurum Adı" class="rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-moonpik-teal focus:ring-moonpik-teal" value="{{ old('company') }}">
              </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">E-posta</span>
                <input name="email" type="email" required placeholder="E-posta adresiniz" class="rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-moonpik-teal focus:ring-moonpik-teal" value="{{ old('email') }}">
              </label>
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">İlgilenilen çözüm</span>
                <select name="subject" id="quote-solution-select" data-mp-id="quote-solution-select" class="rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-moonpik-teal focus:ring-moonpik-teal">
                  <option value="Kurumsal web sitesi ve portal">Kurumsal web sitesi ve portal</option>
                  <option value="Mobil uygulama (Android &amp; iOS)">Mobil uygulama (Android &amp; iOS)</option>
                  <option value="CRM ve işletme yönetimi">CRM ve işletme yönetimi</option>
                  <option value="E-ticaret, pazaryeri ve ürün tedariki">E-ticaret, pazaryeri ve ürün tedariki</option>
                  <option value="Çok kiracılı SaaS sistemi">Çok kiracılı SaaS sistemi</option>
                  <option value="Eğitim platformu ve Akademi">Eğitim platformu ve Akademi</option>
                  <option value="Haber ve içerik portalı">Haber ve içerik portalı</option>
                  <option value="Mobil oyun geliştirme">Mobil oyun geliştirme</option>
                  <option value="Yapay zekâ ve iş otomasyonu">Yapay zekâ ve iş otomasyonu</option>
                  <option value="Dans okulu yazılımı">Dans okulu yazılımı</option>
                  <option value="Emlak ofisi portalı">Emlak ofisi portalı</option>
                </select>
              </label>
            </div>

            <label class="flex flex-col gap-gutter-xs">
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Kısa proje özeti</span>
              <textarea name="message" maxlength="5000" rows="3" required placeholder="İşinizi, çözmek istediğiniz problemi ve size yakın gelen örneği kısaca paylaşın..." class="rounded border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-moonpik-teal focus:ring-moonpik-teal">{{ old('message') }}</textarea>
            </label>

            <div id="inline-quote-success" data-mp-id="inline-quote-success" hidden class="rounded border border-moonpik-teal bg-light-secondary-container p-gutter-md font-body text-body-md text-light-on-secondary-container">
              Talebiniz alındı. MoonPik Teknoloji ekibimiz en kısa sürede sizinle iletişime geçecektir.
            </div>

            <div class="flex items-center justify-end pt-gutter-xs">
              <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-moonpik-teal px-gutter-xl py-3 font-body text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary">
                <span data-design-text-token="label-lg">Teklif İste</span>
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
              </button>
            </div>

</form>
        </div>
      </div>
    </section>@endif
  </main>

  <!-- Alt Bilgi (Footer) -->
  <footer class="border-t border-light-outline-variant bg-light-surface-container-low">
    <div class="mx-auto max-w-7xl px-page-margin py-section-sm">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-section-sm border-b border-light-outline-variant">
        <div class="md:col-span-5 flex flex-col gap-gutter-md">
          <img src="/studio/stitch/moonpik.svg" alt="MoonPik Teknoloji" class="h-10 w-auto self-start" loading="lazy" decoding="async">
          <p class="font-body text-body-md text-light-on-surface-variant max-w-sm" data-design-text-token="body-md">
            Kendi SaaS ve mobil ürünlerini üreten, kurumlara ve işletmelere özel yazılım sistemleri geliştiren teknoloji şirketi.
          </p>
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md text-light-on-surface uppercase" data-design-text-token="label-md">Gezinme</span>
          <a href="{{ $showProjectLinks ? '#projeler' : '/projeler' }}" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Projeler</a>
          <a href="{{ $sections->contains('services') ? '#hizmetler' : '/hizmetler' }}" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Hizmetler</a>
          <a href="#sektorler" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Sektörler</a>
          <a href="/hakkimizda" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Hakkımızda</a>
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md text-light-on-surface uppercase" data-design-text-token="label-md">Ürünler</span>
          <a href="https://berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">BerberGo Beauty</a>
          <a href="https://store.berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">BerberGo Store</a>
          <a href="{{ $showProjectLinks ? '#projeler' : '/projeler' }}" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">MoonPik Web</a>
        </div>

        @include('studio.stitch.footer-contact', ['wideFooter' => true])
      </div>

      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md pt-gutter-lg">
        <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">© {{ now()->year }} MoonPik Teknoloji. Tüm hakları saklıdır.</span>
        <a href="#top" class="font-body text-body-sm text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-sm">Yukarı Dön</a>
      </div>
    </div>
  </footer>

  <!-- Proje Detayı Detay Modalı (Genişletilebilir İç Sayfa Önizlemesi) -->
  <dialog id="case-detail-modal" data-mp-id="case-detail-modal" aria-labelledby="case-modal-title" class="w-full max-w-2xl rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-0 text-light-on-surface backdrop:bg-light-on-surface/50">
    <header class="flex items-start justify-between gap-gutter-md border-b border-light-outline-variant px-gutter-xl py-gutter-lg">
      <div class="flex flex-col gap-gutter-xs">
        <span id="case-modal-badge" data-mp-id="case-modal-badge" class="font-label text-label-sm text-moonpik-coral-dark uppercase" data-design-text-token="label-sm">PROJE DETAYI</span>
        <h2 id="case-modal-title" data-mp-id="case-modal-title" class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Proje Başlığı</h2>
      </div>
      <button type="button" data-mp-action="action-23" aria-label="Kapat" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface hover:border-moonpik-teal">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <div class="flex flex-col gap-gutter-md px-gutter-xl py-gutter-lg">
      <div>
        <span class="font-label text-label-md text-moonpik-teal uppercase" data-design-text-token="label-md">İHTİYAÇ</span>
        <p id="case-modal-need" data-mp-id="case-modal-need" class="font-body text-body-md text-light-on-surface-variant mt-1" data-design-text-token="body-md"></p>
      </div>
      <div>
        <span class="font-label text-label-md text-moonpik-teal uppercase" data-design-text-token="label-md">KURULAN ÇÖZÜM</span>
        <p id="case-modal-solution" data-mp-id="case-modal-solution" class="font-body text-body-md text-light-on-surface-variant mt-1" data-design-text-token="body-md"></p>
      </div>
      <div>
        <span class="font-label text-label-md text-moonpik-teal uppercase" data-design-text-token="label-md">İLGİLİ HİZMETLER</span>
        <p id="case-modal-services" data-mp-id="case-modal-services" class="font-body text-body-md text-light-on-surface mt-1" data-design-text-token="body-md"></p>
      </div>
    </div>
    <footer class="flex items-center justify-end gap-gutter-sm border-t border-light-outline-variant bg-light-surface-container-low px-gutter-xl py-gutter-md">
      <button type="button" data-mp-action="action-23" class="inline-flex items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-gutter-lg py-2 font-body text-label-lg text-light-on-surface hover:border-moonpik-teal">
        <span data-design-text-token="label-lg">Kapat</span>
      </button>
      <a href="{{ $sections->contains('cta') ? '#teklif-al' : '/iletisim' }}" data-mp-action="action-23" class="inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-2 font-body text-label-lg text-light-on-primary hover:bg-light-primary">
        <span data-design-text-token="label-lg">Benzer Proje İçin Teklif Al</span>
      </a>
    </footer>
  <a class="mx-gutter-lg mb-gutter-lg inline-flex rounded-full bg-moonpik-teal px-gutter-lg py-2 text-light-on-primary" href="/projeler" data-mp-case-detail>Proje sayfasını aç</a>
</dialog>

  <!-- Mobil Gezinme Çekmecesi -->
  <dialog id="mobile-nav-drawer" data-mp-id="mobile-nav-drawer" aria-labelledby="mobile-nav-title" class="m-0 ml-auto h-full max-h-none w-80 max-w-full border-l border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl text-light-on-surface backdrop:bg-light-on-surface/50">
    <header class="flex items-center justify-between pb-gutter-lg border-b border-light-outline-variant">
      <h2 id="mobile-nav-title" data-mp-id="mobile-nav-title" class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Menü</h2>
      <button type="button" data-mp-action="action-24" aria-label="Menüyü kapat" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav class="flex flex-col gap-gutter-md py-gutter-lg">
      <a href="{{ $showProjectLinks ? '#projeler' : '/projeler' }}" data-mp-action="action-24" class="font-body text-headline-sm text-light-on-surface">Projeler</a>
      <a href="{{ $sections->contains('services') ? '#hizmetler' : '/hizmetler' }}" data-mp-action="action-24" class="font-body text-headline-sm text-light-on-surface">Hizmetler</a>
      <a href="#sektorler" data-mp-action="action-24" class="font-body text-headline-sm text-light-on-surface">Sektörler</a>
      <a href="/hakkimizda" data-mp-action="action-24" class="font-body text-headline-sm text-light-on-surface">Hakkımızda</a>
      <a href="/iletisim" class="font-body text-headline-sm text-light-on-surface">İletişim</a>
      <a href="{{ $sections->contains('cta') ? '#teklif-al' : '/iletisim' }}" data-mp-action="action-24" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span data-design-text-token="label-lg">Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
