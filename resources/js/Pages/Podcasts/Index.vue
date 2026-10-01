<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Accent from '@/Components/Accent.vue';
import Img from '@/Components/Img.vue';
import { player, play, isCurrent } from '@/player.js';

const props = defineProps(['page', 'shows', 'selected', 'latest', 'totals']);

const WORDS = ['ZERO', 'ONE', 'TWO', 'THREE', 'FOUR', 'FIVE', 'SIX', 'SEVEN', 'EIGHT', 'NINE', 'TEN'];
const kicker = computed(() => {
    const n = props.totals.shows;
    return `PODCASTS — ${WORDS[n] ?? n} SHOW${n === 1 ? '' : 'S'}, ${props.totals.episodes} EPISODES`;
});
const introAfterTitle = computed(() => 1 + props.page.title.split('\n').length);
const cur = computed(() => props.shows.find((s) => s.slug === props.selected) ?? props.shows[0]);
const playing = (ep) => isCurrent(ep) && player.playing;
</script>

<template>
    <section class="hero">
        <div data-speed="0.12" class="hero-ring"></div>
        <div class="hero-in">
            <div class="hero-text">
                <div class="mask"><div data-intro="0" class="mono-label kicker">{{ kicker }}</div></div>
                <h1 class="title"><Accent :text="page.title" heading :intro="1" /></h1>
                <p :data-intro="introAfterTitle" class="intro">{{ page.intro }}</p>
                <div v-if="latest" :data-intro="introAfterTitle + 1" class="ctas">
                    <button type="button" class="newest" data-cursor="play" @click="play(latest)">
                        <span class="newest-icon" aria-hidden="true">
                            <svg v-if="playing(latest)" width="11" height="13" viewBox="0 0 12 14"><rect width="4" height="14" fill="#C9A23F" /><rect x="8" width="4" height="14" fill="#C9A23F" /></svg>
                            <svg v-else width="11" height="13" viewBox="0 0 10 12"><polygon points="0,0 10,6 0,12" fill="#C9A23F" /></svg>
                        </span>
                        Play the newest episode
                    </button>
                </div>
            </div>
            <div class="hero-art">
                <div data-depth="-22" class="hero-disc"></div>
                <div data-depth="12" class="hero-img"><Img :src="page.image" alt="Cartoon — headphones on, at the mic" shape="rounded" :radius="36" eager /></div>
                <div v-if="page.badges?.[0]" data-depth="34" class="badge one">{{ page.badges[0] }}</div>
                <div v-if="page.badges?.[1]" data-depth="24" class="badge two">{{ page.badges[1] }}</div>
            </div>
        </div>
    </section>

    <section class="pick">
        <h2 data-reveal class="mono-label pick-label">PICK A SHOW</h2>
        <div class="tiles">
            <Link
                v-for="(s, i) in shows"
                :key="s.id"
                :href="s.url"
                preserve-scroll
                preserve-state
                data-reveal
                :data-delay="i * 60"
                class="tile"
                :class="{ on: s.slug === cur?.slug }"
                :style="{ background: s.bg, color: s.fg }"
                :aria-current="s.slug === cur?.slug ? 'true' : null"
            >
                <span class="tile-topic">{{ s.topic }}</span>
                <span class="tile-name">{{ s.name }}</span>
            </Link>
        </div>
    </section>

    <section v-if="cur" class="show">
        <div class="show-grid">
            <div class="panel">
                <div class="cover" :style="{ background: cur.bg, color: cur.fg }">
                    <div class="cover-top"><span>{{ cur.topic }}</span><span>{{ cur.episodes_count }} eps</span></div>
                    <h2 class="cover-name">{{ cur.name }}</h2>
                </div>
                <p class="desc">{{ cur.description }}</p>
                <div class="links">
                    <a v-for="l in cur.links" :key="l.url" :href="l.url" target="_blank" rel="noopener" class="platform">{{ l.label }}</a>
                </div>
            </div>

            <div class="episodes">
                <div class="ep-head"><span>EPISODES</span><span>newest first</span></div>
                <div v-for="ep in cur.episodes" :key="ep.id" class="ep" :class="{ current: isCurrent(ep) }">
                    <button
                        type="button"
                        class="ep-play"
                        :class="{ on: playing(ep) }"
                        :data-cursor="playing(ep) ? 'pause' : 'play'"
                        :aria-label="`${playing(ep) ? 'Pause' : 'Play'} episode ${ep.number}: ${ep.title}`"
                        @click="play(ep)"
                    >
                        <svg v-if="playing(ep)" width="12" height="14" viewBox="0 0 12 14" aria-hidden="true"><rect width="4" height="14" fill="#14263F" /><rect x="8" width="4" height="14" fill="#14263F" /></svg>
                        <svg v-else width="12" height="14" viewBox="0 0 10 12" aria-hidden="true"><polygon points="0,0 10,6 0,12" fill="#F7F4EC" /></svg>
                    </button>
                    <div class="ep-text">
                        <span class="ep-meta">EP. {{ ep.number }} · <time :datetime="ep.date_iso">{{ ep.date }}</time></span>
                        <h3 class="ep-title">{{ ep.title }}</h3>
                    </div>
                    <span class="ep-dur">{{ ep.duration }}</span>
                </div>

                <div data-reveal class="guest">
                    <div class="guest-text"><span class="guest-title">Want to be a guest?</span><span class="guest-copy">If you have a story, I have a microphone.</span></div>
                    <Link href="/contact" class="pitch">Pitch yourself →</Link>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.hero { background: var(--ink-deep); color: var(--paper); overflow: hidden; position: relative }
.hero-ring { position: absolute; right: -10vw; top: -20vw; width: 60vw; height: 60vw; border-radius: 50%; border: 2px solid rgba(201, 162, 63, .3) }
.hero-in {
    position: relative; max-width: 1320px; margin: 0 auto; padding: clamp(56px, 9vw, 120px) clamp(16px, 4vw, 40px);
    display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 440px), 1fr)); gap: 48px; align-items: center;
}
.hero-text { display: flex; flex-direction: column; gap: 24px }
.mask { overflow: hidden }
.kicker { color: var(--gold) }
.title { margin: 0; font-weight: 600; font-size: clamp(52px, 8vw, 128px); line-height: .9; letter-spacing: -.055em }
.title :deep(.accent) { color: var(--gold) }
.intro { margin: 0; max-width: 480px; font-size: clamp(18px, 1.6vw, 21px); line-height: 1.5; color: rgba(247, 244, 236, .85); text-wrap: pretty }
.ctas { display: flex; gap: 12px; flex-wrap: wrap }
.newest {
    display: flex; align-items: center; gap: 12px; padding: 10px 22px 10px 10px; border-radius: 999px; border: 0;
    background: var(--gold); color: var(--ink-deep); font: 600 16px var(--font-sans); cursor: pointer;
}
.newest-icon { width: 40px; height: 40px; border-radius: 50%; background: var(--ink-deep); display: grid; place-items: center }
.hero-art { position: relative; height: clamp(340px, 44vw, 520px) }
.hero-disc { position: absolute; left: 12%; top: 8%; width: 72%; aspect-ratio: 1; border-radius: 50%; background: var(--ink) }
.hero-img { position: absolute; left: 16%; top: 6%; width: 68%; height: 88% }
.badge { position: absolute; padding: 10px 16px; border-radius: 14px; color: var(--ink-deep); font-size: 15px; box-shadow: 0 12px 30px -12px rgba(0, 0, 0, .5) }
.badge.one { left: 0; bottom: 12%; background: var(--paper); font-weight: 500; animation: bob 5s ease-in-out infinite }
.badge.two { right: 0; top: 16%; background: var(--gold); font-weight: 600; animation: bob 6s ease-in-out -2s infinite }

.pick { max-width: 1320px; margin: 0 auto; padding: clamp(56px, 8vw, 100px) clamp(16px, 4vw, 40px) 0 }
.pick-label { margin: 0 0 20px; font-weight: 400 }
.tiles { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 190px), 1fr)); gap: 12px }
.tile {
    box-sizing: border-box; aspect-ratio: 1; padding: 18px; border-radius: 22px; border: 2px solid transparent;
    display: flex; flex-direction: column; justify-content: space-between;
    transition: transform .45s var(--spring), border-color .3s; box-shadow: 0 1px 0 rgba(31, 58, 95, .12);
}
.tile:hover, .tile.on { transform: translateY(-6px) }
.tile.on { border-color: var(--ink-deep) }
.tile-topic { font-family: var(--font-mono); font-size: 11px; letter-spacing: .06em; text-transform: uppercase }
.tile-name { font-size: clamp(24px, 2.2vw, 30px); font-weight: 600; line-height: .95; letter-spacing: -.04em }

.show { max-width: 1320px; margin: 0 auto; padding: clamp(40px, 6vw, 72px) clamp(16px, 4vw, 40px) clamp(72px, 10vw, 120px) }
.show-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 360px), 1fr)); gap: clamp(28px, 5vw, 72px); align-items: start }
.panel { position: sticky; top: 100px; display: flex; flex-direction: column; gap: 20px }
.cover {
    box-sizing: border-box; aspect-ratio: 1; max-width: 420px; border-radius: 32px; padding: 28px;
    display: flex; flex-direction: column; justify-content: space-between;
    box-shadow: 0 30px 60px -30px rgba(20, 38, 63, .5); transition: background .5s;
}
.cover-top { display: flex; justify-content: space-between; gap: 12px; font-family: var(--font-mono); font-size: 12px; letter-spacing: .06em; text-transform: uppercase }
.cover-name { margin: 0; font-size: clamp(44px, 5vw, 68px); font-weight: 600; line-height: .9; letter-spacing: -.05em }
.desc { margin: 0; max-width: 420px; font-size: 18px; line-height: 1.5; color: var(--text); text-wrap: pretty }
.links { display: flex; gap: 8px; flex-wrap: wrap }
.platform { padding: 8px 14px; border-radius: 999px; border: 1px solid rgba(31, 58, 95, .22); font-size: 14px; transition: background .25s }
.platform:hover { background: var(--paper-2) }

.episodes { display: flex; flex-direction: column }
.ep-head { display: flex; justify-content: space-between; font-family: var(--font-mono); font-size: 12px; color: var(--muted); padding-bottom: 12px }
.ep {
    display: grid; grid-template-columns: auto minmax(0, 1fr) auto; gap: 18px; align-items: center;
    padding: 22px 16px; margin: 0 -16px; border-top: 1px solid rgba(31, 58, 95, .14); border-radius: 18px; transition: background .3s;
}
.ep.current { background: var(--paper-2) }
.ep-play {
    width: 52px; height: 52px; border-radius: 50%; border: 0; background: var(--ink); display: grid; place-items: center;
    cursor: pointer; padding: 0; transition: transform .3s var(--spring), background .3s;
}
.ep-play:hover { transform: scale(1.08) }
.ep-play.on { background: var(--gold) }
.ep-text { display: flex; flex-direction: column; gap: 6px; min-width: 0 }
.ep-meta { font-family: var(--font-mono); font-size: 12px; color: var(--gold-ink) }
.ep-title { margin: 0; font-size: clamp(19px, 1.8vw, 24px); font-weight: 500; line-height: 1.2; letter-spacing: -.02em; color: var(--ink-deep) }
.ep-dur { font-family: var(--font-mono); font-size: 13px; color: var(--muted) }
.guest { margin-top: 40px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; padding: 24px 28px; border-radius: 24px; background: var(--paper-2) }
.guest-text { display: flex; flex-direction: column; gap: 4px }
.guest-title { font-size: 20px; font-weight: 600; color: var(--ink-deep) }
.guest-copy { font-size: 16px; color: var(--muted) }
.pitch { padding: 12px 20px; border-radius: 999px; background: var(--ink); color: var(--paper); font-size: 15px; font-weight: 500 }
.pitch:hover { background: var(--ink-deep); color: var(--paper) }
/* Single column: a sticky panel would sit on top of the episode list. */
@media (max-width: 860px) { .panel { position: static } }
/* Phone: two tiles per row instead of one full-width square each. */
@media (max-width: 480px) { .tiles { grid-template-columns: repeat(2, minmax(0, 1fr)) } .tile { padding: 14px } }
</style>
