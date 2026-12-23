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
        <span class="text-moonpik-teal">Sektör Çözümleri</span>
      </nav>

      <div class="inline-flex items-center gap-gutter-sm">
        <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase">SEKTÖR ÇÖZÜMLERİ VE MODÜLLER</span>
      </div>

      <h1 class="font-display text-display-lg-mobile text-light-on-surface text-balance" data-design-text-token="display-lg-mobile">
        Her sektörün iş akışına uygun dijital omurga.
      </h1>

      <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
        Kanıtlanmış SaaS ve mobil modüllerimizi sektörünüze uyarlayarak projenize uygun bir takvimle yayına alıyoruz.
      </p>
    </section>

    <!-- İnteraktif Sektör Seçici -->
    <section class="px-gutter-md pb-section-sm">
      <div class="overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
        <div class="grid grid-cols-2 border-b border-light-outline-variant bg-light-surface-container-low" role="tablist" aria-label="Sektör seçimi">
          <button type="button" role="tab" aria-selected="true" data-mp-action="action-2" id="mobile-msec-0" data-mp-id="msec-0" class="flex items-center gap-gutter-xs border-b-2 border-moonpik-coral bg-light-surface-container-lowest p-3 text-left">
            <img src="/studio/brand-berbergo-beauty.png" alt="Salon" class="h-5 w-5 object-contain shrink-0" loading="lazy" decoding="async">
            <span class="font-body text-body-sm font-semibold text-light-on-surface">Salon &amp; Bakım</span>
          </button>
          <button type="button" role="tab" aria-selected="false" data-mp-action="action-3" id="mobile-msec-1" data-mp-id="msec-1" class="flex items-center gap-gutter-xs border-b-2 border-transparent p-3 text-left">
            <img src="/studio/stitch/berbergo-store-logo.png" alt="B2B" class="h-5 w-5 object-contain shrink-0" loading="lazy" decoding="async">
            <span class="font-body text-body-sm font-semibold text-light-on-surface-variant">B2B Ticaret</span>
          </button>
          <button type="button" role="tab" aria-selected="false" data-mp-action="action-4" id="mobile-msec-2" data-mp-id="msec-2" class="flex items-center gap-gutter-xs border-b-2 border-transparent border-t border-light-outline-variant p-3 text-left">
            <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="Oda" class="h-5 w-5 object-contain shrink-0" loading="lazy" decoding="async">
            <span class="font-body text-body-sm font-semibold text-light-on-surface-variant">Meslek Odası</span>
          </button>
          <button type="button" role="tab" aria-selected="false" data-mp-action="action-5" id="mobile-msec-3" data-mp-id="msec-3" class="flex items-center gap-gutter-xs border-b-2 border-transparent border-t border-light-outline-variant p-3 text-left">
            <img src="/studio/stitch/moonpik.svg" alt="Eğitim" class="h-5 w-5 object-contain shrink-0" loading="lazy" decoding="async">
            <span class="font-body text-body-sm font-semibold text-light-on-surface-variant">Eğitim &amp; Medya</span>
          </button>
        </div>

        <div class="hero-luminous-stage p-gutter-lg text-light-on-primary">
          <div class="hero-grid-overlay pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"></div>
          <div class="relative z-10 flex flex-col gap-gutter-md">
            <div class="inline-flex items-center gap-gutter-sm self-start rounded-lg bg-light-surface-container-lowest px-3 py-1.5">
              <img id="mobile-msec-logo" data-mp-id="msec-logo" src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
            </div>

            <h2 id="mobile-msec-title" data-mp-id="msec-title" class="font-headline text-headline-lg-mobile text-light-on-primary text-balance">
              Güzellik, Kuaför ve Bakım Salonları İçin Tam Operasyon
            </h2>

            <p id="mobile-msec-desc" data-mp-id="msec-desc" class="font-body text-body-md text-light-on-primary-container text-pretty">
              Randevu takvimi, kalan seans takibi, personel primleri ve kampanya paylaşımını tek sistemde toplar.
            </p>

            <div class="grid grid-cols-1 gap-gutter-sm">
              <div class="rounded-lg bg-light-surface-container-lowest p-gutter-md text-light-on-surface">
                <span class="font-label text-label-sm text-moonpik-coral-dark">MODÜL 01</span>
                <h3 id="mobile-msec-m1-t" data-mp-id="msec-m1-t" class="font-headline text-title-lg mt-0.5">Online Randevu &amp; Seans Takibi</h3>
                <p id="mobile-msec-m1-d" data-mp-id="msec-m1-d" class="font-body text-body-sm text-light-on-surface-variant mt-1">Paket satışı, kalan seans düşümü ve otomatik hatırlatmalar.</p>
              </div>
              <div class="rounded-lg bg-light-surface-container-lowest p-gutter-md text-light-on-surface">
                <span class="font-label text-label-sm text-moonpik-coral-dark">MODÜL 02</span>
                <h3 id="mobile-msec-m2-t" data-mp-id="msec-m2-t" class="font-headline text-title-lg mt-0.5">Keşfet &amp; Kampanya Vitrini</h3>
                <p id="mobile-msec-m2-d" data-mp-id="msec-m2-d" class="font-body text-body-sm text-light-on-surface-variant mt-1">Konum bazlı yeni müşteri keşfi ve hikâye akışı.</p>
              </div>
            </div>

            <a href="/iletisim" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-light-primary">
              <span>Sektörünüze özel teklif iste</span>
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Teslimat Modelleri -->
    <section class="border-t border-light-outline-variant bg-light-surface-container-low px-gutter-md py-section-sm flex flex-col gap-gutter-md">
      <span class="font-label text-label-md text-moonpik-coral-dark uppercase">TESLİMAT MODELLERİ</span>
      <h2 class="font-display text-display-md-mobile text-light-on-surface text-balance">Üç esnek başlangıç modeli.</h2>

      <div class="grid grid-cols-1 gap-gutter-md">
        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-moonpik-coral-dark">01 · HIZLI KURULUM</span>
          <h3 class="font-headline text-headline-sm text-light-on-surface">Sektöre Özel Hazır Paket</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Özel alan adı, SSL ve yönetim paneliyle günler içinde yayına çıkış.</p>
        </article>
        <article class="rounded-xl border border-moonpik-teal bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-moonpik-coral-dark">02 · MODÜLER UYARLAMA</span>
          <h3 class="font-headline text-headline-sm text-light-on-surface">Hibrit SaaS &amp; Mobil Ekosistem</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Kanıtlanmış randevu ve B2B modüllerinin markanıza uyarlanması.</p>
        </article>
        <article class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
          <span class="font-label text-label-sm text-moonpik-coral-dark">03 · ÖZEL MÜHENDİSLİK</span>
          <h3 class="font-headline text-headline-sm text-light-on-surface">Sıfırdan Kurumsal Yazılım</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Kurum içi ERP, özel pazaryeri ve yapay zekâ iş akışları.</p>
        </article>
      </div>
    </section>

    <!-- Kapanış CTA -->
    <section class="px-gutter-md py-section-sm">
      <div class="cta-luminous-band rounded-xl p-gutter-lg text-light-on-primary flex flex-col gap-gutter-md">
        <span class="font-label text-label-md text-light-on-primary-container uppercase">SEKTÖRÜNÜZÜ KONUŞALIM</span>
        <h2 class="font-display text-display-md-mobile text-light-on-primary text-balance">
          En uygun yazılım modelini birlikte belirleyelim.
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
      <button type="button" data-mp-action="action-6" aria-label="Menüyü kapat" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav class="flex flex-col gap-gutter-md py-gutter-lg">
      <a href="/" class="font-body text-headline-sm text-light-on-surface">Ana Sayfa</a>
      <a href="/projeler" class="font-body text-headline-sm text-light-on-surface">Projeler</a>
      <a href="/hizmetler" class="font-body text-headline-sm text-light-on-surface">Hizmetler</a>
      <a href="/sektorler" class="font-body text-headline-sm text-moonpik-teal">Sektörler</a>
      <a href="/hakkimizda" class="font-body text-headline-sm text-light-on-surface">Hakkımızda</a>
      <a href="/iletisim" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span>Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
