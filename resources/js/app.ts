import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { createVuetify } from 'vuetify';

import '@mdi/font/css/materialdesignicons.css';
// import 'vuetify/styles';


const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) => resolvePageComponent(`./pages/${name}.vue`, import.meta.glob<DefineComponent>('./pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(createVuetify({
                theme: {
                    defaultTheme: 'light'
                }
            }))
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});

// import { createApp, h } from 'vue';
// import { App, plugin } from '@inertiajs/inertia-vue3';
//
// const element = document.getElementById('app');
//
// if(element instanceof HTMLElement) {
//
//     createApp({
//         render: () => h(App, {
//             initialPage: JSON.parse(element.dataset.page ?? ''),
//             resolveComponent: name => import(`./pages/${name}.vue`).then(module => module.default)
//         })
//     }).use(plugin).mount(element);
// }
