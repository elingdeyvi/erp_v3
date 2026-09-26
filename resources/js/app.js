import '../css/app.css';
import './bootstrap';

import 'bootstrap';
import 'admin-lte';

import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';
import { applyEmpresaTheme, getStoredThemeColor } from './composables/useTheme';

const appName = import.meta.env.VITE_APP_NAME || 'ObraLink ERP';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        const empresa = props.initialPage?.props?.empresa;
        applyEmpresaTheme(empresa || {});

        router.on('navigate', (event) => {
            applyEmpresaTheme(event.detail.page.props.empresa || {});
        });

        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);
    },
    progress: {
        color: getStoredThemeColor(),
    },
});
