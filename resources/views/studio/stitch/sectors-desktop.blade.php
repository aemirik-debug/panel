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
        <a href="#sektor-vitrini" aria-current="page" class="font-body text-label-lg text-moonpik-teal border-b-2 border-moonpik-coral pb-0.5 whitespace-nowrap">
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
        <span class="text-moonpik-teal">Sektör Çözümleri</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
          <div class="inline-flex items-center gap-gutter-sm">
            <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
            <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">
              SEKTÖR ÇÖZÜMLERİ VE HAZIR MODÜLLER
            </span>
          </div>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">
            Her sektörün iş akışına uygun dijital omurga.
          </h1>
          <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose" data-design-text-token="body-lg">
            Sıfırdan özel yazılım geliştirebildiğimiz gibi, kendi SaaS ve mobil ürünlerimizde kanıtlanmış modülleri sektörünüze uyarlayarak projenize uygun bir takvimle yayına alıyoruz.
          </p>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
          <span class="font-label text-label-md text-moonpik-teal uppercase" data-design-text-token="label-md">HIZLI UYARLAMA AVANTAJI</span>
          <p class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">
            Randevu, B2B tedarik, üye duyuru ve çok kiracılı web modülleri markanıza özel arayüzle hemen devreye alınır.
          </p>
        </div>
      </div>
    </section>

    <!-- Etkileşimli Sektör Seçici & Modül Sahnesi -->
    <section id="sektor-vitrini" data-mp-id="sektor-vitrini" class="mx-auto max-w-7xl px-page-margin pb-section-lg">
      <div class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden">
        <!-- Sektör Sekmeleri -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 border-b border-light-outline-variant bg-light-surface-container-low" role="tablist" aria-label="Sektör seçimi">
          <button type="button" role="tab" aria-selected="true" data-mp-action="action-2" data-sector-tab="0" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-moonpik-coral bg-light-surface-container-lowest transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-moonpik-coral-dark tabular-nums" data-design-text-token="label-sm">01 · SALON &amp; BAKIM</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Güzellik &amp; Randevu</span>
            </div>
          </button>

          <button type="button" role="tab" aria-selected="false" data-mp-action="action-3" data-sector-tab="1" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/stitch/berbergo-store-logo.png" alt="BerberGo Store" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">02 · B2B TİCARET</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Tedarik &amp; Bayi Ağı</span>
            </div>
          </button>

          <button type="button" role="tab" aria-selected="false" data-mp-action="action-4" data-sector-tab="2" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İstanbul Erkek Berberleri Odası" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">03 · MESLEK ODASI</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Kurum &amp; Üye Portalı</span>
            </div>
          </button>

          <button type="button" role="tab" aria-selected="false" data-mp-action="action-5" data-sector-tab="3" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm text-left border-b-2 border-transparent hover:bg-light-surface-container transition-colors duration-state-change">
            <div class="flex h-9 w-11 shrink-0 items-center justify-center rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-1">
              <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web" class="h-full w-full object-contain" loading="lazy" decoding="async">
            </div>
            <div class="flex min-w-0 flex-col">
              <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums" data-design-text-token="label-sm">04 · EĞİTİM &amp; MEDYA</span>
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Akademi &amp; Haber Ağı</span>
            </div>
          </button>
        </div>

        <!-- Aydınlık Vurgulu Sektör Sahnesi -->
        <div class="hero-luminous-stage overflow-hidden p-gutter-md sm:p-gutter-lg lg:p-gutter-xl text-light-on-primary">
          <div class="hero-grid-overlay pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
          <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
              <div class="flex flex-wrap items-center gap-gutter-sm">
                <div class="flex h-12 items-center justify-center rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest px-gutter-md py-1.5">
                  <img id="sector-logo-plaque" data-mp-id="sector-logo-plaque" src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty logosu" class="h-full w-auto object-contain" loading="lazy" decoding="async">
                </div>
                <span id="sector-badge" data-mp-id="sector-badge" class="rounded-full border border-light-on-primary/30 bg-light-on-primary/10 px-3 py-1 font-label text-label-sm text-light-on-primary-container" data-design-text-token="label-sm">
                  REFERANS ÇEKİRDEK: BERBERGO BEAUTY
                </span>
              </div>

              <h2 id="sector-title" data-mp-id="sector-title" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-primary" data-design-text-token="headline-lg">
                Güzellik, Kuaför ve Bakım Salonları İçin Tam Operasyon
              </h2>
              <p id="sector-desc" data-mp-id="sector-desc" class="font-body text-body-md text-light-on-primary-container" data-design-text-token="body-md">
                Randevu takviminden kalan seans takibine, personel primlerinden hikâye ve kampanya paylaşımına kadar salonların hem yönetim hem müşteri kazanım ihtiyacını tek sistemde toplar.
              </p>

              <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <a href="/iletisim" class="inline-flex items-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-moonpik-teal hover:bg-moonpik-coral-soft">
                  <span data-design-text-token="label-lg">Sektörünüze özel teklif iste</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
                </a>
                <a href="/projeler" class="inline-flex items-center gap-gutter-sm rounded-full border border-light-on-primary/35 px-gutter-lg py-2.5 font-body text-label-lg text-light-on-primary hover:bg-light-on-primary/10">
                  <span data-design-text-token="label-lg">Canlı projeyi gör</span>
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
                </a>
              </div>
            </div>

            <!-- 4 Sektör Modül Kartı -->
            <div id="sector-modules" data-mp-id="sector-modules" class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">MODÜL 01</span>
                <h3 class="font-body text-title-lg text-light-on-surface mt-1">Online Randevu &amp; Seans Takibi</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Paket satışı, kalan seans düşümü ve otomatik SMS/Push hatırlatmaları.</p>
              </div>
              <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">MODÜL 02</span>
                <h3 class="font-body text-title-lg text-light-on-surface mt-1">Keşfet &amp; Kampanya Vitrini</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Konum bazlı yeni müşteri keşfi ve işletmeye özel hikâye akışı.</p>
              </div>
              <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">MODÜL 03</span>
                <h3 class="font-body text-title-lg text-light-on-surface mt-1">Ekip &amp; Kasa Yönetimi</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Uzman çalışma saatleri, prim hesaplama ve günlük gelir-gider raporu.</p>
              </div>
              <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">MODÜL 04</span>
                <h3 class="font-body text-title-lg text-light-on-surface mt-1">Akademi &amp; Sertifika Modülü</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Sektör profesyonelleri için video eğitimler ve gelişim takibi.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Kurulum Modelleri Karşılaştırması -->
    <section class="border-y border-light-outline-variant bg-light-surface-container-low">
      <div class="mx-auto max-w-7xl px-page-margin py-section-lg">
        <div class="flex flex-col gap-gutter-sm max-w-2xl mb-section-sm">
          <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">TESLİMAT MODELLERİ</span>
          <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
            Hazır paketle hızlı başlangıç veya sıfırdan özel mimari.
          </h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
          <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl flex flex-col justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">MODEL 01 · HIZLI KURULUM</span>
              <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Sektöre Özel Hazır Paket</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                MoonPik Web çekirdeği üzerinde dans okulu, emlak ofisi, haber portalı veya kurum sitesi modülleriyle günler içinde yayına çıkış.
              </p>
            </div>
            <div class="border-t border-light-outline-variant pt-gutter-md flex items-center justify-between">
              <span class="font-label text-label-sm text-moonpik-teal">Özel alan adı + SSL + Panel</span>
              <a href="/iletisim" class="font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">Teklif al →</a>
            </div>
          </article>

          <article class="rounded-xl border border-moonpik-teal bg-light-surface-container-lowest p-gutter-xl flex flex-col justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">MODEL 02 · MODÜLER UYARLAMA</span>
              <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Hibrit SaaS &amp; Mobil Ekosistem</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                BerberGo mimarisinde kanıtlanmış randevu, B2B mağaza veya üye bildirim modüllerinin markanıza ve iş kurallarınıza uyarlanması.
              </p>
            </div>
            <div class="border-t border-light-outline-variant pt-gutter-md flex items-center justify-between">
              <span class="font-label text-label-sm text-moonpik-teal">Web + iOS &amp; Android + CRM</span>
              <a href="/iletisim" class="font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">Teklif al →</a>
            </div>
          </article>

          <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl flex flex-col justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">MODEL 03 · ÖZEL MÜHENDİSLİK</span>
              <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Sıfırdan Kurumsal Yazılım</h3>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Kurum içi ERP entegrasyonu, özel pazaryeri, mobil oyun veya yapay zekâ iş akışları için uçtan uca sıfırdan tasarım ve geliştirme.
              </p>
            </div>
            <div class="border-t border-light-outline-variant pt-gutter-md flex items-center justify-between">
              <span class="font-label text-label-sm text-moonpik-teal">Özel Mimari + API + AI</span>
              <a href="/iletisim" class="font-body text-label-lg text-moonpik-teal hover:text-moonpik-coral-dark">Teklif al →</a>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Kapanış CTA Şeridi -->
    <section class="mx-auto max-w-7xl px-page-margin py-section-lg">
      <div class="cta-luminous-band rounded-xl p-gutter-xl lg:p-section-sm text-light-on-primary flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-xl">
        <div class="flex flex-col gap-gutter-sm max-w-2xl">
          <span class="font-label text-label-md text-light-on-primary-container uppercase" data-design-text-token="label-md">SEKTÖRÜNÜZÜ KONUŞALIM</span>
          <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-primary text-balance" data-design-text-token="display-md">
            Sektörünüze en uygun yazılım modelini birlikte belirleyelim.
          </h2>
        </div>
        <a href="/iletisim" class="inline-flex shrink-0 items-center justify-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-xl py-4 font-body text-label-lg text-moonpik-teal hover:bg-moonpik-coral-soft self-start lg:self-auto">
          <span data-design-text-token="label-lg">Proje teklifi iste</span>
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
        </a>
      </div>
    </section>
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
          <a href="/projeler" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Projeler</a>
          <a href="/hizmetler" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Hizmetler</a>
          <a href="#sektor-vitrini" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Sektörler</a>
          <a href="/hakkimizda" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Hakkımızda</a>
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
      <a href="/hizmetler" class="font-body text-headline-sm text-light-on-surface">Hizmetler</a>
      <a href="#sektor-vitrini" data-mp-action="action-6" class="font-body text-headline-sm text-moonpik-teal">Sektörler</a>
      <a href="/#surec" class="font-body text-headline-sm text-light-on-surface">Süreç</a>
      <a href="/iletisim" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span data-design-text-token="label-lg">Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
