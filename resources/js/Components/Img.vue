<script setup>
// Managed image that fills its parent; with no src it shows the design's dashed placeholder captioned with alt.
import { computed } from 'vue';

const props = defineProps({
    src: { type: String, default: null },
    alt: { type: String, default: '' },
    shape: { type: String, default: 'rect' }, // rect | rounded | circle
    radius: { type: [Number, String], default: 12 }, // px, for shape="rounded"
    fit: { type: String, default: 'cover' }, // cover | contain
    position: { type: String, default: 'center' },
    eager: { type: Boolean, default: false },
});

const radius = computed(() => ({ circle: '50%', rounded: `${props.radius}px` })[props.shape] ?? '0');
</script>

<template>
    <img
        v-if="src"
        class="img"
        :src="src"
        :alt="alt"
        :loading="eager ? 'eager' : 'lazy'"
        decoding="async"
        :style="{ borderRadius: radius, objectFit: fit, objectPosition: position }"
    />
    <div v-else class="slot" role="img" :aria-label="alt" :style="{ borderRadius: radius }">
        <span class="ring" :style="{ borderRadius: radius }"></span>
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="3" width="18" height="18" rx="2" /><circle cx="8.5" cy="8.5" r="1.5" /><path d="m21 15-5-5L5 21" />
        </svg>
        <span v-if="alt" class="cap" aria-hidden="true">{{ alt }}</span>
    </div>
</template>

<style scoped>
.img { display: block; width: 100%; height: 100% }
.slot {
    position: relative; width: 100%; height: 100%; aspect-ratio: 3 / 2; box-sizing: border-box; overflow: hidden;
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px;
    padding: 12px; text-align: center; background: rgba(127, 127, 127, .08);
    font: 500 13px/1.3 system-ui, -apple-system, sans-serif; letter-spacing: .01em;
}
.ring { position: absolute; inset: 0; pointer-events: none; border: 1.5px dashed currentColor; opacity: .35 }
.slot svg { opacity: .45; flex: none }
.cap { max-width: 90%; opacity: .75 }
</style>
