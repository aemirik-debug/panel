<!-- Üst Gezinme Çubuğu (Ana Sayfa ile Birebir Uyumlu) -->
  <header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-gutter-sm sm:gap-gutter-lg px-gutter-md sm:px-page-margin py-gutter-md">
      <a href="/" class="flex min-w-0 shrink items-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-moonpik-coral rounded" aria-label="MoonPik Teknoloji Ana Sayfa">
        <img src="{{ $logo ?? '/studio/stitch/moonpik.svg' }}" alt="MoonPik Teknoloji" class="h-6 sm:h-9 w-auto" loading="lazy" decoding="async">
      </a>

      <nav aria-label="Ana menü" class="hidden md:flex items-center gap-gutter-xl">
        <a href="/projeler" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Projeler</span>
        </a>
        <a href="#cozum-mimarisi" aria-current="page" class="font-body text-label-lg text-moonpik-teal border-b-2 border-moonpik-coral pb-0.5 whitespace-nowrap">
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
    <!-- Sayfa Başlığı & Breadcrumb -->
    <section class="mx-auto max-w-7xl px-page-margin pt-section-sm pb-section-sm">
      <nav aria-label="Sayfa yolu" class="flex items-center gap-gutter-xs mb-gutter-lg font-label text-label-md text-light-on-surface-variant">
        <a href="/" class="hover:text-moonpik-teal">Ana Sayfa</a>
        <span aria-hidden="true">/</span>
        <span class="text-moonpik-teal">Hizmet Detayları ve Çözüm Mimarisi</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
          <div class="inline-flex items-center gap-gutter-sm">
            <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
            <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">
              HİZMET DETAYLARI VE ÇÖZÜM MİMARİSİ
            </span>
          </div>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">
            Her iş problemi için uçtan uca yazılım mimarisi.
          </h1>
          <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose" data-design-text-token="body-lg">
            Web portallarından çok kiracılı SaaS altyapılarına, mobil uygulamalardan yapay zekâ iş akışlarına kadar kurduğumuz her sistemi katmanlı, güvenli ve müşterinin kendi yönetebileceği yapıda teslim ediyoruz.
          </p>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
          <span class="font-label text-label-md text-moonpik-teal uppercase" data-design-text-token="label-md">TESLİMAT STANDARDI</span>
          <p class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">
            Her proje; tasarım sistemi, temiz kod deposu, yönetim paneli eğitimi ve canlı izleme kurulumuyla birlikte devredilir.
          </p>
        </div>
      </div>
    </section>

    <!-- Etkileşimli Çözüm Mimarisi Katman İnceleyici -->
    <section id="cozum-mimarisi" data-mp-id="cozum-mimarisi" class="mx-auto max-w-7xl px-page-margin pb-section-lg">
      <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden">
        <!-- Mimari Seçici Sekmeler -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-b border-light-outline-variant bg-light-surface-container-low" role="tablist" aria-label="Çözüm mimarisi seçimi">
          <button type="button" role="tab" aria-selected="true" data-mp-action="action-2" data-arch-tab="0" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-moonpik-coral bg-light-surface-container-lowest transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-moonpik-coral-dark tabular-nums" data-design-text-token="label-sm">01 · SAAS &amp; PORTAL</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Çok Kiracılı Web Altyapısı</span>
            </div>
          </button>
          <button type="button" role="tab" aria-selected="false" data-mp-action="action-3" data-arch-tab="1" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">02 · MOBİL &amp; CRM</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Randevu &amp; Salon Ekosistemi</span>
            </div>
          </button>
          <button type="button" role="tab" aria-selected="false" data-mp-action="action-4" data-arch-tab="2" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/stitch/berbergo-store-logo.png" alt="BerberGo Store logosu" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">03 · B2B MAĞAZA</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Pazaryeri &amp; Ürün Tedariki</span>
            </div>
          </button>
          <button type="button" role="tab" aria-selected="false" data-mp-action="action-5" data-arch-tab="3" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest text-moonpik-teal">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">auto_awesome</span>
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">04 · YAPAY ZEKÂ</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Belge &amp; Süreç Otomasyonu</span>
            </div>
          </button>
        </div>

        <!-- Işıltılı Mimari Sahnesi -->
        <div class="hero-luminous-stage overflow-hidden p-gutter-md sm:p-gutter-lg lg:p-gutter-xl text-light-on-primary">
          <div class="hero-grid-overlay pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
          <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
              <div class="flex flex-wrap items-center gap-gutter-sm">
                <div id="arch-logo-box" data-mp-id="arch-logo-box" class="flex h-12 items-center justify-center rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest px-gutter-md py-1.5">
                  <img id="arch-logo-plaque" data-mp-id="arch-logo-plaque" src="/studio/stitch/moonpik.svg" alt="MoonPik Web resmi logosu" class="h-full w-auto object-contain" loading="lazy" decoding="async">
                  <span id="arch-logo-icon" data-mp-id="arch-logo-icon" hidden class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">auto_awesome</span>
                </div>
                <span id="arch-badge" data-mp-id="arch-badge" class="rounded-full border border-light-on-primary/30 bg-light-on-primary/10 px-3 py-1 font-label text-label-sm text-light-on-primary-container" data-design-text-token="label-sm">
                  REFERANS: MOONPİK WEB YÖNETİM SİSTEMİ
                </span>
              </div>
              <h2 id="arch-title" data-mp-id="arch-title" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-primary" data-design-text-token="headline-lg">
                Çok Kiracılı Web &amp; Portal Mimarisi
              </h2>
              <p id="arch-desc" data-mp-id="arch-desc" class="font-body text-body-md text-light-on-primary-container" data-design-text-token="body-md">
                Birden fazla kurumsal siteyi veya sektör portalını tek çekirdek üzerinden çalıştıran, her müşteriye izole yönetim paneli ve özel alan adı sunan ölçeklenebilir SaaS yapısı.
              </p>
              <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <a href="/iletisim" class="inline-flex items-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-moonpik-teal hover:bg-moonpik-coral-soft">
                  <span data-design-text-token="label-lg">Bu mimari için teklif iste</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
                </a>
                <a href="/projeler" class="inline-flex items-center gap-gutter-sm rounded-full border border-light-on-primary/35 px-gutter-lg py-2.5 font-body text-label-lg text-light-on-primary hover:bg-light-on-primary/10">
                  <span data-design-text-token="label-lg">Projeleri incele</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
                </a>
              </div>
            </div>

            <!-- 4 Katmanlı Teknik Mimari Diyagramı -->
            <div id="arch-layers" data-mp-id="arch-layers" class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">KATMAN 01 · SUNUM</span>
                <h3 class="font-body text-title-lg text-light-on-surface mt-1">Özel Alan Adı &amp; Hızlı Vitrin</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Otomatik SSL, yüksek SEO uyumu ve sektöre özel sayfa şablonları.</p>
              </div>
              <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">KATMAN 02 · YÖNETİM</span>
                <h3 class="font-body text-title-lg text-light-on-surface mt-1">Müşteri İçerik Paneli</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Sayfalar, duyurular ve referanslar için yetki bazlı kolay düzenleme.</p>
              </div>
              <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">KATMAN 03 · MERKEZ</span>
                <h3 class="font-body text-title-lg text-light-on-surface mt-1">Merkezi İzleme &amp; Paketleme</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Tüm kiracıların teknik durumu, alan adı ve sürüm güncellemeleri tek ekranda.</p>
              </div>
              <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">KATMAN 04 · VERİ</span>
                <h3 class="font-body text-title-lg text-light-on-surface mt-1">Kiracı İzolasyonu &amp; Yedek</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1">İzole veri şemaları, günlük yedekleme planı ve rol güvenliği.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 9 Hizmet Alanının Teknik Kapsam ve Çıktı Matrisi -->
    <section class="border-y border-light-outline-variant bg-light-surface-container-low">
      <div class="mx-auto max-w-7xl px-page-margin py-section-lg">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg mb-section-sm">
          <div class="flex flex-col gap-gutter-sm max-w-2xl">
            <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">KAPSAM MATRİSİ</span>
            <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
              9 hizmet alanı, somut teslimatlar.
            </h2>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-md">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg items-center">
            <div class="md:col-span-4 flex items-center gap-gutter-sm">
              <span class="font-label text-label-md text-moonpik-coral-dark tabular-nums">01</span>
              <h3 class="font-body text-title-lg text-light-on-surface">Kurumsal web siteleri ve portallar</h3>
            </div>
            <p class="md:col-span-5 font-body text-body-md text-light-on-surface-variant">Yönetim panelli mimari; sayfalar, duyurular ve referanslar kolayca düzenlenir.</p>
            <div class="md:col-span-3 flex items-center md:justify-end gap-2">
              <div class="flex h-7 w-9 shrink-0 items-center justify-center rounded border border-light-outline-variant bg-light-surface p-0.5">
                <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İst. Berberler Odası" class="h-full w-full object-contain" loading="lazy" decoding="async">
              </div>
              <span class="font-label text-label-sm text-moonpik-teal">İst. Berberler Odası</span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg items-center">
            <div class="md:col-span-4 flex items-center gap-gutter-sm">
              <span class="font-label text-label-md text-moonpik-coral-dark tabular-nums">02</span>
              <h3 class="font-body text-title-lg text-light-on-surface">Mobil uygulamalar (Android &amp; iOS)</h3>
            </div>
            <p class="md:col-span-5 font-body text-body-md text-light-on-surface-variant">Müşteri uygulamaları, randevu, üyelik, anlık bildirim ve mobil alışveriş akışları.</p>
            <div class="md:col-span-3 flex items-center md:justify-end gap-2">
              <div class="flex h-7 w-9 shrink-0 items-center justify-center rounded border border-light-outline-variant bg-light-surface p-0.5">
                <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty" class="h-full w-full object-contain" loading="lazy" decoding="async">
              </div>
              <span class="font-label text-label-sm text-moonpik-teal">BerberGo Beauty</span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg items-center">
            <div class="md:col-span-4 flex items-center gap-gutter-sm">
              <span class="font-label text-label-md text-moonpik-coral-dark tabular-nums">03</span>
              <h3 class="font-body text-title-lg text-light-on-surface">CRM ve işletme yönetimi</h3>
            </div>
            <p class="md:col-span-5 font-body text-body-md text-light-on-surface-variant">Müşteri, ekip, randevu, paket/seans takibi, görev ve gelir-gider tek panelde.</p>
            <div class="md:col-span-3 flex items-center md:justify-end gap-2">
              <div class="flex h-7 w-9 shrink-0 items-center justify-center rounded border border-light-outline-variant bg-light-surface p-0.5">
                <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Salon Paneli" class="h-full w-full object-contain" loading="lazy" decoding="async">
              </div>
              <span class="font-label text-label-sm text-moonpik-teal">BerberGo Salon Paneli</span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg items-center">
            <div class="md:col-span-4 flex items-center gap-gutter-sm">
              <span class="font-label text-label-md text-moonpik-coral-dark tabular-nums">04</span>
              <h3 class="font-body text-title-lg text-light-on-surface">E-ticaret, pazaryeri ve ürün tedariki</h3>
            </div>
            <p class="md:col-span-5 font-body text-body-md text-light-on-surface-variant">Katalog, sipariş, stok yönetimi ve Premium üyeliğe özel fiyatlandırma kurgusu.</p>
            <div class="md:col-span-3 flex items-center md:justify-end gap-2">
              <div class="flex h-7 w-9 shrink-0 items-center justify-center rounded border border-light-outline-variant bg-light-surface p-0.5">
                <img src="/studio/stitch/berbergo-store-logo.png" alt="BerberGo Store" class="h-full w-full object-contain" loading="lazy" decoding="async">
              </div>
              <span class="font-label text-label-sm text-moonpik-teal">BerberGo Store</span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg items-center">
            <div class="md:col-span-4 flex items-center gap-gutter-sm">
              <span class="font-label text-label-md text-moonpik-coral-dark tabular-nums">05</span>
              <h3 class="font-body text-title-lg text-light-on-surface">Çok kiracılı SaaS sistemleri</h3>
            </div>
            <p class="md:col-span-5 font-body text-body-md text-light-on-surface-variant">Tek altyapıdan birden fazla işletmeye özel panel, alan adı ve rol yetkileri.</p>
            <div class="md:col-span-3 flex items-center md:justify-end gap-2">
              <div class="flex h-7 w-9 shrink-0 items-center justify-center rounded border border-light-outline-variant bg-light-surface p-0.5">
                <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web" class="h-full w-full object-contain" loading="lazy" decoding="async">
              </div>
              <span class="font-label text-label-sm text-moonpik-teal">MoonPik Web</span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg items-center">
            <div class="md:col-span-4 flex items-center gap-gutter-sm">
              <span class="font-label text-label-md text-moonpik-coral-dark tabular-nums">06</span>
              <h3 class="font-body text-title-lg text-light-on-surface">Eğitim platformları ve Akademi</h3>
            </div>
            <p class="md:col-span-5 font-body text-body-md text-light-on-surface-variant">Modüler ders akışları, eğitmen ve katılımcı yönetimi, sertifikasyon takibi.</p>
            <div class="md:col-span-3 flex items-center md:justify-end gap-2">
              <div class="flex h-7 w-9 shrink-0 items-center justify-center rounded border border-light-outline-variant bg-light-surface p-0.5">
                <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Akademi" class="h-full w-full object-contain" loading="lazy" decoding="async">
              </div>
              <span class="font-label text-label-sm text-moonpik-teal">BerberGo Akademi</span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg items-center">
            <div class="md:col-span-4 flex items-center gap-gutter-sm">
              <span class="font-label text-label-md text-moonpik-coral-dark tabular-nums">07</span>
              <h3 class="font-body text-title-lg text-light-on-surface">Haber ve içerik portalları</h3>
            </div>
            <p class="md:col-span-5 font-body text-body-md text-light-on-surface-variant">Kategoriler, editör ve yazar yönetimi, planlı yayın akışı, duyurular ve arama.</p>
            <div class="md:col-span-3 md:text-right">
              <span class="font-label text-label-sm text-moonpik-teal">Sektör Paketi: Haber</span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg items-center">
            <div class="md:col-span-4 flex items-center gap-gutter-sm">
              <span class="font-label text-label-md text-moonpik-coral-dark tabular-nums">08</span>
              <h3 class="font-body text-title-lg text-light-on-surface">Mobil oyunlar</h3>
            </div>
            <p class="md:col-span-5 font-body text-body-md text-light-on-surface-variant">Oyun fikri, oynanış döngüsü, özel arayüz tasarımı ve iOS &amp; Android geliştirme.</p>
            <div class="md:col-span-3 md:text-right">
              <span class="font-label text-label-sm text-moonpik-teal">Özel Üretim</span>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md rounded-lg border border-moonpik-teal bg-light-surface-container-lowest p-gutter-lg items-center">
            <div class="md:col-span-4 flex items-center gap-gutter-sm">
              <span class="font-label text-label-md text-moonpik-coral-dark tabular-nums">09</span>
              <h3 class="font-body text-title-lg text-light-on-surface">Yapay zekâ ve iş otomasyonu</h3>
            </div>
            <p class="md:col-span-5 font-body text-body-md text-light-on-surface-variant">Belgelerden bilgi çıkarma, talep sınıflandırma, içerik taslağı ve tekrar eden işlerin otomasyonu.</p>
            <div class="md:col-span-3 md:text-right">
              <span class="font-label text-label-sm text-moonpik-coral-dark">Yapay zekâ ve otomasyon</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Teknoloji Yığını ve Güvenlik Standartları -->
    <section class="mx-auto max-w-7xl px-page-margin py-section-lg">
      <div class="flex flex-col gap-gutter-sm max-w-2xl mb-section-sm">
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">MÜHENDİSLİK ALTYAPIMIZ</span>
        <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
          Güvenilir, modern ve ölçeklenebilir teknoloji yığını.
        </h2>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
        <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
          <span class="font-label text-label-md text-moonpik-teal uppercase">WEB &amp; MOBİL</span>
          <p class="font-body text-body-md text-light-on-surface-variant mt-2">Next.js, React, TypeScript, Swift, Kotlin ve Flutter ile yüksek performanslı istemciler.</p>
        </div>
        <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
          <span class="font-label text-label-md text-moonpik-teal uppercase">BACKEND &amp; SAAS</span>
          <p class="font-body text-body-md text-light-on-surface-variant mt-2">Go, Node.js, PostgreSQL ve Redis ile çok kiracılı, yüksek eşzamanlılıklı servisler.</p>
        </div>
        <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
          <span class="font-label text-label-md text-moonpik-teal uppercase">YAPAY ZEKÂ</span>
          <p class="font-body text-body-md text-light-on-surface-variant mt-2">RAG mimarisi, vektör veritabanları, belge işleme ve güvenli ajan iş akışları.</p>
        </div>
        <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
          <span class="font-label text-label-md text-moonpik-teal uppercase">BULUT &amp; GÜVENLİK</span>
          <p class="font-body text-body-md text-light-on-surface-variant mt-2">Otomatik SSL, rol bazlı yetkilendirme, günlük yedekleme ve canlı izleme.</p>
        </div>
      </div>
    </section>

    <!-- Kapanış CTA Şeridi -->
    <section class="mx-auto max-w-7xl px-page-margin pb-section-lg">
      <div class="cta-luminous-band rounded-xl p-gutter-xl lg:p-section-sm text-light-on-primary flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-xl">
        <div class="flex flex-col gap-gutter-sm max-w-2xl">
          <span class="font-label text-label-md text-light-on-primary-container uppercase" data-design-text-token="label-md">PROJENİZİ PLANLAYALIM</span>
          <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-primary text-balance" data-design-text-token="display-md">
            Hangi çözüm mimarisinin size uygun olduğunu birlikte seçelim.
          </h2>
        </div>
        <a href="/iletisim" class="inline-flex shrink-0 items-center justify-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-xl py-4 font-body text-label-lg text-moonpik-teal hover:bg-moonpik-coral-soft self-start lg:self-auto">
          <span data-design-text-token="label-lg">Proje teklifi iste</span>
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
        </a>
      </div>
    </section>
  @include('studio.stitch.service-links')
</main>

  <!-- Alt Bilgi (Footer - Ana Sayfa ile Birebir Uyumlu) -->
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
          <a href="/projeler" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Projeler</a>
          <a href="#cozum-mimarisi" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Hizmetler</a>
          <a href="/sektorler" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Sektörler</a>
          <a href="/#surec" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Süreç</a>
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md text-light-on-surface uppercase" data-design-text-token="label-md">Ürünler</span>
          <a href="https://berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">BerberGo Beauty</a>
          <a href="https://store.berbergo.com.tr" target="_blank" rel="noopener noreferrer" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">BerberGo Store</a>
          <a href="/projeler" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">MoonPik Web</a>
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
      <button type="button" data-mp-action="action-6" aria-label="Menüyü kapat" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav class="flex flex-col gap-gutter-md py-gutter-lg">
      <a href="/projeler" class="font-body text-headline-sm text-light-on-surface">Projeler</a>
      <a href="#cozum-mimarisi" data-mp-action="action-6" class="font-body text-headline-sm text-moonpik-teal">Hizmetler</a>
      <a href="/sektorler" class="font-body text-headline-sm text-light-on-surface">Sektörler</a>
      <a href="/#surec" class="font-body text-headline-sm text-light-on-surface">Süreç</a>
      <a href="/iletisim" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span data-design-text-token="label-lg">Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
