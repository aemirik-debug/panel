<!-- Üst Gezinme Çubuğu -->
  <header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface">
    <div class="mx-auto flex max-w-md items-center justify-between gap-gutter-sm px-gutter-md py-gutter-md">
      <a href="/" class="flex min-w-0 shrink items-center rounded" aria-label="MoonPik Teknoloji Ana Sayfa">
        <img src="{{ $logo ?? '/studio/stitch/moonpik.svg' }}" alt="MoonPik Teknoloji" class="h-6 w-auto" loading="lazy" decoding="async">
      </a>

      <div class="flex shrink-0 items-center gap-gutter-xs">
        <a href="/iletisim" class="inline-flex items-center justify-center gap-gutter-xs rounded-full bg-moonpik-teal px-3.5 py-2 text-light-on-primary transition-colors duration-state-change hover:bg-light-primary">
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
        <span class="text-moonpik-teal">Hizmetler</span>
      </nav>

      <div class="inline-flex items-center gap-gutter-sm">
        <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase">HİZMET DETAYLARI VE MİMARİ</span>
      </div>

      <h1 class="font-display text-display-lg-mobile text-light-on-surface text-balance" data-design-text-token="display-lg-mobile">
        Her ölçek için uçtan uca yazılım mühendisliği.
      </h1>

      <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
        Kurumsal web platformlarından native mobil uygulamalara, B2B mağazalardan yapay zekâ otomasyonlarına kadar 6 ana alanda üretim yapıyoruz.
      </p>
    </section>

    <!-- İnteraktif Mimari Sahnesi -->
    <section class="px-gutter-md pb-section-sm">
      <div class="overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
        <div class="grid grid-cols-2 border-b border-light-outline-variant bg-light-surface-container-low" role="tablist" aria-label="Çözüm Mimarisi">
          <button type="button" role="tab" aria-selected="true" data-mp-action="action-2" id="mobile-arch-tab-0" data-mp-id="arch-tab-0" class="flex items-center gap-gutter-xs border-b-2 border-moonpik-coral bg-light-surface-container-lowest p-3 text-left">
            <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web" class="h-5 w-5 object-contain shrink-0" loading="lazy" decoding="async">
            <span class="font-body text-body-sm font-semibold text-light-on-surface">Web &amp; SaaS</span>
          </button>
          <button type="button" role="tab" aria-selected="false" data-mp-action="action-3" id="mobile-arch-tab-1" data-mp-id="arch-tab-1" class="flex items-center gap-gutter-xs border-b-2 border-transparent p-3 text-left">
            <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty" class="h-5 w-5 object-contain shrink-0" loading="lazy" decoding="async">
            <span class="font-body text-body-sm font-semibold text-light-on-surface-variant">Mobil Ekosistem</span>
          </button>
          <button type="button" role="tab" aria-selected="false" data-mp-action="action-4" id="mobile-arch-tab-2" data-mp-id="arch-tab-2" class="flex items-center gap-gutter-xs border-b-2 border-transparent border-t border-light-outline-variant p-3 text-left">
            <img src="/studio/stitch/berbergo-store-logo.png" alt="BerberGo Store" class="h-5 w-5 object-contain shrink-0" loading="lazy" decoding="async">
            <span class="font-body text-body-sm font-semibold text-light-on-surface-variant">B2B Ticaret</span>
          </button>
          <button type="button" role="tab" aria-selected="false" data-mp-action="action-5" id="mobile-arch-tab-3" data-mp-id="arch-tab-3" class="flex items-center gap-gutter-xs border-b-2 border-transparent border-t border-light-outline-variant p-3 text-left">
            <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İEBO" class="h-5 w-5 object-contain shrink-0" loading="lazy" decoding="async">
            <span class="font-body text-body-sm font-semibold text-light-on-surface-variant">Kurum &amp; Oda</span>
          </button>
        </div>

        <div class="hero-luminous-stage p-gutter-lg text-light-on-primary">
          <div class="hero-grid-overlay pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"></div>
          <div class="relative z-10 flex flex-col gap-gutter-md">
            <div class="inline-flex items-center gap-gutter-sm self-start rounded-lg bg-light-surface-container-lowest px-3 py-1.5">
              <img id="mobile-arch-logo" data-mp-id="arch-logo" src="/studio/stitch/moonpik.svg" alt="MoonPik Web" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
            </div>

            <h2 id="mobile-arch-title" data-mp-id="arch-title" class="font-headline text-headline-lg-mobile text-light-on-primary text-balance">
              Çok Kiracılı Web ve SaaS Çekirdeği
            </h2>
            <p id="mobile-arch-desc" data-mp-id="arch-desc" class="font-body text-body-md text-light-on-primary-container text-pretty">
              Tek kod tabanından onlarca kurumsal site, HTTPS desteği sertifikası, rol bazlı yetki ve merkezi içerik yönetimi.
            </p>

            <div class="flex flex-col gap-gutter-sm pt-gutter-xs">
              <a href="/iletisim" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-light-primary">
                <span>Mimari teklifi al</span>
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
              </a>
              <a href="/projeler" class="inline-flex items-center justify-center gap-gutter-sm rounded-full border border-light-on-primary-container/40 px-gutter-lg py-2.5 font-body text-label-lg text-light-on-primary">
                <span>Projeleri incele</span>
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 6 Hizmet Kapsam Matrisi -->
    <section class="border-t border-light-outline-variant bg-light-surface-container-low px-gutter-md py-section-sm flex flex-col gap-gutter-lg">
      <div class="flex flex-col gap-gutter-sm">
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase">KAPSAM MATRİSİ</span>
        <h2 class="font-display text-display-md-mobile text-light-on-surface text-balance" data-design-text-token="display-md-mobile">
          6 uzmanlık alanında net teslimatlar.
        </h2>
      </div>

      <div class="grid grid-cols-1 gap-gutter-md">
        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-moonpik-coral-dark">01 · WEB &amp; SAAS</span>
            <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web" class="h-5 w-auto object-contain" loading="lazy" decoding="async">
          </div>
          <h3 class="font-headline text-headline-sm text-light-on-surface">Kurumsal Web ve SaaS Sistemleri</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Çok kiracılı yönetim paneli, özel alan adı yönlendirme ve yüksek SEO performansı.</p>
        </article>

        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-moonpik-coral-dark">02 · MOBİL</span>
            <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
          </div>
          <h3 class="font-headline text-headline-sm text-light-on-surface">iOS ve Android Mobil Uygulamalar</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Randevu, push bildirimleri, konum servisleri ve mağaza yayın süreçleri.</p>
        </article>

        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-moonpik-coral-dark">03 · B2B TİCARET</span>
            <img src="/studio/stitch/berbergo-store-logo.png" alt="BerberGo Store" class="h-5 w-auto object-contain" loading="lazy" decoding="async">
          </div>
          <h3 class="font-headline text-headline-sm text-light-on-surface">B2B Tedarik ve Bayi Portalları</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Kademeli fiyatlandırma, tekrarlı sipariş ve depo/stok entegrasyonları.</p>
        </article>

        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-moonpik-coral-dark">04 · KURUMSAL PORTAL</span>
            <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İEBO" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
          </div>
          <h3 class="font-headline text-headline-sm text-light-on-surface">Meslek Odası ve Üye Portalları</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Resmi duyuru dağıtımı, mevzuat arşivi ve dijital üye kimliği altyapısı.</p>
        </article>

        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-moonpik-coral-dark">05 · OYUN &amp; ETKİLEŞİM</span>
            <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">sports_esports</span>
          </div>
          <h3 class="font-headline text-headline-sm text-light-on-surface">Mobil Oyun ve Etkileşimli Deneyimler</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Yüksek akıcılıkta mobil oyun mekanikleri, skor tabloları ve ödül sistemleri.</p>
        </article>

        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-moonpik-coral-dark">06 · YAPAY ZEKÂ</span>
            <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">auto_awesome</span>
          </div>
          <h3 class="font-headline text-headline-sm text-light-on-surface">Yapay Zekâ ve İş Akışı Otomasyonu</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Kurum içi belge işleme, akıllı müşteri yönlendirme ve özel AI ajanları.</p>
        </article>
      </div>
    </section>

    <!-- Kapanış CTA -->
    <section class="px-gutter-md py-section-sm">
      <div class="cta-luminous-band rounded-xl p-gutter-lg text-light-on-primary flex flex-col gap-gutter-md">
        <span class="font-label text-label-md text-light-on-primary-container uppercase">TEKNİK KEŞİF</span>
        <h2 class="font-display text-display-md-mobile text-light-on-primary text-balance">
          Projeniz için doğru mimariyi birlikte seçelim.
        </h2>
        <a href="/iletisim" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-lg py-3 font-body text-label-lg text-light-primary">
          <span>Teklif ve süre planı al</span>
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
        </a>
      </div>
    </section>
  @include('studio.stitch.service-links')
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
      <button type="button" data-mp-action="action-6" aria-label="Menüyü kapat" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav class="flex flex-col gap-gutter-md py-gutter-lg">
      <a href="/" class="font-body text-headline-sm text-light-on-surface">Ana Sayfa</a>
      <a href="/projeler" class="font-body text-headline-sm text-light-on-surface">Projeler</a>
      <a href="/hizmetler" class="font-body text-headline-sm text-moonpik-teal">Hizmetler</a>
      <a href="/sektorler" class="font-body text-headline-sm text-light-on-surface">Sektörler</a>
      <a href="/hakkimizda" class="font-body text-headline-sm text-light-on-surface">Hakkımızda</a>
      <a href="/iletisim" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span>Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
