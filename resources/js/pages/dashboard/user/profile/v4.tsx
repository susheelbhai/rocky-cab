// Version 4 — Wide Card Profile (view)

import { Link, usePage } from '@inertiajs/react';

import { Button } from '@/components/ui/button/button';
import { Container } from '@/components/ui/layout/container';
import ContactChangeConfirm from '@/components/user/contact-change-confirm';
import AppLayout from '@/layouts/user/app-sidebar-layout';
import { type SharedData } from '@/types';

export default function ProfileV4({
    mustVerifyEmail,
    status,
    pendingContactChanges = {},
}: {
    mustVerifyEmail: boolean;
    status?: string;
    pendingContactChanges?: { email?: string; phone?: string };
}) {
    const page = usePage<SharedData>();
    const { auth } = page.props;
    const isVerified = Boolean(auth.user.email_verified_at);
    const phoneDisplay = (auth.user.phone as string) || '';

    return (
        <AppLayout title="Profile">
            <div className="bg-gradient-to-br from-background via-background to-muted/20 py-8 sm:py-12">
                <Container className="max-w-5xl">
                    <div className="mb-8 text-center">
                        <span className="mb-3 inline-flex items-center rounded-full bg-primary/10 px-4 py-1.5 text-xs font-medium uppercase tracking-wide text-primary">
                            Account Settings
                        </span>
                        <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">Your Profile</h1>
                        <span className="mx-auto mt-2 block max-w-2xl text-sm text-muted-foreground sm:text-base">
                            View your profile details. Click edit to make changes.
                        </span>
                    </div>

                    <div className="overflow-hidden rounded-div bg-card shadow-sm ring-1 ring-border">
                        <div className="p-6 sm:p-8 lg:p-10">
                            <div className="grid grid-cols-1 gap-8 lg:grid-cols-3">
                                <div className="flex flex-col items-center space-y-4 lg:col-span-1">
                                    {auth.user.profile_pic ? (
                                        <img
                                            src={auth.user.profile_pic}
                                            className="h-32 w-32 rounded-full object-cover ring-4 ring-primary/10"
                                            alt=""
                                        />
                                    ) : (
                                        <div className="flex h-32 w-32 items-center justify-center rounded-full bg-gradient-to-br from-primary/20 to-primary/5 ring-4 ring-primary/10">
                                            <span className="text-4xl font-bold text-primary">
                                                {auth.user.name.charAt(0).toUpperCase()}
                                            </span>
                                        </div>
                                    )}
                                    <div className="text-center">
                                        <h2 className="text-xl font-semibold">{auth.user.name}</h2>
                                        <span className="block text-sm text-muted-foreground">{auth.user.email}</span>
                                    </div>
                                </div>

                                <div className="space-y-6 lg:col-span-2">
                                    <div className="grid gap-6 sm:grid-cols-2">
                                        <div className="rounded-div bg-muted/50 p-4 transition-colors hover:bg-muted/70">
                                            <span className="mb-2 block text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                                                Full Name
                                            </span>
                                            <span className="block text-base font-medium text-foreground">{auth.user.name}</span>
                                        </div>

                                        <div className="rounded-div bg-muted/50 p-4 transition-colors hover:bg-muted/70">
                                            <span className="mb-2 block text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                                                Email Address
                                            </span>
                                            <span className="block break-all text-base font-medium text-foreground">
                                                {auth.user.email}
                                            </span>
                                        </div>

                                        <div className="rounded-div bg-muted/50 p-4 transition-colors hover:bg-muted/70">
                                            <span className="mb-2 block text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                                                Phone Number
                                            </span>
                                            <span className="block text-base font-medium text-foreground">
                                                {phoneDisplay || (
                                                    <span className="text-muted-foreground">Not added</span>
                                                )}
                                            </span>
                                        </div>

                                        <div className="rounded-div bg-muted/50 p-4 transition-colors hover:bg-muted/70">
                                            <span className="mb-2 block text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                                                Account Status
                                            </span>
                                            <div className="flex items-center gap-2">
                                                <span
                                                    className={`inline-block h-2 w-2 rounded-full ${isVerified ? 'bg-success' : 'bg-warning'}`}
                                                />
                                                <span className="text-base font-medium text-foreground">
                                                    {isVerified ? 'Verified' : 'Unverified'}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div className="flex items-center gap-3 pt-4">
                                        <Button href={route('profile.edit')} className="cursor-pointer rounded-button">
                                            Edit Profile
                                        </Button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <ContactChangeConfirm
                        pending={pendingContactChanges}
                        confirmUrl={route('profile.confirm-contact-change')}
                        cancelUrl={route('profile.cancel-contact-change')}
                        resendUrl={route('profile.resend-contact-change')}
                    />

                    {mustVerifyEmail && auth.user.email_verified_at === null && (
                        <div className="mt-6 rounded-div border border-warning/30 bg-warning/10 p-4">
                            <span className="block text-sm font-medium text-warning">
                                Your email address is unverified.{' '}
                                <Link
                                    href={route('verification.send')}
                                    method="post"
                                    as="button"
                                    className="cursor-pointer font-semibold underline underline-offset-2"
                                >
                                    Click here to resend the verification email.
                                </Link>
                            </span>
                            {status === 'verification-link-sent' && (
                                <span className="mt-2 block text-sm font-medium text-success">
                                    A new verification link has been sent to your email address.
                                </span>
                            )}
                        </div>
                    )}
                </Container>
            </div>
        </AppLayout>
    );
}
