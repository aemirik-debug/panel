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