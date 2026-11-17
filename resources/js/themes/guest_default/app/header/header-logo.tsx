import { Link, usePage } from '@inertiajs/react';
import type { SharedData } from '@/types';

interface AppData {
    dark_logo: string;
}

interface HeaderLogoPageProps extends SharedData {
    appData: AppData;
}

interface HeaderLogoProps {
    href?: string;
    className?: string;
}

export default function HeaderLogo({ href = '/', className = 'h-10 w-auto md:h-12' }: HeaderLogoProps) {
    const { appData } = usePage<HeaderLogoPageProps>().props;

    return (
        <div className="flex items-center gap-2">
            <Link href={href} className="flex items-center">
                <img src={appData.dark_logo} alt="Logo" width={160} height={48} className={className} />
            </Link>
        </div>
    );
}
