const menu = document.querySelector('[data-kit-menu]');
let trigger;

for (const button of document.querySelectorAll('[data-kit-menu-toggle]')) {
    button.addEventListener('click', () => {
        trigger = button;
        trigger.setAttribute('aria-expanded', 'true');
        menu.showModal();
    });
}

menu.addEventListener('click', (event) => {
    if (event.target === menu) menu.close();
});

menu.addEventListener('close', () => {
    trigger?.setAttribute('aria-expanded', 'false');
    trigger?.focus();
});

for (const button of document.querySelectorAll('[data-kit-share]')) {
    if (!navigator.share) button.hidden = true;
    button.addEventListener('click', () => {
        navigator.share({ title: document.title, url: location.href }).catch(() => {});
    });
}
