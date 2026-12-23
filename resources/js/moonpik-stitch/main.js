import './motion.js';

const screens = import.meta.glob('./*-*.js', { import: 'default' });
const mobile = matchMedia('(max-width: 767px)');

function listen(root, actions) {
    root.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-mp-action]');
        if (trigger) actions[trigger.dataset.mpAction]?.call(trigger, event);

        const link = event.target.closest('dialog a[href]');
        if (link) link.closest('dialog').close();
    });

    root.addEventListener('keydown', (event) => {
        const tab = event.target.closest('[role="tab"]');
        const tabs = tab?.closest('[role="tablist"]');
        if (!tabs || !['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;

        const items = [...tabs.querySelectorAll('[role="tab"]')].filter((item) => !item.hidden);
        const index = items.indexOf(tab);
        const next = { Home: 0, End: items.length - 1, ArrowLeft: index - 1, ArrowRight: index + 1 }[event.key];
        event.preventDefault();
        const target = items[(next + items.length) % items.length];
        target?.focus();
        target?.click();
    });
}

function visibleAnchor(hash) {
    const key = hash.slice(1);
    if (!key) return null;
    if (key === 'top') return document.body;
    const root = document.querySelector(`[data-mp-device="${mobile.matches ? 'mobile' : 'desktop'}"]`);
    return root?.querySelector(`[data-mp-id="${CSS.escape(key)}"], [data-mp-anchor="${CSS.escape(key)}"]`);
}

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href^="#"]');
    if (!link || event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const target = visibleAnchor(link.hash);
    if (!target) return;

    event.preventDefault();
    if (location.hash !== link.hash) history.pushState(null, '', link.hash);
    if (link.hash === '#top') {
        window.scrollTo({ top: 0, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
        return;
    }
    target.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
    if (target.matches('[tabindex]')) target.focus({ preventScroll: true });
});

for (const root of document.querySelectorAll('[data-mp-root]')) {
    const load = screens[`./${root.dataset.mpRoot}.js`];
    if (!load) continue;
    const init = await load();
    init(root, (id) => root.querySelector(`[data-mp-id="${CSS.escape(id)}"]`), listen);
}

if (mobile.matches && location.hash) visibleAnchor(location.hash)?.scrollIntoView({ behavior: 'instant' });
