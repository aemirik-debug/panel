export const featuredSlugs = [
    'berbergo-beauty',
    'berbergo-store',
    'moonpik-panel',
    'istanbul-erkek-berberleri-odasi',
];

export function projectRecords(root) {
    const source = root.querySelector('[data-mp-projects]');
    return source ? JSON.parse(source.textContent) : {};
}

export function enableProjectDetails(root, byId) {
    const records = projectRecords(root);
    featuredSlugs.forEach((slug, index) => {
        const project = records[slug];
        const panel = root.querySelector(`[data-hero-panel="${index}"]`);
        if (!project || !panel) return;

        const summary = panel.querySelector('h2 + p');
        if (summary && project.summary) summary.textContent = project.summary;
        const external = panel.querySelector('a[href^="https://"]');
        if (external) {
            external.hidden = !project.website;
            if (project.website) external.href = project.website;
        }

        panel.querySelectorAll('a[href="#projeler"]').forEach((link) => { link.href = project.detail; });
    });

    const modal = byId('case-detail-modal');
    if (!modal) return;

    modal.addEventListener('toggle', () => {
        if (!modal.open) return;
        const title = byId('case-modal-title');
        const detail = modal.querySelector('[data-mp-case-detail]');
        const slug = detail?.dataset.project;
        const record = records[slug];
        if (!record) return;

        title.textContent = record.title;
        detail.href = record.detail;
        byId('case-modal-need').textContent = record.chapters[0]?.body || record.summary;
        byId('case-modal-solution').textContent = record.chapters[1]?.body || record.summary;
        byId('case-modal-services').textContent = record.platform;
    });
}
const showcaseAnimations = new WeakMap();

export function animateShowcase(element, direction) {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    showcaseAnimations.get(element)?.cancel();
    showcaseAnimations.set(element, element.animate([
        { opacity: .62, transform: `translateX(${direction * 14}px) translateY(5px)` },
        { opacity: 1, transform: 'translate(0)' },
    ], { duration: 360, easing: 'cubic-bezier(.22, 1, .36, 1)' }));
}
