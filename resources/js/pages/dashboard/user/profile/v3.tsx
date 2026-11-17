// Version 3 — Hero Profile (view)

import { Link, usePage } from '@inertiajs/react';
import { Calendar, Edit3, Mail, Phone, User, CheckCircle } from 'lucide-react';

import ContactChangeConfirm from '@/components/user/contact-change-confirm';
import AppLayout from '@/layouts/user/app-sidebar-layout';
import { type SharedData } from '@/types';

export default function ProfileV3({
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

    return (
        <AppLayout title="Profile">
            <div className="w-full">
                <div className="relative">
                    <div className="h-48 w-full bg-gradient-to-br from-primary/80 via-primary/60 to-accent/40 md:h-56" />
                    <div
                        className="absolute inset-0 opacity-10"
                        style={{
                            backgroundImage: 'radial-gradient(circle at 2px 2px, currentColor 1px, transparent 0)',
                            backgroundSize: '32px 32px',
                        }}
                    />

                    <div className="absolute inset-x-0 bottom-0 translate-y-1/2">
                        <div className="mx-auto flex max-w-4xl flex-col items-center px-4 md:flex-row md:items-end md:gap-6">
                            <div className="relative">
                                {auth.user.profile_pic ? (
                                    <img
                                        src={auth.user.profile_pic}
                                        alt=""
                                        className="h-28 w-28 rounded-full border-4 border-card object-cover shadow-lg md:h-32 md:w-32"
                                    />
                                ) : (
                                    <div className="flex h-28 w-28 items-center justify-center rounded-full border-4 border-card bg-primary/10 shadow-lg md:h-32 md:w-32">
                                        <User className="h-12 w-12 text-primary" />
                                    </div>
                                )}
                                {auth.user.email_verified_at && (
                                    <div className="absolute -bottom-1 -right-1 rounded-full bg-card p-0.5">
                                        <CheckCircle className="h-6 w-6 text-success" />
                                    </div>
                                )}
                            </div>

                            <div className="mt-3 text-center md:mb-2 md:mt-0 md:text-left">
                                <h1 className="text-xl font-bold text-foreground md:text-2xl">{auth.user.name}</h1>
                                <span className="mt-0.5 block text-sm text-muted-foreground">{auth.user.email}</span>
                            </div>

                            <div className="hidden md:mb-2 md:ml-auto md:block">
                                <Link
                                    href={route('profile.edit')}
                                    className="flex cursor-pointer items-center gap-2 rounded-button bg-card px-4 py-2 text-sm font-medium text-foreground shadow-sm ring-1 ring-border transition-all hover:bg-muted"
                                >
                                    <Edit3 className="h-4 w-4" />
                                    Edit Profile
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="mx-auto max-w-4xl px-4 pb-12 pt-24 md:pt-20">
                    <div className="mb-6 flex justify-center md:hidden">
                        <Link
                            href={route('profile.edit')}
                            className="flex cursor-pointer items-center gap-2 rounded-button bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
                        >
                            <Edit3 className="h-4 w-4" />
                            Edit Profile
                        </Link>
                    </div>

                    <div className="space-y-6">
                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <StatCard icon={<User className="h-5 w-5" />} label="Full Name" value={auth.user.name} />
                            <StatCard icon={<Mail className="h-5 w-5" />} label="Email" value={auth.user.email} />
                            <StatCard icon={<Phone className="h-5 w-5" />} label="Phone" value={(auth.user.phone as string) || 'Not added'} />
                            <StatCard icon={<Calendar className="h-5 w-5" />} label="Member Since" value={(auth.user as { created_date?: string }).created_date || 'N/A'} />
                        </div>

                        <div className="rounded-div border border-border bg-card p-6">
                            <div className="flex items-center justify-between">
                                <div>
                                    <h3 className="text-base font-semibold text-foreground">Account Status</h3>
                                    <span className="mt-1 block text-sm text-muted-foreground">Your account verification and security details</span>
                                </div>
                                {auth.user.email_verified_at ? (
                                    <span className="inline-flex items-center gap-1.5 rounded-full bg-success/10 px-3 py-1.5 text-xs font-semibold text-success">
                                        <CheckCircle className="h-3.5 w-3.5" />
                                        Verified Account
                                    </span>
                                ) : mustVerifyEmail ? (
                                    <Link
                                        href={route('verification.send')}
                                        method="post"
                                        as="button"
                                        className="inline-flex cursor-pointer items-center gap-1.5 rounded-button bg-warning/10 px-3 py-1.5 text-xs font-semibold text-warning transition-colors hover:bg-warning/20"
                                    >
                                        Verify Email
                                    </Link>
                                ) : (
                                    <span className="inline-flex items-center gap-1.5 rounded-full bg-warning/10 px-3 py-1.5 text-xs font-semibold text-warning">
                                        Unverified
                                    </span>
                                )}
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
                        <div className="mt-6 rounded-div border border-warning/30 bg-warning/5 p-4">
                            <p className="text-sm text-muted-foreground">
                                Your email address is unverified.{' '}
                                <Link
                                    href={route('verification.send')}
                                    method="post"
                                    as="button"
                                    className="cursor-pointer text-primary underline underline-offset-4"
                                >
                                    Resend verification email.
                                </Link>
                            </p>
                            {status === 'verification-link-sent' && (
                                <p className="mt-2 text-sm font-medium text-success">
                                    A new verification link has been sent.
                                </p>
                            )}
                        </div>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}

function StatCard({ icon, label, value }: { icon: React.ReactNode; label: string; value: string }) {
    return (
        <div className="rounded-div border border-border bg-card p-5 transition-all hover:shadow-md">
            <div className="mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                {icon}
            </div>
            <span className="block text-xs font-medium uppercase tracking-wide text-muted-foreground">{label}</span>
            <span className="mt-1 block truncate text-sm font-semibold text-foreground">{value}</span>
        </div>
    );
}
