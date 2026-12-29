import {detectSubjects, foreground, subjectFrame} from './photo-subjects.js?v=1';

const clamp = (value, min, max) => Math.max(min, Math.min(max, value));

// Work on a small thumbnail. Score how much detail a full-size frame
// retains, discounting the edges of the frame. A flat image stays centred.
export function focus(pixels, width, height, ratio) {
    const horizontal = width / height > ratio;
    const length = horizontal ? width : height;
    const span = horizontal ? height * ratio : width / ratio;
    const weights = new Float32Array(length);
    const contrast = (a, b) => {
        let d = Math.abs(pixels[a + 3] - pixels[b + 3]);
        for (let c = 0; c < 3; c++) {
            d += Math.abs(pixels[a+c] * pixels[a+3] - pixels[b+c] * pixels[b+3]) / 765;
        }
        return Math.max(0, Math.min(96, d - 7));
    };
    for (let y = 1; y < height; y++) {
        for (let x = 1; x < width; x++) {
            const i = (y * width + x) * 4;
            weights[horizontal ? x : y] += contrast(i, i-4) + contrast(i, i-width*4);
        }
    }
    let best = 0, center = 0.5;
    for (let offset = 0; offset <= length - span; offset++) {
        const mid = offset + span / 2;
        let score = 0;
        for (let i = 0; i < length; i++) {
            const distance = Math.abs(i + 0.5 - mid) / span;
            if (distance < 0.5) score += weights[i] * (1 - 3.6 * distance * distance);
        }
        score *= 1 - 0.52 * Math.abs(mid / length - 0.5);
        if (score > best) {
            best = score;
            center = mid / length;
        }
    }
    return horizontal ? [center, 0.5] : [0.5, center];
}

export function placement(w, h, targetW, targetH, {turns, fit, zoom, x, y}) {
    const [sw, sh] = turns % 2 ? [h, w] : [w, h];
    const scale = fit ? Math.min(targetW / sw, targetH / sh) : Math.max(targetW / sw, targetH / sh) * zoom;
    const width = sw * scale, height = sh * scale;
    const left = fit ? (targetW - width) / 2 : clamp(targetW / 2 - x * width, targetW - width, 0);
    const top = fit ? (targetH - height) / 2 : clamp(targetH / 2 - y * height, targetH - height, 0);
    return {scale, left, top, width, height};
}

if (typeof document !== 'undefined') install();

function install() {
    if (document.documentElement.hasAttribute('data-mp-framing') || !window.HTMLDialogElement?.prototype.showModal) return;
    document.documentElement.setAttribute('data-mp-framing', '');

    function suggest(image, w, h, turns) {
        const thumb = document.createElement('canvas');
        const scale = 112 / Math.max(image.naturalWidth, image.naturalHeight);
        const a = Math.max(1, Math.round(image.naturalWidth * scale));
        const b = Math.max(1, Math.round(image.naturalHeight * scale));
        thumb.width = turns % 2 ? b : a;
        thumb.height = turns % 2 ? a : b;
        const ctx = thumb.getContext('2d');
        ctx.translate(thumb.width/2, thumb.height/2);
        ctx.rotate(turns * Math.PI / 2);
        ctx.drawImage(image, -a/2, -b/2, a, b);
        const data = ctx.getImageData(0, 0, thumb.width, thumb.height).data;
        return {fallback:focus(data,thumb.width,thumb.height,w/h), outline:foreground(data,thumb.width,thumb.height)};
    }

    function paint(canvas, image, state, opaque) {
        const {width: w, height: h} = canvas;
        const ctx = canvas.getContext('2d');
        const iw = image.naturalWidth, ih = image.naturalHeight;
        const pos = placement(iw, ih, w, h, state);
        ctx.clearRect(0, 0, w, h);
        if (opaque) {
            ctx.fillStyle = 'white';
            ctx.fillRect(0, 0, w, h);
        }
        ctx.save();
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.translate(pos.left + pos.width / 2, pos.top + pos.height / 2);
        ctx.rotate(state.turns * Math.PI / 2);
        ctx.scale(pos.scale, pos.scale);
        ctx.drawImage(image, -iw / 2, -ih / 2);
        ctx.restore();
        return pos;
    }

    async function output(image, file, w, h, state) {
        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        paint(canvas, image, state, file.type === 'image/jpeg');
        const blob = await new Promise(resolve => canvas.toBlob(resolve, file.type, 0.93));
        canvas.width = canvas.height = 1;
        if (!blob) throw new Error('encode');
        const name = blob.type === file.type ? file.name : file.name.replace(/\.[^.]*$/, '') + '.png';
        return new File([blob], name, {type: blob.type});
    }

    const template = `
        <header><div><h2 id="mp-frame-heading">Fotoğrafı düzenle</h2>
            <p class="mf-size"></p></div><span class="mf-count"></span></header>
        <div class="mf-scroll">
            <div class="mf-tabs">
                <button type="button" data-action="cover">Çerçeveyi doldur</button>
                <button type="button" data-action="fit">Tamamını sığdır</button>
            </div>
            <div class="mf-stage"><canvas tabindex="0" aria-label="Fotoğraf kadrajı. Parmağınızla sürükleyin veya yön tuşlarını kullanın."></canvas></div>
            <p class="mf-subject" role="status" hidden></p>
            <p class="mf-help"></p>
            <div class="mf-zoom">
                <button type="button" data-action="minus" aria-label="Uzaklaştır">−</button>
                <input type="range" min="1" max="4" step="0.01" value="1" aria-label="Yakınlaştırma">
                <button type="button" data-action="plus" aria-label="Yakınlaştır">+</button>
                <output>100%</output>
            </div>
            <div class="mf-tools">
                <button type="button" data-action="rotate"><span aria-hidden="true">↻</span> Döndür</button>
                <button type="button" data-action="reset">İlk hâline dön</button>
            </div>
            <p class="mf-warning" role="status" hidden></p>
        </div>
        <footer><button type="button" data-action="cancel">Vazgeç</button>
            <button type="button" data-action="apply">Bu kadrajı kullan</button>
        </footer>`;

    function review(image, file, w, h, mode, index, count) {
        return new Promise(resolve => {
            const dialog = document.createElement('dialog');
            dialog.className = 'mp-frame';
            dialog.setAttribute('aria-labelledby', 'mp-frame-heading');
            dialog.innerHTML = template;
            const get = selector => dialog.querySelector(selector);
            const action = name => get('[data-action="' + name + '"]');
            const canvas = get('canvas'), slider = get('input'), warning = get('.mf-warning');
            const iw = image.naturalWidth, ih = image.naturalHeight;
            const ratio = Math.min(1, 1152 / Math.max(w, h));
            canvas.width = Math.round(w * ratio);
            canvas.height = Math.round(h * ratio);
            canvas.style.setProperty('--mf-ratio', w / h);
            get('.mf-size').textContent = iw + ' × ' + ih + '  →  ' + w + ' × ' + h + ' px';
            get('.mf-count').textContent = count > 1 ? index + ' / ' + count : '';
            if (count > 1) {
                action('cancel').textContent = 'Bunu atla';
                if (index < count) action('apply').textContent = 'Onayla ve ilerle';
            }
            const hint = get('.mf-subject');
            const analysis = new AbortController();
            const fit = mode === 'fit', product = mode === 'product';
            const inspect = !fit && iw*h !== ih*w;
            const labels = {
                waiting:'Yüzler ve nesneler bu cihazda aranıyor…',
                wide:'Kesilmemesi için fotoğrafın tamamı sığdırıldı.',
                safe:'Ürün sınırı belirsiz. Fotoğrafın tamamı sığdırıldı.',
                offline:'Otomatik tespit kullanılamadı. Kadrajı kontrol edin.',
                detail:'Ayrıntılara göre kadraj önerildi. Lütfen kontrol edin.',
                people:'Kişi kadrajda tutuldu.',
                faces:'Algılanan yüzler kadrajda tutuldu.',
                objects:'Algılanan nesneler kadrajda tutuldu.',
                both:'Yüzler ve nesneler birlikte kadraja alındı.',
                outline:'Kadraj, nesnenin dış hattına göre ayarlandı.',
            };
            const initial = suggest(image,w,h,0);
            let proposed = {turns:0, fit:fit || inspect, zoom:1, x:initial.fallback[0], y:initial.fallback[1],
                reason: inspect ? 'waiting' : null};
            let state, pos, answer = null, manual = false;
            const takeControl = () => { manual = true; hint.hidden = true; };
            function draw() {
                pos = paint(canvas, image, state, file.type === 'image/jpeg');
                const small = placement(iw, ih, w, h, state).scale > 1.005;
                warning.hidden = !small;
                if (small) warning.textContent = 'Bu kadraj büyütüleceği için fotoğraf biraz bulanık görünebilir.';
                action('cover').setAttribute('aria-pressed', String(!state.fit));
                action('fit').setAttribute('aria-pressed', String(state.fit));
                slider.disabled = state.fit;
                slider.value = state.zoom;
                action('minus').disabled = state.fit || state.zoom <= 1;
                action('plus').disabled = state.fit || state.zoom >= 4;
                get('output').value = Math.round(state.zoom * 100) + '%';
                canvas.style.cursor = state.fit ? 'default' : 'grab';
                get('.mf-help').textContent = state.fit
                    ? 'Fotoğrafın tamamı görünür. Kenarlarda boşluk kalabilir.'
                    : 'Fotoğrafı sürükleyin. Yakınlaştırmak için iki parmağınızı açın.';
            }
            function reset() {
                manual = false;
                state = {...proposed};
                hint.textContent = labels[state.reason] || '';
                hint.hidden = !state.reason;
                draw();
            }
            function move(dx, dy, zoom = state.zoom) {
                if (state.fit) return;
                takeControl();
                state.x = (canvas.width/2 - pos.left - dx) / pos.width;
                state.y = (canvas.height/2 - pos.top - dy) / pos.height;
                state.zoom = clamp(zoom, 1, 4);
                draw();
            }
            slider.oninput = () => move(0, 0, Number(slider.value));
            action('plus').onclick = () => move(0, 0, state.zoom + 0.2);
            action('minus').onclick = () => move(0, 0, state.zoom - 0.2);
            action('cover').onclick = () => { takeControl(); state.fit = false; draw(); };
            action('fit').onclick = () => { takeControl(); state.fit = true; state.zoom = 1; draw(); };
            action('rotate').onclick = () => {
                takeControl();
                const turns = (state.turns+1)%4;
                const x = (canvas.width/2 - pos.left) / pos.width;
                const y = (canvas.height/2 - pos.top) / pos.height;
                state = {turns, fit:state.fit, zoom:1, x:1-y, y:x};
                draw();
            };
            action('reset').onclick = reset;
            action('apply').onclick = () => { answer = state; dialog.close(); };
            action('cancel').onclick = () => dialog.close();
            dialog.addEventListener('close', () => {
                analysis.abort();
                dialog.remove();
                resolve(answer);
            }, {once: true});
            canvas.onkeydown = e => {
                const steps = {ArrowUp:[0,-1],ArrowDown:[0,1],ArrowLeft:[-1,0],ArrowRight:[1,0]};
                const step = steps[e.key];
                if (!step) return;
                e.preventDefault();
                move(step[0] * canvas.width/25, step[1] * canvas.height/25);
            };
            const pointers = new Map();
            function gesture() {
                const [a,b] = [...pointers.values()];
                return b ? {x:(a.x+b.x)/2, y:(a.y+b.y)/2, distance:Math.hypot(a.x-b.x,a.y-b.y)} : a;
            }
            canvas.onpointerdown = e => {
                if (state.fit || pointers.size > 1) return;
                canvas.setPointerCapture(e.pointerId);
                pointers.set(e.pointerId, {x:e.clientX, y:e.clientY});
            };
            canvas.onpointermove = e => {
                if (!pointers.has(e.pointerId)) return;
                const previous = gesture();
                pointers.set(e.pointerId, {x:e.clientX, y:e.clientY});
                const next = gesture(), bounds = canvas.getBoundingClientRect();
                move((next.x-previous.x)*canvas.width/bounds.width, (next.y-previous.y)*canvas.height/bounds.height,
                    previous.distance ? state.zoom * next.distance / previous.distance : state.zoom);
            };
            canvas.onpointerup = canvas.onpointercancel = canvas.onlostpointercapture = e => pointers.delete(e.pointerId);
            reset();
            document.body.append(dialog);
            dialog.showModal();
            if (inspect) {
                detectSubjects(image,analysis.signal).then(boxes => {
                    if (!dialog.open) return;
                    proposed = {turns:0,...subjectFrame({ratio:iw/ih,target:w/h,product,boxes:boxes || [],
                        available:boxes !== null,...initial})};
                    if (!manual) reset();
                });
            }
        });
    }

    const supported = file => ['image/jpeg', 'image/png', 'image/webp'].includes(file.type);

    async function prepare(file, field, index, count) {
        const [w,h] = field.dataset.mpFrame.split('x').map(Number);
        const fit = field.dataset.mpMode === 'fit';
        const url = URL.createObjectURL(file);
        const image = new Image();
        try {
            image.src = url;
            await image.decode();
            if (!field.isConnected) return null;
            const iw = image.naturalWidth, ih = image.naturalHeight;
            if (iw === w && ih === h) return file;
            // No user decision needed if the aspect ratio already matches and detail is sufficient.
            const state = iw*h === ih*w && iw >= w
                ? {turns:0, x:0.5, y:0.5, zoom:1, fit}
                : await review(image, file, w, h, field.dataset.mpMode, index, count);
            return state ? await output(image, file, w, h, state) : null;
        } finally {
            URL.revokeObjectURL(url);
            image.removeAttribute('src');
        }
    }

    function pasteTarget() {
        const visible = [...document.querySelectorAll('.fi-fo-file-upload')].filter(el =>
            el.offsetParent !== null && getComputedStyle(el).visibility !== 'hidden');
        const focused = visible.find(el => el.contains(document.activeElement));
        if (focused) return focused;
        if (document.activeElement?.matches('input,textarea,select,[contenteditable]')) return null;
        return visible.length === 1 ? visible[0] : visible.find(el => el.matches(':hover'));
    }

    let busy = false;
    const forwarded = new WeakSet();
    async function intercept(event) {
        if (forwarded.has(event) || event.defaultPrevented) return;
        const {target, type} = event;
        if (!(target instanceof Element)) return;
        const files = Array.from(type === 'paste' ? event.clipboardData?.files ?? []
            : type === 'drop' ? event.dataTransfer?.files ?? [] : target.files ?? []);
        if (!files.some(supported)) return;
        const field = type === 'paste' ? pasteTarget() : target.closest('[data-mp-frame]');
        if (!field?.dataset.mpFrame || !field.isConnected) return;
        const desk = field.hasAttribute('data-mp-desk');
        const pond = desk ? null : window.FilePond?.find?.(field.querySelector('.filepond--root'));
        if (desk) {
            if (type !== 'change' || !field.querySelector('[type=checkbox]')?.checked ||
                !supported(files[0]) || !window.DataTransfer || files.length > 8) return;
        } else {
            if (!pond || pond.disabled || files.some(file => !supported(file))) return;
            if (pond.allowMultiple ? pond.maxFiles && files.length + pond.getFiles().length > pond.maxFiles : files.length > 1) return;
        }
        event.preventDefault();
        event.stopImmediatePropagation();
        if (type === 'change') target.value = '';
        if (busy) return;
        busy = true;
        const ready = [];
        try {
            for (let i = 0; i < files.length; i++) {
                if (!field.isConnected) return;
                const file = desk && i > 0 ? files[i] : await prepare(files[i], field, i+1, desk ? 1 : files.length);
                if (file) ready.push(file);
                if (desk && !file) return;
            }
            if (!field.isConnected || !ready.length) return;
            if (desk) {
                const transfer = new DataTransfer();
                for (const file of ready) transfer.items.add(file);
                target.files = transfer.files;
                const change = new Event('change', {bubbles:true});
                forwarded.add(change);
                target.dispatchEvent(change);
            } else {
                // Keep FilePond in charge of size/type validation, order, progress and Livewire.
                pond.addFiles(ready).catch(() => { /* FilePond shows its own validation messages. */ });
            }
        } catch {
            if (field.isConnected) {
                window.alert('Fotoğraf hazırlanamadı. JPG, PNG veya WebP biçiminde bir fotoğraf seçip tekrar deneyin.');
            }
        } finally {
            busy = false;
        }
    }

    for (const type of ['change','drop','paste']) document.addEventListener(type, intercept, true);
}
