<script setup>
// Project name with its `title_accent` ending in Instrument Serif italic (Tide*pool*).
import { computed } from 'vue';

const props = defineProps({ project: { type: Object, required: true } });

const parts = computed(() => {
    const { name, title_accent: accent } = props.project;
    return accent && name.endsWith(accent) ? [name.slice(0, -accent.length), accent] : [name, ''];
});
</script>

<template>{{ parts[0] }}<span v-if="parts[1]" class="accent">{{ parts[1] }}</span></template>
