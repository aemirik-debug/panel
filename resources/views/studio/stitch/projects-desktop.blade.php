<!-- Üst Gezinme Çubuğu (Ana Sayfa ve Hizmet Detay ile Birebir Uyumlu) -->
  <header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-gutter-sm sm:gap-gutter-lg px-gutter-md sm:px-page-margin py-gutter-md">
      <a href="/" class="flex min-w-0 shrink items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-moonpik-coral rounded" aria-label="MoonPik Teknoloji Ana Sayfa">
        <img src="{{ $logo ?? '/studio/stitch/moonpik.svg' }}" alt="MoonPik Teknoloji" class="h-6 sm:h-9 w-auto" loading="lazy" decoding="async">
      </a>

      <nav aria-label="Ana menü" class="hidden md:flex items-center gap-gutter-xl">
        <a href="#vaka-vitrini" aria-current="page" class="font-body text-label-lg text-moonpik-teal border-b-2 border-moonpik-coral pb-0.5 whitespace-nowrap">
          <span data-design-text-token="label-lg">Projeler</span>
        </a>
        <a href="/hizmetler" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Hizmetler</span>
        </a>
        <a href="/sektorler" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Sektörler</span>
        </a>
        <a href="/#surec" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Süreç</span>
        </a>
        <a href="/iletisim" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Teklif Al</span>
        </a>
      </nav>

      <div class="flex shrink-0 items-center gap-gutter-xs sm:gap-gutter-sm">
        <!-- COMPONENT: button-with-icon -->
        <a href="/iletisim" class="inline-flex items-center justify-center gap-gutter-xs sm:gap-gutter-sm rounded-full bg-moonpik-teal px-3.5 py-2 sm:px-gutter-lg sm:py-2.5 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-moonpik-coral focus-visible:ring-offset-2 whitespace-nowrap">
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

    <!-- Sayfa Başlığı & Breadcrumb -->
    <section class="mx-auto max-w-7xl px-page-margin pt-section-sm pb-section-sm">
      <nav aria-label="Sayfa yolu" class="flex items-center gap-gutter-xs mb-gutter-lg font-label text-label-md text-light-on-surface-variant">
        <a href="/" class="hover:text-moonpik-teal">Ana Sayfa</a>
        <span aria-hidden="true">/</span>
        <span class="text-moonpik-teal">Projeler ve Ürün İncelemeleri</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
          <div class="inline-flex items-center gap-gutter-sm">
            <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
            <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">
              PROJE İNCELEMELERİ
            </span>
          </div>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">
            Ürettiğimiz sistemler, ölçülebilir sonuçlar.
          </h1>
          <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty" data-design-text-token="body-lg">
            Kendi geliştirdiğimiz SaaS ve mobil ürünlerden meslek odaları ile işletmelere özel kurduğumuz yazılım altyapılarına kadar, her projenin problemini, mimarisini ve gerçek kullanım çıktısını inceliyoruz.
          </p>
        </div>

        <div class="lg:col-span-4 rounded-xl border border-light-outline-variant bg-light-surface-container-low p-gutter-lg flex flex-col gap-gutter-sm">
          <span class="font-label text-label-sm text-light-on-surface-variant uppercase" data-design-text-token="label-sm">PORTFÖY YAPISI</span>
          <p class="font-body text-body-sm text-light-on-surface text-pretty" data-design-text-token="body-sm">
            3 aktif kendi ürünümüz (BerberGo Beauty, BerberGo Store, MoonPik Web) ve devam eden kurumsal dönüşüm projemizle canlı operasyon deneyimi.
          </p>
        </div>
      </div>
    </section>

    <!-- Etkileşimli Proje İnceleme Vitrini -->
    @if ($featureProjects->keys()->intersect(array_keys(\App\Support\MoonPikStudio::PROJECTS))->isNotEmpty())
<section id="vaka-vitrini" data-mp-id="vaka-vitrini" class="mx-auto max-w-7xl px-page-margin pb-section-md">
      <div class="mx-auto max-w-6xl rounded-xl border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden">
        <!-- Proje Seçim Sekmeleri (Orijinal Logolu) -->
        <div role="tablist" aria-label="Proje incelemeleri" class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-light-outline-variant border-b border-light-outline-variant bg-light-surface-container-low">
          @if ($featureProjects->has('berbergo-beauty'))
<button type="button" role="tab" aria-selected="true" id="case-tab-0" data-mp-id="case-tab-0" data-mp-action="action-2" class="case-tab flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-moonpik-coral bg-light-surface-container-lowest transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-moonpik-coral-dark uppercase tabular-nums" data-design-text-token="label-sm">01 · MOBİL &amp; CRM</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">BerberGo Beauty</span>
            </div>
          </button>
@endif

          @if ($featureProjects->has('berbergo-store'))
<button type="button" role="tab" aria-selected="false" id="case-tab-1" data-mp-id="case-tab-1" data-mp-action="action-3" class="case-tab flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/stitch/berbergo-store-logo.png" alt="BerberGo Store logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant uppercase tabular-nums" data-design-text-token="label-sm">02 · B2B MAĞAZA</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">BerberGo Store</span>
            </div>
          </button>
@endif

          @if ($featureProjects->has('moonpik-panel'))
<button type="button" role="tab" aria-selected="false" id="case-tab-2" data-mp-id="case-tab-2" data-mp-action="action-4" class="case-tab flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant uppercase tabular-nums" data-design-text-token="label-sm">03 · SAAS SİSTEMİ</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">MoonPik Web</span>
            </div>
          </button>
@endif

          @if ($featureProjects->has('istanbul-erkek-berberleri-odasi'))
<button type="button" role="tab" aria-selected="false" id="case-tab-3" data-mp-id="case-tab-3" data-mp-action="action-5" class="case-tab flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İstanbul Erkek Berberleri Odası logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant uppercase tabular-nums" data-design-text-token="label-sm">04 · KURUMSAL</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">İst. Berberler Odası</span>
            </div>
          </button>
@endif
        </div>

        <!-- Aydınlık Vurgulu Koyu Petrol Proje Sahnesi -->
        <div class="hero-luminous-stage overflow-hidden p-gutter-md sm:p-gutter-lg lg:p-gutter-xl text-light-on-primary">
          <div class="hero-grid-overlay pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>

          <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
            <!-- Sol: Proje Özeti ve Metrikler -->
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
              <div class="flex flex-wrap items-center gap-gutter-md">
                <div class="flex h-14 items-center justify-center rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest px-gutter-md py-1.5">
                  <img id="case-logo-plaque" data-mp-id="case-logo-plaque" src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty resmi logosu" class="h-full w-auto object-contain" loading="lazy" decoding="async">
                </div>
                <span id="case-badge" data-mp-id="case-badge" class="inline-flex items-center rounded-full border border-light-on-primary/25 bg-light-on-primary/10 px-gutter-md py-1 font-label text-label-sm text-light-on-primary-container uppercase">
                  KENDİ ÜRÜNÜMÜZ · MOBİL &amp; SALON CRM
                </span>
                <span id="case-status" data-mp-id="case-status" hidden class="inline-flex items-center gap-1.5 rounded-full bg-moonpik-coral-soft px-gutter-md py-1 font-label text-label-sm text-moonpik-coral-dark">
                  <span class="h-2 w-2 rounded-full bg-moonpik-coral-dark" aria-hidden="true"></span>
                  Geliştirme aşamasında
                </span>
              </div>

              <div class="flex flex-col gap-gutter-sm">
                <h2 id="case-title" data-mp-id="case-title" class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-primary text-balance" data-design-text-token="headline-lg">
                  BerberGo Beauty: Salon Operasyonu ve Keşfet Ekosistemi
                </h2>
                <p id="case-summary" data-mp-id="case-summary" class="font-body text-body-md text-light-on-primary-container text-pretty" data-design-text-token="body-md">
                  Berber, kuaför, güzellik salonu, lazer epilasyon merkezi ve tırnak stüdyoları için geliştirilen uçtan uca platform. Randevu, müşteri kartı, paket ve kalan seans takibi, ekip yönetimi ve gelir-gider tek panelde toplanırken müşteriler Keşfet vitriniyle yeni salonları bulur.
                </p>
              </div>

              <!-- 3'lü Proje Metriği -->
              <div id="case-metrics" data-mp-id="case-metrics" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-md">
                <div class="flex flex-col gap-1">
                  <span class="font-display text-headline-sm text-light-on-primary tabular-nums" data-design-text-token="headline-sm">Tek Panel</span>
                  <span class="font-body text-body-sm text-light-on-primary-container" data-design-text-token="body-sm">Randevu &amp; Seans</span>
                </div>
                <div class="flex flex-col gap-1 border-t sm:border-t-0 sm:border-l border-light-on-primary/15 pt-gutter-sm sm:pt-0 sm:pl-gutter-md">
                  <span class="font-display text-headline-sm text-light-on-primary tabular-nums" data-design-text-token="headline-sm">iOS &amp; Android</span>
                  <span class="font-body text-body-sm text-light-on-primary-container" data-design-text-token="body-sm">Çift Uygulama</span>
                </div>
                <div class="flex flex-col gap-1 border-t sm:border-t-0 sm:border-l border-light-on-primary/15 pt-gutter-sm sm:pt-0 sm:pl-gutter-md">
                  <span class="font-display text-headline-sm text-light-on-primary tabular-nums" data-design-text-token="headline-sm">Akademi</span>
                  <span class="font-body text-body-sm text-light-on-primary-container" data-design-text-token="body-sm">Entegre Eğitim</span>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-gutter-md">
                <a id="case-external-link" data-mp-id="case-external-link" href="https://berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-moonpik-teal transition-colors duration-state-change hover:bg-moonpik-coral-soft">
                  <span data-design-text-token="label-lg">Ürünü web’de incele</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">open_in_new</span>
                </a>
                <a href="/iletisim" class="inline-flex items-center gap-gutter-sm rounded-full border border-light-on-primary/35 px-gutter-lg py-2.5 font-body text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-on-primary/10">
                  <span data-design-text-token="label-lg">Benzer proje talep et</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
                </a>
              </div>
            </div>

            <!-- Sağ: Dinamik Cihaz / Arayüz Vitrini -->
            <div class="lg:col-span-6 flex justify-center">
              <div id="case-mockup" data-mp-id="case-mockup" class="w-full flex justify-center">
                <!-- Varsayılan: Gerçek BerberGo Beauty Ekran Görüntülü Akıllı Telefon -->
                <div class="relative flex justify-center py-1">
                  <div class="device-spotlight-halo pointer-events-none absolute -inset-3 rounded-full" aria-hidden="true"></div>
                  <div class="relative w-52 sm:w-56 rounded-xl border-4 border-light-on-surface bg-light-on-surface p-1.5">
                    <div class="overflow-hidden rounded-lg bg-light-surface-container-lowest">
                      <div class="flex items-center justify-between bg-light-surface-container-lowest px-2.5 py-1 border-b border-light-outline-variant/40">
                        <span class="font-label text-label-sm text-light-on-surface tabular-nums">09:41</span>
                        <div class="h-2.5 w-12 rounded-full bg-light-on-surface" aria-hidden="true"></div>
                        <div class="flex items-center gap-0.5 text-light-on-surface">
                          <span class="material-symbols-outlined text-label-md" aria-hidden="true">signal_cellular_alt</span>
                          <span class="material-symbols-outlined text-label-md" aria-hidden="true">wifi</span>
                          <span class="material-symbols-outlined text-label-md" aria-hidden="true">battery_full</span>
                        </div>
                      </div>
                      <div class="aspect-[9/18] w-full overflow-hidden bg-light-surface-container-lowest">
                        <img src="/studio/stitch/beauty-app.png" alt="BerberGo Beauty İşletme Paneli mobil uygulama ekranı" class="h-full w-full object-cover object-center" loading="lazy" decoding="async">
                      </div>
                      <div class="flex items-center justify-center bg-light-surface-container-lowest py-1">
                        <div class="h-1 w-16 rounded-full bg-light-on-surface/25" aria-hidden="true"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Problem · Çözüm · Çıktı 3'lü Analiz Kartları -->
          <div id="case-pillars" data-mp-id="case-pillars" class="relative z-10 mt-gutter-lg grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
            <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
              <span class="font-label text-label-sm text-moonpik-coral-dark uppercase" data-design-text-token="label-sm">01 · İŞ PROBLEMİ</span>
              <h3 class="mt-1 font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Dağınık Takip ve Müşteri Kaybı</h3>
              <p class="mt-1 font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">
                Salonlar randevuları defterden, paket ve kalan seansları ayrı tablolardan takip ederken yeni müşteri keşfi için ek reklam bütçesi harcıyordu.
              </p>
            </div>

            <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
              <span class="font-label text-label-sm text-moonpik-coral-dark uppercase" data-design-text-token="label-sm">02 · GELİŞTİRİLEN ÇÖZÜM</span>
              <h3 class="mt-1 font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">CRM + Keşfet + Hikâye Akışı</h3>
              <p class="mt-1 font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">
                Randevu, seans, ekip ve kasa yönetimini tek işletme paneline; hikâye paylaşımı, kampanya ve konum bazlı keşfi müşteri uygulamasına bağladık.
              </p>
            </div>

            <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
              <span class="font-label text-label-sm text-moonpik-coral-dark uppercase" data-design-text-token="label-sm">03 · ÖLÇÜLEBİLİR SONUÇ</span>
              <h3 class="mt-1 font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Sürekli Doluluk ve Gelir Şeffaflığı</h3>
              <p class="mt-1 font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">
                Seans unutmaları azaldı, salonlar kendi kampanya hikâyeleriyle doğrudan randevu topladı ve günlük kâr-zarar anlık izlenebilir hale geldi.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
@endif

    <!-- Tüm Projeler ve Referans Karşılaştırması -->
    <section id="tum-projeler" data-mp-id="tum-projeler" class="border-y border-light-outline-variant bg-light-surface-container-low py-section-md">
      <div class="mx-auto max-w-7xl px-page-margin">
        <div class="flex flex-col gap-gutter-sm mb-section-sm max-w-2xl">
          <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">PROJE ENVANTERİ</span>
          <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
            Kendi ürünlerimiz ve kurumsal teslimatlar.
          </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
          <!-- Kart 1: BerberGo Beauty -->
          @if ($featureProjects->has('berbergo-beauty'))
<article class="flex h-full flex-col justify-between gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
            <div class="flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <div class="flex h-10 w-12 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface p-1">
                    <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
                  </div>
                  <span class="rounded-full bg-light-secondary-container px-gutter-md py-1 font-label text-label-sm text-light-on-secondary-container">Kendi Ürünümüz</span>
                </div>
                <span class="font-label text-label-sm text-light-on-surface-variant">iOS · Android · Web</span>
              </div>
              <h3 class="font-display text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">{{ $featureProjects->get('berbergo-beauty')->title }}</h3>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                Berber, kuaför, güzellik salonu, lazer ve tırnak stüdyoları için randevu, paket/seans takibi, ekip ve gelir-gider yönetimi ile müşteri Keşfet ekosistemi.
              </p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
              <button type="button" data-mp-action="action-6" class="font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
                <span data-design-text-token="label-lg">Projeyi incele</span>
              </button>
              <a href="https://berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-label text-label-md text-light-on-surface-variant hover:text-moonpik-teal">
                <span>berbergobeauty.com</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">open_in_new</span>
              </a>
            </div>
          </article>
@endif

          <!-- Kart 2: BerberGo Store -->
          @if ($featureProjects->has('berbergo-store'))
<article class="flex h-full flex-col justify-between gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
            <div class="flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <div class="flex h-10 w-12 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface p-1">
                    <img src="/studio/stitch/berbergo-store-logo.png" alt="BerberGo Store logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
                  </div>
                  <span class="rounded-full bg-light-secondary-container px-gutter-md py-1 font-label text-label-sm text-light-on-secondary-container">Kendi Ürünümüz</span>
                </div>
                <span class="font-label text-label-sm text-light-on-surface-variant">Android Store · B2B</span>
              </div>
              <h3 class="font-display text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">{{ $featureProjects->get('berbergo-store')->title }}</h3>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                Salonların profesyonel ürün tedarik ettiği mobil mağaza. Ürün keşfi, hızlı sepet ve Premium üyeliğe özel kademeli fiyatlandırma altyapısı.
              </p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
              <button type="button" data-mp-action="action-7" class="font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
                <span data-design-text-token="label-lg">Projeyi incele</span>
              </button>
              <a href="https://store.berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-label text-label-md text-light-on-surface-variant hover:text-moonpik-teal">
                <span>store.berbergo.com</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">open_in_new</span>
              </a>
            </div>
          </article>
@endif

          <!-- Kart 3: MoonPik Web Yönetim Sistemi -->
          @if ($featureProjects->has('moonpik-panel'))
<article class="flex h-full flex-col justify-between gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
            <div class="flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <div class="flex h-10 w-12 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface p-1">
                    <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
                  </div>
                  <span class="rounded-full bg-light-secondary-container px-gutter-md py-1 font-label text-label-sm text-light-on-secondary-container">Kendi Ürünümüz</span>
                </div>
                <span class="font-label text-label-sm text-light-on-surface-variant">Çok Kiracılı SaaS</span>
              </div>
              <h3 class="font-display text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">{{ $featureProjects->get('moonpik-panel')->title }}</h3>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                Birden fazla kurumsal siteyi ve sektör portalını tek merkezden çalıştıran, her müşteriye kendi alan adı ve izole yönetim paneli sunan SaaS altyapısı.
              </p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
              <button type="button" data-mp-action="action-8" class="font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
                <span data-design-text-token="label-lg">Projeyi incele</span>
              </button>
              <span class="font-label text-label-md text-light-on-surface-variant">Merkezi SaaS Çekirdeği</span>
            </div>
          </article>
@endif

          <!-- Kart 4: İstanbul Erkek Berberleri Odası -->
          @if ($featureProjects->has('istanbul-erkek-berberleri-odasi'))
<article class="flex h-full flex-col justify-between gap-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
            <div class="flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <div class="flex h-10 w-12 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface p-1">
                    <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İstanbul Erkek Berberleri Odası logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
                  </div>
                  <span class="inline-flex items-center gap-1.5 rounded-full bg-moonpik-coral-soft px-gutter-md py-1 font-label text-label-sm text-moonpik-coral-dark">
                    <span class="h-1.5 w-1.5 rounded-full bg-moonpik-coral-dark" aria-hidden="true"></span>
                    Geliştirme aşamasında
                  </span>
                </div>
                <span class="font-label text-label-sm text-light-on-surface-variant">Kurumsal Portal &amp; Mobil</span>
              </div>
              <h3 class="font-display text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">{{ $featureProjects->get('istanbul-erkek-berberleri-odasi')->title }}</h3>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                Kurumsal bilgiler, oda duyuruları ve üyelere doğrudan ulaşan dijital hizmetler için geliştirilen yeni nesil kurumsal web sitesi ve mobil uygulamalar.
              </p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-md border-t border-light-outline-variant">
              <button type="button" data-mp-action="action-9" class="font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">
                <span data-design-text-token="label-lg">Projeyi incele</span>
              </button>
              <span class="font-label text-label-md text-light-on-surface-variant">Kurumsal Referans</span>
            </div>
          </article>
@endif
        </div>
      </div>
    </section>

    <!-- Ekosistem Entegrasyonu -->
    <section class="mx-auto max-w-7xl px-page-margin py-section-md">
      <div class="flex flex-col gap-gutter-sm mb-section-sm max-w-2xl">
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">EKOSİSTEM GÜCÜ</span>
        <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
          Birbirini besleyen modüler yapı.
        </h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
        <div class="flex flex-col gap-gutter-sm rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
          <span class="font-label text-label-sm text-moonpik-coral-dark uppercase" data-design-text-token="label-sm">BERBERGO AKADEMİ</span>
          <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Eğitim ve Gelişim Entegrasyonu</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">
            BerberGo ekosistemine entegre eğitim platformu ile sektör profesyonelleri ders akışlarına ve sertifika süreçlerine aynı hesaptan erişir.
          </p>
        </div>

        <div class="flex flex-col gap-gutter-sm rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
          <span class="font-label text-label-sm text-moonpik-coral-dark uppercase" data-design-text-token="label-sm">HIZLI KURULUM</span>
          <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Sektöre Özel Hazır Paketler</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">
            Dans okulu, emlak ofisi, haber kuruluşu ve meslek odaları için kanıtlanmış MoonPik Web modülleriyle projenize uygun yayın planı.
          </p>
        </div>

        <div class="flex flex-col gap-gutter-sm rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
          <span class="font-label text-label-sm text-moonpik-coral-dark uppercase" data-design-text-token="label-sm">TEK ÇEKİRDEK</span>
          <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Sürekli Güncellenen Altyapı</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">
            Kendi SaaS ürünlerimizde test ettiğimiz performans, güvenlik ve arayüz iyileştirmelerini özel yazılım projelerimize doğrudan yansıtıyoruz.
          </p>
        </div>
      </div>

      <!-- Kapanış CTA Şeridi -->
      <div class="mt-section-md cta-luminous-band rounded-xl p-gutter-xl lg:p-section-sm text-light-on-primary flex flex-col lg:flex-row items-start lg:items-center justify-between gap-gutter-xl">
        <div class="flex flex-col gap-gutter-sm max-w-2xl">
          <span class="font-label text-label-md text-light-on-primary-container uppercase" data-design-text-token="label-md">SIRADAKİ PROJE</span>
          <h2 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-primary text-balance" data-design-text-token="headline-lg">
            İşinize özel yazılım projenizi birlikte planlayalım.
          </h2>
        </div>
        <a href="/iletisim" class="inline-flex shrink-0 items-center justify-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-xl py-3 font-body text-label-lg text-moonpik-teal transition-colors duration-state-change hover:bg-moonpik-coral-soft whitespace-nowrap">
          <span data-design-text-token="label-lg">Proje teklifi iste</span>
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
        </a>
      </div>
    </section>
  @include('studio.stitch.more-projects')
</main>

  <!-- Alt Bilgi (Ana Sayfa ve Hizmet Detay ile Birebir Uyumlu) -->
  <footer class="border-t border-light-outline-variant bg-light-surface-container-low">
    <div class="mx-auto max-w-7xl px-page-margin py-section-sm">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-section-sm border-b border-light-outline-variant">
        <div class="md:col-span-5 flex flex-col gap-gutter-md">
          <img src="/studio/stitch/moonpik.svg" alt="MoonPik Teknoloji" class="h-10 w-auto self-start" loading="lazy" decoding="async">
          <p class="font-body text-body-sm text-light-on-surface-variant max-w-sm text-pretty" data-design-text-token="body-sm">
            Kendi SaaS ve mobil ürünlerini üreten, kurumlara ve işletmelere özel yazılım sistemleri geliştiren teknoloji şirketi.
          </p>
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md text-light-on-surface uppercase" data-design-text-token="label-md">Gezinme</span>
          <a href="#vaka-vitrini" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Projeler</a>
          <a href="/hizmetler" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Hizmetler</a>
          <a href="/sektorler" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Sektörler</a>
          <a href="/#surec" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Süreç</a>
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md text-light-on-surface uppercase" data-design-text-token="label-md">Ürünler</span>
          <a href="https://berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">BerberGo Beauty</a>
          <a href="https://store.berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">BerberGo Store</a>
          <a href="#vaka-vitrini" data-mp-action="action-4" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">MoonPik Web</a>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md text-light-on-surface uppercase" data-design-text-token="label-md">İletişim</span>
          @if ($companyEmail)<a href="mailto:{{ $companyEmail }}" class="font-body text-body-md text-moonpik-teal hover:text-moonpik-coral-dark" data-design-text-token="body-md">{{ $companyEmail }}</a>@endif
          @if ($companyPhone)<span class="font-label text-body-md text-light-on-surface-variant tabular-nums" data-design-text-token="body-md">{{ $companyPhone }}</span>@endif
          @if ($companyAddress)<span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">{{ $companyAddress }}</span>@endif
        </div>
      </div>

      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-md pt-gutter-lg">
        <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">© {{ now()->year }} MoonPik Teknoloji. Tüm hakları saklıdır.</span>
        <a href="#top" class="font-body text-body-sm text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-sm">Yukarı Dön</a>
      </div>
    </div>
  </footer>

  <!-- Mobil Gezinme Çekmecesi -->
  <dialog id="mobile-nav-drawer" data-mp-id="mobile-nav-drawer" aria-labelledby="mobile-nav-title" class="m-0 ml-auto h-full max-h-none w-80 max-w-full border-l border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl text-light-on-surface backdrop:bg-light-on-surface/50">
    <header class="flex items-center justify-between pb-gutter-lg border-b border-light-outline-variant">
      <h2 id="mobile-nav-title" data-mp-id="mobile-nav-title" class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Menü</h2>
      <button type="button" data-mp-action="action-10" aria-label="Menüyü kapat" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav class="flex flex-col gap-gutter-md py-gutter-lg">
      <a href="#vaka-vitrini" data-mp-action="action-10" class="font-body text-headline-sm text-moonpik-teal">Projeler</a>
      <a href="/hizmetler" class="font-body text-headline-sm text-light-on-surface">Hizmetler</a>
      <a href="/sektorler" class="font-body text-headline-sm text-light-on-surface">Sektörler</a>
      <a href="/#surec" class="font-body text-headline-sm text-light-on-surface">Süreç</a>
      <a href="/iletisim" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span data-design-text-token="label-lg">Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
