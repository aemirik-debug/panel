import { featuredSlugs, projectRecords } from './interactions';

export default function init(root, byId, listen) {
    const projects = projectRecords(root);
    const caseStudies = [
          {
            badge: 'KENDİ ÜRÜNÜMÜZ · MOBİL & SALON CRM',
            inProgress: false,
            logo: '/studio/brand-berbergo-beauty.png',
            logoAlt: 'BerberGo Beauty resmi logosu',
            title: 'BerberGo Beauty: Salon Operasyonu ve Keşfet Ekosistemi',
            summary: 'Berber, kuaför, güzellik salonu, lazer epilasyon merkezi ve tırnak stüdyoları için geliştirilen uçtan uca platform. Randevu, müşteri kartı, paket ve kalan seans takibi, ekip yönetimi ve gelir-gider tek panelde toplanırken müşteriler Keşfet vitriniyle yeni salonları bulur.',
            metrics: [
              { val: 'Tek Panel', lbl: 'Randevu & Seans' },
              { val: 'iOS & Android', lbl: 'Çift Uygulama' },
              { val: 'Akademi', lbl: 'Entegre Eğitim' }
            ],
            link: 'https://berbergo.com.tr',
            linkText: 'Ürünü web’de incele',
            mockup: `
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
                      <img
                        src="/studio/stitch/beauty-app.png"
                        alt="BerberGo Beauty İşletme Paneli mobil uygulama ekranı"
                        class="h-full w-full object-cover object-center"
                      >
                    </div>
                    <div class="flex items-center justify-center bg-light-surface-container-lowest py-1">
                      <div class="h-1 w-16 rounded-full bg-light-on-surface/25" aria-hidden="true"></div>
                    </div>
                  </div>
                </div>
              </div>
            `,
            pillars: [
              { tag: '01 · İŞ PROBLEMİ', title: 'Dağınık Takip ve Müşteri Kaybı', desc: 'Salonlar randevuları defterden, paket ve kalan seansları ayrı tablolardan takip ederken yeni müşteri keşfi için ek reklam bütçesi harcıyordu.' },
              { tag: '02 · GELİŞTİRİLEN ÇÖZÜM', title: 'CRM + Keşfet + Hikâye Akışı', desc: 'Randevu, seans, ekip ve kasa yönetimini tek işletme paneline; hikâye paylaşımı, kampanya ve konum bazlı keşfi müşteri uygulamasına bağladık.' },
              { tag: '03 · ÖLÇÜLEBİLİR SONUÇ', title: 'Sürekli Doluluk ve Gelir Şeffaflığı', desc: 'Seans unutmaları azaldı, salonlar kendi kampanya hikâyeleriyle doğrudan randevu topladı ve günlük kâr-zarar anlık izlenebilir hale geldi.' }
            ]
          },
          {
            badge: 'KENDİ ÜRÜNÜMÜZ · B2B MOBİL TEDARİK',
            inProgress: false,
            logo: '/studio/stitch/berbergo-store-logo.png',
            logoAlt: 'BerberGo Store resmi logosu',
            title: 'BerberGo Store: Salonlara Özel Profesyonel Tedarik Mağazası',
            summary: 'Güzellik ve bakım salonlarının profesyonel sarf malzemesi ve ekipman tedarik ettiği Android mağaza uygulaması. Ürün keşfi, hızlı tekrarlı sipariş ve Premium üyeliğe özel kademeli fiyatlandırma sunar.',
            metrics: [
              { val: 'Android', lbl: 'Mağaza Uygulaması' },
              { val: 'Premium', lbl: 'Özel Fiyat Baremi' },
              { val: 'B2B Stok', lbl: 'Doğrudan Tedarik' }
            ],
            link: 'https://store.berbergo.com.tr',
            linkText: 'Mağazayı web’de incele',
            mockup: `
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
                      <img
                        src="/studio/stitch/store-app.png"
                        alt="BerberGo Store Ana Sayfa mobil uygulama ekranı"
                        class="h-full w-full object-cover object-center"
                      >
                    </div>
                    <div class="flex items-center justify-center bg-light-surface-container-lowest py-1">
                      <div class="h-1 w-16 rounded-full bg-light-on-surface/25" aria-hidden="true"></div>
                    </div>
                  </div>
                </div>
              </div>
            `,
            pillars: [
              { tag: '01 · İŞ PROBLEMİ', title: 'Dağınık Tedarik ve Şeffaf Olmayan Fiyatlar', desc: 'Salonlar aynı ürünleri farklı toptancılardan yüksek fiyatlarla ve tutarsız stok bilgisiyle temin etmek zorunda kalıyordu.' },
              { tag: '02 · GELİŞTİRİLEN ÇÖZÜM', title: 'Üyeliğe Özel Fiyat Motoru & Hızlı Sepet', desc: 'BerberGo üyesi salonların Premium statüsünü otomatik tanıyan, toptan barem fiyatları anlık hesaplayan Android mağaza deneyimi kurduk.' },
              { tag: '03 · ÖLÇÜLEBİLİR SONUÇ', title: 'Tekrarlı Tedarik ve Ekosistem Bağlılığı', desc: 'Salonlar hem randevu yönetimini hem ürün tedarikini tek marka çatısı altında toplayarak sipariş süresini dakikalara indirdi.' }
            ]
          },
          {
            badge: 'KENDİ ÜRÜNÜMÜZ · ÇOK KİRACILI SAAS',
            inProgress: false,
            logo: '/studio/stitch/moonpik.svg',
            logoAlt: 'MoonPik Web resmi logosu',
            title: 'MoonPik Web Yönetim Sistemi: Merkezi SaaS Çekirdeği',
            summary: 'Birden fazla kurumsal web sitesini ve sektör portalını tek merkezden çalıştıran SaaS altyapısı. Teknik ekip tüm alan adlarını ve sürüm sağlığını izlerken, her müşteri kendi panelinden sayfalarını ve içeriklerini kolayca yönetir.',
            metrics: [
              { val: 'Çok Kiracılı', lbl: 'İzole Veri Şeması' },
              { val: 'Özel Domain', lbl: 'Otomatik SSL' },
              { val: 'Sektör Paketi', lbl: 'Hızlı Kurulum' }
            ],
            link: '',
            linkText: '',
            mockup: `
              <div class="relative w-full max-w-md py-1">
                <div class="device-spotlight-halo pointer-events-none absolute -inset-3 rounded-full" aria-hidden="true"></div>
                <div class="relative w-full rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest text-light-on-surface overflow-hidden">
                  <div class="flex items-center justify-between border-b border-light-outline-variant bg-light-surface-container-low px-gutter-md py-2.5">
                    <div class="flex items-center gap-1.5">
                      <span class="h-2.5 w-2.5 rounded-full bg-moonpik-coral" aria-hidden="true"></span>
                      <span class="h-2.5 w-2.5 rounded-full bg-light-outline" aria-hidden="true"></span>
                      <span class="h-2.5 w-2.5 rounded-full bg-moonpik-teal" aria-hidden="true"></span>
                    </div>
                    <span class="font-label text-label-sm text-light-on-surface-variant">panel.moonpikweb.com</span>
                    <img src="/studio/stitch/moonpik.svg" alt="MoonPik" class="h-4 w-auto object-contain">
                  </div>
                  <div class="relative h-28 w-full overflow-hidden border-b border-light-outline-variant">
                    <img src="/studio/crm.webp" alt="MoonPik Web çok kiracılı SaaS yönetim ekranı" class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-moonpik-teal/65 flex items-end p-gutter-md">
                      <span class="font-body text-label-lg text-light-on-primary">Merkezi SaaS Kontrol Konsolu · 28 Aktif Site</span>
                    </div>
                  </div>
                  <div class="p-gutter-md flex flex-col gap-gutter-sm">
                    <div class="grid grid-cols-3 gap-gutter-xs">
                      <div class="rounded-lg border border-light-outline-variant bg-light-surface p-2.5">
                        <span class="font-label text-label-sm text-light-on-surface-variant block">Aktif Site</span>
                        <span class="font-display text-title-lg text-moonpik-teal tabular-nums">28</span>
                      </div>
                      <div class="rounded-lg border border-light-outline-variant bg-light-surface p-2.5">
                        <span class="font-label text-label-sm text-light-on-surface-variant block">SSL Durumu</span>
                        <span class="font-display text-title-lg text-moonpik-teal tabular-nums">Ayrı</span>
                      </div>
                      <div class="rounded-lg border border-light-outline-variant bg-light-surface p-2.5">
                        <span class="font-label text-label-sm text-light-on-surface-variant block">Kurulum</span>
                        <span class="font-display text-title-lg text-moonpik-coral-dark tabular-nums">1 Gün</span>
                      </div>
                    </div>
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-sm flex items-center justify-between">
                      <div>
                        <span class="font-body text-label-lg text-light-on-surface block">anadoluhaber.com.tr</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">Haber Paketi · Editör Paneli Aktif</span>
                      </div>
                      <span class="rounded-full bg-light-secondary-container px-2.5 py-0.5 font-label text-label-sm text-light-on-secondary-container">Yayında</span>
                    </div>
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-sm flex items-center justify-between">
                      <div>
                        <span class="font-body text-label-lg text-light-on-surface block">ritimdansakademi.com</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">Dans Okulu Paketi · Seans Takibi</span>
                      </div>
                      <span class="rounded-full bg-light-secondary-container px-2.5 py-0.5 font-label text-label-sm text-light-on-secondary-container">Yayında</span>
                    </div>
                  </div>
                </div>
              </div>
            `,
            pillars: [
              { tag: '01 · İŞ PROBLEMİ', title: 'Her Site İçin Tekrar Eden Bakım Yükü', desc: 'Ayrı sunucularda çalışan kurumsal siteler güncelleme, güvenlik ve alan adı yönetiminde ciddi operasyon maliyeti oluşturuyordu.' },
              { tag: '02 · GELİŞTİRİLEN ÇÖZÜM', title: 'Tek Çekirdek, İzole Müşteri Panelleri', desc: 'Merkezi izleme konsoluna bağlı, sektöre özel hazır modüller ve her müşteriye özel sade içerik yönetim paneli sunan SaaS mimarisi kurduk.' },
              { tag: '03 · ÖLÇÜLEBİLİR SONUÇ', title: 'Hızlı Teslimat ve Sıfır Bakım Karmaşası', desc: 'Yeni kurumsal siteler kendi alan adıyla günler içinde yayına alınıyor; tüm güvenlik ve performans yamaları tek noktadan dağıtılıyor.' }
            ]
          },
          {
            badge: 'KURUMSAL REFERANS · ODA & MESLEK KURULUŞU',
            inProgress: true,
            logo: '/studio/stitch/istanbul-berberler-odasi.png',
            logoAlt: 'İstanbul Berberler Odası resmi logosu',
            title: 'İstanbul Erkek Berberleri Odası: Dijital Kurumsal Dönüşüm',
            summary: 'Meslek odasının kurumsal bilgilerini, resmi duyurularını ve üyelerine ulaşan dijital hizmetlerini tek çatı altında toplayan yeni nesil kurumsal web sitesi ve mobil uygulama altyapısı.',
            metrics: [
              { val: 'Web + Mobil', lbl: 'Üye Erişimi' },
              { val: 'Anlık Bildirim', lbl: 'Resmi Duyuru' },
              { val: 'Özel Panel', lbl: 'İçerik Yönetimi' }
            ],
            link: '',
            linkText: '',
            mockup: `
              <div class="relative w-full max-w-md py-1">
                <div class="device-spotlight-halo pointer-events-none absolute -inset-3 rounded-full" aria-hidden="true"></div>
                <div class="relative w-full rounded-xl border border-light-on-primary/25 bg-light-surface-container-lowest text-light-on-surface overflow-hidden">
                  <div class="flex items-center justify-between border-b border-light-outline-variant bg-moonpik-teal px-gutter-md py-2.5 text-light-on-primary">
                    <div class="flex items-center gap-2">
                      <div class="flex h-6 w-7 items-center justify-center rounded bg-light-surface-container-lowest p-0.5">
                        <img src="/studio/stitch/istanbul-berberler-odasi.png" alt="İEBO" class="h-full w-full object-contain">
                      </div>
                      <span class="font-label text-label-sm">İEBO Dijital Portal</span>
                    </div>
                    <span class="rounded-full bg-moonpik-coral-soft px-2.5 py-0.5 font-label text-label-sm text-moonpik-coral-dark">Geliştirme aşamasında</span>
                  </div>
                  <div class="relative h-28 w-full overflow-hidden border-b border-light-outline-variant">
                    <img src="/studio/haber.webp" alt="İstanbul Berberler Odası kurumsal portal görseli" class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-moonpik-teal/65 flex items-end p-gutter-md">
                      <span class="font-body text-label-lg text-light-on-primary">1921’den Bugüne Dijital Üye Ekosistemi</span>
                    </div>
                  </div>
                  <div class="p-gutter-md flex flex-col gap-gutter-sm">
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-sm">
                      <span class="font-label text-label-sm text-moonpik-coral-dark uppercase block">ÜYE HİZMETLERİ &amp; DUYURU</span>
                      <span class="font-body text-title-lg text-light-on-surface">Resmi Tarife, Mevzuat ve Eğitim Bildirimleri</span>
                    </div>
                    <div class="grid grid-cols-2 gap-gutter-xs">
                      <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-sm">
                        <span class="font-label text-label-sm text-light-on-surface-variant block">Kurumsal Web</span>
                        <span class="font-body text-label-lg text-moonpik-teal">Duyuru &amp; Arşiv</span>
                      </div>
                      <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-sm">
                        <span class="font-label text-label-sm text-light-on-surface-variant block">Mobil Uygulama</span>
                        <span class="font-body text-label-lg text-moonpik-teal">Üyeye Anlık Bildirim</span>
                      </div>
                    </div>
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-sm flex items-center justify-between">
                      <span class="font-body text-body-sm text-light-on-surface-variant">Oda Yönetim Paneli · Yetkili Yayın Akışı</span>
                      <span class="material-symbols-outlined text-moonpik-teal" aria-hidden="true">shield_person</span>
                    </div>
                  </div>
                </div>
              </div>
            `,
            pillars: [
              { tag: '01 · İŞ PROBLEMİ', title: 'Üyelere Dağınık ve Gecikmeli Bilgi Akışı', desc: 'Meslek odası duyuruları, eğitim takvimi ve kurumsal bilgilere üyelerin mobilden hızlı ve güvenilir biçimde ulaşması gerekiyordu.' },
              { tag: '02 · GELİŞTİRİLEN ÇÖZÜM', title: 'Entegre Kurumsal Portal ve Mobil Uygulamalar', desc: 'Oda yönetiminin kolayca güncelleyebildiği web portalı ile üyelere anlık bildirim ve hizmet erişimi sağlayan mobil uygulamalar tasarlandı.' },
              { tag: '03 · PROJE DURUMU', title: 'Geliştirme Aşamasında', desc: 'Kurumsal içerik mimarisi ve mobil bildirim altyapısı aktif olarak geliştiriliyor; yayın öncesi üye test aşamasına hazırlanıyor.' }
            ]
          }
        ];

        function selectCase(index) {
          const item = caseStudies[index];
          const project = projects[featuredSlugs[index]];
          if (!project || !item || !byId('case-logo-plaque')) return;
          const logoPlaque = byId('case-logo-plaque');
          logoPlaque.src = item.logo;
          logoPlaque.alt = item.logoAlt;

          byId('case-badge').textContent = item.badge;
          const statusEl = byId('case-status');
          statusEl.hidden = project.status !== 'soon';

          byId('case-title').textContent = project.title || item.title;
          byId('case-summary').textContent = project.summary || item.summary;

          byId('case-metrics').innerHTML = item.metrics.map((m, i) => `
            <div class="flex flex-col gap-1 ${i > 0 ? 'border-t sm:border-t-0 sm:border-l border-light-on-primary/15 pt-gutter-sm sm:pt-0 sm:pl-gutter-md' : ''}">
              <span class="font-display text-headline-sm text-light-on-primary tabular-nums" data-design-text-token="headline-sm">${m.val}</span>
              <span class="font-body text-body-sm text-light-on-primary-container" data-design-text-token="body-sm">${m.lbl}</span>
            </div>
          `).join('');

          const extLink = byId('case-external-link');
          if (project.website) {
            extLink.href = project.website;
            extLink.querySelector('span[data-design-text-token]').textContent = item.linkText;
            extLink.hidden = false;
          } else {
            extLink.hidden = true;
          }

          byId('case-mockup').innerHTML = item.mockup;

          byId('case-pillars').innerHTML = item.pillars.map((p) => `
            <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
              <span class="font-label text-label-sm text-moonpik-coral-dark uppercase" data-design-text-token="label-sm">${p.tag}</span>
              <h3 class="mt-1 font-body text-title-lg text-light-on-surface" data-design-text-token="title-lg">${p.title}</h3>
              <p class="mt-1 font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">${p.desc}</p>
            </div>
          `).join('');

          root.querySelectorAll('.case-tab').forEach((tab) => {
            const i = Number(tab.dataset.mpId.split('-').at(-1));
            const active = i === index;
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.classList.toggle('border-moonpik-coral', active);
            tab.classList.toggle('bg-light-surface-container-lowest', active);
            tab.classList.toggle('border-transparent', !active);
            const eyebrow = tab.querySelector('span:first-child');
            eyebrow.classList.toggle('text-moonpik-coral-dark', active);
            eyebrow.classList.toggle('text-light-on-surface-variant', !active);
          });
        }
    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-2': function (event) { selectCase(0) },
        'action-3': function (event) { selectCase(1) },
        'action-4': function (event) { selectCase(2) },
        'action-5': function (event) { selectCase(3) },
        'action-6': function (event) { selectCase(0); byId('vaka-vitrini').scrollIntoView({behavior:'smooth'}); },
        'action-7': function (event) { selectCase(1); byId('vaka-vitrini').scrollIntoView({behavior:'smooth'}); },
        'action-8': function (event) { selectCase(2); byId('vaka-vitrini').scrollIntoView({behavior:'smooth'}); },
        'action-9': function (event) { selectCase(3); byId('vaka-vitrini').scrollIntoView({behavior:'smooth'}); },
        'action-10': function (event) { byId('mobile-nav-drawer').close() },
    });
    const start = featuredSlugs.indexOf(root.dataset.activeProject);
    const first = featuredSlugs.findIndex(slug => projects[slug]);
    if (first >= 0) selectCase(start >= 0 && projects[featuredSlugs[start]] ? start : first);
}
