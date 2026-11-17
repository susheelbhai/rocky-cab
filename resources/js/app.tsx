import '../css/app.css';

import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import { AppearanceProvider } from './contexts/AppearanceContext';

const appPages = import.meta.glob('./pages/**/*.tsx');
const larapayPages = import.meta.glob(
    '../../vendor/susheelbhai/larapay/resources/js/pages/**/*.tsx',
);

const larapayPagePath = (name: string) =>
    `../../vendor/susheelbhai/larapay/resources/js/pages/${name}.tsx`;

let pageSource: string | null = null;

createInertiaApp({
    title: (title) => `${title}`,
    resolve: (name) => {
        const appPagePath = `./pages/${name}.tsx`;

        if (pageSource === 'larapay' && larapayPages[larapayPagePath(name)]) {
            return larapayPages[larapayPagePath(name)]();
        }

        if (appPages[appPagePath]) {
            return appPages[appPagePath]();
        }

        if (larapayPages[larapayPagePath(name)]) {
            return larapayPages[larapayPagePath(name)]();
        }

        throw new Error(`Page not found: ${name}`);
    },
    setup({ el, App, props }) {
        if (typeof props.initialPage.props?.source === 'string') {
            pageSource = props.initialPage.props.source;
        }

        const root = createRoot(el);

        root.render(
            <AppearanceProvider>
                <App {...props} />
            </AppearanceProvider>,
        );
    },
    progress: {
        color: '#0212AC',
    },
});
