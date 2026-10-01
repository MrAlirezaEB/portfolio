import '../css/app.css';
import { createApp, createSSRApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import SiteLayout from './Layouts/SiteLayout.vue';

// Meta tags are rendered by Blade; keep the tab title in sync on client navigation.
router.on('navigate', (event) => {
    const title = event.detail.page.props.seo?.title;
    if (title) document.title = title;
});

createInertiaApp({
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue');
        return pages[`./Pages/${name}.vue`]();
    },
    layout: () => SiteLayout,
    setup({ el, App, props, plugin }) {
        // Hydrate when the server already rendered the page.
        (el.hasChildNodes() ? createSSRApp : createApp)({ render: () => h(App, props) }).use(plugin).mount(el);
    },
    progress: { color: '#C9A23F' },
});
