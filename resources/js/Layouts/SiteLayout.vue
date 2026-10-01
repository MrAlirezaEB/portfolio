<script setup>
// Persistent site shell: sticky header, footer, floating player and the site-wide motion.
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Player from '@/Components/Player.vue';
import { player } from '@/player.js';
import { useMotion } from '@/composables/useMotion.js';

const page = usePage();
const site = computed(() => page.props.site);
const path = computed(() => page.url.split(/[?#]/)[0]);

// A nav item is current on its own URL and anything below it (/blog → /blog/some-post).
const isCurrent = (url) => path.value === url || path.value.startsWith(url + '/');

useMotion();
</script>

<template>
    <header class="header">
        <div class="wrap bar">
            <Link href="/" class="brand" data-cursor="hi!">
                <img v-if="site.logo" :src="site.logo" :alt="site.name" class="logo" width="284" height="119" />
                <span v-else class="name">{{ site.name }}</span>
            </Link>
            <nav class="nav" aria-label="Main">
                <Link
                    v-for="item in site.nav"
                    :key="item.url"
                    :href="item.url"
                    :class="{ on: isCurrent(item.url) }"
                    :aria-current="isCurrent(item.url) ? 'page' : null"
                >{{ item.label }}</Link>
            </nav>
            <Link
                :href="site.cta.url"
                class="cta"
                :class="{ on: isCurrent(site.cta.url) }"
                :aria-current="isCurrent(site.cta.url) ? 'page' : null"
            >{{ site.cta.label }}</Link>
        </div>
    </header>

    <main>
        <slot />
    </main>

    <footer class="footer">
        <div class="wrap foot" :class="{ 'with-player': player.episode }">
            <div class="sign">
                <img v-if="site.logo" :src="site.logo" alt="" class="logo small" width="284" height="119" />
                <span v-else class="monogram small" aria-hidden="true">{{ site.name.charAt(0) }}</span>
                <span>{{ site.footer_text }} © {{ site.year }} {{ site.name }}</span>
            </div>
            <div class="socials">
                <a v-for="s in site.socials" :key="s.url" :href="s.url">{{ s.label }}</a>
            </div>
        </div>
    </footer>

    <Player />
</template>

<style scoped>
.header { position: sticky; top: 0; z-index: 60; background: var(--paper); border-bottom: 1px solid rgba(31, 58, 95, .08) }
.bar { padding-block: 12px; display: flex; align-items: center; gap: 24px }
.brand { display: flex; align-items: center; gap: 10px; flex: none }
/* Wordmark logo (284×119): fixed height, width follows the image's aspect ratio. */
.logo { height: 48px; width: auto; object-fit: contain; mix-blend-mode: multiply }
.logo.small { height: 36px }
.name { font-weight: 600; font-size: 18px; letter-spacing: -.02em; color: var(--ink-deep) }
.monogram {
    width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; flex: none;
    background: var(--ink); color: var(--gold); font: italic 400 26px/1 var(--font-serif);
}
.monogram.small { font-size: 21px }
.nav { display: flex; gap: 4px; margin-left: auto; overflow-x: auto; scrollbar-width: none }
.nav a { padding: 8px 14px; border-radius: 999px; font-size: 15px; color: var(--text); white-space: nowrap }
.nav a:hover { background: rgba(31, 58, 95, .07) }
.nav a.on { background: rgba(31, 58, 95, .09) }
.cta {
    flex: none; padding: 10px 18px; border-radius: 999px; background: var(--ink); color: var(--paper);
    font-size: 15px; font-weight: 500; white-space: nowrap; transition: transform .3s var(--spring);
}
.cta:hover { transform: translateY(-2px); background: var(--ink-deep); color: var(--paper) }
.cta.on, .cta.on:hover { background: var(--gold); color: var(--ink-deep) }
/* Phones (the design has no breakpoint): the nav gets its own scrollable row under logo + CTA. */
@media (max-width: 640px) {
    .bar { flex-wrap: wrap; row-gap: 6px; padding-block: 10px 6px }
    .cta { margin-left: auto }
    .nav { order: 3; flex-basis: 100%; margin-left: -14px }
}

.footer { background: var(--paper) }
.foot {
    padding-block: 40px; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 20px;
    align-items: center; font-size: 15px; color: var(--muted);
}
.foot.with-player { padding-bottom: 120px }
.sign { display: flex; align-items: center; gap: 10px }
.socials { display: flex; gap: 20px; flex-wrap: wrap }
</style>
