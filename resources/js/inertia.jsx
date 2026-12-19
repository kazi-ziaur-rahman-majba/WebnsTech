import '../css/app.css';

import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import FrontendLayout from './Layouts/FrontendLayout';
import CashBoiLayout from './Layouts/CashBoiLayout';
import { APP_NAME } from './Components/PageSeoHead';

createInertiaApp({
    // Full titles (brand suffix or admin SEO title) are built in Components/PageSeoHead.jsx.
    title: (title) => title || APP_NAME,
    resolve: async (name) => {
        const page = await resolvePageComponent(
            `./Pages/${name}.jsx`,
            import.meta.glob('./Pages/**/*.jsx')
        );
        const DefaultLayout = name.startsWith('CashBoi/') ? CashBoiLayout : FrontendLayout;
        page.default.layout =
            page.default.layout || ((p) => <DefaultLayout>{p}</DefaultLayout>);
        return page;
    },
    setup({ el, App, props }) {
        const root = createRoot(el);
        root.render(<App {...props} />);
    },
    progress: false,
});
