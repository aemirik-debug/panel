import { featuredSlugs, projectRecords } from './interactions';

export default function init(root, byId, listen) {
    const records = projectRecords(root);
    const mobileSlides = [
          {
            logo: '/studio/brand-berbergo-beauty.png',
            badge: 'SAAS & MOBİL',
            title: 'Güzellik ve bakım işletmeleri için randevu ve salon yönetimi',
            desc: 'Randevu, paket ve seans takibi, ekip, gelir-gider ve müşteri keşfini bir araya getirir.',
            img: '/studio/stitch/beauty-app.png',
            isPhone: true,
            stat1Val: '7/24',
            stat1Lbl: 'Online Randevu',
            stat2Val: 'iOS + Android',
            stat2Lbl: 'Çift Platform'
          },
          {
            logo: '/studio/stitch/berbergo-store-logo.png',
            badge: 'B2B TİCARET',
            title: 'Salonlar için profesyonel ürün tedariki',
            desc: 'Profesyonel ürünleri keşfedin, sipariş verin ve Premium üyeliğe özel fiyatları görün.',
            img: '/studio/stitch/store-app.png',
            isPhone: true,
            stat1Val: 'Mobil',
            stat1Lbl: 'Hızlı Sipariş',
            stat2Val: 'Canlı',
            stat2Lbl: 'Ürün Kataloğu'
          },
          {
            logo: '/studio/stitch/moonpik.svg',
            badge: 'ÇOK KİRACILI SAAS',
            title: 'Sektörlere Özel Hazır Web ve Kurumsal Portal Çekirdeği',
            desc: 'Farklı sektörler için özel alan adlı siteler ve ayrı müşteri panelleri sunan merkezi altyapı.',
            img: '/studio/crm.webp',
            isPhone: false,
            stat1Val: 'Günler',
            stat1Lbl: 'İçinde Yayın',
            stat2Val: 'Merkezi',
            stat2Lbl: 'Site Yönetimi'
          },
          {
            logo: '/studio/stitch/istanbul-berberler-odasi.png',
            badge: 'GELİŞTİRME AŞAMASINDA',
            title: 'İstanbul Erkek Berberleri Odası web sitesi ve mobil uygulamaları',
            desc: 'Kurumsal bilgiler, duyurular ve üyeye yönelik dijital hizmetler için geliştirme sürüyor.',
            img: '/studio/haber.webp',
            isPhone: false,
            stat1Val: 'Anlık',
            stat1Lbl: 'Üye Bildirimi',
            stat2Val: '1921',
            stat2Lbl: 'Kurumsal Miras'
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
          byId('m-slide-title').textContent = s.title;
          byId('m-slide-desc').textContent = project.summary || s.desc;
          const imgEl = byId('m-slide-img');
          imgEl.src = s.img;
          imgEl.alt = project.title;
          const wrap = byId('m-slide-phone-wrap');
          if (s.isPhone) {
            wrap.className = 'mx-auto w-52 overflow-hidden rounded-xl border border-light-on-primary-container/25 bg-light-surface-container-lowest p-1.5';
            imgEl.parentElement.className = 'aspect-[9/18] w-full overflow-hidden rounded-lg bg-light-surface';
            imgEl.className = 'h-full w-full object-cover object-center scale-105';
          } else {
            wrap.className = 'w-full overflow-hidden rounded-xl border border-light-on-primary-container/25 bg-light-surface-container-lowest p-1.5';
            imgEl.parentElement.className = 'aspect-[16/10] w-full overflow-hidden rounded-lg bg-light-surface';
            imgEl.className = 'h-full w-full object-cover';
          }
          byId('m-slide-stat1-val').textContent = s.stat1Val;
          byId('m-slide-stat1-lbl').textContent = s.stat1Lbl;
          byId('m-slide-stat2-val').textContent = s.stat2Val;
          byId('m-slide-stat2-lbl').textContent = s.stat2Lbl;

          for (let i = 0; i < 4; i++) {
            const t = byId('m-tab-' + i);
            if (!t) continue;
            const label = t.querySelector('span:last-child');
            if (i === idx) {
              t.setAttribute('aria-selected', 'true');
              t.classList.add('border-b-2', 'border-moonpik-coral', 'bg-light-surface-container-lowest');
              t.classList.remove('border-transparent');
              label.classList.add('text-light-on-surface');
              label.classList.remove('text-light-on-surface-variant');
            } else {
              t.setAttribute('aria-selected', 'false');
              t.classList.remove('border-moonpik-coral', 'bg-light-surface-container-lowest');
              t.classList.add('border-transparent');
              label.classList.remove('text-light-on-surface');
              label.classList.add('text-light-on-surface-variant');
            }
          }
        }
    listen(root, {
        'action-1': function (event) { byId('mobile-nav-drawer').showModal() },
        'action-2': function (event) { selectMobileSlide(0) },
        'action-3': function (event) { selectMobileSlide(1) },
        'action-4': function (event) { selectMobileSlide(2) },
        'action-5': function (event) { selectMobileSlide(3) },
        'action-6': function (event) { byId('mobile-nav-drawer').close() },
    });
    const first = root.querySelector('[role=tab]');
    if(first) selectMobileSlide(Number(first.dataset.mpId.split('-').at(-1)));
}
