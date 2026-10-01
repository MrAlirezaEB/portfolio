// Shared three.js stage for the Home scenes (port of the design's makeStage).
// Loads three on the client only, renders into `host` while it is visible, and disposes everything on unmount.
// `setup(T, st)` builds the scene and returns the per-frame tick; push extra teardown onto st.cleanups.
import { onBeforeUnmount, onMounted } from 'vue';

function makeStage(T, host, fov) {
    const r = new T.WebGLRenderer({ antialias: true, alpha: true });
    r.setPixelRatio(Math.min(devicePixelRatio, 2));
    r.outputColorSpace = T.SRGBColorSpace;
    r.domElement.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;display:block';
    host.appendChild(r.domElement);

    const scene = new T.Scene(), cam = new T.PerspectiveCamera(fov, 1, .1, 100);
    scene.add(new T.HemisphereLight(0xffffff, 0xd8ccb0, 1.5));
    const dl = new T.DirectionalLight(0xffffff, 2.4);
    dl.position.set(4, 6, 8);
    scene.add(dl);

    // m: window pointer (moved = last move time); mo: motion factor, 0 for reduced motion.
    const st = {
        r, scene, cam, w: 1, h: 1, tick: null, onResize: null, cleanups: [],
        m: { x: innerWidth / 2, y: innerHeight / 2, moved: 0 },
        mo: matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 1,
    };
    const onMove = (e) => { st.m.x = e.clientX; st.m.y = e.clientY; st.m.moved = performance.now(); };
    addEventListener('pointermove', onMove);

    const ro = new ResizeObserver(() => {
        st.w = host.clientWidth || 1;
        st.h = host.clientHeight || 1;
        r.setSize(st.w, st.h, false);
        cam.aspect = st.w / st.h;
        cam.updateProjectionMatrix();
        st.onResize?.();
    });
    ro.observe(host);

    // The rAF loop only runs while the host is on screen.
    let raf = 0;
    const loop = () => { raf = requestAnimationFrame(loop); st.tick?.(); r.render(scene, cam); };
    const io = new IntersectionObserver(([e]) => {
        cancelAnimationFrame(raf);
        if (e.isIntersecting) loop();
    });
    io.observe(host);

    st.dispose = () => {
        cancelAnimationFrame(raf);
        ro.disconnect();
        io.disconnect();
        removeEventListener('pointermove', onMove);
        st.cleanups.forEach((f) => f());
        scene.traverse((o) => {
            o.geometry?.dispose();
            [].concat(o.material ?? []).forEach((mt) => { mt.map?.dispose(); mt.dispose(); });
        });
        r.dispose();
        r.forceContextLoss();
        r.domElement.remove();
    };
    return st;
}

export function useStage(hostRef, fov, setup) {
    let st = null, dead = false;
    onMounted(async () => {
        try {
            const T = await import('three');
            if (dead || !hostRef.value) return;
            st = makeStage(T, hostRef.value, fov);
            st.tick = setup(T, st);
        } catch (e) {
            // No WebGL (or three failed to load): the section simply has no canvas.
            console.warn('three:', e?.message);
            st?.dispose();
            st = null;
        }
    });
    onBeforeUnmount(() => { dead = true; st?.dispose(); });
}
