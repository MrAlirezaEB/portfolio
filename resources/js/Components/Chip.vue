<script setup>
// Pill toggle button (Blog tags, Projects kinds, About asks, Contact topics, Article reactions).
// Pages set their own padding/font size with a class; `selected` switches to navy.
defineProps({ selected: { type: Boolean, default: false } });
</script>

<template>
    <button type="button" class="chip" :class="{ on: selected }" :aria-pressed="selected">
        <slot />
    </button>
</template>

<style scoped>
.chip {
    display: inline-flex; align-items: center; gap: 6px; cursor: pointer;
    padding: 8px 14px; border-radius: 999px; border: 1px solid rgba(31, 58, 95, .2);
    background: transparent; color: var(--ink-deep); font: 500 15px var(--font-sans);
    transition: all .25s var(--spring);
}
.chip:hover { border-color: var(--ink) }
.chip.on { background: var(--ink); border-color: var(--ink); color: var(--paper) }
.chip:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px }
</style>
