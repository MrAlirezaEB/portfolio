<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Accent from '@/Components/Accent.vue';
import Chip from '@/Components/Chip.vue';
import Img from '@/Components/Img.vue';

const props = defineProps({ about: Object });

const site = usePage().props.site;
const titleLines = computed(() => props.about.hero_title.split('\n').length);
const ask = ref(null); // index of the selected "Ask me about" chip
const askNote = computed(() => (ask.value === null ? props.about.asks_hint : props.about.asks[ask.value].note));
const pad = (n) => String(n).padStart(2, '0');
</script>

<template>
    <section class="wrap hero">
        <div class="hero-text">
            <div class="mask"><div data-intro="0" class="mono-label">ABOUT — THE LONGER VERSION</div></div>
            <h1><Accent :text="about.hero_title" heading :intro="1" /></h1>
            <p :data-intro="titleLines + 1">{{ about.hero_intro }}</p>
        </div>
        <div class="visual">
            <div data-depth="-24" class="sun"></div>
            <div data-depth="-10" class="bar"></div>
            <div data-depth="14" class="portrait">
                <Img :src="about.hero_image" alt="Cartoon — full body, big smile" shape="rounded" :radius="40" eager />
            </div>
            <div v-if="about.hero_badge" data-depth="36" class="badge">{{ about.hero_badge }}</div>
        </div>
    </section>

    <section class="wrap chapters" aria-labelledby="chapters-label">
        <h2 id="chapters-label" data-reveal class="mono-label kicker">THE CHAPTERS SO FAR</h2>
        <div v-for="(c, i) in about.chapters" :key="i" data-reveal class="chapter">
            <span class="year" :class="{ now: c.highlight }">{{ c.year }}</span>
            <div class="story">
                <h3>{{ c.title }}</h3>
                <p>{{ c.body }}</p>
            </div>
            <div v-if="c.image || c.image_alt" class="pic">
                <Img :src="c.image" :alt="c.image_alt || ''" shape="rounded" :radius="24" />
            </div>
        </div>
    </section>

    <section class="beliefs">
        <div class="wrap beliefs-inner">
            <h2 data-reveal><Accent :text="about.beliefs_title" /></h2>
            <div class="cards">
                <div v-for="(b, i) in about.beliefs" :key="i" data-reveal :data-delay="(i % 4) * 80" class="card">
                    <span class="num">{{ pad(i + 1) }}</span>
                    <h3>{{ b.title }}</h3>
                    <p>{{ b.body }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="wrap now-sec">
        <div class="now-head">
            <div data-reveal class="mono-label">/NOW — UPDATED {{ about.now_updated.toUpperCase() }}</div>
            <h2 data-reveal><Accent :text="about.now_title" /></h2>
            <p data-reveal>{{ about.now_intro }}</p>
        </div>
        <dl data-reveal class="now-list">
            <div v-for="(n, i) in about.now" :key="i" class="now-row">
                <dt>{{ n.k }}</dt>
                <dd>{{ n.v }}</dd>
            </div>
        </dl>
    </section>

    <section class="wrap asks">
        <div data-reveal class="asks-inner">
            <h2 id="asks-label" class="mono-label kicker">ASK ME ABOUT</h2>
            <div class="chips" role="group" aria-labelledby="asks-label">
                <Chip
                    v-for="(a, i) in about.asks"
                    :key="i"
                    class="ask"
                    :selected="ask === i"
                    @click="ask = ask === i ? null : i"
                >{{ a.label }}</Chip>
            </div>
            <p class="note" aria-live="polite">{{ askNote }}</p>
        </div>
    </section>

    <section class="cta">
        <div class="wrap cta-inner">
            <h2 data-reveal><Accent :text="about.cta_title" /></h2>
            <div data-reveal class="cta-links">
                <Link :href="site.cta.url" class="hi" data-cursor="say hi">Say hi →</Link>
                <Link href="/podcasts" class="voice">Hear my voice</Link>
            </div>
        </div>
    </section>
</template>

<style scoped>
.hero {
    padding-block: clamp(48px, 8vw, 110px); display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 440px), 1fr)); gap: 48px; align-items: center;
}
.hero-text { display: flex; flex-direction: column; gap: 24px }
.mask { overflow: hidden }
h1 { margin: 0; font-weight: 600; font-size: clamp(52px, 8vw, 128px); line-height: .9; letter-spacing: -.055em; color: var(--ink-deep) }
.hero-text p { margin: 0; max-width: 500px; font-size: clamp(19px, 1.7vw, 22px); line-height: 1.5; text-wrap: pretty }
.visual { position: relative; height: clamp(380px, 52vw, 600px) }
.sun { position: absolute; left: 8%; top: 10%; width: 80%; aspect-ratio: 1; border-radius: 50%; background: var(--gold) }
.bar { position: absolute; right: 2%; top: 4%; width: 34%; height: 14px; border-radius: 7px; background: var(--ink); transform: rotate(-22deg) }
.portrait { position: absolute; left: 14%; top: 8%; width: 72%; height: 88% }
.badge {
    position: absolute; left: 0; bottom: 10%; padding: 10px 16px; border-radius: 14px; background: var(--ink-deep); color: var(--paper);
    font-size: 15px; font-weight: 500; box-shadow: 0 12px 30px -12px rgba(20, 38, 63, .5); animation: bob 5s ease-in-out infinite;
}

.chapters { padding-bottom: clamp(72px, 10vw, 120px) }
.kicker { margin: 0; font-weight: 400 }
.chapters .kicker { margin-bottom: 32px }
.chapter {
    display: grid; grid-template-columns: minmax(0, 140px) minmax(0, 1fr) minmax(0, 320px); gap: clamp(20px, 4vw, 56px);
    padding: clamp(28px, 4vw, 48px) 0; border-top: 1px solid rgba(31, 58, 95, .16);
}
.chapter:last-child { border-bottom: 1px solid rgba(31, 58, 95, .16) }
.year { font-weight: 600; font-size: clamp(34px, 4vw, 56px); line-height: 1; letter-spacing: -.05em; color: var(--gold) }
.year.now { color: var(--ink) }
.story { display: flex; flex-direction: column; gap: 12px }
.story h3 { margin: 0; font-weight: 600; font-size: clamp(26px, 2.6vw, 36px); line-height: 1.1; letter-spacing: -.035em; color: var(--ink-deep) }
.story p { margin: 0; max-width: 560px; font-size: 18px; line-height: 1.6; color: var(--muted) }
.pic { aspect-ratio: 4 / 3; border-radius: 24px; overflow: hidden; color: var(--ink-deep) }
/* Phones: year above the story, image full width below. */
@media (max-width: 720px) {
    .chapter { grid-template-columns: minmax(0, 1fr); gap: 16px }
}

.beliefs { background: var(--ink-deep); color: var(--paper) }
.beliefs-inner { padding-block: clamp(72px, 10vw, 130px); display: flex; flex-direction: column; gap: 40px }
.beliefs h2 { margin: 0; font-weight: 600; font-size: clamp(40px, 6vw, 88px); line-height: .95; letter-spacing: -.05em }
.beliefs :deep(.accent) { color: var(--gold) }
.cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 16px }
.card {
    display: flex; flex-direction: column; gap: 12px; padding: 28px; border-radius: 24px;
    border: 1px solid rgba(247, 244, 236, .16); transition: background .3s var(--spring);
}
.card:hover { background: rgba(247, 244, 236, .05) }
.num { font-family: var(--font-mono); font-size: 12px; color: var(--gold) }
.card h3 { margin: 0; font-weight: 600; font-size: 24px; line-height: 1.15; letter-spacing: -.02em }
.card p { margin: 0; font-size: 16px; line-height: 1.55; color: rgba(247, 244, 236, .75) }

.now-sec {
    padding-block: clamp(72px, 10vw, 120px); display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr)); gap: clamp(32px, 5vw, 72px); align-items: start;
}
.now-head { display: flex; flex-direction: column; gap: 16px }
.now-head h2 { margin: 0; font-weight: 600; font-size: clamp(36px, 5vw, 64px); line-height: 1; letter-spacing: -.045em; color: var(--ink-deep) }
.now-head p { margin: 0; max-width: 440px; font-size: 18px; line-height: 1.55; color: var(--muted) }
.now-list { margin: 0; display: flex; flex-direction: column }
.now-row { display: grid; grid-template-columns: 120px minmax(0, 1fr); gap: 20px; padding: 20px 0; border-top: 1px solid rgba(31, 58, 95, .14) }
.now-row dt { padding-top: 4px; font-family: var(--font-mono); font-size: 12px; letter-spacing: .06em; text-transform: uppercase; color: var(--gold-ink) }
.now-row dd { margin: 0; font-size: 20px; line-height: 1.4; color: var(--ink-deep) }

.asks { padding-bottom: clamp(72px, 10vw, 120px) }
.asks-inner { display: flex; flex-direction: column; gap: 18px; align-items: flex-start }
.chips { display: flex; flex-wrap: wrap; gap: 10px }
.chips .ask { padding: 12px 20px; border-width: 1.5px; font-size: clamp(16px, 1.5vw, 19px); transition: all .35s var(--spring) }
.chips .ask.on { transform: rotate(-2deg) scale(1.04) }
.note { margin: 0; min-height: 28px; max-width: 640px; font-size: 18px; line-height: 1.5; color: var(--muted) }

.cta { background: var(--ink); color: var(--paper) }
.cta-inner { padding-block: clamp(64px, 9vw, 120px); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 32px }
.cta h2 { margin: 0; max-width: 760px; font-weight: 600; font-size: clamp(40px, 6vw, 88px); line-height: .95; letter-spacing: -.05em }
.cta :deep(.accent) { color: var(--gold) }
.cta-links { display: flex; flex-wrap: wrap; gap: 12px }
.hi, .voice { padding: 18px 28px; border-radius: 999px; font-size: 17px; transition: transform .35s var(--spring), background .25s }
.hi { background: var(--gold); color: var(--ink-deep); font-weight: 600 }
.hi:hover { color: var(--ink-deep); transform: translateY(-3px) rotate(-1.5deg) }
.voice { border: 1.5px solid rgba(247, 244, 236, .5); color: var(--paper); font-weight: 500 }
.voice:hover { color: var(--paper); background: rgba(247, 244, 236, .08) }
</style>
