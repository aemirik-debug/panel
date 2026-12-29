'use strict';

// Served with a worker-specific CSP. Only these static files can enter the model cache.
const root = new URL('/studio/vision-1/', self.location);
const digests = {
    'vision_bundle.js':'75fe3a1338859a4537546104d5eceaaab01ccbb3fe85323d9667cdcd8dd3c47f',
    'vision_wasm_internal.js':'67b4ad679449712b3711f2979a580f893980e05e6ccec74c89149094387ed8b4',
    'engine.bin':'6f659fe5b63e0cdf0966a76dc7c3b1bb410f68ca22c0d4aa89ff270ca653a0be',
    'face.bin':'c59bff815ac0aae24a36055bcdeede4315758b65b4c5befc9ec36ccf368cfa85',
    'object.bin':'b49ddc9fb37c2586e0c112afcdbd513801a4ba1030408d8846c34a23afd202e3',
};

async function unpack(name, cache) {
    const url = new URL(name,root).href;
    const cached = await cache?.match(url).catch(() => null);
    const response = cached || await fetch(url,{mode:'same-origin',credentials:'omit',redirect:'error'});
    if (!response.ok) throw new Error('Missing model');
    const bytes = await response.arrayBuffer();
    const hash = await crypto.subtle.digest('SHA-256', bytes);
    const hex = Array.from(new Uint8Array(hash), b => b.toString(16).padStart(2,'0')).join('');
    if (hex !== digests[name]) {
        if (cached) {
            await cache.delete(url).catch(() => {});
            return unpack(name,null);
        }
        throw new Error('Invalid model');
    }
    if (cache && !cached) await cache.put(url, new Response(bytes)).catch(() => {});
    if (name.endsWith(".js")) return bytes;
    const stream = new Blob([bytes]).stream().pipeThrough(new DecompressionStream('gzip'));
    return new Response(stream).arrayBuffer();
}

async function start() {
    let cache;
    try { cache = await caches.open('moonpik-photo-vision-1'); } catch { /* private browsing */ }
    const [bundle, loader, wasm, face, object] = await Promise.all(Object.keys(digests).map(name => unpack(name,cache)));
    const bundleUrl = URL.createObjectURL(new Blob([bundle], {type:'text/javascript'}));
    const loaderUrl = URL.createObjectURL(new Blob([loader], {type:'text/javascript'}));
    const binaryUrl = URL.createObjectURL(new Blob([wasm], {type:'application/wasm'}));
    const files = {wasmLoaderPath:loaderUrl, wasmBinaryPath:binaryUrl};
    const options = data => ({
        runningMode:'IMAGE', canvas:new OffscreenCanvas(1,1),
        baseOptions:{delegate:'CPU',modelAssetBuffer:new Uint8Array(data)},
    });
    try {
        importScripts(bundleUrl);
        const faces = await Vision.FaceDetector.createFromOptions(files,{...options(face), minDetectionConfidence:0.46});
        const objects = await Vision.ObjectDetector.createFromOptions(files,{...options(object),scoreThreshold:0.4,maxResults:18});
        return {faces,objects};
    } finally {
        URL.revokeObjectURL(bundleUrl);
        URL.revokeObjectURL(loaderUrl);
        URL.revokeObjectURL(binaryUrl);
    }
}

function locate({faces,objects},image) {
    const boxes = [];
    function add(detection,kind) {
        const b = detection.boundingBox;
        if (!b || b.width <= 0 || b.height <= 0) return;
        boxes.push({kind, l:b.originX/image.width, t:b.originY/image.height,
            r:(b.originX+b.width)/image.width, b:(b.originY+b.height)/image.height});
    }
    for (const face of faces.detect(image).detections) add(face,'face');
    for (const hit of objects.detect(image).detections) {
        const category = hit.categories[0];
        const person = category?.categoryName === 'person';
        const box = hit.boundingBox;
        if (!person && box && box.width*box.height < image.width*image.height*0.012) continue;
        add(hit,person ? 'person' : 'object');
    }
    return boxes;
}

let models;
self.onmessage = async ({data:{id,pixels}}) => {
    try {
        models ??= start();
        self.postMessage({id, boxes:locate(await models,pixels)});
    } catch {
        self.postMessage({id, boxes:null});
    }
};
