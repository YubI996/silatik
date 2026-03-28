import '../css/app.css';
import '../css/dx.material.css';
import './bootstrap';
import 'element-plus/dist/index.css';

import '@fortawesome/fontawesome-free/css/all.css';
import { Link, createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy/dist';
import { createPinia } from "pinia";
import Highcharts from 'highcharts';
import HighchartsVue from 'highcharts-vue';
import GAuth from 'vue3-google-login'
// import GAuth from 'vue3-google-oauth2' // deprecated
// import { VueReCaptcha } from 'vue-recaptcha-v3';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            // .component('inertia-link', Link)
            .use(ZiggyVue, Ziggy)
            .use(createPinia())
            .use(HighchartsVue)
            .use(GAuth, {
                clientId: '130128837098-qpj6sruo4rmsnsfiaulr9jhu2dciv9e6.apps.googleusercontent.com'
            })
            // .use(VueReCaptcha, { siteKey: '6LcUengqAAAAAKQ6eCj_6_dZ3gLTuhY7cCVxSFIC' })
            // .use(VueReCaptcha, { siteKey: '6Len37UqAAAAAOzgcJ9sCflo5As59XyJnBCBVW9y' })
            .mount(el);
    },
    progress: {
        showSpinner: true,
        delay: 1,
        color: '#6875F5',
    },
});

