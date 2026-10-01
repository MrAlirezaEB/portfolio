<script setup>
import { computed, nextTick, ref } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import Accent from '@/Components/Accent.vue';
import Chip from '@/Components/Chip.vue';
import Img from '@/Components/Img.vue';

const props = defineProps({ contact: Object });

const site = usePage().props.site;
const pad = (n) => String(n).padStart(2, '0');

const MAX = 800;
const form = useForm({
    name: '',
    email: '',
    topic: props.contact.topics[0] ?? '',
    timing: props.contact.when_options[1] ?? props.contact.when_options[0] ?? '',
    message: '',
});
const sent = ref(false);
const thanks = ref(null);
const firstName = computed(() => form.name.trim().split(/\s+/)[0]);

// Same rules and copy as the server, so most mistakes are caught before the round trip.
function validate() {
    const errors = {};
    if (!form.name.trim()) errors.name = 'A name, a nickname, anything works.';
    if (!/.+@.+\..+/.test(form.email.trim())) errors.email = 'That email looks a little shy. Try again?';
    if (form.message.trim().length < 10) errors.message = 'A few more words, please — at least 10 characters.';
    form.clearErrors();
    form.setError(errors);
    return !Object.keys(errors).length;
}

function submit() {
    if (!validate()) return;
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: async () => {
            sent.value = true;
            await nextTick();
            thanks.value?.focus();
        },
    });
}

function again() {
    form.reset();
    form.clearErrors();
    sent.value = false;
}

const openFaq = ref(0);
</script>

<template>
    <section class="wrap hero">
        <div class="hero-text">
            <div class="mask">
                <div data-intro="0" class="mono-label status">
                    <span v-if="site.booking_open" class="dot" aria-hidden="true"></span>{{ site.booking_status.toUpperCase() }}
                </div>
            </div>
            <h1><Accent :text="contact.hero_title" heading :intro="1" /></h1>
        </div>
        <div class="avatar">
            <div data-depth="-18" class="sun"></div>
            <div data-depth="10" class="face"><Img :src="contact.hero_image" alt="Cartoon — waving hello" shape="circle" eager /></div>
        </div>
    </section>

    <section class="wrap body">
        <div class="left">
            <p data-reveal class="intro">{{ contact.intro }}</p>

            <ol data-reveal class="services">
                <li v-for="(s, i) in contact.services" :key="i">
                    <span class="num">{{ pad(i + 1) }}</span>
                    <div>
                        <h2>{{ s.title }}</h2>
                        <p>{{ s.description }}</p>
                    </div>
                </li>
            </ol>

            <div data-reveal class="info">
                <component
                    :is="item.url ? 'a' : 'div'"
                    v-for="(item, i) in contact.info"
                    :key="i"
                    class="tile"
                    :href="item.url || null"
                    :target="item.url && /^https?:/.test(item.url) ? '_blank' : null"
                    :rel="item.url && /^https?:/.test(item.url) ? 'noopener' : null"
                >
                    <span class="tile-label">{{ item.label }}</span>
                    <span class="tile-value">{{ item.value }}</span>
                </component>
            </div>
        </div>

        <div data-reveal class="card">
            <div v-if="sent" class="success">
                <div class="thumbs"><Img :src="null" alt="Cartoon — thumbs up" shape="circle" /></div>
                <h2 ref="thanks" tabindex="-1" class="thanks">Got it, {{ firstName }}. <span class="accent">Thank you.</span></h2>
                <p class="sub">Your message is safely in my inbox. I'll reply within two days — probably with a cup of chai in hand.</p>
                <div class="after">
                    <Link href="/podcasts" class="listen">Listen while you wait</Link>
                    <button type="button" class="another" @click="again">Send another</button>
                </div>
            </div>

            <form v-else class="form" novalidate @submit.prevent="submit">
                <div class="form-head">
                    <h2>{{ contact.form_title }}</h2>
                    <p class="sub">{{ contact.form_subtitle }}</p>
                </div>

                <div class="field">
                    <label for="c-name">Your name</label>
                    <input
                        id="c-name" v-model="form.name" type="text" autocomplete="name" maxlength="120" placeholder="What should I call you?"
                        :aria-invalid="!!form.errors.name" :aria-describedby="form.errors.name ? 'c-name-err' : null" @input="form.clearErrors('name')"
                    />
                    <span v-if="form.errors.name" id="c-name-err" class="err">{{ form.errors.name }}</span>
                </div>

                <div class="field">
                    <label for="c-email">Email</label>
                    <input
                        id="c-email" v-model="form.email" type="email" autocomplete="email" maxlength="190" placeholder="you@somewhere.com"
                        :aria-invalid="!!form.errors.email" :aria-describedby="form.errors.email ? 'c-email-err' : null" @input="form.clearErrors('email')"
                    />
                    <span v-if="form.errors.email" id="c-email-err" class="err">{{ form.errors.email }}</span>
                </div>

                <div class="field">
                    <span id="c-topic" class="label">What's this about?</span>
                    <div class="topics" role="group" aria-labelledby="c-topic">
                        <Chip v-for="t in contact.topics" :key="t" class="topic" :selected="form.topic === t" @click="form.topic = t">{{ t }}</Chip>
                    </div>
                    <span v-if="form.errors.topic" class="err">{{ form.errors.topic }}</span>
                </div>

                <div class="field">
                    <label for="c-message">Tell me a little</label>
                    <textarea
                        id="c-message" v-model="form.message" rows="5" :maxlength="MAX"
                        placeholder="The idea, the problem, or just a hello. Mentioning chai speeds up replies."
                        :aria-invalid="!!form.errors.message" :aria-describedby="form.errors.message ? 'c-message-err c-count' : 'c-count'"
                        @input="form.clearErrors('message')"
                    ></textarea>
                    <div class="under">
                        <span v-if="form.errors.message" id="c-message-err" class="err">{{ form.errors.message }}</span>
                        <span id="c-count" class="count">{{ form.message.length }} / {{ MAX }}</span>
                    </div>
                </div>

                <div class="field">
                    <span id="c-when" class="label">When?</span>
                    <div class="when" role="group" aria-labelledby="c-when">
                        <button
                            v-for="w in contact.when_options" :key="w" type="button"
                            :class="{ on: form.timing === w }" :aria-pressed="form.timing === w" @click="form.timing = w"
                        >{{ w }}</button>
                    </div>
                    <span v-if="form.errors.timing" class="err">{{ form.errors.timing }}</span>
                </div>

                <button type="submit" class="send" data-cursor="send" :disabled="form.processing">
                    <span>{{ form.topic === 'Just saying hi' ? 'Send my hello' : 'Send message' }}</span><span aria-hidden="true">→</span>
                </button>
            </form>
        </div>
    </section>

    <section class="faq">
        <div class="faq-inner">
            <h2 data-reveal><Accent :text="contact.faq_title" /></h2>
            <div data-reveal>
                <div v-for="(f, i) in contact.faqs" :key="i" class="item" :class="{ open: openFaq === i }">
                    <h3>
                        <button
                            :id="`faq-q-${i}`" type="button" :aria-expanded="openFaq === i" :aria-controls="`faq-a-${i}`"
                            @click="openFaq = openFaq === i ? null : i"
                        >
                            <span>{{ f.q }}</span><span class="plus" aria-hidden="true">+</span>
                        </button>
                    </h3>
                    <div :id="`faq-a-${i}`" class="answer" role="region" :aria-labelledby="`faq-q-${i}`" :inert="openFaq !== i || null">
                        <div><p>{{ f.a }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.hero { padding-block: clamp(56px, 9vw, 120px) 56px; display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 40px; align-items: end }
.hero-text { display: flex; flex-direction: column; gap: 22px }
.mask { overflow: hidden }
.status { display: flex; align-items: center; gap: 10px }
.dot { width: 8px; height: 8px; border-radius: 50%; background: var(--success); box-shadow: 0 0 0 4px rgba(62, 155, 107, .18) }
h1 { margin: 0; font-weight: 600; font-size: clamp(52px, 9vw, 148px); line-height: .9; letter-spacing: -.055em; color: var(--ink-deep) }
.avatar { position: relative; width: clamp(140px, 18vw, 240px); aspect-ratio: 1 }
.sun { position: absolute; inset: 8% -8% -8% 8%; border-radius: 50%; background: var(--gold) }
.face { position: absolute; inset: 0; color: var(--ink-deep) }
/* Phones: the avatar sits above the title instead of squeezing it. */
@media (max-width: 640px) {
    .hero { grid-template-columns: minmax(0, 1fr); gap: 32px }
    .avatar { grid-row: 1; width: 140px }
}

.body {
    padding-bottom: clamp(72px, 10vw, 120px); display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 440px), 1fr)); gap: clamp(32px, 5vw, 72px); align-items: start;
}
.left { display: flex; flex-direction: column; gap: 36px }
.intro { margin: 0; font-size: clamp(22px, 2.2vw, 28px); line-height: 1.35; letter-spacing: -.02em; color: var(--ink-deep); text-wrap: pretty }
.services { list-style: none; margin: 0; padding: 0 }
.services li { display: grid; grid-template-columns: 48px 1fr; gap: 16px; padding: 22px 0; border-top: 1px solid rgba(31, 58, 95, .14) }
.services li:last-child { border-bottom: 1px solid rgba(31, 58, 95, .14) }
.num { padding-top: 5px; font-family: var(--font-mono); font-size: 13px; color: var(--gold-ink) }
.services h2 { margin: 0 0 6px; font-size: 22px; font-weight: 600; letter-spacing: -.02em; color: var(--ink-deep) }
.services p { margin: 0; font-size: 17px; line-height: 1.5; color: var(--muted) }
.info {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1px; background: rgba(31, 58, 95, .14);
    border: 1px solid rgba(31, 58, 95, .14); border-radius: 20px; overflow: hidden;
}
.tile { display: flex; flex-direction: column; gap: 6px; padding: 18px; background: var(--paper); color: var(--ink-deep); transition: background .25s }
a.tile:hover { background: var(--paper-2); color: var(--ink-deep) }
.tile:last-child:nth-child(odd) { grid-column: span 2 }
@media (max-width: 420px) { .info { grid-template-columns: minmax(0, 1fr) } }
.tile-label { font-family: var(--font-mono); font-size: 11px; letter-spacing: .06em; color: var(--gold-ink) }
.tile-value { font-size: 17px; overflow-wrap: anywhere }

.card {
    position: sticky; top: 100px; background: var(--raised); border: 1px solid rgba(31, 58, 95, .14); border-radius: 32px;
    padding: clamp(24px, 3.5vw, 44px); box-shadow: 0 40px 80px -50px rgba(20, 38, 63, .45);
}
.form, .success { display: flex; flex-direction: column; gap: 22px }
.form-head { display: flex; flex-direction: column; gap: 6px }
.form-head h2 { margin: 0; font-size: 28px; font-weight: 600; letter-spacing: -.03em; color: var(--ink-deep) }
.sub { margin: 0; font-size: 16px; line-height: 1.5; color: var(--muted) }
.field { display: flex; flex-direction: column; gap: 8px }
label, .label { font-family: var(--font-mono); font-size: 12px; letter-spacing: .04em; color: var(--ink-deep) }
input, textarea {
    box-sizing: border-box; width: 100%; padding: 14px 16px; border-radius: 14px; border: 1.5px solid rgba(31, 58, 95, .18);
    background: var(--paper); color: var(--text); font: 17px/1.4 var(--font-sans); outline: none; transition: border-color .2s;
}
textarea { resize: vertical; min-height: 140px }
input:focus, textarea:focus { border-color: var(--ink) }
input[aria-invalid='true'], textarea[aria-invalid='true'] { border-color: var(--error) }
.err { font-size: 13px; color: var(--error) }
.under { display: flex; justify-content: space-between; gap: 12px }
.count { margin-left: auto; font-family: var(--font-mono); font-size: 12px; color: var(--muted) }
.topics { display: flex; flex-wrap: wrap; gap: 8px }
.topics .topic { padding: 9px 15px; border-width: 1.5px }
.when { align-self: flex-start; max-width: 100%; box-sizing: border-box; overflow-x: auto; scrollbar-width: none; display: flex; gap: 4px; padding: 4px; border-radius: 999px; border: 1px solid rgba(31, 58, 95, .18) }
.when button {
    border: 0; padding: 9px 16px; border-radius: 999px; background: transparent; color: var(--ink-deep);
    flex: none; font: 500 14px var(--font-sans); cursor: pointer; transition: background .25s var(--spring);
}
@media (max-width: 480px) { .when button { padding-inline: 12px } }
.when button:hover { background: rgba(31, 58, 95, .07) }
.when button.on { background: var(--gold) }
.when button:focus-visible, .another:focus-visible, .send:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px }
.send {
    display: flex; justify-content: space-between; align-items: center; width: 100%; padding: 18px 24px; border: 0; border-radius: 999px;
    background: var(--ink); color: var(--paper); font: 600 17px var(--font-sans); cursor: pointer; transition: transform .3s var(--spring), background .25s;
}
.send:hover { background: var(--ink-deep); transform: translateY(-2px) }
.send:disabled { opacity: .6; cursor: progress; transform: none }

.success { align-items: flex-start }
.thumbs { width: 160px; aspect-ratio: 1; color: var(--ink-deep); animation: pop .8s var(--spring) both }
.thanks { margin: 0; font-size: clamp(30px, 3vw, 40px); font-weight: 600; line-height: 1.05; letter-spacing: -.03em; color: var(--ink-deep); outline: none }
.success .sub { font-size: 18px }
.after { display: flex; flex-wrap: wrap; gap: 12px }
.listen, .another { padding: 14px 22px; border-radius: 999px; font: 500 16px var(--font-sans) }
.listen { background: var(--ink); color: var(--paper) }
.listen:hover { background: var(--ink-deep); color: var(--paper) }
.another { border: 1.5px solid var(--ink); background: transparent; color: var(--ink); cursor: pointer }
.another:hover { background: rgba(31, 58, 95, .06) }

.faq { background: var(--paper-2) }
.faq-inner { max-width: 980px; margin: 0 auto; padding: clamp(64px, 9vw, 110px) clamp(16px, 4vw, 40px); display: flex; flex-direction: column; gap: 28px }
.faq h2 { margin: 0; font-weight: 600; font-size: clamp(36px, 5vw, 64px); line-height: 1; letter-spacing: -.045em; color: var(--ink-deep) }
.item { border-top: 1px solid rgba(31, 58, 95, .18) }
.item h3 { margin: 0 }
.item button {
    display: flex; justify-content: space-between; align-items: center; gap: 20px; width: 100%; padding: 24px 0; border: 0; background: none;
    text-align: left; cursor: pointer; color: var(--ink-deep); font: 500 clamp(20px, 2vw, 24px)/1.3 var(--font-sans); letter-spacing: -.02em;
}
.item button:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px }
.plus {
    flex: none; width: 36px; height: 36px; border-radius: 50%; border: 1px solid rgba(31, 58, 95, .25); display: grid; place-items: center;
    font-size: 22px; font-weight: 400; transition: transform .35s var(--spring);
}
.item.open .plus { transform: rotate(45deg) }
.answer { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .45s var(--spring) }
.item.open .answer { grid-template-rows: 1fr }
.answer > div { overflow: hidden; min-height: 0 }
.answer p { margin: 0 0 24px; max-width: 680px; font-size: 18px; line-height: 1.6; color: var(--muted) }
</style>
