import { AmbientLight, DirectionalLight, Group, IcosahedronGeometry, Mesh, MeshStandardMaterial, TorusGeometry } from 'three';
import { createScene } from './scene-runtime';

export default function mountBrandScene(stage, reduced) {
    const model = new Group();
    const globe = new Mesh(new IcosahedronGeometry(1.03, 3), new MeshStandardMaterial({
        color: 0x034145, roughness: 0.33, metalness: 0.36, flatShading: true,
    }));
    const orbitMaterial = new MeshStandardMaterial({ color: 0xf95838, roughness: 0.32, metalness: 0.25 });
    const ring = new Mesh(new TorusGeometry(1.58, 0.046, 10, 80), orbitMaterial);
    ring.scale.y = 0.67;
    ring.rotation.set(-0.44, 0.29, -0.36);
    const satellite = new Mesh(new IcosahedronGeometry(0.14, 1), orbitMaterial);
    ring.add(satellite);
    model.add(globe, ring);

    let started;
    const runtime = createScene(stage, reduced, ({ x, y, time, progress, still }) => {
        started ??= time;
        const travel = still ? 0 : Math.min(1, Math.max(0, (time - started) / 3200));
        const scroll = still ? 0 : progress;
        const angle = (1 - (1 - travel) ** 2) * 1.2 + scroll * 0.68;
        satellite.position.set(Math.cos(angle) * 1.58, Math.sin(angle) * 1.58, 0);
        globe.rotation.y = 0.24 + travel * 1.5 + scroll * 0.5;
        model.rotation.set(still ? -0.13 : -0.13 + y * 0.52 + scroll * 0.14, still ? 0 : x * 0.7, 0);
        stage.toggleAttribute('data-ready', true);
    }, 3200);
    if (!runtime) return;

    const key = new DirectionalLight(0xe1ffff, 3);
    key.position.set(3, 4, 6);
    const rim = new DirectionalLight(0xff956e, 2.5);
    rim.position.set(-4, -1, 1);
    runtime.scene.add(model, key, rim, new AmbientLight(0xffffff, 1.4));
}
