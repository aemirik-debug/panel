// Shared by the visitor layouts, kept separate from the management panel.
(() => {
    const root = document.documentElement;
    const bars = [...document.querySelectorAll('body > header, body > nav.navbar, .mp-stories > nav, [data-kit-screen] > header:first-of-type, [data-mp-root] > header:first-of-type')];
    if (!bars.length) return;
    const extraLinks = [...document.querySelectorAll('.kit-menu-links [data-mp-site-link]')];
    if (extraLinks.length) {
        for (const bar of bars) {
            const nav = bar.closest('[data-kit-screen]') && bar.querySelector('nav');
            if (!nav || nav.querySelector('.mp-kit-custom-link')) continue;
            const current = [...nav.querySelectorAll('a')].map(a => a.href);
            const missing = extraLinks.filter(a => !current.includes(a.href));
            if (!missing.length) continue;
            const group = document.createElement('details');
            group.setAttribute('data-mp-dropdown','');
            const label = document.createElement('summary');
            label.textContent = root.lang === 'en' ? 'More' : 'Diğer';
            const list = document.createElement('div');
            missing.forEach(a => list.append(a.cloneNode(true)));
            group.append(label,list);
            nav.append(group);
        }
    }
    const menus = document.querySelectorAll('[data-mp-dropdown]');
    for (const bar of bars) {
        for (let p = bar.parentElement; p && p !== root; p = p.parentElement) {
            const style = getComputedStyle(p);
            if (style.overflowX === 'hidden' && style.overflowY === 'auto' && p.scrollHeight <= p.clientHeight + 1)
                p.setAttribute('data-mp-sticky-scroll','');
        }
    }
    let active;
    function measure() {
        active = bars.find(el => el.getClientRects().length && el.offsetHeight);
        if (!active) return;
        const h = Math.ceil(active.getBoundingClientRect().height + (parseFloat(getComputedStyle(active).top) || 0));
        root.style.setProperty('--mp-nav-height', Math.min(h,innerHeight / 2) + 'px');
        pinned();
    }
    function pinned() {
        active?.toggleAttribute('data-mp-pinned',scrollY > 2);
    }
    measure();
    if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(measure);
        bars.forEach(el => observer.observe(el));
    }
    window.addEventListener('resize',measure,{passive:true});
    window.addEventListener('scroll',pinned,{passive:true});
    document.addEventListener('click',e => {
        menus.forEach(m => { if (m.open && (!m.contains(e.target) || e.target.closest('a'))) m.open = false; });
        const drawer = e.target.closest('header details[open] nav a');
        if (drawer) drawer.closest('details').open = false;
    });
    document.addEventListener('keydown', e => {
        if (e.key !== 'Escape') return;
        menus.forEach(m => { if (m.open) { m.open = false; m.querySelector('summary').focus(); } });
    });
})();

/* Progressive enhancement. Markup stays visible if JS, animation or observation is unavailable. */
(() => {
    if (!('IntersectionObserver' in window) || !Element.prototype.animate) return;
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (reduced.matches) return;
    const selector = [
        'main section', 'main article', 'main > .site-shell > div', 'main > .container',
        'main .site-card', 'main .sector-card', '[data-kit-screen] section',
        '[data-kit-screen] article', '.mp-stories > article', '.mp-feed', '.mp-recent',
        'main .section-title', 'main .gallery', 'main .about-art', 'main .copy',
        'main .cards > article', 'main > .faq', 'footer > .wrap', 'footer > .moonpik-footer-inner'
    ].join(',');
    const excluded = 'header,nav,dialog,aside,[role="dialog"],[role="tabpanel"],[aria-hidden="true"],[data-aos],.swiper,.carousel,.hero,[data-no-motion]';
    const running = new Set();
    const io = new IntersectionObserver(entries => {
        let batch = 0;
        for (const entry of entries) {
            if (!entry.isIntersecting || !entry.boundingClientRect.height) continue;
            const el = entry.target;
            io.unobserve(el);
            const box = entry.boundingClientRect;
            if (reduced.matches || document.hidden || box.top < 0 || el.contains(document.activeElement)
                || el.matches(':target') || el.querySelector(':target') || el.getAnimations().length) continue;
            const style = getComputedStyle(el);
            if (style.visibility !== 'visible' || style.opacity !== '1' || style.translate !== 'none'
                || ['fixed','sticky','absolute'].includes(style.position)) continue;
            el.dataset.mpEntered = 'true';
            const transition = el.animate(
                [{opacity:0.12,translate:'0 20px'},{opacity:1,translate:'0 0'}],
                {duration:560,delay:Math.min(batch++,3)*60,easing:'cubic-bezier(.18,.72,.2,1)',fill:'backwards'}
            );
            running.add(transition);
            transition.onfinish = transition.oncancel = () => running.delete(transition);
        }
    },{threshold:0,rootMargin:'0px 0px -3% 0px'});
    const screenHeight = document.documentElement.clientHeight;
    for (const el of document.querySelectorAll(selector)) {
        if (el.closest(excluded) || el.querySelector('[data-aos], .swiper, .carousel') ||
            el.parentElement?.closest('[data-mp-observe]')) continue;
        const box = el.getBoundingClientRect();
        if (box.top < screenHeight - 5 || box.height < 45 || box.width < 60) continue;
        // Large grid wrappers stay fixed. Animate the cards, in rows as they enter the viewport.
        if (el.querySelector('article, .site-card, .sector-card, .gallery, .about-art') ||
            box.height > screenHeight * 1.6) continue;
        el.dataset.mpObserve = 'true';
        io.observe(el);
    }
    const stop = () => {
        io.disconnect();
        for (const animation of running) animation.cancel();
    };
    reduced.addEventListener?.('change', e => { if (e.matches) stop(); });
    window.addEventListener('beforeprint', stop);
    document.addEventListener('focusin', e => {
        for (const animation of running) if (animation.effect?.target?.contains(e.target)) animation.finish();
    });
})();