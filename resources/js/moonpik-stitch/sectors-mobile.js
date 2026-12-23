export default function init(root, byId, listen) {
    const mSectors = [
          { logo: '/studio/brand-berbergo-beauty.png', title: 'Güzellik, Kuaför ve Bakım Salonları İçin Tam Operasyon', desc: 'Randevu takvimi, kalan seans takibi, personel primleri ve kampanya paylaşımını tek sistemde toplar.', m1t: 'Online Randevu & Seans Takibi', m1d: 'Paket satışı, kalan seans düşümü ve otomatik hatırlatmalar.', m2t: 'Keşfet & Kampanya Vitrini', m2d: 'Konum bazlı yeni müşteri keşfi ve hikâye akışı.' },
          { logo: '/studio/stitch/berbergo-store-logo.png', title: 'B2B Tedarik, Bayi Ağı ve Toptan Sipariş Altyapısı', desc: 'Üyelik seviyesine göre fiyat hesaplayan, hızlı tekrarlı sipariş ve depo stok entegrasyonlu mağaza.', m1t: 'Kademeli Fiyat Motoru', m1d: 'Premium ve bayi gruplarına özel otomatik indirim baremleri.', m2t: 'Hızlı Tekrarlı Sepet', m2d: 'Geçmiş siparişlerden tek dokunuşla yeniden ürün ekleme.' },
          { logo: '/studio/stitch/istanbul-berberler-odasi.png', title: 'Meslek Odaları ve Kurumsal Üye Portalları', desc: 'Resmi duyuru, tarife, mevzuat ve eğitim takviminin yayınlandığı kurumsal üye çatısı.', m1t: 'Resmi Duyuru & Bildirim', m1d: 'Üyelere mobil push ve e-posta ile anlık duyuru dağıtımı.', m2t: 'Mevzuat & Tarife Arşivi', m2d: 'Kategorize edilmiş belgeler, kararlar ve hızlı arama.' },
          { logo: '/studio/stitch/moonpik.svg', title: 'Eğitim Kurumları, Akademiler ve Haber Portalları', desc: 'Çok kiracılı SaaS çekirdeği üzerinde çalışan hazır sektör paketleri.', m1t: 'Ders & Seans Planlama', m1d: 'Eğitmen takvimi, sınıf kontenjanı ve katılımcı yoklama takibi.', m2t: 'Özel Alan Adı & SEO', m2d: 'Otomatik SSL sertifikası ve yüksek arama motoru performansı.' }
        ];
        function selectMobSector(idx) {
          const s = mSectors[idx];
          byId('msec-logo').src = s.logo;
          byId('msec-title').textContent = s.title;
          byId('msec-desc').textContent = s.desc;
          byId('msec-m1-t').textContent = s.m1t;
          byId('msec-m1-d').textContent = s.m1d;
          byId('msec-m2-t').textContent = s.m2t;
          byId('msec-m2-d').textContent = s.m2d;
          for (let i = 0; i < 4; i++) {
            const t = byId('msec-' + i);
            const lbl = t.querySelector('span');
            if (i === idx) {
              t.setAttribute('aria-selected', 'true');
              t.classList.add('border-moonpik-coral', 'bg-light-surface-container-lowest');
              t.classList.remove('border-transparent');
              lbl.classList.add('text-light-on-surface');
              lbl.classList.remove('text-light-on-surface-variant');
            } else {
              t.setAttribute('aria-selected', 'false');
              t.classList.remove('border-moonpik-coral', 'bg-light-surface-container-lowest');
              t.classList.add('border-transparent');
              lbl.classList.remove('text-light-on-surface');
              lbl.classList.add('text-light-on-surface-variant');
            }
          }
        }
    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-2': function (event) { selectMobSector(0) },
        'action-3': function (event) { selectMobSector(1) },
        'action-4': function (event) { selectMobSector(2) },
        'action-5': function (event) { selectMobSector(3) },
        'action-6': function (event) { byId('mobile-nav-drawer').close() },
    });
}
