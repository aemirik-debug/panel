import { animateShowcase, enableProjectDetails, featuredSlugs, projectRecords } from './interactions';

export default function init(root, byId, listen) {
    let currentHeroIndex = null;
    const records = projectRecords(root);
    const tabs = [...root.querySelectorAll('[data-hero-tab]')];
    const visible = tabs.map(tab => Number(tab.dataset.heroTab));

        function selectHeroProject(index) {
          const previous = currentHeroIndex;
          currentHeroIndex = index;
          const counterEl = byId('hero-slide-counter');
          if (counterEl) {
            counterEl.textContent = [visible.indexOf(index) + 1, visible.length].map(n => String(n).padStart(2,'0')).join(' / ');
          }
          root.querySelectorAll('[data-hero-panel]').forEach((panel, idx) => {
            panel.hidden = idx !== index;
            if (idx === index && previous !== null && previous !== index) animateShowcase(panel, Math.sign(index - previous));
          });
          tabs.forEach((tab) => {
            const idx = Number(tab.dataset.heroTab);
            const eyebrow = tab.querySelector('.hero-tab-eyebrow');
            if (idx === index) {
              tab.setAttribute('aria-selected', 'true');
              tab.classList.add('border-moonpik-coral', 'bg-light-surface-container-lowest');
              tab.classList.remove('border-transparent');
              if (eyebrow) {
                eyebrow.classList.add('text-moonpik-coral-dark');
                eyebrow.classList.remove('text-light-on-surface-variant');
              }
            } else {
              tab.setAttribute('aria-selected', 'false');
              tab.classList.remove('border-moonpik-coral', 'bg-light-surface-container-lowest');
              tab.classList.add('border-transparent');
              if (eyebrow) {
                eyebrow.classList.remove('text-moonpik-coral-dark');
                eyebrow.classList.add('text-light-on-surface-variant');
              }
            }
          });
        }

        function stepHeroProject(delta) {
          if (!visible.length) return;
          const nextIndex = (visible.indexOf(currentHeroIndex) + delta + visible.length) % visible.length;
          selectHeroProject(visible[nextIndex]);
        }

        const sectorData = [
          {
            eyebrow: 'SEKTÖR KURGUSU · DANS OKULU',
            title: 'Dans okulu için uçtan uca sınıf ve seans yönetimi',
            desc: 'Ders programı, eğitmenler, sınıf kayıtları, paketler ve seans takibi tek yönetim panelinde toplanır; öğrenciler mobil veya web üzerinden kolayca ders ayırtır.',
            solution: 'Dans okulu yazılımı',
            modules: [
              { icon: 'calendar_month', name: 'Ders Programı', sub: 'Haftalık salon ve grup takvimi' },
              { icon: 'groups', name: 'Eğitmenler & Kayıtlar', sub: 'Sınıf kontenjan ve yoklama' },
              { icon: 'confirmation_number', name: 'Paket & Seans', sub: 'Kalan ders hakkı ve yenileme' },
              { icon: 'payments', name: 'Ödeme & Rapor', sub: 'Üyelik ve eğitmen hak edişi' }
            ]
          },
          {
            eyebrow: 'SEKTÖR KURGUSU · EMLAK OFİSİ',
            title: 'Emlak ofisi için filtrelenebilir portföy ve talep sistemi',
            desc: 'Filtrelenebilir ilanlar, portföy yönetimi, danışman profilleri ve başvuru talepleri tek merkezde birleşir; her danışman kendi ilanlarını kolayca günceller.',
            solution: 'Emlak ofisi portalı',
            modules: [
              { icon: 'search', name: 'Filtrelenebilir İlanlar', sub: 'Konum, fiyat ve özellik araması' },
              { icon: 'apartment', name: 'Portföy Yönetimi', sub: 'Satılık ve kiralık durum takibi' },
              { icon: 'badge', name: 'Danışman Profilleri', sub: 'Bölge uzmanlığı ve iletişim' },
              { icon: 'inbox', name: 'Başvuru Talepleri', sub: 'Müşteri dönüş ve randevu kaydı' }
            ]
          },
          {
            eyebrow: 'SEKTÖR KURGUSU · HABER KURULUŞU',
            title: 'Haber kuruluşu için hızlı editör ve yayın akışı portalı',
            desc: 'Kategoriler, yazarlar, editör paneli ve planlı yayın akışı ile yüksek trafikli okuma deneyimi; anlık son dakika ve duyuru yönetimi.',
            solution: 'Haber ve içerik portalı',
            modules: [
              { icon: 'category', name: 'Kategoriler & Etiketler', sub: 'Dinamik gündem ve arşiv yapısı' },
              { icon: 'edit_note', name: 'Editör Paneli', sub: 'Yetkili onay ve taslak akışı' },
              { icon: 'person', name: 'Yazarlar & Köşeler', sub: 'Özel yazar sayfaları ve arşiv' },
              { icon: 'schedule_send', name: 'Planlı Yayın', sub: 'Zamanlanmış içerik ve bildirim' }
            ]
          },
          {
            eyebrow: 'SEKTÖR KURGUSU · ODA VE MESLEK KURULUŞU',
            title: 'Oda ve meslek kuruluşu için üyeye ulaşan dijital ekosistem',
            desc: 'Üyelik bilgileri, resmi duyurular, etkinlikler ve mobil bildirimler tek çatı altında; kurumunuz üyeleriyle anlık ve güvenilir iletişim kurar.',
            solution: 'Kurumsal web sitesi ve portal',
            modules: [
              { icon: 'verified_user', name: 'Üyelik Bilgileri', sub: 'Dijital kimlik ve aidat takibi' },
              { icon: 'campaign', name: 'Resmi Duyurular', sub: 'Anlık bildirim ve arşiv' },
              { icon: 'event', name: 'Etkinlik & Eğitim', sub: 'Katılım ve takvim yönetimi' },
              { icon: 'notifications_active', name: 'Mobil Bildirimler', sub: 'iOS ve Android doğrudan erişim' }
            ]
          },
          {
            eyebrow: 'SEKTÖR KURGUSU · GÜZELLİK VE BAKIM İŞLETMESİ',
            title: 'Güzellik ve bakım işletmeleri için tam entegre salon deneyimi',
            desc: 'Online randevu, ekip ve seans yönetimi, Keşfet üzerinden yeni müşteri kazanımı ve BerberGo Store ile profesyonel ürün tedariki bir arada.',
            solution: 'CRM ve işletme yönetimi',
            modules: [
              { icon: 'event_available', name: 'Online Randevu', sub: '7/24 müşteri randevu akışı' },
              { icon: 'spa', name: 'Ekip & Seans Takibi', sub: 'Paket, kalan seans ve prim' },
              { icon: 'explore', name: 'Müşteri Keşfi', sub: 'Hikâye ve kampanya vitrini' },
              { icon: 'shopping_bag', name: 'Ürün Tedariki', sub: 'Salonlara özel mağaza entegrasyonu' }
            ]
          }
        ];

        function selectSector(index) {
          const data = sectorData[index];
          byId('sector-eyebrow').textContent = data.eyebrow;
          byId('sector-title').textContent = data.title;
          byId('sector-desc').textContent = data.desc;
          const cta = byId('sector-cta');
          cta.dataset.quoteTopic = data.solution;
          if (!byId('quote-solution-select')) cta.href = `/iletisim?konu=${encodeURIComponent(data.solution)}`;

          const modulesEl = byId('sector-modules');
          modulesEl.innerHTML = data.modules.map((m) => `
            <div class="rounded-lg border border-light-outline-variant bg-light-surface p-gutter-md">
              <span class="material-symbols-outlined text-title-lg text-moonpik-teal" aria-hidden="true">${m.icon}</span>
              <p class="font-body text-label-lg text-light-on-surface mt-1">${m.name}</p>
              <p class="font-body text-body-sm text-light-on-surface-variant mt-0.5">${m.sub}</p>
            </div>
          `).join('');

          root.querySelectorAll('[data-sector-tab]').forEach((tab, idx) => {
            if (idx === index) {
              tab.setAttribute('aria-selected', 'true');
              tab.classList.add('border-moonpik-teal', 'bg-moonpik-teal', 'text-light-on-primary');
              tab.classList.remove('border-light-outline-variant', 'bg-light-surface-container-lowest', 'text-light-on-surface-variant');
            } else {
              tab.setAttribute('aria-selected', 'false');
              tab.classList.remove('border-moonpik-teal', 'bg-moonpik-teal', 'text-light-on-primary');
              tab.classList.add('border-light-outline-variant', 'bg-light-surface-container-lowest', 'text-light-on-surface-variant');
            }
          });
        }

        const caseDetails = {
          'berbergo-beauty': {
            badge: 'KENDİ ÜRÜNÜMÜZ · CANLI',
            title: 'BerberGo Beauty',
            need: 'Berber, kuaför, güzellik salonu, lazer epilasyon merkezi ve tırnak stüdyolarının dağınık defter/mesaj süreçleri yerine tüm operasyonlarını tek panelden yönetmesi ve yeni müşterilere ulaşması gerekiyordu.',
            solution: 'Randevu, müşteri, paket, kalan seans, ekip ve gelir-gider modüllerini tek panelde birleştiren; müşterilerin Keşfet alanında salon bulabildiği, işletmelerin hikâye ve kampanya paylaşabildiği mobil ve web platformu kuruldu.',
            services: 'Mobil uygulamalar (Android & iOS), CRM ve işletme yönetimi, Eğitim platformları (BerberGo Akademi).'
          },
          'berbergo-store': {
            badge: 'KENDİ ÜRÜNÜMÜZ · B2B MOBİL MAĞAZA',
            title: 'BerberGo Store',
            need: 'Güzellik ve bakım salonlarının profesyonel sarf malzemeleri ve ekipmanları güvenilir tedarikçilerden toplu ve avantajlı fiyatlarla mobil üzerinden sipariş edebilmesi hedeflendi.',
            solution: 'Ürün keşfi, hızlı sepet ve sipariş takibi sunan; Premium üyeliğe özel kademeli fiyatlandırma kurgusuna sahip Android mobil mağaza uygulaması geliştirildi.',
            services: 'E-ticaret, pazaryeri ve ürün tedariki, Mobil uygulamalar (Android).'
          },
          'moonpik-web': {
            badge: 'KENDİ ÜRÜNÜMÜZ · ÇOK KİRACILI SAAS',
            title: 'MoonPik Web Yönetim Sistemi',
            need: 'Farklı sektörlerdeki işletme ve kurumlar için her seferinde sıfırdan altyapı kurmak yerine, merkezi olarak izlenebilen ama her müşteriye kendi panelini ve alan adını sunan bir SaaS sistemi gerekti.',
            solution: 'Tek merkezden teknik durum ve alan adı yönetimi sağlayan; müşterilerin kendi yönetim panellerinden sayfa ve içeriklerini düzenleyebildiği, sektöre uygun paketlerle hızlı kurulan çok kiracılı SaaS altyapısı geliştirildi.',
            services: 'Çok kiracılı SaaS sistemleri, Kurumsal web siteleri ve portallar.'
          },
          'berberler-odasi': {
            badge: 'YÜRÜTÜLEN KURUM ÇALIŞMASI · GELİŞTİRME AŞAMASINDA',
            title: 'İstanbul Erkek Berberleri Odası',
            need: 'Oda yönetiminin resmi duyuruları, kurumsal bilgileri ve mesleki hizmetleri üyelerine modern web ve mobil kanallar üzerinden hızlı ve doğrudan ulaştırması amaçlandı.',
            solution: 'Kurumsal web sitesi ve iOS/Android mobil uygulamalar birlikte tasarlanarak geliştirme aşamasına alındı; üyeye ulaşan dijital hizmetler tek bir ekosistemde toplanıyor.',
            services: 'Kurumsal web siteleri ve portallar, Mobil uygulamalar (Android & iOS).'
          }
        };

        function openCaseDetail(key) {
          const detail = caseDetails[key];
          const slug = { 'moonpik-web': featuredSlugs[2], 'berberler-odasi': featuredSlugs[3] }[key] || key;
          const record = records[slug];
          if (!record) return;
          const link = root.querySelector('[data-mp-case-detail]');
          if (link) { link.href = record.detail; link.dataset.project = slug; }
          byId('case-modal-badge').textContent = detail.badge;
          byId('case-modal-title').textContent = detail.title;
          byId('case-modal-need').textContent = detail.need;
          byId('case-modal-solution').textContent = detail.solution;
          byId('case-modal-services').textContent = detail.services;
          byId('case-detail-modal').showModal();
        }

        function prefillQuoteSolution(value) {
          const select = byId('quote-solution-select');
          if (!select) return;
          for (let i = 0; i < select.options.length; i++) {
            if (select.options[i].value === value) {
              select.selectedIndex = i;
              break;
            }
          }
        }
    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-2': function (event) { selectHeroProject(0) },
        'action-3': function (event) { selectHeroProject(1) },
        'action-4': function (event) { selectHeroProject(2) },
        'action-5': function (event) { selectHeroProject(3) },
        'action-6': function (event) { stepHeroProject(-1) },
        'action-7': function (event) { stepHeroProject(1) },
        'action-8': function (event) { openCaseDetail('berbergo-beauty') },
        'action-9': function (event) { openCaseDetail('berbergo-store') },
        'action-10': function (event) { openCaseDetail('moonpik-web') },
        'action-11': function (event) { openCaseDetail('berberler-odasi') },
        'action-12': function (event) { prefillQuoteSolution('Kurumsal web sitesi ve portal') },
        'action-13': function (event) { prefillQuoteSolution('CRM ve işletme yönetimi') },
        'action-14': function (event) { prefillQuoteSolution('Eğitim platformu ve Akademi') },
        'action-15': function (event) { prefillQuoteSolution('Mobil oyun geliştirme') },
        'action-16': function (event) { prefillQuoteSolution('Yapay zekâ ve iş otomasyonu') },
        'action-17': function (event) { selectSector(0) },
        'action-18': function (event) { selectSector(1) },
        'action-19': function (event) { selectSector(2) },
        'action-20': function (event) { selectSector(3) },
        'action-21': function (event) { selectSector(4) },
        'action-22': function () { prefillQuoteSolution(this.dataset.quoteTopic) },
        'action-23': function (event) { byId('case-detail-modal').close() },
        'action-24': function (event) { byId('mobile-nav-drawer').close() },
    });
    enableProjectDetails(root, byId);
    const first = root.querySelector('[data-hero-tab]');
    if(first) selectHeroProject(Number(first.dataset.heroTab));
}
