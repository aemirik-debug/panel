// Rectangles are relative to the oriented source, independent of preview size.
function bounds(regions) {
    return {
        l: Math.max(0, Math.min(...regions.map(b => b.l))),
        r: Math.min(1, Math.max(...regions.map(b => b.r))),
        t: Math.max(0, Math.min(...regions.map(b => b.t))),
        b: Math.min(1, Math.max(...regions.map(b => b.b))),
    };
}

function pad(box) {
    const w = box.r - box.l, h = box.b - box.t;
    const face = box.kind === 'face';
    const side = face ? 0.23 : 0.08;
    return {l:box.l - w*side, r:box.r + w*side, t:box.t - h*(face ? 0.46 : side), b:box.b + h*(face ? 0.20 : side)};
}

// A product may not have a label in COCO. Estimate the outline against a
// plain or transparent surround without using a category or a remote service.
export function foreground(rgba, width, height) {
    const edge = [], colors = new Uint8Array(3 * width * height);
    for (let i = 0; i < width*height; i++) {
        const alpha = rgba[i*4+3]/255;
        for (let c = 0; c < 3; c++) colors[3*i+c] = Math.round(255 + alpha * (rgba[4*i+c]-255));
        if (i % width === 0 || i % width === width-1 || i < width || i >= width*(height-1)) edge.push(3*i);
    }
    const bg = [0,1,2].map(c => edge.map(i => colors[i+c]).sort((a,b) => a-b)[Math.floor(edge.length/2)]);
    const differs = i => Math.max(...bg.map((v,c) => Math.abs(colors[i+c]-v))) > 24;
    if (edge.filter(differs).length > edge.length*0.14) return null;
    let minX = width, minY = height, maxX = -1, maxY = -1, count = 0;
    for (let y=0; y<height; y++) for (let x=0; x<width; x++) {
        if (!differs(3*(y*width+x))) continue;
        count++;
        minX = Math.min(minX,x); maxX = Math.max(maxX,x);
        minY = Math.min(minY,y); maxY = Math.max(maxY,y);
    }
    if (count < width*height*0.015 || count > width*height*0.88) return null;
    return {kind:'outline', l:minX/width, t:minY/height, r:(maxX+1)/width, b:(maxY+1)/height};
}

export function subjectFrame({ratio, target, boxes, outline, product, available, fallback}) {
    const valid = boxes.filter(b => [b.l,b.r,b.t,b.b].every(Number.isFinite)
        && b.l < b.r && b.t < b.b && b.l < 1 && b.t < 1 && b.r > 0 && b.b > 0);
    const faces = valid.filter(b => b.kind === 'face');
    const objects = valid.filter(b => b.kind === 'object');
    // A person without a detected face (e.g. seen in profile) must also be protected.
    const people = valid.filter(p => p.kind === 'person' && !faces.some(f =>
        (f.l+f.r)/2 >= p.l && (f.l+f.r)/2 <= p.r && (f.t+f.b)/2 >= p.t && (f.t+f.b)/2 <= p.b));
    const protect = [...faces, ...people, ...objects];
    if (outline && (product || !protect.length)) protect.push(outline);
    const base = {zoom:1,x:fallback[0],y:fallback[1]};
    if (!available) return {...base, fit:true, reason:'offline'};
    if (!protect.length || (product && !objects.length && !outline)) {
        return {...base, fit:product, reason:product ? 'safe' : 'detail'};
    }
    const {l,r,t,b} = bounds(protect.map(pad));
    const fit = r-l > Math.min(1,target/ratio) + 1e-7 || b-t > Math.min(1,ratio/target) + 1e-7;
    const reason = fit ? 'wide' : faces.length && objects.length ? 'both' : faces.length ? 'faces'
        : objects.length ? 'objects' : people.length ? 'people' : 'outline';
    return {zoom:1, fit, x:(l+r)/2, y:(t+b)/2, reason};
}

let engine, timer, blocked = false, job = 0;
function release() {
    engine?.terminate();
    engine = null;
    clearTimeout(timer);
}

export function detectSubjects(image, signal) {
    if (blocked || !window.Worker || !window.OffscreenCanvas || !window.WebAssembly || !window.DecompressionStream) {
        return Promise.resolve(null);
    }
    return new Promise(resolve => {
        const id = ++job;
        const onAbort = () => finish(null);
        let timeout;
        function finish(result, failed = false) {
            clearTimeout(timeout);
            signal.removeEventListener('abort', onAbort);
            if (engine) {
                engine.onmessage = engine.onerror = null;
                clearTimeout(timer);
                timer = setTimeout(release, 90000);
            }
            if (failed) {
                blocked = true;
                release();
            }
            resolve(result);
        }
        try {
            clearTimeout(timer);
            engine ??= new Worker(new URL('./photo-worker?v=1',import.meta.url));
            signal.addEventListener('abort', onAbort, {once:true});
            engine.onerror = () => finish(null, true);
            engine.onmessage = ({data}) => {
                if (id === data.id) finish(data.boxes, !data.boxes);
            };
            timeout = setTimeout(() => finish(null, true), 35000);
            const scale = Math.min(1, 768 / Math.max(image.naturalWidth, image.naturalHeight));
            const canvas = document.createElement('canvas');
            canvas.width = Math.max(1, Math.round(scale*image.naturalWidth));
            canvas.height = Math.max(1, Math.round(scale*image.naturalHeight));
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#fff';
            ctx.fillRect(0,0,canvas.width,canvas.height);
            ctx.drawImage(image,0,0,canvas.width,canvas.height);
            const pixels = ctx.getImageData(0,0,canvas.width,canvas.height);
            engine.postMessage({id,pixels},[pixels.data.buffer]);
        } catch {
            finish(null, true);
        }
    });
}
