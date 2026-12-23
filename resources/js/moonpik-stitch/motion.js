const reduced = matchMedia('(prefers-reduced-motion: reduce)');

const cards = document.querySelectorAll('[data-mp-root] article.rounded-xl, [data-mp-root] article.rounded-lg, [data-mp-card]');
const cardObserver = new IntersectionObserver(entries => {
    for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        if (!reduced.matches) entry.target.toggleAttribute('data-mp-card-enter', true);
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
