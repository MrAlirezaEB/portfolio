// Global podcast player state. Module-level so it survives Inertia visits; only mutate from client events.
// Plays episode.audio with a real <audio> element, otherwise simulates playback like the design (250ms ticks).
import { reactive } from 'vue';

export const player = reactive({ episode: null, playing: false, time: 0, duration: 0, speed: 1 });

let audio = null;
let timer = null;

function getAudio() {
    if (!audio) {
        audio = new Audio();
        audio.preload = 'metadata';
        audio.addEventListener('timeupdate', () => { player.time = audio.currentTime; });
        audio.addEventListener('loadedmetadata', () => { if (isFinite(audio.duration)) player.duration = audio.duration; });
        audio.addEventListener('ended', () => { player.playing = false; player.time = 0; });
    }
    return audio;
}

// Make the audio element or the simulated timer match player.playing.
function sync() {
    clearInterval(timer);
    if (player.episode?.audio) {
        const a = getAudio();
        a.playbackRate = player.speed;
        if (player.playing) a.play().catch(() => { player.playing = false; });
        else a.pause();
    } else if (player.playing) {
        timer = setInterval(() => {
            const t = player.time + 0.25 * player.speed;
            if (t >= player.duration) { player.time = 0; player.playing = false; clearInterval(timer); }
            else player.time = t;
        }, 250);
    }
}

function setTime(t) {
    player.time = Math.min(Math.max(t, 0), player.duration);
    if (player.episode?.audio && audio) audio.currentTime = player.time;
}

export const isCurrent = (episode) => !!episode && player.episode?.id === episode.id;

// Same episode toggles; another one loads and plays from 0.
export function play(episode) {
    if (isCurrent(episode)) return toggle();
    audio?.pause();
    Object.assign(player, { episode, playing: true, time: 0, duration: episode.duration_seconds || 0 });
    if (episode.audio) getAudio().src = episode.audio;
    sync();
}

export function toggle() {
    if (!player.episode) return;
    player.playing = !player.playing;
    sync();
}

export const seek = (fraction) => setTime(fraction * player.duration);
export const skip = (seconds) => setTime(player.time + seconds);

export function cycleSpeed() {
    player.speed = { 1: 1.5, 1.5: 2 }[player.speed] ?? 1;
    if (audio) audio.playbackRate = player.speed;
}

export function close() {
    clearInterval(timer);
    if (audio) { audio.pause(); audio.removeAttribute('src'); audio.load(); }
    Object.assign(player, { episode: null, playing: false, time: 0, duration: 0 });
}
