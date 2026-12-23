const reduced = matchMedia('(prefers-reduced-motion: reduce)');

function waitForEntrance(element) {
    const bounds = element.getBoundingClientRect();
    if (!reduced.matches && bounds.height > 0 && bounds.top >= innerHeight - 12) {
        element.setAttribute('data-mp-enter-pending', '');
        element.addEventListener('focusin', () => element.removeAttribute('data-mp-enter-pending'), { once: true });
    }
}

const headingObserver = new IntersectionObserver(entries => {
    for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        entry.target.removeAttribute('data-mp-enter-pending');
        if (!reduced.matches) entry.target.dataset.mpReveal = entry.target.dataset.mpRevealFrom;
        headingObserver.unobserve(entry.target);
    }
}, { rootMargin: '0px 0px -12% 0px' });

for (const root of document.querySelectorAll('[data-mp-root]')) {
    const sections = [...root.querySelectorAll('main > section')].slice(1);
    sections.forEach((section, index) => {
        const heading = section.querySelector('h2');
        const intro = heading?.parentElement;
        const target = intro && intro !== section && intro.classList.contains('flex-col') && !intro.querySelector('form, article, section') ? intro : heading ?? section.firstElementChild;
        if (!target) return;
        target.dataset.mpRevealFrom = index % 2 ? 'right' : 'left';
        waitForEntrance(target);
        headingObserver.observe(target);
    });
}

const cards = document.querySelectorAll('[data-mp-root] article.rounded-xl, [data-mp-root] article.rounded-lg, [data-mp-card]');
const cardObserver = new IntersectionObserver(entries => {
    let stagger = 0;
    for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        entry.target.removeAttribute('data-mp-enter-pending');
        if (!reduced.matches) {
            entry.target.style.setProperty('--mp-card-delay', `${Math.min(stagger, 3) * 95}ms`);
            entry.target.toggleAttribute('data-mp-card-enter', true);
            stagger++;
        }
        cardObserver.unobserve(entry.target);
    }
}, { rootMargin: '0px 0px -9% 0px' });

for (const card of cards) {
    card.toggleAttribute('data-mp-card', true);
    waitForEntrance(card);
    cardObserver.observe(card);
    card.addEventListener('pointermove', event => {
        if (reduced.matches || event.pointerType !== 'mouse') return;
        const bounds = card.getBoundingClientRect();
        const x = (event.clientX - bounds.left) / bounds.width - 0.5;
        const y = (event.clientY - bounds.top) / bounds.height - 0.5;
        card.style.setProperty('--mp-tilt-x', `${-y * 5}deg`);
        card.style.setProperty('--mp-tilt-y', `${x * 6}deg`);
        card.style.setProperty('--mp-highlight-x', `${(x + 0.5) * 100}%`);
        card.style.setProperty('--mp-highlight-y', `${(y + 0.5) * 100}%`);
    }, { passive: true });
    card.addEventListener('pointerleave', () => {
        card.style.removeProperty('--mp-tilt-x');
        card.style.removeProperty('--mp-tilt-y');
    });
}

const sceneObserver = new IntersectionObserver(entries => {
    for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        sceneObserver.unobserve(entry.target);
        import('./brand-scene.js').then(({ default: mount }) => mount(entry.target, reduced)).catch(() => {});
    }
});
document.querySelectorAll('[data-brand-scene]').forEach(stage => sceneObserver.observe(stage));
