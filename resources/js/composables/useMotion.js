// Port of the design's site.js: scroll progress bar, cursor ring, [data-reveal], [data-intro],
// [data-speed] scroll parallax and [data-depth] mouse parallax. Call once from the layout's setup.
import { onBeforeUnmount, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';

const ease = 'cubic-bezier(.16,.84,.2,1)';

function start() {
    const m = { x: innerWidth / 2, y: innerHeight / 2, sx: 0, sy: 0 };
    const fine = matchMedia('(pointer:fine)').matches;
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let hoverEl = null, lastH, ring, label, rx, ry, raf;

    const onMove = (e) => { m.x = e.clientX; m.y = e.clientY; };
    const onOver = (e) => { hoverEl = e.target.closest ? e.target.closest('a,button,[data-cursor]') : null; };
    addEventListener('pointermove', onMove);
    addEventListener('pointerover', onOver);

    const bar = document.createElement('div');
    bar.style.cssText = 'position:fixed;top:0;left:0;height:2px;width:100%;background:#C9A23F;transform-origin:0 50%;transform:scaleX(0);z-index:80;pointer-events:none';
    document.body.appendChild(bar);
    if (fine) {
        ring = document.createElement('div');
        ring.setAttribute('aria-hidden', 'true');
        ring.style.cssText = "position:fixed;left:0;top:0;width:40px;height:40px;margin:-20px 0 0 -20px;border-radius:50%;border:1.5px solid #1F3A5F;pointer-events:none;z-index:95;display:grid;place-items:center;transition:width .3s,height .3s,margin .3s,background .3s,border-color .3s;font:11px 'JetBrains Mono',monospace;color:#14263F";
        label = document.createElement('span');
        ring.appendChild(label);
        document.body.appendChild(ring);
    }

    // Elements are handled once; new pages bring new nodes, so their intros run again.
    const seen = new WeakSet(), hidden = new Map();
    const io = new IntersectionObserver((es) => es.forEach((e) => {
        if (!e.isIntersecting) return;
        const el = e.target, h = hidden.get(el);
        io.unobserve(el);
        hidden.delete(el);
        // 'backwards' keeps it hidden during the delay and leaves the element alone afterwards,
        // so :hover transforms keep working; the placeholder "hidden" animation is no longer needed.
        el.animate([{ opacity: 0, transform: 'translateY(48px)' }, { opacity: 1, transform: 'none' }], { duration: 1000, delay: +(el.dataset.delay || 0), easing: ease, fill: 'backwards' });
        h && h.cancel();
    }), { threshold: 0.12 });

    function scan() {
        document.querySelectorAll('[data-reveal]').forEach((el) => {
            if (seen.has(el)) return;
            seen.add(el);
            if (reduce || el.getBoundingClientRect().top < innerHeight * 0.9) return;
            hidden.set(el, el.animate([{ opacity: 0 }, { opacity: 0 }], { duration: 1, fill: 'forwards' }));
            io.observe(el);
        });
        document.querySelectorAll('[data-intro]').forEach((el) => {
            if (seen.has(el)) return;
            seen.add(el);
            if (reduce) return;
            el.animate([{ transform: 'translateY(105%)', opacity: 0 }, { transform: 'none', opacity: 1 }], { duration: 1100, delay: 100 + (+el.dataset.intro || 0) * 110, easing: ease, fill: 'backwards' });
        });
    }

    function loop() {
        raf = requestAnimationFrame(loop);
        const cw = innerWidth, ch = innerHeight;
        m.sx += ((m.x / cw - .5) - m.sx) * .08;
        m.sy += ((m.y / ch - .5) - m.sy) * .08;
        if (ring) {
            rx = (rx ?? m.x) + (m.x - (rx ?? m.x)) * .2;
            ry = (ry ?? m.y) + (m.y - (ry ?? m.y)) * .2;
            ring.style.transform = `translate3d(${rx}px,${ry}px,0)`;
            if (hoverEl !== lastH) {
                lastH = hoverEl;
                const lbl = hoverEl && hoverEl.getAttribute('data-cursor'), big = !!lbl, mid = !!hoverEl;
                ring.style.width = ring.style.height = big ? '72px' : mid ? '56px' : '40px';
                ring.style.margin = big ? '-36px 0 0 -36px' : mid ? '-28px 0 0 -28px' : '-20px 0 0 -20px';
                ring.style.background = big ? 'rgba(201,162,63,.92)' : 'transparent';
                ring.style.borderColor = big ? '#C9A23F' : '#1F3A5F';
                label.textContent = lbl || '';
            }
        }
        const max = document.documentElement.scrollHeight - ch;
        bar.style.transform = `scaleX(${max > 0 ? scrollY / max : 0})`;
        if (reduce) return;
        document.querySelectorAll('[data-speed],[data-depth]').forEach((el) => {
            const sp = +(el.dataset.speed || 0), dp = +(el.dataset.depth || 0);
            let off = 0;
            if (sp) { const r = el.parentElement.getBoundingClientRect(); off = (r.top + r.height / 2 - ch / 2) * -sp; }
            el.style.translate = `${m.sx * dp}px ${off + m.sy * dp}px`;
        });
    }

    // After an Inertia visit: drop the stale hover target and scan the new page before it paints.
    const offNavigate = router.on('navigate', () => {
        hoverEl = null;
        requestAnimationFrame(scan);
    });

    scan();
    const scanTimer = setInterval(scan, 700);
    loop();

    return () => {
        cancelAnimationFrame(raf);
        clearInterval(scanTimer);
        offNavigate();
        io.disconnect();
        removeEventListener('pointermove', onMove);
        removeEventListener('pointerover', onOver);
        bar.remove();
        ring?.remove();
    };
}

export function useMotion() {
    let stop;
    onMounted(() => { stop = start(); });
    onBeforeUnmount(() => stop?.());
}
