import { animateShowcase, connectShowcase, featuredSlugs, projectRecords } from './interactions';

export default function init(root, byId, listen) {
    const records = projectRecords(root);
    const panel = root.querySelector('#mobile-showcase-panel');
    const stage = panel?.querySelector('[data-project-preview]');
    const ownedPanels = root.querySelectorAll('[data-hero-panel]');
    const mobileSlides = [
          {
            logo: '/studio/brand-berbergo-beauty.webp',
            badge: 'SAAS & MOBİL',
            title: ['Randevu ve', 'salon yönetimi'],
            desc: 'Randevu, paket ve seans takibi, ekip, gelir-gider ve müşteri keşfini bir araya getirir.',
            img: '/studio/stitch/beauty-app.webp',
            kind: 'phone-panel',
            stat1Val: '7/24',
            stat1Lbl: 'Online Randevu',
            stat2Val: 'iOS + Android',
            stat2Lbl: 'Çift Platform'
          },
          {
            logo: '/studio/stitch/berbergo-store-logo.png',
            badge: 'B2B TİCARET',
            title: ['Profesyonel', 'ürün tedariki'],
            desc: 'Profesyonel ürünleri keşfedin, sipariş verin ve Premium üyeliğe özel fiyatları görün.',
            img: '/studio/stitch/store-app.png',
            kind: 'phone',
            stat1Val: 'Mobil',
            stat1Lbl: 'Hızlı Sipariş',
            stat2Val: 'Canlı',
            stat2Lbl: 'Ürün Kataloğu'
          },
          {
            logo: '/studio/stitch/moonpik.svg',
            badge: 'ÇOK KİRACILI SAAS',
            title: ['Merkezi web', 'yönetim sistemi'],
            desc: 'Farklı sektörler için özel alan adlı siteler ve ayrı müşteri panelleri sunan merkezi altyapı.',
            img: '/studio/stitch/moonpik.svg',
            kind: 'web',
            stat1Val: 'Özel',
            stat1Lbl: 'Alan Adı',
            stat2Val: 'Merkezi',
            stat2Lbl: 'Site Yönetimi'
          },
          {
            logo: '/studio/stitch/istanbul-berberler-odasi.webp',
            badge: 'GELİŞTİRME AŞAMASINDA',
            title: ['Kurumsal web', 've mobil uygulama'],
            desc: 'Kurumsal bilgiler, duyurular ve üyeye yönelik dijital hizmetler için geliştirme sürüyor.',
            img: '/studio/stitch/istanbul-berberler-odasi.webp',
            kind: 'web',
            stat1Val: 'Anlık',
            stat1Lbl: 'Üye Bildirimi',
            stat2Val: 'Web + Mobil',
            stat2Lbl: 'Kurumsal Erişim'
          }
        ];

        function selectMobileSlide(idx, previous) {
          const s = mobileSlides[idx];
          const project = records[featuredSlugs[idx]];
          panel.hidden = !project || !s;
          ownedPanels.forEach(ownedPanel => {
            ownedPanel.hidden = Number(ownedPanel.dataset.heroPanel) !== idx;
            if (!ownedPanel.hidden && previous !== undefined) animateShowcase(ownedPanel, Math.sign(idx - previous));
          });
          if (panel.hidden) return;

          const link = panel.querySelector('[data-mp-mobile-detail]');
          if (link) link.href = project.detail;
          byId('m-slide-logo').src = s.logo;
          byId('m-slide-logo').alt = project.title;
          byId('m-slide-badge').textContent = s.badge;
          byId('m-slide-title').querySelectorAll('span').forEach((line, index) => { line.textContent = s.title[index]; });
          byId('m-slide-desc').textContent = project.summary || s.desc;
          stage.dataset.projectKind = s.kind;
          stage.querySelector('[data-project-art]').src = s.img;
          stage.querySelector('[data-project-art]').alt = project.title;
          stage.querySelector('figcaption').textContent = s.kind !== 'web' ? `${project.title} uygulamasından` : project.title;
          panel.setAttribute('aria-labelledby', `mobile-showcase-tab-${idx}`);
          if (previous !== undefined) animateShowcase(panel, Math.sign(idx - previous));
          byId('m-slide-stat1-val').textContent = s.stat1Val;
          byId('m-slide-stat1-lbl').textContent = s.stat1Lbl;
          byId('m-slide-stat2-val').textContent = s.stat2Val;
          byId('m-slide-stat2-lbl').textContent = s.stat2Lbl;
        }
    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-6': function (event) { byId('mobile-nav-drawer').close() },
    });
    connectShowcase(root, selectMobileSlide);
}
