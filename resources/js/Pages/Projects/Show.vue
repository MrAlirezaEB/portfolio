<script setup>
import { Link } from '@inertiajs/vue3';
import Img from '@/Components/Img.vue';
import ProjectName from '@/Components/Projects/ProjectName.vue';
import { textOn } from '@/Components/Projects/contrast.js';

defineProps({ project: Object, next: Object });

// Text section bodies are paragraphs separated by blank lines.
const paragraphs = (body) => (body || '').split(/\n\s*\n/).map((p) => p.trim()).filter(Boolean);
</script>

<template>
    <section class="wrap intro">
        <Link href="/projects" class="back">← All projects</Link>
        <h1><span data-intro="0" class="line"><ProjectName :project="project" /></span></h1>
        <div class="lead-row">
            <p v-if="project.intro" data-intro="1" class="lead">{{ project.intro }}</p>
            <dl data-intro="2" class="tiles">
                <div class="tile"><dt>YEAR</dt><dd>{{ project.year }}</dd></div>
                <div class="tile"><dt>ROLE</dt><dd>{{ project.role }}</dd></div>
                <div v-if="project.team" class="tile"><dt>TEAM</dt><dd>{{ project.team }}</dd></div>
                <div v-if="project.live_url" class="tile">
                    <dt>LIVE</dt>
                    <dd><a :href="project.live_url" target="_blank" rel="noopener">{{ project.live_label }} ↗</a></dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="wrap">
        <div data-reveal class="hero" :style="{ background: project.color, color: textOn(project.color) }">
            <div data-speed="0.08" class="hero-shot">
                <Img :src="project.hero" :alt="`${project.name} — main app screenshot`" eager />
            </div>
        </div>
    </section>

    <div class="wrap case">
        <template v-for="(s, i) in project.sections" :key="i">
            <section v-if="s.type === 'text'" data-reveal class="block">
                <h2 class="mono-label label">{{ s.data.label }}</h2>
                <div class="prose">
                    <p v-if="s.data.lead" class="lead-p">{{ s.data.lead }}</p>
                    <!-- Admin-authored body; inline <em> is allowed. -->
                    <p v-for="(p, j) in paragraphs(s.data.body)" :key="j" v-html="p"></p>
                </div>
            </section>

            <div v-else-if="s.type === 'screenshots'" class="shots">
                <figure
                    v-for="(img, j) in s.data.images"
                    :key="j"
                    data-reveal
                    :data-delay="j % 2 ? 120 : 0"
                    class="shot"
                    :style="{ background: img.bg, color: textOn(img.bg) }"
                >
                    <Img :src="img.image" :alt="img.caption" />
                </figure>
            </div>

            <figure v-else-if="s.type === 'quote'" data-reveal class="quote">
                <div class="avatar"><Img :src="s.data.image" alt="Cartoon — celebrating a deploy" shape="circle" /></div>
                <blockquote>{{ s.data.quote }}</blockquote>
                <figcaption>— {{ s.data.author }}</figcaption>
            </figure>

            <section v-else-if="s.type === 'list'" data-reveal class="block">
                <h2 class="mono-label label">{{ s.data.label }}</h2>
                <ul class="items">
                    <li v-for="(item, j) in s.data.items" :key="j">{{ item }}</li>
                </ul>
            </section>
        </template>
    </div>

    <Link v-if="next" :href="next.url" class="next" data-cursor="next">
        <span class="wrap next-inner">
            <span class="next-label">NEXT PROJECT</span>
            <span class="next-name">{{ next.name }} →</span>
            <span class="next-tag">{{ next.tagline }}</span>
        </span>
    </Link>
</template>

<style scoped>
.intro { padding-block: clamp(40px, 7vw, 96px) 40px; display: flex; flex-direction: column; gap: 28px }
.back { align-self: flex-start; font-family: var(--font-mono); font-size: 13px; color: var(--muted) }
h1 {
    margin: 0; overflow: hidden; padding-bottom: .05em; font-weight: 700; font-size: clamp(72px, 16vw, 240px);
    line-height: .82; letter-spacing: -.065em; color: var(--ink-deep); overflow-wrap: anywhere;
}
.line { display: block }
.lead-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 32px; align-items: end }
.lead { margin: 0; font-size: clamp(22px, 2.4vw, 32px); line-height: 1.25; letter-spacing: -.02em; color: var(--ink-deep); text-wrap: pretty }
.tiles {
    margin: 0; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1px;
    background: rgba(31, 58, 95, .14); border: 1px solid rgba(31, 58, 95, .14); border-radius: 20px; overflow: hidden;
}
.tile { background: var(--paper); padding: 16px; display: flex; flex-direction: column; gap: 6px }
.tile:last-child:nth-child(odd) { grid-column: span 2 } /* no empty cell when TEAM or LIVE is missing */
dt { font-family: var(--font-mono); font-size: 11px; letter-spacing: .06em; color: var(--gold-ink) }
dd { margin: 0; font-size: 17px; color: var(--ink-deep) }

.hero { position: relative; aspect-ratio: 16 / 8; min-height: 300px; min-width: 0; width: 100%; border-radius: clamp(24px, 3vw, 40px); overflow: hidden }
.hero-shot {
    position: absolute; left: 8%; right: 8%; top: 12%; bottom: -10%; border-radius: 20px 20px 0 0; overflow: hidden;
    box-shadow: 0 40px 80px -30px rgba(0, 0, 0, .55);
}

.case { max-width: 1100px; padding-block: clamp(64px, 9vw, 120px); display: flex; flex-direction: column; gap: clamp(56px, 8vw, 96px) }
.block { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 24px 56px }
.label { margin: 0; font-weight: 400 }
/* The body spans two columns once there are at least two. */
@media (min-width: 640px) {
    .prose, .items { grid-column: span 2 }
}
.prose { display: flex; flex-direction: column; gap: 20px }
.prose p { margin: 0; font-size: 20px; line-height: 1.65; color: var(--text) }
.prose p + p { color: var(--muted) }
.prose .lead-p { font-size: clamp(24px, 2.4vw, 30px); line-height: 1.35; color: var(--ink-deep) }

.shots { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr)); gap: 20px }
.shot { margin: 0; aspect-ratio: 4 / 3; border-radius: 28px; overflow: hidden }
.shot:nth-child(2) { margin-top: clamp(0px, 6vw, 80px) }

.quote {
    margin: 0; display: grid; grid-template-columns: auto 1fr; gap: 16px 28px; align-items: center;
    padding: clamp(24px, 4vw, 48px); border-radius: 32px; background: var(--ink-deep); color: var(--paper);
}
.avatar { grid-row: span 2; width: clamp(96px, 12vw, 150px); aspect-ratio: 1 }
blockquote { margin: 0; align-self: end; font: italic 400 clamp(26px, 3vw, 38px)/1.2 var(--font-serif) }
@media (max-width: 560px) {
    .quote { grid-template-columns: minmax(0, 1fr) }
    .avatar { grid-row: auto; width: 96px }
}
figcaption { align-self: start; font-family: var(--font-mono); font-size: 13px; letter-spacing: .06em; color: var(--gold) }

.items { list-style: none; margin: 0; padding: 0 }
.items li { padding: 18px 0; border-top: 1px solid rgba(31, 58, 95, .14); font-size: 20px; line-height: 1.45; color: var(--ink-deep) }
.items li:last-child { border-bottom: 1px solid rgba(31, 58, 95, .14) }

.next { display: block; background: var(--ink); color: var(--paper); transition: background .4s var(--spring) }
.next:hover { background: var(--ink-deep); color: var(--paper) }
.next-inner { padding-block: clamp(56px, 8vw, 110px); display: flex; flex-direction: column; gap: 16px }
.next-label { font-family: var(--font-mono); font-size: 13px; letter-spacing: .06em; color: var(--gold) }
.next-name { font-weight: 700; font-size: clamp(64px, 13vw, 200px); line-height: .85; letter-spacing: -.065em; overflow-wrap: anywhere }
.next-tag { font-size: 19px; color: rgba(247, 244, 236, .8) }
</style>
