(() => {
    const one = selector => document.querySelector(selector);
    const all = selector => Array.from(document.querySelectorAll(selector));
    const nav = one('#main-nav'), toggle = one('#toggle');
    const header = nav.closest('header');
    function fitNavigation() {
        header.classList.remove('compact');
        if (getComputedStyle(toggle).display === 'none') {
            const row = nav.parentElement;
            const children = [...row.children];
            const needed = children.reduce((sum, el) => sum + el.scrollWidth, 0) + parseFloat(getComputedStyle(row).columnGap) * (children.length - 1);
            header.classList.toggle('compact', needed > row.clientWidth + 1 || nav.scrollWidth > nav.clientWidth + 1);
        }
    }
    fitNavigation();
    document.fonts?.ready.then(fitNavigation);
    window.addEventListener('resize', fitNavigation, {passive: true});
    const groups = all('.navgroup > button');
    function expand(target) {
        groups.forEach(b => {
            const open = b === target;
            b.setAttribute('aria-expanded', String(open));
            b.nextElementSibling.hidden = !open;
        });
    }
    nav.addEventListener('focusout', e => {
        if (e.relatedTarget && !nav.contains(e.relatedTarget)) expand(null);
    });
    function menu(open) {
        if (!open) expand(null);
        nav.classList.toggle('expanded', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Menüyü kapat' : 'Menüyü aç');
    }
    toggle.addEventListener('click', () => menu(!nav.classList.contains('expanded')));
    document.addEventListener('click', e => {
        const opener = e.target.closest('.navgroup > button');
        if (opener) expand(opener.getAttribute('aria-expanded') === 'true' ? null : opener);
        else if (!toggle.contains(e.target) && (!nav.contains(e.target) || e.target.closest('a,button'))) menu(false);
        if (e.target.closest('[data-close]')) e.target.closest('dialog').close();
        if (e.target.matches('dialog')) {
            const r = e.target.getBoundingClientRect();
            if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) e.target.close();
        }
    });
    all('[data-filter]').forEach(b => b.addEventListener('click', () => {
        all('[data-filter]').forEach(el => el.setAttribute('aria-pressed', String(b === el)));
        const group = b.dataset.filter;
        all('[data-group]').forEach(el => { el.hidden = group !== 'all' && el.dataset.group !== group; });
        one('#filter-status').textContent = all('[data-group]:not([hidden])').length + ' eğitim gösteriliyor.';
    }));
    const viewer = one('#viewer'), info = one('#info');
    const level = one('#level'), choice = one('#choice');
    const options = Array.from(choice.options);
    function describe() {
        const card = one('[data-course="' + choice.value + '"]');
        if (!card) return;
        one('.answer strong').textContent = card.querySelector('.age').textContent;
        one('.answer p').textContent = one('#course-' + choice.value).content.querySelector('p').textContent;
    }
    function selectGroup(index) {
        choice.replaceChildren(...options.filter(opt => opt.dataset.match === level.value));
        if (index !== undefined) choice.value = index;
        describe();
    }
    level.addEventListener('change', () => selectGroup());
    choice.addEventListener('change', describe);
    function showInfo(index) {
        if (viewer.open) viewer.close();
        if (index !== undefined) level.value = options.find(o => o.value === index).dataset.match;
        selectGroup(index);
        info.showModal();
        info.scrollTop = 0;
    }
    all('[data-info]').forEach(b => b.addEventListener('click', () => showInfo()));
    const request = one('#request-dialog'), form = one('#inquiry');
    const fields = form.elements, received = one('#received'), error = one('#request-error');
    const send = form.querySelector('[type=submit]');
    function title() {
        one('#request-title').textContent = fields.kind.selectedOptions[0].textContent;
    }
    fields.kind.addEventListener('change', title);
    document.addEventListener('click', e => {
        const item = e.target.closest('[data-detail],[data-course],[data-open-course],[data-request]');
        if (!item) return;
        const data = item.dataset;
        if (data.request) {
            if (send.disabled) return;
            const program = item.hasAttribute('data-selected') ? choice.selectedOptions[0]?.textContent : data.program;
            if (viewer.open) viewer.close();
            if (info.open) info.close();
            form.reset();
            error.hidden = received.hidden = true;
            form.hidden = false;
            fields.kind.value = data.request;
            fields.program.value = program || 'Genel bilgi';
            title();
            request.showModal();
            request.scrollTop = 0;
            return;
        }
        const template = document.getElementById(data.detail || 'course-' + (data.course ?? data.openCourse));
        one('#view-content').replaceChildren(template.content.cloneNode(true));
        viewer.setAttribute('aria-label', viewer.querySelector('h2').textContent);
        viewer.showModal();
        viewer.scrollTop = 0;
    });
    form.addEventListener('submit', async e => {
        e.preventDefault();
        if (send.disabled) return;
        const fail = text => {
            error.textContent = text;
            error.hidden = false;
            error.scrollIntoView({block:'nearest'});
        };
        const digits = fields.phone.value.replace(/\D/g,'');
        if (!/^(?:0?[2-5]\d{9}|[1-9]\d{10,14})$/.test(digits)) {
            fields.phone.focus();
            return fail('Telefon numaranızı alan koduyla birlikte kontrol edin.');
        }
        error.hidden = true;
        send.disabled = true;
        send.querySelector('span').textContent = 'Kaydediliyor…';
        try {
            const response = await fetch(form.action, {
                method: 'POST', body: new FormData(form), credentials: 'same-origin',
                headers: {Accept: 'application/json','X-Requested-With':'XMLHttpRequest'},
                signal: typeof AbortSignal !== 'undefined' && AbortSignal.timeout ? AbortSignal.timeout(20000) : undefined
            });
            const result = await response.json().catch(() => ({}));
            if (response.status === 419) return fail('Oturumunuz sona erdi. Sayfayı yenileyip tekrar deneyin.');
            if (response.status === 429) return fail('Bir dakika bekleyip tekrar deneyin.');
            if (response.status === 422) return fail(Object.values(result.errors || {}).flat()[0] || result.message || 'Lütfen bilgilerinizi kontrol edin.');
            if (!response.ok || !result.ok) return fail('Talep kaydedilemedi. Lütfen tekrar deneyin.');
            fields.ticket.defaultValue = result.next;
            form.reset();
            form.hidden = true;
            one('#request-title').textContent = 'Talebiniz alındı';
            received.hidden = false;
            request.scrollTop = 0;
            received.focus();
        } catch {
            fail('Kayıt doğrulanamadı. Bağlantınızı kontrol edip tekrar deneyin.');
        } finally {
            send.disabled = false;
            send.querySelector('span').textContent = 'Talebi gönder';
        }
    });
    const gallery = one('.gallery'), light = one('#lightbox');
    const photos = all('.gallery button');
    let active = 0;
    function picture(j) {
        if (!photos.length) return;
        active = (j + photos.length) % photos.length;
        const frame = photos[active].querySelector('.photo').cloneNode(true);
        const image = frame.querySelector('img');
        image.loading = 'eager';
        one('#light-photo').replaceChildren(frame);
        one('.light-controls span').textContent = (active + 1) + ' / ' + photos.length + '  ·  ' + image.alt;
        if (!light.open) light.showModal();
    }
    all('[data-gallery]').forEach(el => el.addEventListener('click', () => picture(Number(el.dataset.gallery))));
    all('[data-move]').forEach(el => el.addEventListener('click', () => picture(active + Number(el.dataset.move))));
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    all('[data-scroll]').forEach(b => b.addEventListener('click', () => {
        const direction = Number(b.dataset.scroll);
        const end = gallery.scrollWidth - gallery.clientWidth;
        const stride = photos[1] ? photos[1].offsetLeft - photos[0].offsetLeft : 0;
        const left = end <= 1 ? 0 : direction > 0 && gallery.scrollLeft >= end - 2 ? 0 :
            direction < 0 && gallery.scrollLeft <= 2 ? end : gallery.scrollLeft + stride * direction;
        gallery.scrollTo({left, behavior: motion.matches ? 'auto' : 'smooth'});
    }));
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') menu(false);
        if (light.open && ['ArrowLeft','ArrowRight'].includes(e.key)) picture(active + (e.key === 'ArrowLeft' ? -1 : 1));
    });
})();