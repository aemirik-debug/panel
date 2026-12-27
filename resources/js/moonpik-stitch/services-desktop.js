export default function init(root, byId, listen) {
    const archData = [
          {
            badge: 'REFERANS: MOONPİK WEB YÖNETİM SİSTEMİ',
            logo: '/studio/stitch/moonpik.svg',
            logoAlt: 'MoonPik Web resmi logosu',
            title: 'Çok Kiracılı Web & Portal Mimarisi',
            desc: 'Birden fazla kurumsal siteyi veya sektör portalını tek çekirdek üzerinden çalıştıran, her müşteriye izole yönetim paneli ve özel alan adı sunan ölçeklenebilir SaaS yapısı.',
            layers: [
              { tag: 'KATMAN 01 · SUNUM', title: 'Özel Alan Adı & Hızlı Vitrin', desc: 'Otomatik SSL, yüksek SEO uyumu ve sektöre özel sayfa şablonları.' },
              { tag: 'KATMAN 02 · YÖNETİM', title: 'Müşteri İçerik Paneli', desc: 'Sayfalar, duyurular ve referanslar için yetki bazlı kolay düzenleme.' },
              { tag: 'KATMAN 03 · MERKEZ', title: 'Merkezi İzleme & Paketleme', desc: 'Tüm kiracıların teknik durumu, alan adı ve sürüm güncellemeleri tek ekranda.' },
              { tag: 'KATMAN 04 · VERİ', title: 'Kiracı İzolasyonu & Yedek', desc: 'İzole veri şemaları, günlük otomatik yedekleme ve rol güvenliği.' }
            ]
          },
          {
            badge: 'REFERANS: BERBERGO BEAUTY & AKADEMİ',
            logo: '/studio/brand-berbergo-beauty.webp',
            logoAlt: 'BerberGo Beauty resmi logosu',
            title: 'Mobil Uygulama & Salon CRM Mimarisi',
            desc: 'Müşteri mobil uygulaması (iOS & Android), işletme yönetim paneli, randevu ve seans motoru ile Keşfet/hikâye sosyal akışını birleştiren hibrit mimari.',
            layers: [
              { tag: 'KATMAN 01 · İSTEMCİ', title: 'iOS & Android Müşteri Uygulaması', desc: 'Keşfet vitrini, online randevu ve anlık bildirim deneyimi.' },
              { tag: 'KATMAN 02 · OPERASYON', title: 'Randevu, Paket & Seans Motoru', desc: 'Kalan seans takibi, ekip planlama ve gelir-gider muhasebesi.' },
              { tag: 'KATMAN 03 · BÜYÜME', title: 'Hikâye, Kampanya & Akademi', desc: 'İşletmelerin kampanya yayınladığı ve eğitim modüllerine eriştiği yapı.' },
              { tag: 'KATMAN 04 · ALTYAPI', title: 'Gerçek Zamanlı Takvim Senkronu', desc: 'Çakışmasız randevu kilitleme ve anlık SMS/Push tetikleyicileri.' }
            ]
          },
          {
            badge: 'REFERANS: BERBERGO STORE',
            logo: '/studio/stitch/berbergo-store-logo.png',
            logoAlt: 'BerberGo Store resmi logosu',
            title: 'B2B E-Ticaret & Ürün Tedarik Mimarisi',
            desc: 'Profesyonel salonların ürün keşfedip toplu sipariş verebildiği, Premium üyeliğe özel kademeli fiyatlandırma ve stok senkronizasyonu sunan mobil mağaza yapısı.',
            layers: [
              { tag: 'KATMAN 01 · KATALOG', title: 'Akıllı Ürün Keşfi & Arama', desc: 'Marka, kategori ve salon ihtiyacına göre hızlı filtreleme.' },
              { tag: 'KATMAN 02 · FİYAT', title: 'Premium Üye Fiyat Motoru', desc: 'Üyelik seviyesine göre dinamik indirim ve toptan barem kuralları.' },
              { tag: 'KATMAN 03 · SİPARİŞ', title: 'Sepet, Ödeme & Lojistik', desc: 'Tekrarlı sipariş kolaylığı ve anlık kargo durum takibi.' },
              { tag: 'KATMAN 04 · STOK', title: 'Tedarikçi & Depo Entegrasyonu', desc: 'Gerçek zamanlı stok düşümü ve otomatik fatura akışı.' }
            ]
          },
          {
            badge: 'YAPAY ZEKÂ VE OTOMASYON',
            logo: '',
            logoAlt: '',
            title: 'Yapay Zekâ & İş Akışı Otomasyonu',
            desc: 'Kurum içi belgelerden yapısal veri çıkaran, gelen müşteri taleplerini sınıflandıran ve tekrar eden operasyonel süreçleri otonomlaştıran güvenli yapay zekâ katmanı.',
            layers: [
              { tag: 'KATMAN 01 · BELGE', title: 'Akıllı Doküman Okuma', desc: 'PDF, fatura ve sözleşmelerden otomatik alan çıkarımı.' },
              { tag: 'KATMAN 02 · YÖNLENDİRME', title: 'Talep Sınıflandırma', desc: 'Gelen bildirim ve e-postaların ilgili ekibe önceliklendirilmesi.' },
              { tag: 'KATMAN 03 · ÜRETİM', title: 'İçerik & Rapor Taslağı', desc: 'Kurum verisine dayalı özet rapor ve yanıt taslağı oluşturma.' },
              { tag: 'KATMAN 04 · GÜVENLİK', title: 'Kapalı Devre Veri İzolasyonu', desc: 'Kurum verilerinin dış model eğitimine kapatıldığı güvenli akış.' }
            ]
          }
        ];

        function selectArchitecture(index) {
          const item = archData[index];
          const logoImg = byId('arch-logo-plaque');
          const logoIcon = byId('arch-logo-icon');
          if (item.logo) {
            logoImg.src = item.logo;
            logoImg.alt = item.logoAlt;
            logoImg.hidden = false;
            logoIcon.hidden = true;
          } else {
            logoImg.hidden = true;
            logoIcon.hidden = false;
          }

          byId('arch-badge').textContent = item.badge;
          byId('arch-title').textContent = item.title;
          byId('arch-desc').textContent = item.desc;
          byId('arch-layers').innerHTML = item.layers.map((l) => `
            <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
              <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">${l.tag}</span>
              <h3 class="font-body text-title-lg text-light-on-surface mt-1">${l.title}</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant mt-1">${l.desc}</p>
            </div>
          `).join('');

          root.querySelectorAll('[data-arch-tab]').forEach((tab, idx) => {
            const eyebrow = tab.querySelector('div:last-child > span:first-child');
            if (idx === index) {
              tab.setAttribute('aria-selected', 'true');
              tab.classList.add('border-moonpik-coral', 'bg-light-surface-container-lowest');
              tab.classList.remove('border-transparent');
              eyebrow.classList.add('text-moonpik-coral-dark');
              eyebrow.classList.remove('text-light-on-surface-variant');
            } else {
              tab.setAttribute('aria-selected', 'false');
              tab.classList.remove('border-moonpik-coral', 'bg-light-surface-container-lowest');
              tab.classList.add('border-transparent');
              eyebrow.classList.remove('text-moonpik-coral-dark');
              eyebrow.classList.add('text-light-on-surface-variant');
            }
          });
        }
    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-2': function (event) { selectArchitecture(0) },
        'action-3': function (event) { selectArchitecture(1) },
        'action-4': function (event) { selectArchitecture(2) },
        'action-5': function (event) { selectArchitecture(3) },
        'action-6': function (event) { byId('mobile-nav-drawer').close() },
    });
}
