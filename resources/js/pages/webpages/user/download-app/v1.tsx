// v1 — per app: a titled section, then two side-by-side cards (QR above a full-width store button).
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

const DownloadAppV1 = () => {
    const apps = usePage().props.apps as AppItem[];

    return (
        <AppLayout title="Download App">
            <Container className="py-12 text-foreground">
                <div className="mx-auto max-w-2xl text-center">
                    <h1 className="text-3xl font-bold">Get the App</h1>
                    <div className="mt-3 text-muted-foreground">
                        Scan a QR code with your phone camera or tap a button below to download.
                    </div>
                </div>

                {apps.length === 0 && (
                    <div className="mt-10 rounded-div border border-border bg-card p-8 text-center text-muted-foreground">
                        App download links are not available yet.
                    </div>
                )}

                {apps.map((app) => (
                    <section key={app.name} className="mt-12">
                        {apps.length > 1 && <h2 className="text-center text-xl font-semibold">{app.name}</h2>}
                        <div className="mx-auto mt-6 grid max-w-3xl gap-8 sm:grid-cols-2">
                            {app.play_store && (
                                <div className="flex flex-col items-center gap-6 rounded-div border border-border bg-card p-6">
                                    <AppDownloadQr value={app.play_store} label="Scan for Android" />
                                    <a
                                        href={app.play_store}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-3 font-medium text-primary-foreground hover:bg-primary/90"
                                    >
                                        <Play className="h-5 w-5" />
                                        Get it on Google Play
                                    </a>
                                </div>
                            )}

                            {app.app_store && (
                                <div className="flex flex-col items-center gap-6 rounded-div border border-border bg-card p-6">
                                    <AppDownloadQr value={app.app_store} label="Scan for iOS" />
                                    <a
                                        href={app.app_store}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-3 font-medium text-primary-foreground hover:bg-primary/90"
                                    >
                                        <Apple className="h-5 w-5" />
                                        Download on the App Store
                                    </a>
                                </div>
                            )}
                        </div>
                    </section>
                ))}
            </Container>
        </AppLayout>
    );
};

export default DownloadAppV1;
