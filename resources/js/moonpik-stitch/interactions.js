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

export function connectShowcase(root, render) {
    const group = root.querySelector('.moonpik-showcase-tabs');
    if (!group) return;

    const tabs = [...group.querySelectorAll('[data-hero-tab]')];
    const indexes = tabs.map(tab => Number(tab.dataset.heroTab));
    const counter = root.querySelector('[data-hero-counter]');
    const hovering = matchMedia('(hover: hover) and (pointer: fine)');
    let current = -1;
    let timer;

    function select(position) {
        clearTimeout(timer);
        if (position === current) return;

        const previous = indexes[current];
        current = position;
        tabs.forEach((tab, offset) => {
            tab.setAttribute(tab.tagName === 'A' ? 'aria-current' : 'aria-pressed', String(offset === position));
        });
        counter.textContent = [position + 1, tabs.length].map(value => String(value).padStart(2, '0')).join(' / ');
        render(indexes[position], previous);
    }

    tabs.forEach((tab, position) => {
        tab.addEventListener('mouseenter', () => {
            if (!hovering.matches || position === current) return;
            clearTimeout(timer);
            timer = setTimeout(() => select(position), 220);
        });
        tab.addEventListener('mouseleave', () => clearTimeout(timer));
        if (tab.tagName === 'BUTTON') tab.addEventListener('click', () => select(position));
        tab.addEventListener('keydown', event => {
            const destinations = {
                ArrowLeft: (position + tabs.length - 1) % tabs.length,
                ArrowRight: (position + 1) % tabs.length,
                Home: 0,
                End: tabs.length - 1,
            };
            if (!Object.hasOwn(destinations, event.key)) return;
            event.preventDefault();
            const destination = destinations[event.key];
            tabs[destination].focus();
            select(destination);
        });
    });

    root.querySelectorAll('[data-hero-step]').forEach(button => {
        button.addEventListener('click', () => {
            const step = Number(button.dataset.heroStep);
            select((current + step + tabs.length) % tabs.length);
        });
    });

    if (tabs.length) select(0);
}

export function animateShowcase(element, direction) {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    showcaseAnimations.get(element)?.cancel();
    showcaseAnimations.set(element, element.animate([
        { opacity: .5, transform: `translateX(${direction * 20}px) translateY(6px)` },
        { opacity: 1, transform: 'translate(0)' },
    ], { duration: 610, easing: 'cubic-bezier(.2, .64, .24, 1)' }));
}
