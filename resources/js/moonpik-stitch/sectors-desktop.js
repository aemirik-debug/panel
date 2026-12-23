export default function init(root, byId, listen) {
    const sectorData = [
          {
            logo: '/studio/brand-berbergo-beauty.png',
            logoAlt: 'BerberGo Beauty logosu',
            badge: 'REFERANS ÇEKİRDEK: BERBERGO BEAUTY',
            title: 'Güzellik, Kuaför ve Bakım Salonları İçin Tam Operasyon',
            desc: 'Randevu takviminden kalan seans takibine, personel primlerinden hikâye ve kampanya paylaşımına kadar salonların hem yönetim hem müşteri kazanım ihtiyacını tek sistemde toplar.',
            modules: [
              { tag: 'MODÜL 01', title: 'Online Randevu & Seans Takibi', desc: 'Paket satışı, kalan seans düşümü ve otomatik SMS/Push hatırlatmaları.' },
              { tag: 'MODÜL 02', title: 'Keşfet & Kampanya Vitrini', desc: 'Konum bazlı yeni müşteri keşfi ve işletmeye özel hikâye akışı.' },
              { tag: 'MODÜL 03', title: 'Ekip & Kasa Yönetimi', desc: 'Uzman çalışma saatleri, prim hesaplama ve günlük gelir-gider raporu.' },
              { tag: 'MODÜL 04', title: 'Akademi & Sertifika Modülü', desc: 'Sektör profesyonelleri için video eğitimler ve gelişim takibi.' }
            ]
          },
          {
            logo: '/studio/stitch/berbergo-store-logo.png',
            logoAlt: 'BerberGo Store logosu',
            badge: 'REFERANS ÇEKİRDEK: BERBERGO STORE',
            title: 'B2B Tedarik, Bayi Ağı ve Toptan Sipariş Altyapısı',
            desc: 'Profesyonel alıcılar için üyelik seviyesine göre fiyat hesaplayan, hızlı tekrarlı sipariş ve depo stok entegrasyonu sunan mobil ve web mağaza çözümü.',
            modules: [
              { tag: 'MODÜL 01', title: 'Kademeli Fiyat Motoru', desc: 'Premium ve bayi gruplarına özel otomatik indirim baremleri.' },
              { tag: 'MODÜL 02', title: 'Hızlı Tekrarlı Sepet', desc: 'Geçmiş siparişlerden tek dokunuşla yeniden ürün ekleme.' },
              { tag: 'MODÜL 03', title: 'Depo & Ürün Kataloğu', desc: 'Anlık stok kontrolü, barkod ve fatura sistemi entegrasyonu.' },
              { tag: 'MODÜL 04', title: 'Kampanya & Kargo Takibi', desc: 'Anlık sipariş durumu bildirimleri ve tedarikçi raporları.' }
            ]
          },
          {
            logo: '/studio/stitch/istanbul-berberler-odasi.png',
            logoAlt: 'İstanbul Berberler Odası logosu',
            badge: 'REFERANS ÇEKİRDEK: İSTANBUL BERBERLER ODASI',
            title: 'Meslek Odaları, Dernekler ve Kurumsal Üye Portalları',
            desc: 'Kurum yönetimlerinin resmi duyuru, tarife, mevzuat ve eğitim takvimini tek panelden yayınladığı; üyelerin ise mobil uygulamadan anında ulaştığı dijital çatı.',
            modules: [
              { tag: 'MODÜL 01', title: 'Resmi Duyuru & Bildirim', desc: 'Üyelere mobil push ve e-posta ile anlık resmi duyuru dağıtımı.' },
              { tag: 'MODÜL 02', title: 'Mevzuat & Tarife Arşivi', desc: 'Kategorize edilmiş belgeler, kararlar ve hızlı arama deneyimi.' },
              { tag: 'MODÜL 03', title: 'Üye Kartı & Hizmet Başvurusu', desc: 'Dijital üye kimliği ve çevrimiçi talep/belge başvuru akışı.' },
              { tag: 'MODÜL 04', title: 'Yetkili Oda Yönetim Paneli', desc: 'Birim bazlı yetkilendirme ve kolay içerik güncelleme.' }
            ]
          },
          {
            logo: '/studio/stitch/moonpik.svg',
            logoAlt: 'MoonPik Web logosu',
            badge: 'REFERANS ÇEKİRDEK: MOONPİK WEB SAAS',
            title: 'Eğitim Kurumları, Akademiler ve Haber Portalları',
            desc: 'Çok kiracılı SaaS çekirdeği üzerinde çalışan; dans akademileri, kurslar ve içerik/haber yayıncıları için hazır sektör paketleri.',
            modules: [
              { tag: 'MODÜL 01', title: 'Ders & Seans Planlama', desc: 'Eğitmen takvimi, sınıf kontenjanı ve katılımcı yoklama takibi.' },
              { tag: 'MODÜL 02', title: 'Editör & Yayın Akışı', desc: 'Haber, kategori, yazar profili ve planlı yayınlama yönetimi.' },
              { tag: 'MODÜL 03', title: 'Özel Alan Adı & SEO', desc: 'Otomatik SSL sertifikası ve yüksek arama motoru performansı.' },
              { tag: 'MODÜL 04', title: 'Merkezi İzleme & Yedek', desc: 'Tüm sitelerin uptime, hız ve güvenlik güncellemeleri tek merkezden.' }
            ]
          }
        ];

        function selectSector(index) {
          const item = sectorData[index];
          const plaque = byId('sector-logo-plaque');
          plaque.src = item.logo;
          plaque.alt = item.logoAlt;

          byId('sector-badge').textContent = item.badge;
          byId('sector-title').textContent = item.title;
          byId('sector-desc').textContent = item.desc;

          byId('sector-modules').innerHTML = item.modules.map((m) => `
            <div class="rounded-lg border border-light-on-primary/20 bg-light-surface-container-lowest p-gutter-lg text-light-on-surface">
              <span class="font-label text-label-sm text-moonpik-coral-dark uppercase">${m.tag}</span>
              <h3 class="font-body text-title-lg text-light-on-surface mt-1">${m.title}</h3>
              <p class="font-body text-body-sm text-light-on-surface-variant mt-1">${m.desc}</p>
            </div>
          `).join('');

          root.querySelectorAll('[data-sector-tab]').forEach((tab, idx) => {
            const eyebrow = tab.querySelector('div:last-child > span:first-child');
            const active = idx === index;
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.classList.toggle('border-moonpik-coral', active);
            tab.classList.toggle('bg-light-surface-container-lowest', active);
            tab.classList.toggle('border-transparent', !active);
            eyebrow.classList.toggle('text-moonpik-coral-dark', active);
            eyebrow.classList.toggle('text-light-on-surface-variant', !active);
          });
        }
    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-2': function (event) { selectSector(0) },
        'action-3': function (event) { selectSector(1) },
        'action-4': function (event) { selectSector(2) },
        'action-5': function (event) { selectSector(3) },
        'action-6': function (event) { byId('mobile-nav-drawer').close() },
    });
}
