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

const mobileRequest = document.querySelector('#mobil-kayit-talebi');
if (mobileRequest) {
    for (const link of document.querySelectorAll('a[href="#mobil-kayit-talebi"]')) {
        link.addEventListener('click', () => { mobileRequest.open = true; });
    }
    if (location.hash === '#basvuru' && mobileRequest.open && mobileRequest.offsetWidth) {
        mobileRequest.scrollIntoView({ block: 'start' });
    }
}

for (const button of document.querySelectorAll('[data-kit-share]')) {
    if (!navigator.share) button.hidden = true;
    button.addEventListener('click', () => {
        navigator.share({ title: document.title, url: location.href }).catch(() => {});
    });
}
