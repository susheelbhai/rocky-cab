// v2 — per app: a centered branded card (app name as title), both QRs in a row, store buttons below.
import { usePage } from '@inertiajs/react';
import { Apple, Play, Smartphone } from 'lucide-react';
import AppDownloadQr from '@/components/webpages/app-download-qr';
import { Container } from '@/components/ui/layout/container';
import AppLayout from '@/layouts/user/app-layout';

interface AppItem {
    name: string;
    play_store: string;
    app_store: string;
}

const DownloadAppV2 = () => {
    const apps = usePage().props.apps as AppItem[];

    return (
        <AppLayout title="Download App">
            <Container className="py-12 text-foreground">
                <div className="mx-auto max-w-2xl text-center">
                    <h1 className="text-3xl font-bold">Take Us With You</h1>
                    <div className="mt-3 text-muted-foreground">
                        Scan a QR code to install on your device, or tap a store button.
                    </div>
                </div>

                {apps.length === 0 && (
                    <div className="mx-auto mt-10 max-w-3xl rounded-div border border-border bg-card p-8 text-center text-muted-foreground">
                        App download links are not available yet.
                    </div>
                )}

                <div className="mt-10 flex flex-col items-center gap-8">
                    {apps.map((app) => (
                        <div
                            key={app.name}
                            className="w-full max-w-3xl rounded-div border border-border bg-card p-8 text-center sm:p-10"
                        >
                            {apps.length > 1 && (
                                <>
                                    <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-div bg-primary/10 text-primary">
                                        <Smartphone className="h-6 w-6" />
                                    </div>
                                    <h2 className="mt-4 text-xl font-semibold">{app.name}</h2>
                                </>
                            )}

                            <div className="mt-6 flex flex-wrap items-start justify-center gap-10">
                                {app.play_store && <AppDownloadQr value={app.play_store} label="Android" />}
                                {app.app_store && <AppDownloadQr value={app.app_store} label="iOS" />}
                            </div>

                            <div className="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
                                {app.play_store && (
                                    <a
                                        href={app.play_store}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-5 py-3 font-medium text-primary-foreground hover:bg-primary/90 sm:w-auto"
                                    >
                                        <Play className="h-5 w-5" />
                                        Get it on Google Play
                                    </a>
                                )}
                                {app.app_store && (
                                    <a
                                        href={app.app_store}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-button border border-border bg-background px-5 py-3 font-medium text-foreground hover:bg-muted sm:w-auto"
                                    >
                                        <Apple className="h-5 w-5" />
                                        Download on the App Store
                                    </a>
                                )}
                            </div>
                        </div>
                    ))}
                </div>
            </Container>
        </AppLayout>
    );
};

export default DownloadAppV2;
