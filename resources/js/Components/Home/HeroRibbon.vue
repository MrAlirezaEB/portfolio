<script setup>
// Hero background: a navy and a gold ribbon that wander behind the hero and follow the pointer
// (port of the design's initRibbon).
import { ref } from 'vue';
import { useStage } from './stage.js';

const host = ref(null);

useStage(host, 35, (T, st) => {
    st.cam.position.set(0, 0, 14);

    // A ribbon is a strip of n vertex pairs along a trail of points.
    const mk = (n, w, color) => {
        const pos = new Float32Array(n * 6), uv = new Float32Array(n * 4), idx = [];
        for (let i = 0; i < n; i++) {
            const u = i / (n - 1);
            uv.set([u, 0, u, 1], i * 4);
            if (i < n - 1) { const a = i * 2; idx.push(a, a + 1, a + 2, a + 1, a + 3, a + 2); }
        }
        const g = new T.BufferGeometry();
        g.setAttribute('position', new T.BufferAttribute(pos, 3));
        g.setAttribute('uv', new T.BufferAttribute(uv, 2));
        g.setIndex(idx);
        const mat = new T.MeshStandardMaterial({ color: new T.Color(color), roughness: .45, metalness: .08, side: T.DoubleSide });
        st.scene.add(new T.Mesh(g, mat));
        return { g, n, w, trail: null, pts: Array.from({ length: n }, (_, i) => new T.Vector3(3 - i * .04, 0, 0)) };
    };
    const navy = mk(110, .5, '#1F3A5F'), gold = mk(60, .2, '#C9A23F');
    const tgtS = new T.Vector3(3, 0, 0), tgt = new T.Vector3(), nv = new T.Vector3(), hv = new T.Vector3();

    // Write the strip vertices: width tapers with bends and towards the tail, with a slow twist.
    const build = (rb, t, twist) => {
        const p = rb.g.attributes.position.array, n = rb.n;
        for (let i = 0; i < n; i++) {
            const a = rb.pts[Math.max(0, i - 3)], b = rb.pts[Math.min(n - 1, i + 3)];
            let tx = a.x - b.x, ty = a.y - b.y;
            const tl = Math.hypot(tx, ty);
            if (tl < 1e-5) { tx = rb.lt ? rb.lt[0] : 1; ty = rb.lt ? rb.lt[1] : 0; } else { tx /= tl; ty /= tl; }
            if (i === 0) rb.lt = [tx, ty];
            const bend = i === 0 ? 0 : Math.acos(Math.max(-1, Math.min(1, tx * rb.pt[0] + ty * rb.pt[1])));
            rb.pt = [tx, ty];
            rb.bs = i === 0 ? 0 : rb.bs * .6 + bend * .4;
            const ang = Math.sin(t * .6 + i * twist) * .4, u = i / (n - 1), ca = Math.cos(ang);
            nv.set(-ty * ca, tx * ca, Math.sin(ang));
            const w = rb.w / (1 + rb.bs * 14) * (.35 + .65 * Math.pow(Math.sin(Math.PI * Math.min(.5, u * .9 + .04)), .6)) * (1 - .55 * Math.pow(u, 2));
            const q = rb.pts[i];
            p[i * 6] = q.x + nv.x * w; p[i * 6 + 1] = q.y + nv.y * w; p[i * 6 + 2] = q.z + nv.z * w;
            p[i * 6 + 3] = q.x - nv.x * w; p[i * 6 + 4] = q.y - nv.y * w; p[i * 6 + 5] = q.z - nv.z * w;
        }
        rb.g.attributes.position.needsUpdate = true;
        rb.g.computeVertexNormals();
        rb.g.computeBoundingSphere();
    };

    // Lay the ribbon's points at fixed spacing along the trail its head leaves behind.
    const follow = (rb, head, seg) => {
        const tr = rb.trail ??= [head.clone()];
        if (Math.hypot(head.x - tr[0].x, head.y - tr[0].y) > .015) tr.unshift(head.clone());
        if (tr.length > 900) tr.length = 900;
        let j = 0, ax = head.x, ay = head.y;
        rb.pts[0].x = head.x; rb.pts[0].y = head.y;
        for (let i = 1; i < rb.n; i++) {
            let need = seg;
            while (true) {
                const b = tr[j + 1];
                if (!b) {
                    const dx = ax - (tr[j - 1] ? tr[j - 1].x : ax + 1), dy = ay - (tr[j - 1] ? tr[j - 1].y : ay), dl = Math.hypot(dx, dy) || 1;
                    ax += dx / dl * need; ay += dy / dl * need;
                    break;
                }
                const dl = Math.hypot(b.x - ax, b.y - ay);
                if (dl >= need) { const f = need / dl; ax += (b.x - ax) * f; ay += (b.y - ay) * f; break; }
                need -= dl; ax = b.x; ay = b.y; j++;
            }
            rb.pts[i].x = ax; rb.pts[i].y = ay;
        }
    };

    const t0 = performance.now(), el = host.value;
    return () => {
        const t = (performance.now() - t0) / 1000, mo = st.mo, m = st.m;
        const hh = Math.tan(35 * Math.PI / 360) * 14, hw = hh * st.cam.aspect;
        const rect = el.getBoundingClientRect();
        const inside = m.x >= rect.left && m.x <= rect.right && m.y >= rect.top && m.y <= rect.bottom;
        // Chase the pointer while it moves over the hero, otherwise drift around the upper right.
        if (inside && performance.now() - m.moved < 2200) tgt.set(((m.x - rect.left) / rect.width * 2 - 1) * hw, -((m.y - rect.top) / rect.height * 2 - 1) * hh, 0);
        else tgt.set(hw * (.3 + Math.sin(t * .45) * .42 * mo), hh * (.2 + Math.sin(t * .83) * .5 * mo), 0);
        tgtS.lerp(tgt, .35);

        const hd = navy.pts[0];
        hv.x = (tgtS.x - hd.x) * (.055 + .03 * mo);
        hv.y = (tgtS.y - hd.y) * (.055 + .03 * mo);
        const sp = Math.hypot(hv.x, hv.y), vmax = .6;
        if (sp > vmax) hv.multiplyScalar(vmax / sp);
        hd.x += hv.x; hd.y += hv.y;
        follow(navy, hd, .075);
        for (let i = 0; i < navy.n; i++) navy.pts[i].z = Math.sin(t * 1.3 + i * .05) * .8 * mo;

        // The gold ribbon orbits a point near the navy head.
        const ref = navy.pts[10], gh = gold.pts[0];
        const gx = (ref.x + Math.sin(t * 1.4) * .9 - gh.x) * .05, gy = (ref.y + Math.cos(t * 1.2) * .8 - gh.y) * .05, gs = Math.hypot(gx, gy), f = gs > .18 ? .18 / gs : 1;
        gh.x += gx * f; gh.y += gy * f;
        follow(gold, gh, .07);
        for (let i = 0; i < gold.n; i++) gold.pts[i].z = 1.2 + Math.sin(t * 1.6 + i * .08) * .4;

        // Smooth both ribbons.
        for (const rb of [navy, gold]) for (let k = 0; k < 6; k++) for (let i = 1; i < rb.n - 1; i++) {
            const q = rb.pts[i], a = rb.pts[i - 1], b = rb.pts[i + 1];
            q.x += ((a.x + b.x) / 2 - q.x) * .5;
            q.y += ((a.y + b.y) / 2 - q.y) * .5;
        }
        build(navy, t, .06);
        build(gold, t, .1);
    };
});
</script>

<template>
    <div ref="host" class="ribbon" aria-hidden="true"></div>
</template>

<style scoped>
.ribbon { position: absolute; inset: 0; z-index: 1 }
</style>
