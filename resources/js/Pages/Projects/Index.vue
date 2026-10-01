<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Accent from '@/Components/Accent.vue';
import Img from '@/Components/Img.vue';
import ProjectName from '@/Components/Projects/ProjectName.vue';
import { textOn } from '@/Components/Projects/contrast.js';

const props = defineProps({ page: Object, projects: Array, kinds: Array });

const site = usePage().props.site; // shared props don't change between visits to this page
const kind = ref(null); // null = All
const shown = computed(() => (kind.value ? props.projects.filter((p) => p.kind === kind.value) : props.projects));
const titleLines = computed(() => props.page.title.split('\n').length);
</script>

<template>
    <section class="wrap hero">
        <div class="mask"><div data-intro="0" class="mono-label">PROJECTS — STORIES, NOT SPECS</div></div>
        <h1><Accent :text="page.title" heading :intro="1" /></h1>
        <div class="hero-foot">
            <p :data-intro="titleLines + 1">{{ page.intro }}</p>
            <div :data-intro="titleLines + 2" class="kinds" role="group" aria-label="Filter projects">
                <button type="button" :class="{ on: !kind }" :aria-pressed="!kind" @click="kind = null">All</button>
                <button v-for="k in kinds" :key="k" type="button" :class="{ on: kind === k }" :aria-pressed="kind === k" @click="kind = k">{{ k }}</button>
            </div>
        </div>
    </section>

    <section class="wrap list">
        <div class="grid">
            <Link
                v-for="(p, i) in shown"
                :key="p.id"
                :href="p.url"
                class="card"
                data-reveal
                :data-delay="(i % 2) * 120"
                data-cursor="open"
            >
                <div class="frame" :style="{ background: p.color, color: textOn(p.color) }">
                    <div class="shot" data-speed="0.07">
                        <Img :src="p.hero" :alt="`${p.name} — main app screenshot`" />
                    </div>
                    <span class="kind">{{ p.kind }}</span>
                </div>
                <div class="meta">
                    <div class="text">
                        <h2 class="name"><ProjectName :project="p" /></h2>
                        <p class="tagline">{{ p.tagline }}</p>
                    </div>
                    <span class="facts">{{ p.year }}<br />{{ p.role }}</span>
                </div>
            </Link>
        </div>
    </section>

    <section class="cta-band">
        <div class="wrap cta-inner">
            <h2 data-reveal>Have something worth <span class="accent">building?</span></h2>
            <Link data-reveal :href="site.cta.url" class="talk" data-cursor="say hi">Let's talk →</Link>
        </div>
    </section>
</template>

<style scoped>
.hero { padding-block: clamp(56px, 9vw, 120px) 48px; display: flex; flex-direction: column; gap: 24px }
.mask { overflow: hidden }
h1 { margin: 0; font-weight: 600; font-size: clamp(52px, 9vw, 148px); line-height: .9; letter-spacing: -.055em; color: var(--ink-deep) }
.hero-foot { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 24px }
.hero-foot p { margin: 0; max-width: 520px; font-size: clamp(18px, 1.6vw, 21px); line-height: 1.5; text-wrap: pretty }
.kinds { display: flex; gap: 4px; max-width: 100%; box-sizing: border-box; overflow-x: auto; scrollbar-width: none; padding: 4px; border-radius: 999px; border: 1px solid rgba(31, 58, 95, .18); background: var(--raised) }
.kinds button {
    border: 0; padding: 9px 16px; border-radius: 999px; background: transparent; color: var(--ink-deep);
    flex: none; font: 500 14px var(--font-sans); cursor: pointer; transition: background .25s var(--spring), color .25s var(--spring);
}
@media (max-width: 480px) { .kinds button { padding-inline: 12px } }
.kinds button:hover { background: rgba(31, 58, 95, .07) }
.kinds button.on { background: var(--ink); color: var(--paper) }
.kinds button:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px }

.list { padding-bottom: clamp(72px, 10vw, 120px) }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 520px), 1fr)); gap: clamp(20px, 3vw, 40px) }
/* Staggered columns: every second card drops 80px on wide screens (recomputed for the filtered list). */
@media (min-width: 1100px) {
    .card:nth-child(even) { margin-top: 80px }
}
.card { display: flex; flex-direction: column; gap: 18px; color: var(--ink-deep) }
.card:hover { color: var(--ink-deep) }
.frame { position: relative; aspect-ratio: 5 / 4; border-radius: 28px; overflow: hidden; transition: border-radius .5s var(--spring) }
.card:hover .frame { border-radius: 48px }
.shot {
    position: absolute; inset: 14% 7% -8%; border-radius: 18px 18px 0 0; overflow: hidden;
    box-shadow: 0 30px 60px -20px rgba(0, 0, 0, .45);
}
.kind {
    position: absolute; left: 18px; top: 16px; padding: 6px 12px; border-radius: 999px;
    background: var(--paper); color: var(--ink-deep); font-family: var(--font-mono); font-size: 12px;
}
.meta { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px }
.text { display: flex; flex-direction: column; gap: 8px; min-width: 0 }
.name { margin: 0; font-weight: 600; font-size: clamp(30px, 3.4vw, 44px); line-height: 1; letter-spacing: -.04em }
.tagline { margin: 0; font-size: 17px; line-height: 1.45; color: var(--muted) }
.facts { flex: none; padding-top: 6px; text-align: right; font-family: var(--font-mono); font-size: 12px; line-height: 1.6; color: var(--muted) }

.cta-band { background: var(--ink); color: var(--paper) }
.cta-inner { padding-block: clamp(64px, 9vw, 120px); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 32px }
.cta-inner h2 { margin: 0; max-width: 760px; font-weight: 600; font-size: clamp(40px, 6vw, 88px); line-height: .95; letter-spacing: -.05em }
.cta-inner .accent { color: var(--gold) }
.talk {
    padding: 18px 28px; border-radius: 999px; background: var(--gold); color: var(--ink-deep);
    font-size: 17px; font-weight: 600; transition: transform .35s var(--spring);
}
.talk:hover { color: var(--ink-deep); transform: translateY(-3px) rotate(-1.5deg) }
</style>
