<script setup>
// "Pick a door" desk: books, mic, laptop and cup (port of the design's initDesk).
// v-model:door is the hovered key, shared with the door cards; clicking an object emits `open` with its key.
import { ref } from 'vue';
import { useStage } from './stage.js';

const door = defineModel('door', { default: null });
const emit = defineEmits(['open']);
const host = ref(null);

useStage(host, 30, (T, st) => {
    const M = (c, r = .55, mt = 0) => new T.MeshStandardMaterial({ color: c, roughness: r, metalness: mt });
    const navy = M(0x1f3a5f), deep = M(0x14263f), gold = M(0xc9a23f, .35, .25), paper = M(0xf3efe4, .85), coffee = M(0x5a3a22, .3);
    const add = (g, geo, mat, x = 0, y = 0, z = 0) => { const o = new T.Mesh(geo, mat); o.position.set(x, y, z); g.add(o); return o; };

    const books = new T.Group();
    add(books, new T.BoxGeometry(1.7, .32, 1.15), navy, 0, -.34).rotation.y = .12;
    add(books, new T.BoxGeometry(1.5, .28, 1.05), gold, .05, -.04).rotation.y = -.18;
    add(books, new T.BoxGeometry(1.6, .3, 1.1), paper, -.04, .25).rotation.y = .22;
    add(books, new T.BoxGeometry(.08, .5, .02), gold, .5, .15, .56);

    const mic = new T.Group();
    add(mic, new T.CylinderGeometry(.6, .66, .1, 40), navy, 0, -1);
    add(mic, new T.CylinderGeometry(.05, .05, .6, 16), deep, 0, -.68);
    add(mic, new T.CylinderGeometry(.2, .24, .9, 32), paper, 0, -.05);
    add(mic, new T.SphereGeometry(.44, 40, 28), navy, 0, .62);
    add(mic, new T.TorusGeometry(.445, .045, 12, 48), gold, 0, .62).rotation.x = Math.PI / 2;

    const laptop = new T.Group();
    add(laptop, new T.BoxGeometry(2, .1, 1.35), navy, 0, -.4);
    const lid = new T.Group();
    lid.position.set(0, -.35, -.66);
    lid.rotation.x = -.28;
    laptop.add(lid);
    add(lid, new T.BoxGeometry(2, 1.3, .07), navy, 0, .65);
    add(lid, new T.BoxGeometry(1.82, 1.12, .01), paper, 0, .66, .04);
    // Code lines on the screen.
    [[.9, .22, 1.0, gold], [.6, -.35, .82, deep], [1.1, -.22, .64, deep], [.4, -.5, .46, gold], [.8, -.3, .28, deep]]
        .forEach(([w, x, y, m]) => add(lid, new T.BoxGeometry(w, .07, .01), m, x + w / 2 - .45, y, .05));
    laptop.rotation.x = .28;

    const cup = new T.Group();
    add(cup, new T.CylinderGeometry(.9, .8, .07, 40), navy, 0, -.62);
    add(cup, new T.CylinderGeometry(.56, .44, 1.05, 40), paper, 0, -.05);
    add(cup, new T.CylinderGeometry(.52, .52, .02, 40), coffee, 0, .47);
    add(cup, new T.CylinderGeometry(.535, .51, .14, 40), gold, 0, .08);
    add(cup, new T.TorusGeometry(.26, .07, 12, 32, Math.PI), paper, .52, -.02).rotation.z = -Math.PI / 2;

    // Soft radial contact shadow under each object.
    const c = document.createElement('canvas');
    c.width = c.height = 128;
    const g2 = c.getContext('2d'), gr = g2.createRadialGradient(64, 64, 0, 64, 64, 64);
    gr.addColorStop(0, 'rgba(20,38,63,.35)');
    gr.addColorStop(1, 'rgba(20,38,63,0)');
    g2.fillStyle = gr;
    g2.fillRect(0, 0, 128, 128);
    const shTex = new T.CanvasTexture(c);

    const items = [['writing', books], ['podcasts', mic], ['projects', laptop], ['about', cup]].map(([key, g], i) => {
        const holder = new T.Group();
        holder.add(g);
        st.scene.add(holder);
        const sh = new T.Mesh(new T.PlaneGeometry(2.6, 1.4), new T.MeshBasicMaterial({ map: shTex, transparent: true, depthWrite: false }));
        sh.rotation.x = -Math.PI / 2;
        st.scene.add(sh);
        return { key, holder, sh, i, s: 1, lift: 0 };
    });

    // One row of four, or a 2x2 grid on narrow hosts; the camera backs off until everything fits.
    st.onResize = () => {
        const narrow = st.cam.aspect < 1.3, sp = narrow ? 2.6 : 3.3, cols = narrow ? 2 : 4;
        items.forEach((it) => {
            const col = narrow ? it.i % 2 : it.i, row = narrow ? Math.floor(it.i / 2) : 0;
            it.bx = (col - (cols - 1) / 2) * sp;
            it.by = narrow ? (row ? -1.6 : 1.6) : 0;
        });
        const needW = narrow ? 3.6 : 7.2, needH = narrow ? 4.2 : 2.6, tn = Math.tan(15 * Math.PI / 180);
        st.cam.position.set(0, 1.4, Math.max(needW / (tn * st.cam.aspect), needH / tn));
        st.cam.lookAt(0, 0, 0);
    };
    st.onResize();

    // Raycast the pointer to the key of the object under it.
    const ray = new T.Raycaster(), ndc = new T.Vector2(), el = host.value;
    const pick = (e) => {
        const r = el.getBoundingClientRect();
        ndc.set((e.clientX - r.left) / r.width * 2 - 1, -((e.clientY - r.top) / r.height * 2 - 1));
        ray.setFromCamera(ndc, st.cam);
        let o = ray.intersectObjects(items.map((it) => it.holder), true)[0]?.object;
        while (o && !items.some((it) => it.holder === o)) o = o.parent;
        return items.find((it) => it.holder === o)?.key ?? null;
    };
    const onMove = (e) => { door.value = pick(e); el.style.cursor = door.value ? 'pointer' : 'default'; };
    const onLeave = () => { door.value = null; };
    const onClick = (e) => { const k = pick(e); if (k) emit('open', k); };
    el.addEventListener('pointermove', onMove);
    el.addEventListener('pointerleave', onLeave);
    el.addEventListener('click', onClick);
    st.cleanups.push(() => {
        el.removeEventListener('pointermove', onMove);
        el.removeEventListener('pointerleave', onLeave);
        el.removeEventListener('click', onClick);
    });

    const t0 = performance.now();
    return () => {
        const t = (performance.now() - t0) / 1000, mo = st.mo, d = door.value;
        items.forEach((it) => {
            const on = d === it.key;
            it.s += ((on ? 1.18 : d ? .92 : 1) - it.s) * .12;
            it.lift += ((on ? .5 : 0) - it.lift) * .1;
            const bob = Math.sin(t * 1.4 + it.i * 1.3) * .14 * mo;
            it.holder.position.set(it.bx, it.by + bob + it.lift, 0);
            it.holder.scale.setScalar(it.s);
            it.holder.rotation.y = Math.sin(t * .5 + it.i) * .3 * mo + (on ? (st.m.x / innerWidth - .5) * 1.2 : 0);
            it.holder.rotation.z = Math.sin(t * .8 + it.i * 2) * .04 * mo;
            it.sh.position.set(it.bx, it.by - 1.15, 0);
            it.sh.material.opacity = .9 - (bob + it.lift) * .6;
            it.sh.scale.setScalar(1 - (bob + it.lift) * .25);
        });
    };
});
</script>

<template>
    <div ref="host" class="desk" :data-cursor="door ? 'open' : ''" aria-hidden="true"></div>
</template>

<style scoped>
.desk { position: relative; height: clamp(300px, 38vw, 480px); margin-top: 24px }
</style>
