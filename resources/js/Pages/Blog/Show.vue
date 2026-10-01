<script setup>
import { computed, onMounted, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Chip from '@/Components/Chip.vue';
import Img from '@/Components/Img.vue';
import { player, play, isCurrent } from '@/player.js';

const props = defineProps(['post', 'previous', 'next']);
const page = usePage();
const site = computed(() => page.props.site);
const body = ref(null);

// Two mask lines split at half the words; the last word gets the serif accent.
const title = computed(() => {
    const words = props.post.title.split(' ');
    const half = Math.floor(words.length / 2);
    return { first: words.slice(0, half).join(' '), second: words.slice(half, -1).join(' '), last: words.at(-1) };
});

// "Listen to this post" plays through the global player as a pseudo-episode.
const listenEpisode = computed(() => ({
    id: 'post-' + props.post.id,
    number: null,
    title: props.post.title,
    duration: props.post.reading_time + ':00',
    duration_seconds: props.post.reading_time * 60,
    audio: props.post.audio_url,
    show: { name: 'Writing', slug: 'blog', bg: '#C9A23F', fg: '#14263F' },
}));
const listening = computed(() => isCurrent(listenEpisode.value) && player.playing);

const REACTIONS = [['yes', 'Yes, very'], ['kinda', 'Kinda'], ['cartoons', "I'm here for the cartoons"]];
const NOTES = { yes: 'Yay. Go take a walk — you earned it.', kinda: 'Fair. Tell me what was missing?', cartoons: 'Honestly? Same.' };
const picked = ref(null);

// One reaction per visit (the server ignores repeats); counts come back with the reloaded props.
function react(key) {
    if (picked.value) return;
    picked.value = key;
    router.post(`/blog/${props.post.slug}/reactions`, { reaction: key }, { preserveScroll: true, preserveState: true });
}

// v-html content can't carry data-reveal in the markup, so add it to each top-level block.
onMounted(() => body.value.querySelectorAll(':scope > *').forEach((el) => el.setAttribute('data-reveal', '')));
</script>

<template>
    <article>
        <header class="head">
            <Link href="/blog" class="back">← All posts</Link>
            <div data-intro="0" class="pills">
                <span v-if="post.category" class="pill gold">{{ post.category.name }}</span>
                <time class="pill" :datetime="post.date_iso">{{ post.date }}</time>
                <span class="pill">{{ post.reading_time }} min read</span>
            </div>
            <h1 class="title">
                <span v-if="title.first" class="mask" style="padding-bottom: .05em"><span data-intro="1" class="line">{{ title.first }}</span></span>
                <span class="mask" style="padding-bottom: .1em"><span data-intro="2" class="line">{{ title.second }} <em class="accent">{{ title.last }}</em></span></span>
            </h1>
            <p data-intro="3" class="lead">{{ post.excerpt }}</p>
            <div data-intro="4" class="byline">
                <div class="author">
                    <div class="avatar"><Img :src="site.avatar" :alt="site.name" shape="circle" eager /></div>
                    <div class="who"><span class="name">{{ site.name }}</span><span class="tagline">{{ site.author_tagline }}</span></div>
                </div>
                <button type="button" class="listen" :data-cursor="listening ? 'pause' : 'play'" :aria-pressed="listening" @click="play(listenEpisode)">
                    <span class="listen-btn" aria-hidden="true">
                        <svg v-if="listening" width="10" height="12" viewBox="0 0 10 12"><rect width="3.5" height="12" fill="#F7F4EC" /><rect x="6.5" width="3.5" height="12" fill="#F7F4EC" /></svg>
                        <svg v-else width="10" height="12" viewBox="0 0 10 12"><polygon points="0,0 10,6 0,12" fill="#F7F4EC" /></svg>
                    </span>
                    <span v-if="listening" class="wave" aria-hidden="true">
                        <span v-for="i in 4" :key="i" :style="{ animation: `wv ${0.7 + (i - 1) * 0.15}s ease-in-out infinite` }"></span>
                    </span>
                    <span>{{ listening ? `Playing · ${post.reading_time} min` : 'Listen to this post' }}</span>
                </button>
            </div>
        </header>

        <div class="wrap">
            <div data-reveal class="hero">
                <div data-speed="0.08" class="hero-par">
                    <Img :src="post.cover" :alt="post.cover_alt || 'Cartoon — me on a park bench, laptop closed, finally thinking'" eager />
                </div>
            </div>
        </div>

        <div class="body">
            <!-- Trusted admin markdown, rendered server-side. -->
            <div ref="body" class="prose" v-html="post.body_html"></div>

            <div data-reveal class="react">
                <span class="mono-label react-label">WAS THIS USEFUL?</span>
                <div class="chips">
                    <Chip v-for="[key, label] in REACTIONS" :key="key" class="chip" :selected="picked === key" @click="react(key)">
                        {{ label }}<span class="chip-count">{{ post.reactions[key] }}</span>
                    </Chip>
                </div>
                <span class="note" aria-live="polite">{{ picked ? NOTES[picked] : '' }}</span>
            </div>
        </div>
    </article>

    <section class="card-wrap">
        <div data-reveal class="card">
            <div class="card-avatar"><Img :src="site.avatar" alt="Cartoon face" shape="circle" /></div>
            <div class="card-text">
                <span class="card-title">Hi, I'm {{ site.name }}.</span>
                <span class="card-copy">I write about software and life every other week, and talk about both on <Link href="/podcasts">my podcasts</Link>. If this made you smile, <Link href="/contact">say hi</Link>.</span>
            </div>
        </div>
    </section>

    <section v-if="previous || next" class="keep">
        <div class="wrap keep-in">
            <h2 class="mono-label keep-label">KEEP READING</h2>
            <div class="keep-grid">
                <Link v-if="previous" :href="previous.url" data-reveal data-cursor="read" class="next-card">
                    <span class="next-label">← Previous{{ previous.category ? ` · ${previous.category.name}` : '' }}</span>
                    <span class="next-title">{{ previous.title }}</span>
                </Link>
                <Link v-if="next" :href="next.url" data-reveal data-delay="90" data-cursor="read" class="next-card dark">
                    <span class="next-label">Next →{{ next.category ? ` · ${next.category.name}` : '' }}</span>
                    <span class="next-title">{{ next.title }}</span>
                </Link>
            </div>
        </div>
    </section>
</template>

<style scoped>
.head { max-width: 980px; margin: 0 auto; padding: clamp(40px, 7vw, 96px) clamp(16px, 4vw, 40px) 40px; display: flex; flex-direction: column; gap: 28px }
.back { align-self: flex-start; font-family: var(--font-mono); font-size: 13px; color: var(--muted) }
.back:hover { color: var(--ink-deep) }
.pills { display: flex; gap: 10px; flex-wrap: wrap; font-family: var(--font-mono); font-size: 12px; letter-spacing: .06em; text-transform: uppercase }
.pill { padding: 6px 12px; border-radius: 999px; border: 1px solid rgba(31, 58, 95, .2); color: var(--muted) }
.pill.gold { border-color: var(--gold); background: var(--gold); color: var(--ink-deep) }
.title { margin: 0; font-weight: 600; font-size: clamp(44px, 7.4vw, 104px); line-height: .95; letter-spacing: -.05em; color: var(--ink-deep) }
.mask, .line { display: block }
.mask { overflow: hidden }
.lead { margin: 0; max-width: 640px; font-size: clamp(19px, 1.8vw, 23px); line-height: 1.5; color: var(--muted); text-wrap: pretty }
.byline { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; padding-top: 20px; border-top: 1px solid rgba(31, 58, 95, .14) }
.author { display: flex; align-items: center; gap: 12px }
.avatar { width: 48px; height: 48px; flex: none }
.who { display: flex; flex-direction: column }
.name { font-weight: 600; color: var(--ink-deep) }
.tagline { font-size: 14px; color: var(--muted) }
.listen {
    display: flex; align-items: center; gap: 12px; padding: 8px 18px 8px 8px; border-radius: 999px;
    border: 1px solid rgba(31, 58, 95, .2); background: var(--raised); cursor: pointer; font: 500 15px var(--font-sans); color: var(--ink-deep);
}
.listen-btn { width: 36px; height: 36px; border-radius: 50%; background: var(--ink); display: grid; place-items: center }
.wave { height: 14px; display: flex; align-items: center }
.wave span { display: block; width: 3px; height: 14px; margin-right: 2px; border-radius: 2px; background: var(--gold) }

.hero { position: relative; aspect-ratio: 21 / 9; min-height: 280px; width: 100%; border-radius: clamp(20px, 3vw, 36px); overflow: hidden; background: var(--paper-2) }
.hero-par { position: absolute; inset: -8% 0 }

.body { max-width: 680px; margin: 0 auto; padding: clamp(48px, 7vw, 88px) clamp(16px, 4vw, 40px); font-size: 20px; line-height: 1.72; color: var(--text) }
.prose :deep(p) { margin: 0 0 28px }
.prose > :deep(p:first-child) { font-size: 24px; line-height: 1.55; color: var(--ink-deep) }
.prose :deep(h2) { margin: 56px 0 20px; font-size: 34px; line-height: 1.1; letter-spacing: -.035em; font-weight: 600; color: var(--ink-deep) }
.prose :deep(blockquote) {
    margin: 48px 0; padding-left: 28px; border-left: 3px solid var(--gold);
    font: italic 400 clamp(30px, 3.4vw, 40px)/1.2 var(--font-serif); color: var(--ink-deep);
}
.prose :deep(blockquote p) { margin: 0 }
.prose :deep(pre) {
    margin: 36px 0; padding: 24px; border-radius: 20px; background: var(--ink-deep); color: var(--paper);
    font: 14px/1.7 var(--font-mono); overflow-x: auto;
}
.prose :deep(code) { font-family: var(--font-mono) }
.prose :deep(ul) { margin: 0 0 28px; padding-left: 22px }
.prose :deep(li + li) { margin-top: 10px }
.prose :deep(a) { border-bottom: 1px solid currentColor }
/* Callout: grid with a 140px circle. Without an <img> the circle is the dashed placeholder from data-placeholder. */
.prose :deep(aside.callout) {
    margin: 48px -40px; display: grid; grid-template-columns: 140px minmax(0, 1fr); gap: 24px; align-items: center;
    padding: 24px; border-radius: 24px; background: var(--paper-2); font-size: 18px; line-height: 1.55;
}
.prose :deep(aside.callout p) { margin: 0 }
.prose :deep(aside.callout::before) {
    content: attr(data-placeholder); width: 140px; height: 140px; box-sizing: border-box; padding: 12px; border-radius: 50%;
    display: grid; place-items: center; text-align: center; background: rgba(127, 127, 127, .08);
    border: 1.5px dashed rgba(24, 33, 47, .35); color: rgba(24, 33, 47, .75); font: 500 13px/1.3 system-ui, -apple-system, sans-serif;
}
.prose :deep(aside.callout:has(img)::before) { display: none }
.prose :deep(aside.callout img) { width: 140px; height: 140px; border-radius: 50%; object-fit: cover; display: block }
@media (max-width: 760px) {
    .prose :deep(aside.callout) { margin: 48px 0; grid-template-columns: 1fr; justify-items: start }
}

.react { margin-top: 64px; padding-top: 28px; border-top: 1px solid rgba(31, 58, 95, .14); display: flex; flex-direction: column; gap: 14px }
.react-label { font-size: 12px }
.chips { display: flex; gap: 8px; flex-wrap: wrap }
.chip { padding: 10px 16px; border-color: rgba(31, 58, 95, .22) }
.chip-count { font-family: var(--font-mono); font-size: 12px; opacity: .75 }
.note { font-size: 15px; color: var(--muted); min-height: 22px }

.card-wrap { max-width: 980px; margin: 0 auto; padding: 0 clamp(16px, 4vw, 40px) clamp(56px, 8vw, 96px) }
.card { display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 24px; align-items: center; padding: 28px; border-radius: 28px; border: 1px solid rgba(31, 58, 95, .14) }
.card-avatar { width: 96px; height: 96px }
.card-text { display: flex; flex-direction: column; gap: 8px }
.card-title { font-size: 22px; font-weight: 600; letter-spacing: -.02em; color: var(--ink-deep) }
.card-copy { font-size: 17px; line-height: 1.5; color: var(--muted) }
.card-copy a { border-bottom: 1px solid currentColor }

.keep { background: var(--paper-2) }
.keep-in { padding-block: clamp(56px, 8vw, 96px); display: flex; flex-direction: column; gap: 28px }
.keep-label { margin: 0; font-weight: 400 }
.keep-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 380px), 1fr)); gap: 16px }
.next-card {
    display: flex; flex-direction: column; gap: 14px; padding: 28px; border-radius: 24px;
    background: var(--paper); color: var(--ink-deep); transition: transform .45s var(--spring);
}
.next-card:hover { transform: translateY(-6px); color: var(--ink-deep) }
.next-card.dark, .next-card.dark:hover { background: var(--ink); color: var(--paper) }
.next-label { font-family: var(--font-mono); font-size: 12px; color: var(--muted) }
.dark .next-label { color: var(--gold) }
.next-title { font-size: 28px; font-weight: 600; line-height: 1.1; letter-spacing: -.03em }
</style>
