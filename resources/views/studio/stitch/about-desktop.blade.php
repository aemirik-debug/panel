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
        <span class="text-moonpik-teal">Hakkımızda ve Mühendislik Kültürü</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
          <div class="inline-flex items-center gap-gutter-sm">
            <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
            <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">
              MOONPİK TEKNOLOJİ HAKKINDA
            </span>
          </div>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">
            Kendi ürünlerini geliştiren mühendislik stüdyosu.
          </h1>
          <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose" data-design-text-token="body-lg">
            MoonPik Teknoloji; hem BerberGo ve MoonPik Web gibi kendi SaaS ve mobil ürünlerini sıfırdan inşa eden hem de işletmelere ve kurumlara özel yazılım sistemleri üreten bir teknoloji şirketidir.
          </p>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
          <span class="font-label text-label-md text-moonpik-teal uppercase" data-design-text-token="label-md">ÜRÜN ODAKLI YAKLAŞIM</span>
          <p class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">
            Sadece kod yazmıyor; gerçek kullanıcıların her gün kullandığı yaşayan ürünler işletiyoruz.
          </p>
        </div>
      </div>
    </section>

    <!-- Aydınlık Vurgulu Kurumsal Kimlik Sahnesi -->
    <section class="mx-auto max-w-7xl px-page-margin pb-section-lg">
      <div class="hero-luminous-stage overflow-hidden rounded-xl p-gutter-lg sm:p-gutter-xl text-light-on-primary">
        <div class="hero-grid-overlay pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-6 flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <div class="flex h-12 items-center justify-center rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest px-gutter-md py-1.5">
                <img src="/studio/stitch/moonpik.svg" alt="MoonPik Teknoloji logosu" class="h-full w-auto object-contain" loading="lazy" decoding="async">
              </div>
              <span class="rounded-full border border-light-on-primary/25 bg-light-on-primary/10 px-gutter-md py-1 font-label text-label-sm text-light-on-primary-container uppercase">
                İKİ GÜÇLÜ KANAL
              </span>
            </div>

            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-primary text-balance" data-design-text-token="headline-lg">
              Kendi ürünlerimizin tecrübesini iş ortaklarımıza aktarıyoruz.
            </h2>
            <p class="font-body text-body-md text-light-on-primary-container text-pretty" data-design-text-token="body-md">
              Kendi ürünlerimizde çözdüğümüz yüksek eşzamanlılık, mobil bildirim, ödeme ve çok kiracılı yönetim problemleri; müşterilerimiz için geliştirdiğimiz özel yazılımların kalitesini ve hızını doğrudan artırır.
            </p>
          </div>

          <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">EKOSİSTEM 01</span>
                <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface">BerberGo Ekosistemi</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant">Salon CRM, müşteri mobil uygulaması, B2B mağaza ve akademi tek markada.</p>
            </div>

            <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">EKOSİSTEM 02</span>
                <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web" class="h-5 w-auto object-contain" loading="lazy" decoding="async">
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface">MoonPik Web SaaS</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant">Çok kiracılı kurumsal web, sektör portalları ve merkezi yönetim konsolu.</p>
            </div>

            <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">KURUMSAL</span>
                <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İstanbul Erkek Berberleri Odası" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface">Kurum &amp; Oda Çözümleri</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant">Meslek odaları ve kurumlar için web portalı, mobil uygulama ve duyuru altyapısı.</p>
            </div>

            <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">ÜRÜN VİZYONU</span>
                <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">auto_awesome</span>
              </div>
              <h3 class="font-body text-title-lg text-light-on-surface">Yapay Zekâ Otomasyonu</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant">Kurum içi belge işleme, akıllı yönlendirme ve kapalı devre AI iş akışları.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Mühendislik İlkelerimiz -->
    <section class="border-y border-light-outline-variant bg-light-surface-container-low">
      <div class="mx-auto max-w-7xl px-page-margin py-section-lg">
        <div class="flex flex-col gap-gutter-sm max-w-2xl mb-section-sm">
          <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">MÜHENDİSLİK İLKELERİMİZ</span>
          <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
            Her projede koruduğumuz dört temel standart.
          </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
          <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">01 · SÜRDÜRÜLEBİLİRLİK</span>
            <h3 class="font-body text-title-lg text-light-on-surface">Temiz ve Modüler Kod</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">Sonradan eklenecek özelliklerin mevcut yapıyı bozmadığı katmanlı mimari.</p>
          </div>
          <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">02 · KULLANICI DENEYİMİ</span>
            <h3 class="font-body text-title-lg text-light-on-surface">Sade ve Hızlı Arayüz</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">Eğitim gerektirmeyen yönetim panelleri ve mobil öncelikli ekranlar.</p>
          </div>
          <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">03 · GÜVENLİK</span>
            <h3 class="font-body text-title-lg text-light-on-surface">İzole Veri &amp; Yedekleme</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">Rol bazlı erişim kontrolü, alan adı, güvenli bağlantı ve yedekleme planı.</p>
          </div>
          <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">04 · ŞEFFAFLIK</span>
            <h3 class="font-body text-title-lg text-light-on-surface">Canlı Test &amp; Takvim</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">Her aşamada çalışan sürümü test ortamında birlikte değerlendiririz.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Kapanış CTA Şeridi -->
    <section class="mx-auto max-w-7xl px-page-margin py-section-lg">
      <div class="cta-luminous-band rounded-xl p-gutter-xl lg:p-section-sm text-light-on-primary flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-xl">
        <div class="flex flex-col gap-gutter-sm max-w-2xl">
          <span class="font-label text-label-md text-light-on-primary-container uppercase" data-design-text-token="label-md">BİRLİKTE ÜRETELİM</span>
          <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-primary text-balance" data-design-text-token="display-md">
            Ekibimizle tanışın, projenizi birlikte planlayalım.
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
          <a href="/sektorler" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Sektörler</a>
          <a href="#top" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Hakkımızda</a>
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
      <button type="button" data-mp-action="action-2" aria-label="Menüyü kapat" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav class="flex flex-col gap-gutter-md py-gutter-lg">
      <a href="/projeler" class="font-body text-headline-sm text-light-on-surface">Projeler</a>
      <a href="/hizmetler" class="font-body text-headline-sm text-light-on-surface">Hizmetler</a>
      <a href="/sektorler" class="font-body text-headline-sm text-light-on-surface">Sektörler</a>
      <a href="/#surec" class="font-body text-headline-sm text-light-on-surface">Süreç</a>
      <a href="/iletisim" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span data-design-text-token="label-lg">Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
