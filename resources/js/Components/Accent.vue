<script setup>
// Renders settings text: "*word*" becomes an Instrument Serif accent and "\n" a new line.
// Inline by default (lines joined with <br>); `heading` wraps each line in a data-intro mask.
import { computed } from 'vue';

const props = defineProps({
    text: { type: String, default: '' },
    heading: { type: Boolean, default: false },
    intro: { type: Number, default: 1 }, // data-intro index of the first heading line
});

// [[{ text, em }]]: one array of segments per line. Odd split parts sit between asterisks.
const lines = computed(() =>
    props.text.split('\n').map((line) => line.split(/\*([^*]+)\*/).map((text, i) => ({ text, em: i % 2 === 1 })).filter((s) => s.text)),
);
</script>

<template>
    <template v-if="heading">
        <span v-for="(line, i) in lines" :key="i" class="mask" :style="{ paddingBottom: i === lines.length - 1 ? '.1em' : '.04em' }">
            <span :data-intro="intro + i" class="line">
                <template v-for="(s, j) in line" :key="j"><em v-if="s.em" class="accent">{{ s.text }}</em><template v-else>{{ s.text }}</template></template>
            </span>
        </span>
    </template>
    <template v-else>
        <template v-for="(line, i) in lines" :key="i">
            <br v-if="i" />
            <template v-for="(s, j) in line" :key="j"><em v-if="s.em" class="accent">{{ s.text }}</em><template v-else>{{ s.text }}</template></template>
        </template>
    </template>
</template>

<style scoped>
.mask { display: block; overflow: hidden }
.line { display: block }
</style>
