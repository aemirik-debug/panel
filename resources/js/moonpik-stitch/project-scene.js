import { AmbientLight, CanvasTexture, DirectionalLight, Group, Mesh, MeshBasicMaterial, MeshStandardMaterial, PlaneGeometry, SRGBColorSpace, TextureLoader } from 'three';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';
import { createScene } from './scene-runtime';

function brandArtwork(logo) {
    const art = document.createElement('canvas');
    art.width = 960;
    art.height = 600;
    const context = art.getContext('2d');
    const gradient = context.createLinearGradient(0, 0, 960, 600);
    gradient.addColorStop(0, '#fff');
    gradient.addColorStop(1, '#e5f1ef');
    context.fillStyle = gradient;
    context.fillRect(0, 0, 960, 600);
    context.strokeStyle = '#6b9da384';
    context.strokeRect(32, 32, 896, 536);
    const scale = Math.min(570 / logo.width, 282 / logo.height);
    const width = logo.width * scale;
    const height = logo.height * scale;
    context.drawImage(logo, (960 - width) / 2, (600 - height) / 2, width, height);
    context.fillStyle = '#f95838';
    context.fillRect(440, 503, 80, 4);
    return new CanvasTexture(art);
}

export default function mountProjectScene(stage, reduced) {
    const image = stage.querySelector('[data-project-art]');
    const model = new Group();
    const loader = new TextureLoader();
    const casing = new MeshStandardMaterial({ color: 0x185559, metalness: 0.52, roughness: 0.32 });
    const screenMaterial = new MeshBasicMaterial({ toneMapped: false });
    const runtime = createScene(stage, reduced, ({ x, y, progress, still }) => {
        if (!model.children.length) return;
        runtime.camera.position.z = stage.dataset.projectKind === 'web' ? Math.max(6.35, 6.85 / runtime.camera.aspect) : 6.35;
        model.rotation.set(still ? 0 : -0.04 + y * 0.3 - progress * 0.18, still ? 0 : -0.05 + x * 0.48 + progress * 0.1, 0);
        model.position.y = still ? 0 : progress * 0.1;
        stage.toggleAttribute('data-ready', true);
    });
    if (!runtime) return;

    runtime.camera.position.z = 6.35;
    const key = new DirectionalLight(0xe5ffff, 3.6);
    key.position.set(1, 4, 4);
    const rim = new DirectionalLight(0xff8969, 2.7);
    rim.position.set(-4, -2, -3);
    runtime.scene.add(model, key, rim, new AmbientLight(0xffffff, 1.55));

    let loading = 0;
    function loadArtwork() {
        const requestId = ++loading;
        stage.removeAttribute('data-ready');
        for (const part of [...model.children]) {
            part.geometry.dispose();
            model.remove(part);
        }
        screenMaterial.map?.dispose();
        screenMaterial.map = null;
        loader.load(image.src, texture => {
            if (requestId !== loading) { texture.dispose(); return; }
            const phone = stage.dataset.projectKind === 'phone';
            const artwork = phone ? texture : brandArtwork(texture.image);
            artwork.colorSpace = SRGBColorSpace;
            screenMaterial.map = artwork;
            screenMaterial.needsUpdate = true;
            if (!phone) texture.dispose();
            const aspect = artwork.image.width / artwork.image.height;
            const width = phone ? 1.72 : 4.0;
            const height = phone ? 3.46 : 2.62;
            const bezel = phone ? 0.14 : 0.16;
            const screenWidth = Math.min(width - bezel * 2, (height - bezel * 2) * aspect);
            const frame = new Mesh(new RoundedBoxGeometry(width, height, 0.2, 3, phone ? .11 : .08), casing);
            const screen = new Mesh(new PlaneGeometry(screenWidth, screenWidth / aspect), screenMaterial);
            screen.position.z = 0.103;
            model.add(frame, screen);
            runtime.request();
        }, undefined, () => {});
    }

    new MutationObserver(loadArtwork).observe(image, { attributes: true, attributeFilter: ['src'] });
    loadArtwork();
}
