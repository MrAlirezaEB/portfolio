<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({ status: Number, title: String, message: String });
</script>

<template>
    <section class="wrap error">
        <div class="mask"><div data-intro="0" class="mono-label">ERROR {{ status }}</div></div>
        <h1>
            <span class="mask"><span data-intro="1" class="line">{{ title }}</span></span>
        </h1>
        <p data-intro="2">{{ message }}</p>
        <div data-intro="3">
            <Link href="/" class="home" data-cursor="home">Take me home →</Link>
        </div>
        <div class="code accent" aria-hidden="true" data-depth="-18">{{ status }}</div>
    </section>
</template>

<style scoped>
.error {
    position: relative; overflow: hidden; min-height: calc(100vh - 69px - 140px); box-sizing: border-box;
    display: flex; flex-direction: column; justify-content: center; gap: 28px; padding-block: clamp(72px, 11vw, 140px);
}
.mask { display: block; overflow: hidden }
.line { display: block; padding-bottom: .1em }
h1 { position: relative; z-index: 1; margin: 0; max-width: 14ch; font-weight: 600; font-size: clamp(52px, 9vw, 148px); line-height: .9; letter-spacing: -.055em; color: var(--ink-deep) }
p { position: relative; z-index: 1; margin: 0; max-width: 520px; font-size: clamp(18px, 1.6vw, 21px); line-height: 1.5; text-wrap: pretty }
.home {
    position: relative; z-index: 1; display: inline-block; padding: 14px 22px; border-radius: 999px;
    background: var(--ink); color: var(--paper); font-size: 16px; font-weight: 500; transition: transform .3s var(--spring);
}
.home:hover { background: var(--ink-deep); color: var(--paper); transform: translateY(-2px) }
.code {
    position: absolute; right: clamp(16px, 4vw, 40px); bottom: 0; font-size: clamp(160px, 30vw, 420px);
    line-height: .8; color: var(--gold); opacity: .35; pointer-events: none; user-select: none;
}
</style>
