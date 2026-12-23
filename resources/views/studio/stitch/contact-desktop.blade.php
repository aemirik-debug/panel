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
        <a href="/hizmetler" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Hizmetler</span>
        </a>
        <a href="/sektorler" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Sektörler</span>
        </a>
        <a href="/#surec" class="font-body text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:text-moonpik-teal whitespace-nowrap">
          <span data-design-text-token="label-lg">Süreç</span>
        </a>
        <a href="#teklif-formu" aria-current="page" class="font-body text-label-lg text-moonpik-teal border-b-2 border-moonpik-coral pb-0.5 whitespace-nowrap">
          <span data-design-text-token="label-lg">Teklif Al</span>
        </a>
      </nav>

      <div class="flex shrink-0 items-center gap-gutter-xs sm:gap-gutter-sm">
        <!-- COMPONENT: button-with-icon -->
        <a href="#teklif-formu" class="inline-flex items-center justify-center gap-gutter-xs sm:gap-gutter-sm rounded-full bg-moonpik-teal px-3.5 py-2 sm:px-gutter-lg sm:py-2.5 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-moonpik-coral focus-visible:ring-offset-2 whitespace-nowrap">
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
        <span class="text-moonpik-teal">Teklif Al ve İletişim</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
          <div class="inline-flex items-center gap-gutter-sm">
            <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
            <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">
              TEKLİF AL VE İLETİŞİM
            </span>
          </div>
          <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">
            Projenizi netleştirelim, yol haritanızı çıkaralım.
          </h1>
          <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose" data-design-text-token="body-lg">
            Aklınızdaki web platformu, mobil uygulama, çok kiracılı SaaS veya yapay zekâ otomasyonu fikrini paylaşın; teknik ekibimizle kapsam, mimari ve takvim önerisini birlikte hazırlayalım.
          </p>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-gutter-sm rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
          <span class="font-label text-label-md text-moonpik-teal uppercase" data-design-text-token="label-md">24 SAATTE DÖNÜŞ</span>
          <p class="font-body text-body-md text-light-on-surface" data-design-text-token="body-md">
            Her talep doğrudan ürün ve mühendislik ekibimiz tarafından incelenir; ilk değerlendirme ve görüşme takvimi 1 iş günü içinde iletilir.
          </p>
        </div>
      </div>
    </section>

    <!-- Ana Teklif Formu ve Doğrudan İletişim Sahnesi -->
    <section id="teklif-formu" data-mp-id="teklif-formu" class="mx-auto max-w-7xl px-page-margin pb-section-lg">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <!-- Sol: Etkileşimli Proje Teklif Formu -->
        <div class="lg:col-span-7 rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg sm:p-gutter-xl">
          <div class="flex flex-col gap-gutter-xs pb-gutter-lg border-b border-light-outline-variant">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase" data-design-text-token="label-sm">PROJE BİLGİLERİ</span>
            <h2 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Proje kapsamınızı seçin</h2>
          </div>

          <form method="post" action="{{ route('contact.store') }}" id="project-quote-form" data-mp-id="project-quote-form" class="mt-gutter-lg flex flex-col gap-gutter-lg">
@csrf
<input type="hidden" name="_studio_quote" value="1">
@include('studio.stitch.form-feedback')

            <!-- Proje Türü Seçimi -->
            <div class="flex flex-col gap-gutter-sm">
              <span class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Hangi alanda çalışmak istersiniz?</span>
              <div class="flex flex-wrap gap-gutter-sm" role="group" aria-label="Proje türü seçimi">
                <button type="button" data-mp-action="action-2" class="project-type-chip rounded-full border border-moonpik-teal bg-moonpik-teal px-gutter-md py-2 font-body text-label-md text-light-on-primary transition-colors duration-state-change">
                  Web Platformu / Portal
                </button>
                <button type="button" data-mp-action="action-3" class="project-type-chip rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2 font-body text-label-md text-light-on-surface transition-colors duration-state-change hover:border-moonpik-teal">
                  Mobil Uygulama
                </button>
                <button type="button" data-mp-action="action-4" class="project-type-chip rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2 font-body text-label-md text-light-on-surface transition-colors duration-state-change hover:border-moonpik-teal">
                  Özel SaaS / CRM
                </button>
                <button type="button" data-mp-action="action-5" class="project-type-chip rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2 font-body text-label-md text-light-on-surface transition-colors duration-state-change hover:border-moonpik-teal">
                  E-Ticaret / B2B
                </button>
                <button type="button" data-mp-action="action-6" class="project-type-chip rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2 font-body text-label-md text-light-on-surface transition-colors duration-state-change hover:border-moonpik-teal">
                  Yapay Zekâ Otomasyonu
                </button>
                <button type="button" data-mp-action="action-7" class="project-type-chip rounded-full border border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2 font-body text-label-md text-light-on-surface transition-colors duration-state-change hover:border-moonpik-teal">
                  Kurumsal Dönüşüm
                </button>
              </div>
              <input name="subject" type="hidden" id="selected-project-type" data-mp-id="selected-project-type" value="{{ old('subject', $quoteSubject ?: 'Web Platformu / Portal') }}">
              @if ($quoteSubject)<p class="font-body text-body-sm text-light-on-surface-variant">Teklif konusu <span>{{ $quoteSubject }}</span></p>@endif
            </div>

            <!-- İletişim Alanları -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-1.5">
                <label for="full-name" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Ad Soyad</label>
                <input name="name" id="full-name" data-mp-id="full-name" type="text" required placeholder="Örn. Emre Yılmaz" class="rounded-lg border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-moonpik-teal focus:ring-moonpik-teal" value="{{ old('name') }}">
              </div>
              <div class="flex flex-col gap-1.5">
                <label for="company-name" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Şirket veya Kurum</label>
                <input name="company" id="company-name" data-mp-id="company-name" type="text" placeholder="Örn. Anadolu Lojistik A.Ş." class="rounded-lg border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-moonpik-teal focus:ring-moonpik-teal" value="{{ old('company') }}">
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="flex flex-col gap-1.5">
                <label for="email-address" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">E-posta</label>
                <input name="email" id="email-address" data-mp-id="email-address" type="email" required placeholder="ornek@sirketiniz.com" class="rounded-lg border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-moonpik-teal focus:ring-moonpik-teal" value="{{ old('email') }}">
              </div>
              <div class="flex flex-col gap-1.5">
                <label for="phone-number" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Telefon</label>
                <input name="phone" id="phone-number" data-mp-id="phone-number" type="tel" placeholder="+90 5XX XXX XX XX" class="rounded-lg border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-moonpik-teal focus:ring-moonpik-teal" value="{{ old('phone') }}">
              </div>
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="target-timeline" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Hedeflenen Süre</label>
              <select name="timeline" id="target-timeline" data-mp-id="target-timeline" class="rounded-lg border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface focus:border-moonpik-teal focus:ring-moonpik-teal">
                <option value="2–4 Hafta (Hızlı Başlangıç / MVP)">2–4 Hafta (Hızlı Başlangıç / MVP)</option>
                <option value="1–2 Ay (Standart Proje)">1–2 Ay (Standart Proje)</option>
                <option value="3+ Ay (Kapsamlı Sistem)">3+ Ay (Kapsamlı Sistem)</option>
                <option value="Henüz Net Değil">Henüz Net Değil</option>
              </select>
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="project-notes" class="font-body text-label-lg text-light-on-surface" data-design-text-token="label-lg">Proje Özeti ve Beklentileriniz</label>
              <textarea name="message" maxlength="5000" id="project-notes" data-mp-id="project-notes" rows="4" required placeholder="Çözmek istediğiniz problem, hedef kullanıcı kitleniz ve varsa entegrasyon ihtiyaçlarınızdan kısaca bahsedin." class="rounded-lg border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-moonpik-teal focus:ring-moonpik-teal">{{ old('message') }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pt-gutter-xs">
              <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-moonpik-teal px-gutter-xl py-3.5 font-body text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-moonpik-coral focus-visible:ring-offset-2">
                <span data-design-text-token="label-lg">Teklif Talebini Gönder</span>
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">send</span>
              </button>
              <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                Bilgileriniz yalnızca proje değerlendirmesi için kullanılır.
              </span>
            </div>

</form>

          <!-- Form Gönderim Onay Kartı -->
          <div id="quote-confirmation" data-mp-id="quote-confirmation" hidden class="mt-gutter-lg rounded-xl border border-moonpik-teal bg-light-secondary-container p-gutter-lg text-light-on-secondary-container">
            <div class="flex items-start gap-gutter-md">
              <span class="material-symbols-outlined text-headline-sm text-moonpik-teal shrink-0" aria-hidden="true">check_circle</span>
              <div class="flex flex-col gap-1">
                <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Talebiniz ekibimize ulaştı.</h3>
                <p id="quote-confirmation-text" data-mp-id="quote-confirmation-text" class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md"></p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sağ: Aydınlık Vurgulu Doğrudan İletişim & Görüşme Süreci -->
        <aside class="lg:col-span-5 hero-luminous-stage overflow-hidden rounded-xl p-gutter-lg sm:p-gutter-xl text-light-on-primary">
          <div class="hero-grid-overlay pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
          <div class="relative z-10 flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <div class="flex h-12 items-center justify-center rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest px-gutter-md py-1.5">
                <img src="/studio/stitch/moonpik.svg" alt="MoonPik Teknoloji logosu" class="h-full w-auto object-contain" loading="lazy" decoding="async">
              </div>
              <span class="rounded-full border border-light-on-primary/25 bg-light-on-primary/10 px-gutter-md py-1 font-label text-label-sm text-light-on-primary-container uppercase">
                DOĞRUDAN İLETİŞİM
              </span>
            </div>

            <div class="flex flex-col gap-gutter-xs">
              <h2 class="font-headline text-headline-md text-light-on-primary" data-design-text-token="headline-md">
                Doğrudan ulaşmak ister misiniz?
              </h2>
              <p class="font-body text-body-md text-light-on-primary-container" data-design-text-token="body-md">
                Hızlı ön görüşme veya teknik keşif toplantısı için e-posta ya da telefon üzerinden doğrudan bize yazabilirsiniz.
              </p>
            </div>

            <div class="flex flex-col gap-gutter-sm rounded-lg border border-light-on-primary/20 bg-light-on-primary/5 p-gutter-md">
              @if ($companyEmail)<a href="mailto:{{ $companyEmail }}" class="flex items-center justify-between gap-gutter-sm rounded-lg px-gutter-sm py-2 transition-colors duration-state-change hover:bg-light-on-primary/10">
                <div class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-title-lg text-moonpik-coral" aria-hidden="true">mail</span>
                  <div class="flex flex-col">
                    <span class="font-label text-label-sm text-light-on-primary-container uppercase">E-POSTA</span>
                    <span class="font-body text-title-lg text-light-on-primary">{{ $companyEmail }}</span>
                  </div>
                </div>
                <span class="material-symbols-outlined text-title-lg text-light-on-primary-container" aria-hidden="true">arrow_outward</span>
              </a>@endif

              <div class="border-t border-light-on-primary/15"></div>

              @if ($companyPhone)<a href="tel:{{ $companyPhoneLink }}" class="flex items-center justify-between gap-gutter-sm rounded-lg px-gutter-sm py-2 transition-colors duration-state-change hover:bg-light-on-primary/10">
                <div class="flex items-center gap-gutter-sm">
                  <span class="material-symbols-outlined text-title-lg text-moonpik-coral" aria-hidden="true">call</span>
                  <div class="flex flex-col">
                    <span class="font-label text-label-sm text-light-on-primary-container uppercase">TELEFON</span>
                    <span class="font-label text-title-lg text-light-on-primary tabular-nums">{{ $companyPhone }}</span>
                  </div>
                </div>
                <span class="material-symbols-outlined text-title-lg text-light-on-primary-container" aria-hidden="true">arrow_outward</span>
              </a>@endif

              <div class="border-t border-light-on-primary/15"></div>

              <div class="flex items-center gap-gutter-sm px-gutter-sm py-2">
                <span class="material-symbols-outlined text-title-lg text-moonpik-coral" aria-hidden="true">location_on</span>
                <div class="flex flex-col">
                  <span class="font-label text-label-sm text-light-on-primary-container uppercase">MERKEZ</span>
                  @if ($companyAddress)<span class="font-body text-body-md text-light-on-primary">{{ $companyAddress }}</span>@endif
                </div>
              </div>
            </div>

            <!-- İlk Görüşme Adımları -->
            <div class="flex flex-col gap-gutter-sm">
              <span class="font-label text-label-sm text-light-on-primary-container uppercase">İLK GÖRÜŞMEDE NELER KONUŞUYORUZ?</span>
              <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-md text-light-on-surface flex flex-col gap-gutter-sm">
                <div class="flex items-start gap-gutter-sm">
                  <span class="font-label text-label-sm text-moonpik-coral-dark tabular-nums pt-0.5">01</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant"><strong class="text-light-on-surface">İhtiyaç ve Hedefler:</strong> Mevcut iş akışınızı ve çözmek istediğiniz temel darboğazı dinliyoruz.</p>
                </div>
                <div class="flex items-start gap-gutter-sm border-t border-light-outline-variant pt-gutter-sm">
                  <span class="font-label text-label-sm text-moonpik-coral-dark tabular-nums pt-0.5">02</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant"><strong class="text-light-on-surface">Mimari Önerisi:</strong> Hazır MoonPik modülleri veya sıfırdan özel geliştirme seçeneklerini netleştiriyoruz.</p>
                </div>
                <div class="flex items-start gap-gutter-sm border-t border-light-outline-variant pt-gutter-sm">
                  <span class="font-label text-label-sm text-moonpik-coral-dark tabular-nums pt-0.5">03</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant"><strong class="text-light-on-surface">Takvim ve Bütçe:</strong> Fazlandırılmış teslim planı ve şeffaf maliyet çerçevesi sunuyoruz.</p>
                </div>
              </div>
            </div>
          </div>
        </aside>
      </div>
    </section>

    <!-- Sık Sorulan Sorular -->
    <section class="border-t border-light-outline-variant bg-light-surface-container-low">
      <div class="mx-auto max-w-7xl px-page-margin py-section-lg">
        <div class="flex flex-col gap-gutter-sm max-w-2xl mb-section-sm">
          <span class="font-label text-label-md text-moonpik-coral-dark uppercase" data-design-text-token="label-md">SIK SORULAN SORULAR</span>
          <h2 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
            Teklif öncesi merak edilenler.
          </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
          <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">TESLİMAT MODELİ</span>
            <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Süreç nasıl ilerliyor?</h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Analiz ve arayüz onayının ardından düzenli aralıklarla çalışan ekranları test ortamında birlikte değerlendiririz.
            </p>
          </div>

          <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">ENTEGRASYON</span>
            <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Mevcut sistemlere bağlanır mı?</h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Evet. Muhasebe, ödeme altyapısı, SMS/WhatsApp bildirim servisleri ve kurum içi ERP sistemlerinize API üzerinden doğrudan bağlanıyoruz.
            </p>
          </div>

          <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-sm">
            <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">BAKIM &amp; DESTEK</span>
            <h3 class="font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">Yayın sonrası destek var mı?</h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Tüm projelerimizi izleme, güvenlik güncellemeleri ve yeni özellik geliştirme paketleriyle uzun vadeli olarak destekliyoruz.
            </p>
          </div>
        </div>
      </div>
    </section>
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
          <a href="/hizmetler" class="font-body text-body-md text-light-on-surface-variant hover:text-moonpik-teal" data-design-text-token="body-md">Hizmetler</a>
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
      <button type="button" data-mp-action="action-8" aria-label="Menüyü kapat" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav class="flex flex-col gap-gutter-md py-gutter-lg">
      <a href="/projeler" class="font-body text-headline-sm text-light-on-surface">Projeler</a>
      <a href="/hizmetler" class="font-body text-headline-sm text-light-on-surface">Hizmetler</a>
      <a href="/sektorler" class="font-body text-headline-sm text-light-on-surface">Sektörler</a>
      <a href="/#surec" class="font-body text-headline-sm text-light-on-surface">Süreç</a>
      <a href="#teklif-formu" data-mp-action="action-8" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span data-design-text-token="label-lg">Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
