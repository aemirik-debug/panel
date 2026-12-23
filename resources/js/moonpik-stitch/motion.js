const reduced = matchMedia('(prefers-reduced-motion: reduce)');

const headingObserver = new IntersectionObserver(entries => {
    for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        if (!reduced.matches) entry.target.dataset.mpReveal = entry.target.dataset.mpRevealFrom;
        headingObserver.unobserve(entry.target);
    }
}, { threshold: 0.2 });

for (const root of document.querySelectorAll('[data-mp-root]')) {
    const sections = [...root.querySelectorAll('main > section')].slice(1);
    sections.forEach((section, index) => {
        const heading = section.querySelector('h2');
        if (!heading) return;
        const intro = heading.parentElement;
        const target = intro !== section && intro.classList.contains('flex-col') && !intro.querySelector('form, article, section') ? intro : heading;
        target.dataset.mpRevealFrom = index % 2 ? 'right' : 'left';
        headingObserver.observe(target);
    });
}

const cards = document.querySelectorAll('[data-mp-root] article.rounded-xl, [data-mp-root] article.rounded-lg, [data-mp-card]');
const cardObserver = new IntersectionObserver(entries => {
    let stagger = 0;
    for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        if (!reduced.matches) {
            entry.target.style.setProperty('--mp-card-delay', `${Math.min(stagger, 3) * 65}ms`);
            entry.target.toggleAttribute('data-mp-card-enter', true);
            stagger++;
        }
        cardObserver.unobserve(entry.target);
    }
}, { threshold: 0.12 });

for (const card of cards) {
    card.toggleAttribute('data-mp-card', true);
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
        const module = entry.target.hasAttribute('data-project-scene') ? import('./project-scene.js') : import('./brand-scene.js');
        module.then(({ default: mount }) => mount(entry.target, reduced)).catch(() => {});
    }
});
document.querySelectorAll('[data-brand-scene], [data-project-scene]').forEach(stage => sceneObserver.observe(stage));
