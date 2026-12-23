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
        <span class="text-moonpik-teal">Teklif Al ve İletişim</span>
      </nav>

      <div class="inline-flex items-center gap-gutter-sm">
        <span class="inline-block h-2.5 w-2.5 rounded-sm bg-moonpik-coral" aria-hidden="true"></span>
        <span class="font-label text-label-md text-moonpik-coral-dark uppercase">PROJE TEKLİFİ VE KEŞİF</span>
      </div>

      <h1 class="font-display text-display-lg-mobile text-light-on-surface text-balance" data-design-text-token="display-lg-mobile">
        Projeniz için net takvim ve maliyet çıkaralım.
      </h1>

      <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
        İşinizi ve ihtiyacınızı paylaşın. Ekibimiz kapsamı değerlendirmek için sizinle iletişime geçsin.
      </p>
    </section>

    <!-- Form Alanı -->
    <section class="px-gutter-md pb-section-sm">
      <form method="post" action="{{ route('contact.store') }}" id="mobile-mobile-quote-form" data-mp-id="mobile-quote-form" class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
@csrf
<input type="hidden" name="_studio_quote" value="1">
@include('studio.stitch.form-feedback')
<input type="hidden" name="subject" value="{{ old('subject', $quoteSubject ?: 'Web ve SaaS') }}">
        <div>
          @if ($quoteSubject)<p class="mb-2 font-body text-body-sm text-light-on-surface-variant">Teklif konusu <span>{{ $quoteSubject }}</span></p>@endif
          <span class="block font-label text-label-md text-light-on-surface uppercase mb-2">1. Proje Türü</span>
          <div class="flex flex-wrap gap-2">
            <button type="button" data-mp-action="action-2" class="scope-chip rounded-full border border-moonpik-teal bg-moonpik-teal px-3 py-1.5 font-body text-body-sm text-light-on-primary">Web &amp; SaaS</button>
            <button type="button" data-mp-action="action-2" class="scope-chip rounded-full border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-body text-body-sm text-light-on-surface">Mobil Uygulama</button>
            <button type="button" data-mp-action="action-2" class="scope-chip rounded-full border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-body text-body-sm text-light-on-surface">B2B Ticaret</button>
            <button type="button" data-mp-action="action-2" class="scope-chip rounded-full border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-body text-body-sm text-light-on-surface">Kurumsal Portal</button>
            <button type="button" data-mp-action="action-2" class="scope-chip rounded-full border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-body text-body-sm text-light-on-surface">AI Otomasyon</button>
          </div>
        </div>

        <div class="flex flex-col gap-1">
          <label for="mobile-m-name" class="font-label text-label-md text-light-on-surface">Ad Soyad</label>
          <input name="name" id="mobile-m-name" data-mp-id="m-name" type="text" required placeholder="Örn. Ahmet Yılmaz" class="rounded-lg border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-moonpik-teal focus:ring-moonpik-teal" value="{{ old('name') }}">
        </div>

        <div class="flex flex-col gap-1">
          <label for="mobile-m-email" class="font-label text-label-md text-light-on-surface">E-posta Adresi</label>
          <input name="email" id="mobile-m-email" data-mp-id="m-email" type="email" required placeholder="ornek@kurum.com" class="rounded-lg border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-moonpik-teal focus:ring-moonpik-teal" value="{{ old('email') }}">
        </div>

        <div class="flex flex-col gap-1">
          <label for="mobile-m-phone" class="font-label text-label-md text-light-on-surface">Telefon</label>
          <input name="phone" id="mobile-m-phone" data-mp-id="m-phone" type="tel" placeholder="+90 5XX XXX XX XX" class="rounded-lg border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-moonpik-teal focus:ring-moonpik-teal" value="{{ old('phone') }}">
        </div>

        <div class="flex flex-col gap-1">
          <label for="mobile-m-notes" class="font-label text-label-md text-light-on-surface">Proje Özeti</label>
          <textarea name="message" maxlength="5000" id="mobile-m-notes" data-mp-id="m-notes" rows="3" placeholder="Hedeflediğiniz kullanıcı kitlesi ve temel özellikleri kısaca yazın..." class="rounded-lg border border-light-outline-variant bg-light-surface px-3 py-2.5 font-body text-body-md text-light-on-surface focus:border-moonpik-teal focus:ring-moonpik-teal" required>{{ old('message') }}</textarea>
        </div>

        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary transition-colors hover:bg-light-primary">
          <span>Teklif talebini gönder</span>
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">send</span>
        </button>

        <div id="mobile-m-form-success" data-mp-id="m-form-success" hidden class="rounded-lg border border-moonpik-teal bg-light-secondary-container p-gutter-md">
          <p class="font-body text-body-sm font-semibold text-light-on-secondary-container">
            Talebiniz alındı. Mühendislik ekibimiz en geç değerlendirme sonrasında dönüş yapacaktır.
          </p>
        </div>

</form>
    </section>

    <!-- Doğrudan İletişim Kartı -->
    <section class="px-gutter-md pb-section-sm">
      <div class="hero-luminous-stage rounded-xl p-gutter-lg text-light-on-primary flex flex-col gap-gutter-md">
        <span class="font-label text-label-md text-light-on-primary-container uppercase">DOĞRUDAN İLETİŞİM</span>
        <h2 class="font-headline text-headline-lg-mobile text-light-on-primary">Hızlı görüşme planlayın.</h2>
        <div class="flex flex-col gap-gutter-sm border-t border-light-on-primary-container/20 pt-gutter-md">
          @if ($companyEmail)<a href="mailto:{{ $companyEmail }}" class="flex items-center gap-gutter-sm font-body text-body-md text-light-on-primary">
            <span class="material-symbols-outlined text-title-lg text-light-on-primary-container" aria-hidden="true">mail</span>
            <span>{{ $companyEmail }}</span>
          </a>@endif
          <div class="flex items-center gap-gutter-sm font-label text-body-md text-light-on-primary-container tabular-nums">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">call</span>
            @if ($companyPhone)<span>{{ $companyPhone }}</span>@endif
          </div>
          <div class="flex items-center gap-gutter-sm font-body text-body-sm text-light-on-primary-container">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">location_on</span>
            @if ($companyAddress)<span>{{ $companyAddress }}</span>@endif
          </div>
        </div>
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
      <button type="button" data-mp-action="action-3" aria-label="Menüyü kapat" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant text-light-on-surface">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
      </button>
    </header>
    <nav class="flex flex-col gap-gutter-md py-gutter-lg">
      <a href="/" class="font-body text-headline-sm text-light-on-surface">Ana Sayfa</a>
      <a href="/projeler" class="font-body text-headline-sm text-light-on-surface">Projeler</a>
      <a href="/hizmetler" class="font-body text-headline-sm text-light-on-surface">Hizmetler</a>
      <a href="/sektorler" class="font-body text-headline-sm text-light-on-surface">Sektörler</a>
      <a href="/hakkimizda" class="font-body text-headline-sm text-light-on-surface">Hakkımızda</a>
      <a href="/iletisim" class="mt-gutter-md inline-flex items-center justify-center rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-light-on-primary">
        <span>Proje teklifi iste</span>
      </a>
    </nav>
  </dialog>
