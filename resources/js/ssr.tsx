import { createInertiaApp } from '@inertiajs/react';
import createServer from '@inertiajs/react/server';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import ReactDOMServer from 'react-dom/server';
import { type RouteName, route } from 'ziggy-js';
import { AppearanceProvider } from './contexts/AppearanceContext';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

function ssrListenPort(): number {
    const fromPort = process.env.INERTIA_SSR_PORT;
    if (fromPort && /^\d+$/.test(fromPort)) {
        return Number(fromPort);
    }

    const fromUrl = process.env.INERTIA_SSR_URL;
    if (fromUrl) {
        try {
            const parsed = new URL(fromUrl);
            if (parsed.port) {
                return Number(parsed.port);
            }
        } catch {
            // fall through to Inertia default
        }
    }

    return 13714;
}

createServer((page) =>
    createInertiaApp({
        page,
        render: ReactDOMServer.renderToString,
        title: (title) => `${title}`,
        resolve: (name) => resolvePageComponent(`./pages/${name}.tsx`, import.meta.glob('./pages/**/*.tsx')),
        setup: ({ App, props }) => {
            // Rolldown/Vite 8 cannot parse a typed generic on the left-hand side of this assignment.
            const ziggyRoute = (name: RouteName, params?: any, absolute?: boolean) =>
                route(name, params as any, absolute, {
                    ...(page.props as { ziggy: Record<string, unknown> }).ziggy,
                    location: new URL((page.props as { ziggy: { location: string } }).ziggy.location),
                });

            (globalThis as typeof globalThis & { route: typeof ziggyRoute }).route = ziggyRoute;

            return (
                <AppearanceProvider>
                    <App {...props} />
                </AppearanceProvider>
            );
        },
    }),
    { port: ssrListenPort() },
);
