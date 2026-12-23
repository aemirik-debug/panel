import {
    AmbientLight, DirectionalLight, Group, IcosahedronGeometry, Mesh, MeshStandardMaterial,
    PerspectiveCamera, Scene, TorusGeometry, WebGLRenderer,
} from 'three';

export default function mountBrandScene(stage, reduced) {
    const canvas = stage.querySelector('canvas');
    let renderer;
    try {
        renderer = new WebGLRenderer({ canvas, antialias: true, alpha: true, powerPreference: 'low-power' });
    } catch {
        return;
    }

    const scene = new Scene();
    const camera = new PerspectiveCamera(36, 1, 0.1, 25);
    camera.position.z = 6.4;
    const model = new Group();
    const globe = new Mesh(new IcosahedronGeometry(1.03, 3), new MeshStandardMaterial({
        color: 0x034145, roughness: 0.32, metalness: 0.32, flatShading: true,
    }));
    const ring = new Mesh(new TorusGeometry(1.59, 0.044, 10, 80), new MeshStandardMaterial({
        color: 0xf95838, roughness: 0.33, metalness: 0.27,
    }));
    ring.scale.y = 0.67;
    ring.rotation.set(-0.44, 0.29, -0.36);
    const satellite = new Mesh(new IcosahedronGeometry(0.13, 1), ring.material);
    satellite.position.set(1.56, 0, 0);
    ring.add(satellite);
    model.add(globe, ring);
    const key = new DirectionalLight(0xe1ffff, 3.0);
    key.position.set(3, 4, 6);
    const rim = new DirectionalLight(0xff956e, 2.5);
    rim.position.set(-4, -1, 1);
    scene.add(model, key, rim, new AmbientLight(0xffffff, 1.4));

    let frame = 0;
    let visible = false;
    let contextAvailable = true;
    let pointerX = 0;
    let pointerY = 0;

    function request() {
        if (!frame && visible && contextAvailable && !document.hidden) frame = requestAnimationFrame(draw);
    }

    function draw(time) {
        frame = 0;
        if (!visible || !contextAvailable || document.hidden || !canvas.clientWidth) return;
        globe.rotation.y = reduced.matches ? 0.3 : time * 0.00028;
        model.rotation.y = reduced.matches ? 0 : pointerX * 0.5;
        model.rotation.x = reduced.matches ? -0.12 : -0.12 + pointerY * 0.26;
        satellite.rotation.y = globe.rotation.y * 1.4;
        renderer.render(scene, camera);
        stage.toggleAttribute('data-ready', true);
        if (!reduced.matches) request();
    }

    function resize() {
        if (!canvas.clientWidth || !canvas.clientHeight) return;
        renderer.setPixelRatio(Math.min(devicePixelRatio, 1.5));
        renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);
        camera.aspect = canvas.clientWidth / canvas.clientHeight;
        camera.updateProjectionMatrix();
        request();
    }

    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        request();
    }).observe(stage);
    new ResizeObserver(resize).observe(stage);
    stage.addEventListener('pointermove', event => {
        if (event.pointerType !== 'mouse') return;
        const bounds = stage.getBoundingClientRect();
        pointerX = (event.clientX - bounds.left) / bounds.width - 0.5;
        pointerY = (event.clientY - bounds.top) / bounds.height - 0.5;
    }, { passive: true });
    stage.addEventListener('pointerleave', () => { pointerX = pointerY = 0; });
    canvas.addEventListener('webglcontextlost', event => {
        event.preventDefault();
        contextAvailable = false;
        stage.toggleAttribute('data-ready', false);
    });
    canvas.addEventListener('webglcontextrestored', () => {
        contextAvailable = true;
        resize();
    });
    reduced.addEventListener('change', request);
    document.addEventListener('visibilitychange', request);
    resize();
}
