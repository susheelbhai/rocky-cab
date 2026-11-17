import { Link } from '@inertiajs/react';
import { type PropsWithChildren } from 'react';
import AppLogoIcon from '@/components/layout/app-logo-icon';
import FlashMessageHandler from '@/components/ui/feedback/FlashMessageHandler';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/layout/card';

export default function AuthCardLayout({
    children,
    title,
    description,
}: PropsWithChildren<{
    name?: string;
    title?: string;
    description?: string;
}>) {
    return (
        <div className="relative flex min-h-svh flex-col items-center justify-center bg-background2 p-6 md:p-10">
            <div className="pointer-events-none absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-accent/5" />
            <FlashMessageHandler />

            <div className="relative flex w-full max-w-md flex-col">
                <Card className="rounded-div border-border shadow-lg">
                    <CardHeader className="px-8 pt-8 pb-0 text-center">
                        <Link
                            href={route('home')}
                            className="mx-auto mb-4 flex cursor-pointer items-center justify-center"
                        >
                            <AppLogoIcon className="h-10 w-auto" />
                        </Link>
                        <CardTitle className="text-2xl font-semibold tracking-tight">{title}</CardTitle>
                        <CardDescription className="mx-auto mt-2 max-w-sm text-base leading-relaxed">
                            {description}
                        </CardDescription>
                    </CardHeader>
                    <CardContent className="px-8 py-8">{children}</CardContent>
                </Card>
            </div>
        </div>
    );
}
