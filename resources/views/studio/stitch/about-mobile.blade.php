<!-- Üst Gezinme Çubuğu -->
  <header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface">
    <div class="mx-auto flex max-w-md items-center justify-between gap-gutter-sm px-gutter-md py-gutter-md">
      <a href="/" class="flex min-w-0 shrink items-center rounded" aria-label="MoonPik Teknoloji Ana Sayfa">
        <img src="{{ $logo ?? '/studio/stitch/moonpik.svg' }}" alt="MoonPik Teknoloji" class="h-6 w-auto" loading="lazy" decoding="async">
      </a>
      <div class="flex shrink-0 items-center gap-gutter-xs">
        <a href="/iletisim" class="inline-flex items-center justify-center gap-gutter-xs rounded-full bg-moonpik-teal px-3.5 py-2 text-light-on-primary">
          <span class="font-body text-label-lg" data-design-text-token="label-lg">Teklif Al</span>
        </a>
        <button type="button" data-mp-action="action-1" aria-label="Menüyü aç" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
        </button>
      </div>
    </div>
  </header>

  <main class="mx-auto max-w-md" tabindex="-1" data-mp-anchor="icerik">
    <!-- Başlık -->
    <section class="px-gutter-md pt-gutter-xl pb-gutter-lg flex flex-col gap-gutter-md">
      <nav aria-label="Sayfa yolu" class="flex items-center gap-gutter-xs font-label text-label-md text-light-on-surface-variant">
        <a href="/" class="hover:text-moonpik-teal">Ana Sayfa</a>
        <span aria-hidden="true">/</span>
        <span class="text-moonpik-teal">Hakkımızda</span>
      </nav>

      <div class="inline-flex items-center gap-gutter-sm">
        <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase">MOONPİK TEKNOLOJİ HAKKINDA</span>
      </div>

      <h1 class="font-display text-display-lg-mobile text-light-on-surface text-balance" data-design-text-token="display-lg-mobile">
        Kendi ürünlerini geliştiren mühendislik stüdyosu.
      </h1>

      <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
        MoonPik Teknoloji; hem BerberGo ve MoonPik Web gibi kendi SaaS ürünlerini inşa eden hem de kurumlara özel yazılım sistemleri üreten teknoloji şirketidir.
      </p>
    </section>

    <!-- Ekosistem Sahnesi -->
    <section class="px-gutter-md pb-section-sm">
      <div class="hero-luminous-stage overflow-hidden rounded-xl p-gutter-lg text-light-on-primary">
        <div class="hero-grid-overlay pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"></div>
        <div class="relative z-10 flex flex-col gap-gutter-md">
          <div class="inline-flex items-center gap-gutter-sm self-start rounded-lg bg-light-surface-container-lowest px-3 py-1.5">
            <img src="/studio/stitch/moonpik.svg" alt="MoonPik Teknoloji" class="h-6 w-auto" loading="lazy" decoding="async">
          </div>

          <h2 class="font-headline text-headline-lg-mobile text-light-on-primary text-balance">
            Kendi ürünlerimizin tecrübesini iş ortaklarımıza aktarıyoruz.
          </h2>

          <div class="grid grid-cols-1 gap-gutter-sm">
            <div class="rounded-lg bg-light-surface-container-lowest p-gutter-md text-light-on-surface">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-moonpik-coral-dark">EKOSİSTEM 01</span>
                <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
              </div>
              <h3 class="font-headline text-title-lg mt-1">BerberGo Ekosistemi</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Salon CRM, müşteri mobil uygulaması ve B2B mağaza.</p>
            </div>

            <div class="rounded-lg bg-light-surface-container-lowest p-gutter-md text-light-on-surface">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-moonpik-coral-dark">EKOSİSTEM 02</span>
                <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web" class="h-5 w-auto object-contain" loading="lazy" decoding="async">
              </div>
              <h3 class="font-headline text-title-lg mt-1">MoonPik Web SaaS</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Çok kiracılı kurumsal web ve sektör portalları.</p>
            </div>

            <div class="rounded-lg bg-light-surface-container-lowest p-gutter-md text-light-on-surface">
              <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-moonpik-coral-dark">KURUMSAL</span>
                <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İEBO" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
              </div>
              <h3 class="font-headline text-title-lg mt-1">Kurum &amp; Oda Çözümleri</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Meslek odaları için web portalı ve üye uygulaması.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 4 Mühendislik İlkesi -->
    <section class="border-t border-light-outline-variant bg-light-surface-container-low px-gutter-md py-section-sm flex flex-col gap-gutter-md">
      <span class="font-label text-label-md text-moonpik-coral-dark uppercase">MÜHENDİSLİK İLKELERİMİZ</span>
      <h2 class="font-display text-display-md-mobile text-light-on-surface text-balance">
        Her projede koruduğumuz dört temel standart.
      </h2>

      <div class="grid grid-cols-1 gap-gutter-md">
        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-moonpik-coral-dark">01 · SÜRDÜRÜLEBİLİRLİK</span>
          <h3 class="font-headline text-title-lg text-light-on-surface">Temiz ve Modüler Kod</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Sonradan eklenecek özelliklerin mevcut yapıyı bozmadığı katmanlı mimari.</p>
        </article>
        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-moonpik-coral-dark">02 · KULLANICI DENEYİMİ</span>
          <h3 class="font-headline text-title-lg text-light-on-surface">Sade ve Hızlı Arayüz</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Eğitim gerektirmeyen yönetim panelleri ve mobil öncelikli ekranlar.</p>
        </article>
        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-moonpik-coral-dark">03 · GÜVENLİK</span>
          <h3 class="font-headline text-title-lg text-light-on-surface">İzole Veri &amp; Yedekleme</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Rol bazlı erişim kontrolü, alan adı, güvenli bağlantı ve yedekleme planı.</p>
        </article>
        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-moonpik-coral-dark">04 · ŞEFFAFLIK</span>
          <h3 class="font-headline text-title-lg text-light-on-surface">Canlı Test &amp; Takvim</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Her aşamada çalışan sürümü test ortamında birlikte değerlendiririz.</p>
        </article>
      </div>
    </section>

    <!-- Kapanış CTA -->
    <section class="px-gutter-md py-section-sm">
      <div class="cta-luminous-band rounded-xl p-gutter-lg text-light-on-primary flex flex-col gap-gutter-md">
        <span class="font-label text-label-md text-light-on-primary-container uppercase">BİRLİKTE ÜRETELİM</span>
        <h2 class="font-display text-display-md-mobile text-light-on-primary text-balance">
          Ekibimizle tanışın, projenizi birlikte planlayalım.
        </h2>
        <a href="/iletisim" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-lg py-3 font-body text-label-lg text-light-primary">
          <span>Proje teklifi iste</span>
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
        </a>
      </div>
    </section>
  </main>

  <!-- Alt Bilgi -->
  <footer class="border-t border-light-outline-variant bg-light-surface-container-low">
    <div class="mx-auto max-w-md px-gutter-md py-section-sm flex flex-col gap-gutter-lg">
      <div class="flex flex-col gap-gutter-sm">
        <img src="/studio/stitch/moonpik.svg" alt="MoonPik Teknoloji" class="h-7 w-auto self-start" loading="lazy" decoding="async">
        <p class="font-body text-body-sm text-light-on-surface-variant">
          Kendi SaaS ve mobil ürünlerini üreten, kurumlara özel yazılım sistemleri geliştiren teknoloji şirketi.
        </p>
      </div>
      <div class="grid grid-cols-2 gap-gutter-lg border-b border-light-outline-variant pb-gutter-lg">
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md text-light-on-surface uppercase">Gezinme</span>
          <a href="/projeler" class="font-body text-body-sm text-light-on-surface-variant">Projeler</a>
          <a href="/hizmetler" class="font-body text-body-sm text-light-on-surface-variant">Hizmetler</a>
          <a href="/sektorler" class="font-body text-body-sm text-light-on-surface-variant">Sektörler</a>
          <a href="/hakkimizda" class="font-body text-body-sm text-light-on-surface-variant">Hakkımızda</a>
        </div>
        <div class="flex flex-col gap-gutter-sm">
          <span class="font-label text-label-md text-light-on-surface uppercase">İletişim</span>
          @if ($companyEmail)<a href="mailto:{{ $companyEmail }}" class="font-body text-body-sm text-moonpik-teal">{{ $companyEmail }}</a>@endif
          @if ($companyPhone)<span class="font-label text-body-sm text-light-on-surface-variant tabular-nums">{{ $companyPhone }}</span>@endif
          @if ($companyAddress)<span class="font-body text-body-sm text-light-on-surface-variant">{{ $companyAddress }}</span>@endif
        </div>
      </div>
      <div class="flex items-center justify-between gap-gutter-sm">
        <span class="font-body text-body-sm text-light-on-surface-variant">© {{ now()->year }} MoonPik Teknoloji.</span>
        <a href="#top" class="font-body text-body-sm text-light-on-surface-variant">Yukarı Dön</a>
      </div>
    </div>
  </footer>

  <!-- Mobil Gezinme Çekmecesi -->
  <dialog id="mobile-mobile-nav-drawer" data-mp-id="mobile-nav-drawer" aria-labelledby="mobile-mobile-nav-title" class="m-0 ml-auto h-full max-h-none w-80 max-w-full border-l border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl text-light-on-surface backdrop:bg-light-on-surface/50">
    <header class="flex items-center justify-between pb-gutter-lg border-b border-light-outline-variant">
      <h2 id="mobile-mobile-nav-title" data-mp-id="mobile-nav-title" class="font-headline text-title-lg text-light-on-surface">Menü</h2>
      <button type="button" data-mp-action="action-2" aria-label="Menüyü kapat" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav class="flex flex-col gap-gutter-md py-gutter-lg">
      <a href="/" class="font-body text-headline-sm text-light-on-surface">Ana Sayfa</a>
      <a href="/projeler" class="font-body text-headline-sm text-light-on-surface">Projeler</a>
      <a href="/hizmetler" class="font-body text-headline-sm text-light-on-surface">Hizmetler</a>
      <a href="/sektorler" class="font-body text-headline-sm text-light-on-surface">Sektörler</a>
      <a href="/hakkimizda" class="font-body text-headline-sm text-moonpik-teal">Hakkımızda</a>
      <a href="/iletisim" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span>Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
