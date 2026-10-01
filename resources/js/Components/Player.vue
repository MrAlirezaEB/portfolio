<script setup>
// Floating podcast player (Podcasts design). Mounted once in SiteLayout; driven by the player.js store.
import { computed } from 'vue';
import { player, toggle, seek, skip, cycleSpeed, close } from '@/player.js';

const fmt = (s) => { s = Math.floor(s); return Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0'); };

const ep = computed(() => player.episode);
const initials = computed(() => ep.value.show.name.split(' ').filter((w) => /[A-Z]/.test(w[0])).map((w) => w[0]).join('').slice(0, 2));
const pct = computed(() => (player.duration ? (player.time / player.duration) * 100 : 0) + '%');

function onSeek(e) {
    const r = e.currentTarget.getBoundingClientRect();
    seek((e.clientX - r.left) / r.width);
}

function onSeekKey(e) {
    const step = { ArrowLeft: -5, ArrowRight: 5, PageDown: -15, PageUp: 15 }[e.key];
    if (step) skip(step);
    else if (e.key === 'Home') seek(0);
    else if (e.key === 'End') seek(1);
    else return;
    e.preventDefault();
}
</script>

<template>
    <div v-if="ep" class="player" role="region" aria-label="Podcast player">
        <div class="tile" :style="{ background: ep.show.bg, color: ep.show.fg }" aria-hidden="true">{{ initials }}</div>
        <div class="body">
            <div class="top">
                <span class="title">{{ ep.title }}</span>
                <span class="time">{{ fmt(player.time) }} / {{ ep.duration }}</span>
            </div>
            <div class="track">
                <div class="wave" aria-hidden="true">
                    <span v-for="i in 5" :key="i" :style="{ animation: `wv ${0.7 + (i - 1) * 0.13}s ease-in-out ${-(i - 1) * 0.2}s infinite`, animationPlayState: player.playing ? 'running' : 'paused' }"></span>
                </div>
                <div
                    class="seek"
                    role="slider"
                    tabindex="0"
                    aria-label="Seek"
                    aria-valuemin="0"
                    :aria-valuemax="Math.round(player.duration)"
                    :aria-valuenow="Math.round(player.time)"
                    :aria-valuetext="`${fmt(player.time)} of ${ep.duration}`"
                    @click="onSeek"
                    @keydown="onSeekKey"
                >
                    <div class="fill" :style="{ width: pct }"></div>
                </div>
            </div>
            <span class="meta">{{ ep.show.name }}<template v-if="ep.number"> · EP. {{ ep.number }}</template></span>
        </div>
        <div class="controls">
            <button type="button" class="skip" aria-label="Back 15 seconds" @click="skip(-15)">−15</button>
            <button type="button" class="play" :data-cursor="player.playing ? 'pause' : 'play'" :aria-label="player.playing ? 'Pause' : 'Play'" @click="toggle">
                <svg v-if="player.playing" width="12" height="14" viewBox="0 0 12 14" aria-hidden="true"><rect x="0" y="0" width="4" height="14" fill="#14263F" /><rect x="8" y="0" width="4" height="14" fill="#14263F" /></svg>
                <svg v-else width="11" height="13" viewBox="0 0 10 12" aria-hidden="true"><polygon points="0,0 10,6 0,12" fill="#14263F" /></svg>
            </button>
            <button type="button" class="skip" aria-label="Forward 15 seconds" @click="skip(15)">+15</button>
            <button type="button" class="speed" :aria-label="`Playback speed ${player.speed}×`" @click="cycleSpeed">{{ player.speed }}×</button>
            <button type="button" class="close" aria-label="Close player" @click="close">×</button>
        </div>
    </div>
</template>

<style scoped>
.player {
    position: fixed; left: 50%; bottom: 16px; transform: translateX(-50%); z-index: 75;
    width: min(760px, calc(100% - 32px)); box-sizing: border-box;
    display: grid; grid-template-columns: auto minmax(0, 1fr) auto; gap: 16px; align-items: center;
    padding: 10px 16px 10px 10px; border-radius: 24px;
    background: var(--ink-deep); color: var(--paper); box-shadow: 0 24px 50px -18px rgba(20, 38, 63, .6);
}
.tile { width: 56px; height: 56px; border-radius: 16px; display: grid; place-items: center; font-weight: 700; font-size: 20px; letter-spacing: -.04em }
.body { display: flex; flex-direction: column; gap: 6px; min-width: 0 }
.top { display: flex; justify-content: space-between; gap: 10px; font-size: 15px }
.title { font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis }
.time { font-family: var(--font-mono); font-size: 12px; color: rgba(247, 244, 236, .7); flex: none }
.track { display: flex; align-items: center; gap: 10px }
.wave { height: 16px; display: flex; align-items: center }
.wave span { display: block; width: 3px; height: 16px; margin-right: 2px; border-radius: 2px; background: var(--gold); transform-origin: 50% 50% }
.seek { flex: 1; height: 4px; border-radius: 2px; background: rgba(247, 244, 236, .18); cursor: pointer; position: relative }
.seek:focus-visible { outline: 2px solid var(--gold); outline-offset: 4px }
.fill { position: absolute; left: 0; top: 0; bottom: 0; border-radius: 2px; background: var(--gold) }
.meta { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-family: var(--font-mono); font-size: 11px; color: rgba(247, 244, 236, .65); text-transform: uppercase; letter-spacing: .06em }
.controls { display: flex; gap: 6px; align-items: center }
button { cursor: pointer; padding: 0; font: inherit }
.skip { width: 36px; height: 36px; border-radius: 50%; border: 1px solid rgba(247, 244, 236, .25); background: transparent; color: var(--paper); font-family: var(--font-mono); font-size: 11px }
.play { width: 46px; height: 46px; border-radius: 50%; border: 0; background: var(--gold); display: grid; place-items: center }
.speed { padding: 6px 10px; border-radius: 999px; border: 1px solid rgba(247, 244, 236, .25); background: transparent; color: var(--gold); font-family: var(--font-mono); font-size: 12px }
.close { width: 32px; height: 32px; border-radius: 50%; border: 0; background: transparent; color: rgba(247, 244, 236, .7); font-size: 18px }
.close:hover { color: var(--paper) }

/* Phone: drop skip and speed so the title and seek bar keep room. */
@media (max-width: 560px) {
    .player { gap: 10px; padding-right: 10px }
    .tile { width: 44px; height: 44px; border-radius: 12px; font-size: 17px }
    .skip, .speed { display: none }
}
</style>
