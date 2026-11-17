import { usePage } from '@inertiajs/react';
import { useSidebar } from '@/components/ui/layout/sidebar';
import type { SharedData } from '@/types';

interface AppData {
    square_light_logo: string;
    square_dark_logo: string;
    light_logo: string;
    dark_logo: string;
}

interface AppPageProps extends SharedData {
    appData: AppData;
}

export default function AppLogo() {
    const appData = usePage<AppPageProps>().props.appData;
    const { state } = useSidebar();

    const isCollapsed = state === 'collapsed';

    // Sidebar chrome is always dark teal, so use the light logo variants.
    const logoSrc = isCollapsed
        ? (appData.square_light_logo || appData.square_dark_logo)
        : (appData.light_logo || appData.dark_logo);

    return (
        <>
            <div className="flex items-center justify-center">
                <img
                    src={logoSrc}
                    alt="Logo"
                    className={isCollapsed ? 'h-8 w-8' : 'h-10 w-auto'}
                />
            </div>
        </>
    );
}
