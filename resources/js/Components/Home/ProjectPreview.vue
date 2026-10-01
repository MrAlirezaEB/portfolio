<script setup>
// Cursor-following preview card for the hovered project row. The lerp loop runs only while a project is shown.
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import Img from '@/Components/Img.vue';

const props = defineProps({ project: { type: Object, default: null } });

const card = ref(null);
const m = { x: 0, y: 0 };
let px, py, raf = 0;

const onMove = (e) => { m.x = e.clientX; m.y = e.clientY; };

function loop() {
    raf = requestAnimationFrame(loop);
    if (!card.value) return;
    px = (px ?? m.x) + (m.x - (px ?? m.x)) * .14;
    py = (py ?? m.y) + (m.y - (py ?? m.y)) * .14;
    card.value.style.transform = `translate3d(${px + 24}px,${py - 120}px,0) rotate(${(m.x - px) * .04}deg)`;
}

watch(() => !!props.project, (on) => {
    cancelAnimationFrame(raf);
    if (on) loop();
});

onMounted(() => addEventListener('pointermove', onMove));
onBeforeUnmount(() => {
    cancelAnimationFrame(raf);
    removeEventListener('pointermove', onMove);
});
</script>

<template>
    <div v-if="project" ref="card" class="preview" :style="{ '--c': project.color }" aria-hidden="true">
        <Img v-if="project.hero" class="shot" :src="project.hero" alt="" />
        <span v-else class="label">{{ project.name.toLowerCase() }} — screenshot</span>
    </div>
</template>

<style scoped>
.preview {
    position: fixed; left: 0; top: 0; width: 340px; height: 240px; border-radius: 20px; overflow: hidden;
    pointer-events: none; z-index: 70; box-shadow: 0 30px 60px -20px rgba(20, 38, 63, .45);
    background: repeating-linear-gradient(135deg, var(--c) 0 14px, #eee9dc 14px 15px);
    display: flex; align-items: flex-end; padding: 16px; box-sizing: border-box;
}
.shot { position: absolute; inset: 0 }
.label { font-family: var(--font-mono); font-size: 12px; padding: 6px 10px; border-radius: 8px; background: var(--paper); color: var(--ink-deep) }
</style>
