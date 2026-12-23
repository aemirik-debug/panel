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
@include('studio.stitch.project-data')

    <!-- Başlık -->
    <section class="px-gutter-md pt-gutter-xl pb-gutter-lg flex flex-col gap-gutter-md">
      <nav aria-label="Sayfa yolu" class="flex items-center gap-gutter-xs font-label text-label-md text-light-on-surface-variant">
        <a href="/" class="hover:text-moonpik-teal">Ana Sayfa</a>
        <span aria-hidden="true">/</span>
        <a href="/projeler" class="text-moonpik-teal">Projeler</a>
      </nav>

      <div class="inline-flex items-center gap-gutter-sm">
        <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase">{{ isset($activeProject) ? 'PROJE İNCELEMESİ' : 'ÜRÜNLER VE PROJELER' }}</span>
      </div>

      <h1 class="font-display text-display-lg-mobile text-light-on-surface text-balance" data-design-text-token="display-lg-mobile">
        {{ $activeProject?->title ?? 'Ürettiğimiz sistemler, ölçülebilir sonuçlar.' }}
      </h1>

      <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
        {{ isset($activeProject) ? strip_tags((string) $activeProject->description) : 'BerberGo ekosisteminden MoonPik Web’e ve geliştirdiğimiz kurumsal portallara kadar projelerimizi inceleyin.' }}
      </p>
    </section>

    <!-- Proje Kartları -->
    <section class="px-gutter-md pb-section-sm flex flex-col gap-gutter-lg">
      <!-- 1. BerberGo Beauty -->
      @if ($featureProjects->has('berbergo-beauty') && (! isset($activeProject) || $activeProject->slug === 'berbergo-beauty'))
<article class="overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
        <div class="hero-luminous-stage p-gutter-lg flex flex-col items-center gap-gutter-md">
          <div class="flex w-full items-center justify-between">
            <span class="rounded-lg bg-light-surface-container-lowest px-3 py-1.5">
              <img src="/studio/brand-berbergo-beauty.png" alt="BerberGo Beauty" class="h-7 w-auto object-contain" loading="lazy" decoding="async">
            </span>
            <span class="font-label text-label-sm text-light-on-primary-container">SAAS &amp; MOBİL</span>
          </div>
          <div class="w-48 overflow-hidden rounded-xl border border-light-on-primary-container/25 bg-light-surface-container-lowest p-1.5">
            <div class="aspect-[9/18] w-full overflow-hidden rounded-lg bg-light-surface">
              <img src="/studio/stitch/beauty-app.png" alt="BerberGo Beauty İşletme Paneli" class="h-full w-full object-cover object-center scale-105" loading="lazy" decoding="async">
            </div>
          </div>
        </div>
        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
          <h2 class="font-headline text-headline-md text-light-on-surface">{{ $featureProjects->get('berbergo-beauty')->title }}</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Güzellik ve bakım salonları için randevu, kalan seans takibi, personel primleri ve müşteri keşif uygulaması.
          </p>
          <a href="/projeler/berbergo-beauty" class="mt-gutter-xs inline-flex items-center gap-gutter-xs font-body text-label-lg text-moonpik-teal">
            <span>Projeyi incele</span>
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
          </a>
        </div>
      </article>
@endif

      <!-- 2. BerberGo Store -->
      @if ($featureProjects->has('berbergo-store') && (! isset($activeProject) || $activeProject->slug === 'berbergo-store'))
<article class="overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
        <div class="hero-luminous-stage p-gutter-lg flex flex-col items-center gap-gutter-md">
          <div class="flex w-full items-center justify-between">
            <span class="rounded-lg bg-light-surface-container-lowest px-3 py-1.5">
              <img src="/studio/stitch/berbergo-store-logo.png" alt="BerberGo Store" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
            </span>
            <span class="font-label text-label-sm text-light-on-primary-container">B2B TİCARET</span>
          </div>
          <div class="w-48 overflow-hidden rounded-xl border border-light-on-primary-container/25 bg-light-surface-container-lowest p-1.5">
            <div class="aspect-[9/18] w-full overflow-hidden rounded-lg bg-light-surface">
              <img src="/studio/stitch/store-app.png" alt="BerberGo Store Ana Sayfa" class="h-full w-full object-cover object-center scale-105" loading="lazy" decoding="async">
            </div>
          </div>
        </div>
        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
          <h2 class="font-headline text-headline-md text-light-on-surface">{{ $featureProjects->get('berbergo-store')->title }}</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Profesyonel salonlara özel kademeli fiyatlandırma, hızlı tekrarlı sepet ve canlı stok senkronlu B2B mağaza.
          </p>
          <a href="/projeler/berbergo-store" class="mt-gutter-xs inline-flex items-center gap-gutter-xs font-body text-label-lg text-moonpik-teal">
            <span>Projeyi incele</span>
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_outward</span>
          </a>
        </div>
      </article>
@endif

      <!-- 3. MoonPik Web -->
      @if ($featureProjects->has('moonpik-panel') && (! isset($activeProject) || $activeProject->slug === 'moonpik-panel'))
      <article class="overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
        <div class="hero-luminous-stage p-gutter-lg flex flex-col gap-gutter-md">
          <div class="flex items-center justify-between">
            <span class="rounded-lg bg-light-surface-container-lowest px-3 py-1.5">
              <img src="/studio/stitch/moonpik.svg" alt="MoonPik Web" class="h-6 w-auto object-contain" loading="lazy" decoding="async">
            </span>
            <span class="font-label text-label-sm text-light-on-primary-container">SAAS ÇEKİRDEK</span>
          </div>
          <div class="overflow-hidden rounded-lg border border-light-on-primary-container/25">
            <img src="/studio/crm.webp" alt="MoonPik Web Çok Kiracılı Mimari" class="aspect-[16/10] w-full object-cover" loading="lazy" decoding="async">
          </div>
        </div>
        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
          <h2 class="font-headline text-headline-md text-light-on-surface">{{ $featureProjects->get('moonpik-panel')->title }}</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Dans okulları, akademiler ve haber portalları için özel alan adlı, HTTPS destekli merkezi web platformu.
          </p>
          <a href="/projeler/moonpik-panel" class="mt-gutter-xs font-body text-label-lg text-moonpik-teal">Projeyi incele <span aria-hidden="true">↗</span></a>
        </div>
      </article>

      @endif

      <!-- 4. İstanbul Erkek Berberleri Odası -->
      @if ($featureProjects->has('istanbul-erkek-berberleri-odasi') && (! isset($activeProject) || $activeProject->slug === 'istanbul-erkek-berberleri-odasi'))
<article class="overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
        <div class="hero-luminous-stage p-gutter-lg flex flex-col gap-gutter-md">
          <div class="flex items-center justify-between">
            <span class="rounded-lg bg-light-surface-container-lowest px-3 py-1.5">
              <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İstanbul Erkek Berberleri Odası" class="h-7 w-auto object-contain" loading="lazy" decoding="async">
            </span>
            <span class="font-label text-label-sm text-light-on-primary-container">KURUMSAL PORTAL</span>
          </div>
          <div class="overflow-hidden rounded-lg border border-light-on-primary-container/25">
            <img src="/studio/haber.webp" alt="İstanbul Erkek Berberleri Odası Portalı" class="aspect-[16/10] w-full object-cover" loading="lazy" decoding="async">
          </div>
        </div>
        <div class="p-gutter-lg flex flex-col gap-gutter-sm">
          <h2 class="font-headline text-headline-md text-light-on-surface">{{ $featureProjects->get('istanbul-erkek-berberleri-odasi')->title }}</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Oda duyurularını ve üye hizmetlerini bir araya getirecek web sitesi ve mobil uygulamalar geliştirme aşamasında.
          </p>
          <a href="/projeler/istanbul-erkek-berberleri-odasi" class="mt-gutter-xs font-body text-label-lg text-moonpik-teal">Projeyi incele <span aria-hidden="true">↗</span></a>
        </div>
      </article>
@endif
    </section>

    @include('studio.stitch.more-projects')

    <!-- Kapanış CTA -->
    <section class="px-gutter-md pb-section-sm">
      <div class="cta-luminous-band rounded-xl p-gutter-lg text-light-on-primary flex flex-col gap-gutter-md">
        <span class="font-label text-label-md text-light-on-primary-container uppercase">YENİ PROJE</span>
        <h2 class="font-display text-display-md-mobile text-light-on-primary text-balance">
          Sizin projenizi de canlıya alalım.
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
        @include('studio.stitch.footer-contact', ['wideFooter' => false])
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
      <a href="/projeler" class="font-body text-headline-sm text-moonpik-teal">Projeler</a>
      <a href="/hizmetler" class="font-body text-headline-sm text-light-on-surface">Hizmetler</a>
      <a href="/sektorler" class="font-body text-headline-sm text-light-on-surface">Sektörler</a>
      <a href="/hakkimizda" class="font-body text-headline-sm text-light-on-surface">Hakkımızda</a>
      <a href="/iletisim" class="font-body text-headline-sm text-light-on-surface">İletişim</a>
      <a href="/iletisim" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span>Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
