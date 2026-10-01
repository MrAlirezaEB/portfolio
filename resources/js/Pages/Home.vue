<script setup>
import { computed, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import Accent from '@/Components/Accent.vue';
import Img from '@/Components/Img.vue';
import HeroRibbon from '@/Components/Home/HeroRibbon.vue';
import DeskScene from '@/Components/Home/DeskScene.vue';
import ProjectPreview from '@/Components/Home/ProjectPreview.vue';
import { play } from '@/player.js';

const props = defineProps(['home', 'featured', 'posts', 'total_posts', 'shows', 'latest', 'projects', 'services']);
const site = computed(() => usePage().props.site);

// The desk objects are fixed, so their pages are too.
const hrefs = { writing: '/blog', podcasts: '/podcasts', projects: '/projects', about: '/about' };

const door = ref(null); // hovered desk object / door card key
const proj = ref(null); // hovered project row

const marquee = computed(() => props.home.marquee.map((w) => w + '  ✦  ').join('').repeat(2));
</script>

<template>
    <section id="top" class="hero">
        <HeroRibbon />

        <div class="figure" data-depth="10">
            <div data-intro="4" class="figure-in">
                <Img :src="home.hero_image" :alt="`Cartoon portrait of ${site.name}`" fit="contain" position="center bottom" eager />
            </div>
        </div>

        <div class="hero-body">
            <div data-intro="0" class="stats">
                <div v-for="s in home.hero_stats" :key="s.label"><span class="stat-k">{{ s.label }}</span><br />{{ s.value }}</div>
            </div>
            <div class="hero-foot">
                <div class="hero-row">
                    <p data-intro="1" class="hero-intro">{{ home.hero_intro }}</p>
                    <button v-if="latest" type="button" data-intro="2" data-cursor="play" class="latest" @click="play(latest)">
                        <span class="latest-dot"><svg width="10" height="12" viewBox="0 0 10 12" aria-hidden="true"><polygon points="0,0 10,6 0,12" fill="#F7F4EC" /></svg></span>
                        Latest: {{ latest.show.name }}, Ep. {{ latest.number }}
                    </button>
                </div>
                <h1 class="name"><span data-intro="3" class="name-in"><Accent :text="home.hero_name" /></span></h1>
            </div>
        </div>

        <div class="scroll" aria-hidden="true">SCROLL, GENTLY ↓</div>
    </section>

    <div class="marquee">
        <div class="mq-track">
            <span>{{ marquee }}</span><span aria-hidden="true">{{ marquee }}</span>
        </div>
    </div>

    <section id="doors" class="sec doors">
        <div data-reveal class="head">
            <div class="title-col">
                <div class="mono-label">01 — PICK A DOOR</div>
                <h2 class="h2"><Accent :text="home.doors_title" /></h2>
            </div>
            <p class="lead">{{ home.doors_intro }}</p>
        </div>
        <DeskScene v-model:door="door" @open="(k) => router.visit(hrefs[k])" />
        <div class="door-grid">
            <Link
                v-for="d in home.doors"
                :key="d.key"
                :href="hrefs[d.key]"
                class="door"
                :class="{ on: door === d.key, dim: door && door !== d.key }"
                @mouseenter="door = d.key"
                @mouseleave="door = null"
                @focus="door = d.key"
                @blur="door = null"
            >
                <span class="door-obj">{{ d.obj }}</span>
                <span class="door-title">{{ d.title }}</span>
                <span class="door-sub">{{ d.sub }}</span>
            </Link>
        </div>
    </section>

    <section id="writing" class="sec">
        <div data-reveal class="head" style="margin-bottom: 48px">
            <div class="title-col">
                <div class="mono-label">02 — WRITING</div>
                <h2 class="h2"><Accent :text="home.writing_title" /></h2>
            </div>
            <Link href="/blog" class="more">All {{ total_posts }} posts →</Link>
        </div>
        <div class="writing-grid">
            <Link v-if="featured" :href="featured.url" data-reveal data-cursor="read" class="feat">
                <div class="feat-cover">
                    <div data-speed="0.06" class="feat-img">
                        <Img :src="featured.cover" :alt="featured.cover_alt ?? 'Cartoon — staring at a bug, holding tea'" />
                    </div>
                    <span class="feat-tag">Featured<template v-if="featured.category"> · {{ featured.category.name }}</template></span>
                </div>
                <div class="feat-body">
                    <h3 class="feat-title">{{ featured.title }}</h3>
                    <p class="feat-excerpt">{{ featured.excerpt }}</p>
                    <span class="meta">{{ featured.date_short }} · {{ featured.reading_time }} min read</span>
                </div>
            </Link>
            <div class="rows">
                <Link v-for="p in posts" :key="p.id" :href="p.url" data-reveal data-cursor="read" class="row">
                    <span class="row-tag">{{ p.category?.name }}</span>
                    <span class="row-meta">{{ p.date_short }} · {{ p.reading_time }} min</span>
                    <span class="row-title">{{ p.title }}</span>
                </Link>
            </div>
        </div>
    </section>

    <section id="podcasts" class="pods">
        <div class="wrap">
            <div data-reveal class="head" style="gap: 24px; margin-bottom: 56px">
                <div class="title-col">
                    <div class="mono-label">03 — PODCASTS</div>
                    <h2 class="h2"><Accent :text="home.podcasts_title" /></h2>
                </div>
                <p class="lead">{{ home.podcasts_intro }}</p>
            </div>
            <div class="show-grid">
                <div v-for="(s, i) in shows" :key="s.id" data-reveal :data-delay="(i % 3) * 90" class="show">
                    <Link :href="s.url" class="show-tile" :style="{ background: s.bg, color: s.fg }">
                        <div class="show-top"><span>{{ s.topic }}</span><span>{{ s.episodes_count }} eps</span></div>
                        <div class="show-name">{{ s.name }}</div>
                    </Link>
                    <button v-if="s.latest" type="button" data-cursor="play" class="show-play" :aria-label="`Play Ep. ${s.latest.number} — ${s.latest.title}`" @click="play(s.latest)">
                        <span class="show-dot"><svg width="11" height="13" viewBox="0 0 10 12" aria-hidden="true"><polygon points="0,0 10,6 0,12" fill="#14263F" /></svg></span>
                        <span class="show-ep">
                            <span class="show-ep-title">Ep. {{ s.latest.number }} — {{ s.latest.title }}</span>
                            <span class="show-dur">{{ s.latest.duration }}</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="projs">
        <div class="projs-in">
            <div class="wrap">
                <div data-reveal class="title-col" style="margin-bottom: 40px">
                    <div class="mono-label">04 — PROJECTS</div>
                    <h2 class="h2"><Accent :text="home.projects_title" /></h2>
                </div>
                <div @mouseleave="proj = null">
                    <Link v-for="(p, i) in projects" :key="p.id" :href="p.url" data-reveal data-cursor="view" class="proj" @mouseenter="proj = p">
                        <span class="proj-n">0{{ i + 1 }}</span>
                        <span class="proj-main">
                            <span class="proj-name">{{ p.name }}</span>
                            <span class="proj-desc">{{ p.tagline }}</span>
                        </span>
                        <span class="proj-meta">{{ p.year }} · {{ p.role }}</span>
                    </Link>
                </div>
            </div>
        </div>
    </section>
    <ProjectPreview :project="proj" />

    <section id="about" class="about">
        <div class="wrap about-grid">
            <div data-reveal class="about-pic">
                <div data-speed="-0.12" class="about-sun" aria-hidden="true"></div>
                <div data-speed="0.05" class="about-img">
                    <Img :src="home.about_image" alt="Cartoon — headphones on, mid-laugh" shape="rounded" :radius="32" />
                </div>
            </div>
            <div class="about-col">
                <div data-reveal class="mono-label">05 — THE SHORT VERSION</div>
                <p data-reveal class="about-text"><Accent :text="home.about_text" /></p>
                <div data-reveal class="now">
                    <div v-for="n in home.about_now" :key="n.k" class="now-cell">
                        <span class="now-k">{{ n.k }}</span>
                        <span class="now-v">{{ n.v }}</span>
                    </div>
                </div>
                <Link data-reveal href="/about" class="more" style="align-self: flex-start">More about me →</Link>
            </div>
        </div>
    </section>

    <section id="work" class="work">
        <div data-speed="0.15" class="work-ring" aria-hidden="true"></div>
        <div class="wrap work-grid">
            <div class="work-col">
                <div data-reveal class="mono-label">06 — WORK WITH ME</div>
                <h2 data-reveal class="work-title"><Accent :text="home.work_title" /></h2>
                <div data-reveal class="services">
                    <span v-for="s in services" :key="s" class="service">{{ s }}</span>
                </div>
                <div data-reveal class="work-ctas">
                    <Link :href="site.cta.url" data-cursor="say hi" class="work-cta">Start a conversation →</Link>
                    <a :href="`mailto:${site.email}`" class="work-mail">{{ site.email }}</a>
                </div>
            </div>
            <div data-reveal class="work-pic">
                <Img :src="home.work_image" alt="Cartoon — handshake / thumbs up" shape="circle" />
            </div>
        </div>
    </section>
</template>

<style scoped>
/* Hero (Editorial direction) */
.hero { position: relative; min-height: max(640px, calc(100vh - 69px)); overflow: hidden; display: flex }
.figure { position: absolute; left: 0; bottom: 0; z-index: 3; width: min(44vw, 640px); height: min(94%, 860px); pointer-events: auto }
.figure-in { position: absolute; inset: 0 }
.hero-body {
    position: relative; z-index: 2; width: 100%; max-width: 1320px; margin: 0 auto;
    padding: 40px clamp(16px, 4vw, 40px) 28px; display: flex; flex-direction: column; justify-content: space-between; gap: 40px; pointer-events: none;
}
.stats {
    align-self: flex-end; width: 100%; max-width: min(100%, calc(100% - min(44vw, 640px) + 80px));
    display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 24px;
    font-family: var(--font-mono); font-size: 13px; line-height: 1.6; color: var(--muted);
    border-top: 1px solid rgba(31, 58, 95, .18); padding-top: 16px;
}
.stat-k { color: var(--ink-deep) }
.hero-foot { align-self: flex-end; display: flex; flex-direction: column; align-items: flex-end; gap: 28px; max-width: min(100%, calc(100% - min(44vw, 640px) + 120px)) }
.hero-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 16px 24px }
.hero-intro { margin: 0; max-width: 380px; font-size: 19px; line-height: 1.45; text-wrap: pretty }
.latest {
    pointer-events: auto; display: flex; align-items: center; gap: 12px; padding: 10px 18px 10px 10px; border-radius: 999px;
    border: 1px solid rgba(31, 58, 95, .2); background: var(--paper); cursor: pointer; font: 500 15px var(--font-sans); color: var(--ink-deep);
}
.latest-dot { width: 36px; height: 36px; border-radius: 50%; background: var(--ink); display: grid; place-items: center }
.name {
    margin: 0; overflow: hidden; font-weight: 700; font-size: clamp(64px, 14.5vw, 236px); line-height: .8;
    letter-spacing: -.07em; color: var(--ink-deep); padding-bottom: .04em;
}
.name-in { display: block }
.name :deep(.accent) { letter-spacing: -.04em }
.scroll {
    position: absolute; right: clamp(16px, 4vw, 40px); top: 24px; z-index: 2; font-family: var(--font-mono); font-size: 12px;
    color: var(--muted); writing-mode: vertical-rl; letter-spacing: .1em;
}

/* Marquee */
.marquee { border-top: 1px solid rgba(31, 58, 95, .12); border-bottom: 1px solid rgba(31, 58, 95, .12); overflow: hidden; padding: 18px 0; background: var(--paper) }
.mq-track { display: flex; width: max-content; animation: mq 40s linear infinite }
.mq-track span { white-space: pre; font-size: clamp(22px, 2.6vw, 36px); font-weight: 500; letter-spacing: -.02em; color: var(--ink) }

/* Shared section bits */
.sec { max-width: 1320px; margin: 0 auto; padding: clamp(72px, 11vw, 140px) clamp(16px, 4vw, 40px) }
.head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 20px }
.title-col { display: flex; flex-direction: column; gap: 14px }
.h2 { margin: 0; font-weight: 600; font-size: clamp(40px, 6vw, 88px); line-height: .95; letter-spacing: -.045em; color: var(--ink-deep) }
.lead { margin: 0; max-width: 320px; font-size: 17px; line-height: 1.5; color: var(--muted) }
.more { font-size: 17px; font-weight: 500; border-bottom: 1.5px solid currentColor; padding-bottom: 2px }
.meta { font-family: var(--font-mono); font-size: 13px; color: var(--muted) }

/* Doors */
.doors { padding-bottom: 40px }
.door-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px }
.door {
    display: flex; flex-direction: column; gap: 4px; padding: 16px 18px; border-radius: 16px;
    border: 1px solid rgba(31, 58, 95, .14); background: transparent; transition: all .35s var(--spring);
}
.door.on { background: var(--paper-2) }
.door.dim { opacity: .45 }
.door-obj { font-family: var(--font-mono); font-size: 12px; color: var(--gold-ink) }
.door-title { font-size: 20px; font-weight: 600; letter-spacing: -.02em; color: var(--ink-deep) }
.door-sub { font-size: 15px; color: var(--muted) }

/* Writing */
.writing-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 440px), 1fr)); gap: clamp(28px, 4vw, 56px) }
.feat { display: flex; flex-direction: column; gap: 20px; color: var(--text) }
.feat-cover { position: relative; aspect-ratio: 4 / 3; border-radius: 28px; overflow: hidden; background: var(--paper-2) }
.feat-img { position: absolute; inset: -6% 0 }
.feat-tag {
    position: absolute; left: 16px; top: 16px; padding: 6px 12px; border-radius: 999px; background: var(--paper);
    font-family: var(--font-mono); font-size: 12px; color: var(--ink-deep);
}
.feat-body { display: flex; flex-direction: column; gap: 10px }
.feat-title { margin: 0; font-size: clamp(28px, 3vw, 40px); line-height: 1.08; letter-spacing: -.035em; font-weight: 600; color: var(--ink-deep); text-wrap: pretty }
.feat-excerpt { margin: 0; font-size: 17px; line-height: 1.55; color: var(--muted); max-width: 520px; text-wrap: pretty }
.rows { display: flex; flex-direction: column }
.row {
    display: grid; grid-template-columns: 1fr auto; gap: 8px 20px; padding: 26px 0; border-top: 1px solid rgba(31, 58, 95, .14);
    color: var(--text); transition: padding .4s var(--spring);
}
.row:hover { padding-left: 14px; color: var(--text) }
.row-tag { font-family: var(--font-mono); font-size: 12px; letter-spacing: .06em; text-transform: uppercase; color: var(--gold-ink) }
.row-meta { font-family: var(--font-mono); font-size: 12px; color: var(--muted) }
.row-title { grid-column: 1 / -1; font-size: clamp(22px, 2.2vw, 28px); font-weight: 500; line-height: 1.2; letter-spacing: -.025em; color: var(--ink-deep); text-wrap: pretty }

/* Podcasts */
.pods {
    background: var(--ink-deep); color: var(--paper); padding: clamp(72px, 11vw, 140px) 0;
    border-radius: clamp(28px, 4vw, 56px) clamp(28px, 4vw, 56px) 0 0; position: relative; overflow: hidden;
}
.pods .mono-label { color: var(--gold) }
.pods .h2 { color: var(--paper) }
.pods .h2 :deep(.accent) { color: var(--gold) }
.pods .lead { max-width: 340px; color: rgba(247, 244, 236, .78) }
.show-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 18px }
.show {
    display: flex; flex-direction: column; border-radius: 24px; overflow: hidden; background: rgba(247, 244, 236, .05);
    border: 1px solid rgba(247, 244, 236, .1); transition: translate .5s var(--spring);
}
/* `translate`, not `transform`: the reveal animation holds transform once it finishes. */
.show:hover { translate: 0 -6px }
.show-tile { aspect-ratio: 1.25; padding: 22px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden }
.show-top { display: flex; justify-content: space-between; font-family: var(--font-mono); font-size: 12px; letter-spacing: .06em; text-transform: uppercase }
.show-name { font-size: clamp(34px, 3.4vw, 46px); font-weight: 600; line-height: .92; letter-spacing: -.045em }
.show-play {
    display: grid; grid-template-columns: auto 1fr; gap: 14px; align-items: center; padding: 16px 18px; background: transparent;
    border: 0; text-align: left; cursor: pointer; color: var(--paper); font-family: var(--font-sans);
}
.show-dot { width: 42px; height: 42px; border-radius: 50%; background: var(--gold); display: grid; place-items: center }
.show-ep { display: flex; flex-direction: column; gap: 3px; min-width: 0 }
.show-ep-title { font-size: 16px; font-weight: 500; line-height: 1.3 }
.show-dur { font-family: var(--font-mono); font-size: 12px; color: rgba(247, 244, 236, .7) }

/* Projects */
.projs { background: var(--ink-deep); padding: 0 0 clamp(72px, 11vw, 140px) }
.projs-in { background: var(--paper); border-radius: clamp(28px, 4vw, 56px) clamp(28px, 4vw, 56px) 0 0; padding: clamp(72px, 11vw, 140px) 0 0 }
.proj {
    display: grid; grid-template-columns: 60px minmax(0, 1fr) auto; align-items: baseline; gap: 20px; padding: clamp(24px, 3vw, 40px) 0;
    border-top: 1px solid rgba(31, 58, 95, .16); color: var(--ink-deep); transition: padding .45s var(--spring);
}
.proj:hover { padding-left: 18px; color: var(--ink-deep) }
.proj-n, .proj-meta { font-family: var(--font-mono); font-size: 13px; color: var(--muted) }
.proj-meta { text-align: right }
.proj-main { display: flex; flex-direction: column; gap: 8px; min-width: 0 }
.proj-name { font-size: clamp(32px, 5vw, 72px); font-weight: 600; line-height: .95; letter-spacing: -.045em }
.proj-desc { font-size: 17px; color: var(--muted); line-height: 1.45 }

/* About */
.about { background: var(--paper) }
.about-grid {
    padding-block: clamp(72px, 11vw, 140px); display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr));
    gap: clamp(32px, 6vw, 96px); align-items: center;
}
.about-pic { position: relative; aspect-ratio: 4 / 5; max-width: 520px; width: 100% }
.about-sun { position: absolute; right: -6%; top: -4%; width: 58%; aspect-ratio: 1; border-radius: 50%; background: var(--gold) }
.about-img { position: absolute; inset: 0 }
.about-col { display: flex; flex-direction: column; gap: 28px }
.about-text { margin: 0; font-size: clamp(26px, 2.8vw, 38px); line-height: 1.22; letter-spacing: -.025em; color: var(--ink-deep); text-wrap: pretty }
.now {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1px; background: rgba(31, 58, 95, .14);
    border: 1px solid rgba(31, 58, 95, .14); border-radius: 20px; overflow: hidden;
}
.now-cell { background: var(--paper); padding: 18px; display: flex; flex-direction: column; gap: 6px }
.now-k { font-family: var(--font-mono); font-size: 12px; letter-spacing: .06em; text-transform: uppercase; color: var(--gold-ink) }
.now-v { font-size: 17px; line-height: 1.35; color: var(--text) }

/* Work with me */
.work { background: var(--ink); color: var(--paper); position: relative; overflow: hidden }
.work-ring { position: absolute; left: -8%; bottom: -30%; width: 46vw; height: 46vw; border-radius: 50%; border: 2px solid rgba(201, 162, 63, .4) }
.work-grid {
    position: relative; padding-block: clamp(80px, 12vw, 160px); display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 460px), 1fr)); gap: 56px; align-items: end;
}
.work-col { display: flex; flex-direction: column; gap: 28px }
.work .mono-label { color: var(--gold) }
.work-title { margin: 0; font-weight: 600; font-size: clamp(44px, 7vw, 112px); line-height: .92; letter-spacing: -.05em }
.work-title :deep(.accent) { color: var(--gold) }
.services { display: flex; flex-wrap: wrap; gap: 8px }
.service { padding: 8px 14px; border-radius: 999px; border: 1px solid rgba(247, 244, 236, .3); font-size: 15px }
.work-ctas { display: flex; flex-wrap: wrap; gap: 16px; align-items: center }
.work-cta {
    padding: 18px 28px; border-radius: 999px; background: var(--gold); color: var(--ink-deep); font-size: 17px; font-weight: 600;
    transition: transform .35s var(--spring);
}
.work-cta:hover { transform: translateY(-3px) rotate(-1.5deg); color: var(--ink-deep) }
.work-mail { color: var(--paper); font-size: 17px; border-bottom: 1px solid rgba(247, 244, 236, .5) }
.work-mail:hover { color: var(--gold) }
.work-pic { justify-self: end; width: min(100%, 380px); aspect-ratio: 1 }
</style>
