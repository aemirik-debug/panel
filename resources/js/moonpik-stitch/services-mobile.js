export default function init(root, byId, listen) {
    const archItems = [
          { logo: '/studio/stitch/moonpik.svg', title: 'Çok Kiracılı Web ve SaaS Çekirdeği', desc: 'Tek kod tabanından onlarca kurumsal site, HTTPS desteği sertifikası, rol bazlı yetki ve merkezi içerik yönetimi.' },
          { logo: '/studio/brand-berbergo-beauty.webp', title: 'Çift Platform Mobil ve Randevu Mimarisi', desc: 'iOS ve Android uygulamalar, gerçek zamanlı takvim senkronizasyonu ve push bildirim motoru.' },
          { logo: '/studio/stitch/berbergo-store-logo.png', title: 'B2B Toptan Ticaret ve Stok Motoru', desc: 'Bayi gruplarına özel fiyat baremleri, hızlı tekrarlı sepet ve depo entegrasyonu.' },
          { logo: '/studio/stitch/istanbul-berberler-odasi.webp', title: 'Kurumsal Oda ve Üye İletişim Altyapısı', desc: 'Resmi duyuru, mevzuat arşivi ve dijital üye kimliği süreçlerini tek panelde birleştirir.' }
        ];
        function selectArch(idx) {
          const a = archItems[idx];
          byId('arch-logo').src = a.logo;
          byId('arch-title').textContent = a.title;
          byId('arch-desc').textContent = a.desc;
          for (let i = 0; i < 4; i++) {
            const t = byId('arch-tab-' + i);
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
        'action-2': function (event) { selectArch(0) },
        'action-3': function (event) { selectArch(1) },
        'action-4': function (event) { selectArch(2) },
        'action-5': function (event) { selectArch(3) },
        'action-6': function (event) { byId('mobile-nav-drawer').close() },
    });
}
