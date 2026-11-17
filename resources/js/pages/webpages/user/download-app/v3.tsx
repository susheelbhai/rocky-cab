// v3 — per app: split layout, app name in heading, left copy + stacked store buttons, right QRs stacked.
import { usePage } from '@inertiajs/react';
import { Apple, Play } from 'lucide-react';
import AppDownloadQr from '@/components/webpages/app-download-qr';
import { Container } from '@/components/ui/layout/container';
import AppLayout from '@/layouts/user/app-layout';

interface AppItem {
    name: string;
    play_store: string;
    app_store: string;
}

const DownloadAppV3 = () => {
    const apps = usePage().props.apps as AppItem[];

    return (
        <AppLayout title="Download App">
            <Container className="py-12 text-foreground">
                {apps.length === 0 && (
                    <div className="rounded-div border border-border bg-card p-8 text-center text-muted-foreground">
                        App download links are not available yet.
                    </div>
                )}

                <div className="flex flex-col gap-8">
                    {apps.map((app) => (
                        <div
                            key={app.name}
                            className="grid items-center gap-10 rounded-div border border-border bg-card p-8 sm:p-10 md:grid-cols-2"
                        >
                            <div>
                                <div className="text-sm font-semibold uppercase tracking-wide text-primary">Mobile App</div>
                                <h2 className="mt-2 text-2xl font-bold">{apps.length > 1 ? app.name : 'Get the App'}</h2>
                                <div className="mt-3 text-muted-foreground">
                                    Download for a faster experience. Tap a button to install, or scan a QR code with your phone.
                                </div>

                                <div className="mt-6 flex flex-col gap-3 sm:max-w-xs">
                                    {app.play_store && (
                                        <a
                                            href={app.play_store}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="inline-flex cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-5 py-3 font-medium text-primary-foreground hover:bg-primary/90"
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
                                            className="inline-flex cursor-pointer items-center justify-center gap-2 rounded-button border border-border bg-background px-5 py-3 font-medium text-foreground hover:bg-muted"
                                        >
                                            <Apple className="h-5 w-5" />
                                            Download on the App Store
                                        </a>
                                    )}
                                </div>
                            </div>

                            <div className="flex flex-wrap items-start justify-center gap-8 md:justify-end">
                                {app.play_store && <AppDownloadQr value={app.play_store} label="Scan for Android" size={150} />}
                                {app.app_store && <AppDownloadQr value={app.app_store} label="Scan for iOS" size={150} />}
                            </div>
                        </div>
                    ))}
                </div>
            </Container>
        </AppLayout>
    );
};

export default DownloadAppV3;
