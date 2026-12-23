import { animateShowcase, featuredSlugs, previewShowcaseTabs, projectRecords, syncShowcaseTabs } from './interactions';

export default function init(root, byId, listen) {
    const records = projectRecords(root);
    const stage = root.querySelector('[data-project-preview]');
    const panel = root.querySelector('#mobile-showcase-panel');
    const tabs = [...root.querySelectorAll('[data-hero-tab]')];
    let previousIndex = null;
    const mobileSlides = [
          {
            logo: '/studio/brand-berbergo-beauty.png',
            badge: 'SAAS & MOBİL',
            title: ['Randevu ve', 'salon yönetimi'],
            desc: 'Randevu, paket ve seans takibi, ekip, gelir-gider ve müşteri keşfini bir araya getirir.',
            img: '/studio/stitch/beauty-app.png',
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
            logo: '/studio/stitch/istanbul-berberler-odasi.png',
            badge: 'GELİŞTİRME AŞAMASINDA',
            title: ['Kurumsal web', 've mobil uygulama'],
            desc: 'Kurumsal bilgiler, duyurular ve üyeye yönelik dijital hizmetler için geliştirme sürüyor.',
            img: '/studio/stitch/istanbul-berberler-odasi.png',
            kind: 'web',
            stat1Val: 'Anlık',
            stat1Lbl: 'Üye Bildirimi',
            stat2Val: 'Web + Mobil',
            stat2Lbl: 'Kurumsal Erişim'
          }
        ];

        function selectMobileSlide(idx) {
          const s = mobileSlides[idx];
          const project = records[featuredSlugs[idx]];
          if (!project || !s) return;
          const link = root.querySelector('[data-mp-mobile-detail]');
          if (link) link.href = project.detail;
          byId('m-slide-logo').src = s.logo;
          byId('m-slide-badge').textContent = s.badge;
          byId('m-slide-title').querySelectorAll('span').forEach((line, index) => { line.textContent = s.title[index]; });
          byId('m-slide-desc').textContent = project.summary || s.desc;
          stage.dataset.projectKind = s.kind;
          stage.querySelector('[data-project-art]').src = s.img;
          stage.querySelector('[data-project-art]').alt = project.title;
          stage.querySelector('figcaption').textContent = s.kind !== 'web' ? `${project.title} uygulamasından` : project.title;
          panel.setAttribute('aria-labelledby', `mobile-showcase-tab-${idx}`);
          if (previousIndex !== null && previousIndex !== idx) animateShowcase(panel.querySelector('.relative.z-10'), Math.sign(idx - previousIndex));
          previousIndex = idx;
          byId('m-slide-stat1-val').textContent = s.stat1Val;
          byId('m-slide-stat1-lbl').textContent = s.stat1Lbl;
          byId('m-slide-stat2-val').textContent = s.stat2Val;
          byId('m-slide-stat2-lbl').textContent = s.stat2Lbl;

          syncShowcaseTabs(tabs, idx);
        }
    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-2': function (event) { selectMobileSlide(0) },
        'action-3': function (event) { selectMobileSlide(1) },
        'action-4': function (event) { selectMobileSlide(2) },
        'action-5': function (event) { selectMobileSlide(3) },
        'action-6': function (event) { byId('mobile-nav-drawer').close() },
    });
    previewShowcaseTabs(tabs, selectMobileSlide);
    if (tabs.length) selectMobileSlide(Number(tabs[0].dataset.heroTab));
}
