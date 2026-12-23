import { PerspectiveCamera, Scene, WebGLRenderer } from 'three';

export function createScene(stage, reduced, animate, introDuration = 0) {
    const canvas = stage.querySelector('canvas');
    let renderer;
    try {
        renderer = new WebGLRenderer({ canvas, antialias: true, alpha: true, powerPreference: 'low-power' });
    } catch {
        return null;
    }

    const scene = new Scene();
    const camera = new PerspectiveCamera(36, 1, 0.1, 25);
    camera.position.z = 6.6;
    let visible = false;
    let available = true;
    let frame = 0;
    let deadline = 0;
    let introduced = false;
    let x = 0;
    let y = 0;

    function request() {
        if (!frame && visible && available && !document.hidden) frame = requestAnimationFrame(draw);
    }

    function draw(time) {
        frame = 0;
        if (!visible || !available || document.hidden || !canvas.clientWidth) return;
        const bounds = stage.getBoundingClientRect();
        const progress = Math.max(-1, Math.min(1, (innerHeight / 2 - bounds.top - bounds.height / 2) / (innerHeight / 2)));
        animate({ x, y, progress, time, still: reduced.matches });
        renderer.render(scene, camera);
        if (!reduced.matches && time < deadline) request();
    }

    function resize() {
        if (!canvas.clientWidth || !canvas.clientHeight) return;
        renderer.setPixelRatio(Math.min(devicePixelRatio, 1.5));
        renderer.setSize(canvas.clientWidth, canvas.clientHeight, false);
        camera.aspect = canvas.clientWidth / canvas.clientHeight;
        camera.updateProjectionMatrix();
        request();
    }

    new ResizeObserver(resize).observe(stage);
    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        if (visible && !introduced) {
            introduced = true;
            deadline = performance.now() + introDuration;
        }
        request();
    }).observe(stage);
    stage.addEventListener('pointermove', event => {
        if (event.pointerType !== 'mouse' || reduced.matches) return;
        const bounds = stage.getBoundingClientRect();
        x = (event.clientX - bounds.left) / bounds.width - 0.5;
        y = (event.clientY - bounds.top) / bounds.height - 0.5;
        request();
    }, { passive: true });
    stage.addEventListener('pointerleave', () => { x = y = 0; request(); });
    window.addEventListener('scroll', request, { passive: true });
    reduced.addEventListener('change', request);
    document.addEventListener('visibilitychange', request);
    canvas.addEventListener('webglcontextlost', event => {
        event.preventDefault();
        available = false;
        stage.removeAttribute('data-ready');
    });
    canvas.addEventListener('webglcontextrestored', () => { available = true; resize(); });
    resize();

    return { scene, camera, request };
}
