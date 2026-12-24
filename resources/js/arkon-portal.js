const hero = document.querySelector('[data-arkon-slides]');
if (hero) {
    const photos = JSON.parse(hero.dataset.arkonSlides);
    const image = hero.querySelector('img');
    const counter = hero.querySelector('[data-arkon-count]');
    let current = 0;

    hero.querySelectorAll('[data-arkon-step]').forEach((button) => {
        button.addEventListener('click', () => {
            current = (current + Number(button.dataset.arkonStep) + photos.length) % photos.length;
            image.src = photos[current];
            counter.textContent = [current + 1, photos.length].map((number) => String(number).padStart(2, '0')).join(' / ');
        });
    });
}

const portfolio = document.querySelector('[data-arkon-projects]');
if (portfolio) {
    const filters = [...portfolio.querySelectorAll('[data-arkon-filter]')];
    const cards = [...portfolio.querySelectorAll('[data-arkon-project]')];

    filters.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.arkonFilter;
            filters.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
            cards.forEach((card) => {
                card.hidden = filter !== 'all' && !card.dataset.arkonProject.split(' ').includes(filter);
            });
            portfolio.querySelector('[data-arkon-empty]').hidden = cards.some((card) => !card.hidden);
        });
    });
}
