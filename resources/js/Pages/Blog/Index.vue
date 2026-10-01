<script setup>
import { computed, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import Accent from '@/Components/Accent.vue';
import Chip from '@/Components/Chip.vue';
import Img from '@/Components/Img.vue';

const props = defineProps(['page', 'posts', 'categories', 'featured', 'total']);

const tag = ref(null); // category slug, null = All
const q = ref('');

const tags = computed(() => [{ name: 'All', slug: null, count: props.total }, ...props.categories]);
const tagName = computed(() => tags.value.find((t) => t.slug === tag.value)?.name ?? 'All');
const introAfterTitle = computed(() => 1 + props.page.title.split('\n').length);

// The featured card only shows on the unfiltered view, and is then left out of the list.
const showFeatured = computed(() => !!props.featured && !tag.value && !q.value);
const list = computed(() => {
    const needle = q.value.trim().toLowerCase();
    return props.posts.filter((p) =>
        !(showFeatured.value && p.id === props.featured.id)
        && (!tag.value || p.category?.slug === tag.value)
        && (p.title + ' ' + p.excerpt).toLowerCase().includes(needle));
});
const resultLabel = computed(() => {
    const n = list.value.length;
    return (tag.value ? tagName.value : 'All topics') + (q.value ? ` · “${q.value}”` : '') + ` — ${n} post${n === 1 ? '' : 's'}`;
});

function clear() {
    tag.value = null;
    q.value = '';
}

// Newsletter: check the shape locally first, then let the server have the final word.
const form = useForm({ email: '' });
const subscribed = ref(false);
const localError = ref('');
const shy = 'Hmm, that email looks a little shy. Try again?';

function subscribe() {
    localError.value = /.+@.+\..+/.test(form.email) ? '' : shy;
    if (localError.value) return;
    form.post('/newsletter', { preserveScroll: true, preserveState: true, onSuccess: () => (subscribed.value = true) });
}
</script>

<template>
    <section class="hero">
        <div class="hero-text">
            <div class="mask"><div data-intro="0" class="mono-label">THE BLOG — {{ total }} POSTS AND COUNTING</div></div>
            <h1 class="title"><Accent :text="page.title" heading :intro="1" /></h1>
            <p :data-intro="introAfterTitle" class="intro">{{ page.intro }}</p>
        </div>
        <div class="hero-art">
            <div data-depth="-18" class="hero-disc"></div>
            <div data-depth="10" class="hero-img"><Img :src="page.image" alt="Cartoon — writing in a notebook" shape="circle" eager /></div>
        </div>
    </section>

    <section class="filters">
        <div class="filters-in">
            <div class="tags">
                <Chip v-for="t in tags" :key="t.name" class="tag" :selected="tag === t.slug" @click="tag = t.slug">
                    {{ t.name }}<span class="count">{{ t.count }}</span>
                </Chip>
            </div>
            <label class="find">
                <span class="find-label">find</span>
                <input v-model="q" type="search" placeholder="a word, a feeling…" aria-label="Search posts" />
            </label>
        </div>
    </section>

    <section class="posts">
        <Link v-if="showFeatured" :href="featured.url" data-reveal data-cursor="read" class="featured">
            <div class="featured-img">
                <div data-speed="0.06" class="featured-par">
                    <Img :src="featured.cover" :alt="featured.cover_alt || 'Cartoon — staring at a bug, holding tea'" />
                </div>
                <span class="pill">Featured</span>
            </div>
            <div class="featured-text">
                <span class="meta">{{ featured.category?.name }} · {{ featured.date }} · {{ featured.reading_time }} min</span>
                <h2>{{ featured.title }}</h2>
                <p>{{ featured.excerpt }}</p>
                <span class="more">Read the story →</span>
            </div>
        </Link>

        <div class="result" aria-live="polite"><span>{{ resultLabel }}</span><span>newest first</span></div>

        <div class="list">
            <Link
                v-for="(p, i) in list"
                :key="p.id"
                :href="p.url"
                data-reveal
                :data-delay="Math.min(i, 5) * 60"
                data-cursor="read"
                class="row"
            >
                <span class="row-meta"><span class="row-tag">{{ p.category?.name }}</span><span class="row-date">{{ p.date }}</span></span>
                <span class="row-main">
                    <span class="row-title">{{ p.title }}</span>
                    <span class="row-excerpt">{{ p.excerpt }}</span>
                </span>
                <span class="row-read">{{ p.reading_time }} min<span class="arrow" aria-hidden="true">→</span></span>
            </Link>
            <div v-if="!list.length" class="empty">
                <span class="empty-title">Nothing here… yet.</span>
                <span class="empty-text">Try another word — or tell me what I should write about.</span>
                <button type="button" class="clear" @click="clear">Clear filters</button>
            </div>
        </div>
    </section>

    <section class="letter-wrap">
        <div data-reveal class="letter">
            <div data-speed="0.1" class="letter-ring"></div>
            <div class="letter-text">
                <span class="mono-label letter-label">THE LETTER</span>
                <h2><Accent :text="page.newsletter_title" /></h2>
            </div>
            <div class="letter-form">
                <div v-if="subscribed" class="done" role="status">{{ page.newsletter_success }}</div>
                <form v-else class="form" novalidate @submit.prevent="subscribe">
                    <div class="field">
                        <label for="newsletter-email" class="sr-only">Email address</label>
                        <input id="newsletter-email" v-model="form.email" type="email" autocomplete="email" placeholder="you@somewhere.com" />
                        <button type="submit" :disabled="form.processing">Subscribe</button>
                    </div>
                    <span class="err" aria-live="polite">{{ localError || form.errors.email }}</span>
                </form>
            </div>
        </div>
    </section>
</template>

<style scoped>
.hero {
    max-width: 1320px; margin: 0 auto; padding: clamp(56px, 9vw, 120px) clamp(16px, 4vw, 40px) 40px;
    display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 40px; align-items: end;
}
.hero-text { display: flex; flex-direction: column; gap: 22px }
.mask { overflow: hidden }
.title { margin: 0; font-weight: 600; font-size: clamp(52px, 9vw, 148px); line-height: .9; letter-spacing: -.055em; color: var(--ink-deep) }
.intro { margin: 0; max-width: 520px; font-size: clamp(18px, 1.6vw, 21px); line-height: 1.5; text-wrap: pretty }
.hero-art { position: relative; width: clamp(140px, 18vw, 240px); aspect-ratio: 1 }
.hero-disc { position: absolute; inset: 8% -8% -8% 8%; border-radius: 50%; background: var(--gold) }
.hero-img { position: absolute; inset: 0 }

.filters { position: sticky; top: var(--header-h); z-index: 40; background: var(--paper); border-top: 1px solid rgba(31, 58, 95, .1); border-bottom: 1px solid rgba(31, 58, 95, .1) }
.filters-in {
    max-width: 1320px; margin: 0 auto; padding: 14px clamp(16px, 4vw, 40px);
    display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between;
}
.tags { display: flex; gap: 6px; flex-wrap: wrap }
.tag { font-size: 14px }
.count { font-family: var(--font-mono); font-size: 11px; opacity: .7 }
.find {
    display: flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 999px;
    border: 1px solid rgba(31, 58, 95, .2); background: var(--raised); min-width: min(100%, 260px); box-sizing: border-box;
}
.find:focus-within { border-color: var(--ink) }
.find-label { font-family: var(--font-mono); font-size: 12px; color: var(--muted) }
.find input { border: 0; outline: 0; background: transparent; font: 16px var(--font-sans); color: var(--ink-deep); flex: 1; min-width: 0; padding: 0 }
.find input::-webkit-search-cancel-button { display: none }

.posts { max-width: 1320px; margin: 0 auto; padding: 48px clamp(16px, 4vw, 40px) 0 }
.featured {
    display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr)); gap: clamp(24px, 4vw, 56px);
    align-items: center; padding-bottom: 56px; color: var(--text);
}
.featured:hover { color: var(--text) }
.featured-img { position: relative; aspect-ratio: 16 / 11; border-radius: 28px; overflow: hidden; background: var(--paper-2) }
.featured-par { position: absolute; inset: -6% 0 }
.pill { position: absolute; left: 16px; top: 16px; padding: 6px 12px; border-radius: 999px; background: var(--paper); font-family: var(--font-mono); font-size: 12px; color: var(--ink-deep) }
.featured-text { display: flex; flex-direction: column; gap: 16px }
.meta { font-family: var(--font-mono); font-size: 12px; letter-spacing: .06em; text-transform: uppercase; color: var(--gold-ink) }
.featured h2 { margin: 0; font-size: clamp(34px, 4.4vw, 60px); line-height: 1; letter-spacing: -.045em; font-weight: 600; color: var(--ink-deep); text-wrap: balance }
.featured p { margin: 0; font-size: 19px; line-height: 1.55; color: var(--muted); max-width: 520px; text-wrap: pretty }
.more { align-self: flex-start; margin-top: 6px; font-size: 17px; font-weight: 500; color: var(--ink); border-bottom: 1.5px solid currentColor; padding-bottom: 2px }

.result {
    display: flex; justify-content: space-between; align-items: baseline; gap: 12px; padding: 12px 0;
    font-family: var(--font-mono); font-size: 12px; color: var(--muted); letter-spacing: .04em;
}
.list { display: flex; flex-direction: column }
.row {
    display: grid; grid-template-columns: 120px minmax(0, 1fr) auto; gap: 8px 28px; align-items: center;
    padding: 28px 0; border-top: 1px solid rgba(31, 58, 95, .14); color: var(--text);
    transition: padding .4s var(--spring), background .4s;
}
.row:hover { padding-left: 16px; padding-right: 16px; background: var(--paper-2); color: var(--text) }
.row-meta { display: flex; flex-direction: column; gap: 4px; font-family: var(--font-mono); font-size: 12px }
.row-tag { color: var(--gold-ink); text-transform: uppercase; letter-spacing: .06em }
.row-date { color: var(--muted) }
.row-main { display: flex; flex-direction: column; gap: 6px; min-width: 0 }
.row-title { font-size: clamp(22px, 2.4vw, 32px); font-weight: 500; line-height: 1.15; letter-spacing: -.03em; color: var(--ink-deep); text-wrap: pretty }
.row-excerpt { font-size: 16px; line-height: 1.5; color: var(--muted); text-wrap: pretty }
.row-read { display: flex; align-items: center; gap: 14px; font-family: var(--font-mono); font-size: 12px; color: var(--muted) }
.arrow { width: 40px; height: 40px; border-radius: 50%; border: 1px solid rgba(31, 58, 95, .25); display: grid; place-items: center; color: var(--ink); font-size: 16px }
.empty { padding: 64px 0; border-top: 1px solid rgba(31, 58, 95, .14); display: flex; flex-direction: column; gap: 10px; align-items: flex-start }
.empty-title { font-size: 32px; font-weight: 600; letter-spacing: -.03em; color: var(--ink-deep) }
.empty-text { font-size: 17px; color: var(--muted) }
.clear { margin-top: 8px; padding: 10px 18px; border-radius: 999px; border: 1.5px solid var(--ink); background: transparent; color: var(--ink); font: 500 15px var(--font-sans); cursor: pointer }

.letter-wrap { max-width: 1320px; margin: 0 auto; padding: clamp(72px, 10vw, 120px) clamp(16px, 4vw, 40px) }
.letter {
    background: var(--ink); color: var(--paper); border-radius: clamp(24px, 3vw, 40px); padding: clamp(32px, 5vw, 64px);
    display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 380px), 1fr)); gap: 32px; align-items: center;
    position: relative; overflow: hidden;
}
.letter-ring { position: absolute; right: -60px; top: -80px; width: 260px; height: 260px; border-radius: 50%; border: 2px solid rgba(201, 162, 63, .45) }
.letter-text { display: flex; flex-direction: column; gap: 12px; position: relative }
.letter-label { font-size: 12px; color: var(--gold) }
.letter h2 { margin: 0; font-size: clamp(30px, 3.6vw, 48px); line-height: 1; letter-spacing: -.04em; font-weight: 600 }
.letter h2 :deep(.accent) { color: var(--gold) }
.letter-form { position: relative }
.form { display: flex; flex-direction: column; gap: 8px }
.field { display: flex; gap: 8px; flex-wrap: wrap; padding: 6px; border-radius: 999px; background: rgba(247, 244, 236, .08); border: 1px solid rgba(247, 244, 236, .2) }
.field input { flex: 1; min-width: 160px; border: 0; outline: 0; background: transparent; padding: 10px 14px; font: 16px var(--font-sans); color: var(--paper) }
.field button { padding: 12px 22px; border-radius: 999px; border: 0; background: var(--gold); color: var(--ink-deep); font: 600 15px var(--font-sans); cursor: pointer }
.field button:disabled { opacity: .7; cursor: progress }
.err { font-size: 14px; color: #e8c977; padding-left: 16px; min-height: 20px }
.done { font-size: 20px; line-height: 1.4 }
/* Phone: the 120px meta column squeezes titles, so meta moves above them. */
@media (max-width: 640px) {
    .row { grid-template-columns: minmax(0, 1fr) auto }
    .row-meta { grid-column: 1 / -1; flex-direction: row; gap: 10px }
}
.sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); white-space: nowrap }
</style>
