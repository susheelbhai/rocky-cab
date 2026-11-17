// Version 2 — Split Panel Profile (view)

import { Link, usePage } from '@inertiajs/react';
import { Calendar, Edit3, Mail, Phone, Shield, User } from 'lucide-react';

import ContactChangeConfirm from '@/components/user/contact-change-confirm';
import AppLayout from '@/layouts/user/app-sidebar-layout';
import { type SharedData } from '@/types';

function currentProfilePicUrl(user: SharedData['auth']['user']): string {
    const pic = typeof user.profile_pic === 'string' ? user.profile_pic : '';

    if (pic === '' || pic.includes('avatar.svg')) {
        return '';
    }

    return pic;
}

export default function ProfileV2({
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
    const profilePicUrl = currentProfilePicUrl(auth.user);

    return (
        <AppLayout title="Profile">
            <div className="mx-auto w-full max-w-5xl px-4 py-10">
                <div className="grid grid-cols-1 gap-6 md:grid-cols-12">
                    <div className="md:col-span-4">
                        <div className="rounded-div border border-border bg-card p-6">
                            <div className="flex flex-col items-center text-center">
                                {profilePicUrl ? (
                                    <img
                                        src={profilePicUrl}
                                        alt=""
                                        className="h-28 w-28 rounded-full object-cover ring-4 ring-primary/10"
                                    />
                                ) : (
                                    <div className="flex h-28 w-28 items-center justify-center rounded-full bg-primary/10 ring-4 ring-primary/5">
                                        <User className="h-12 w-12 text-primary" />
                                    </div>
                                )}
                                <h2 className="mt-4 text-lg font-semibold text-foreground">{auth.user.name}</h2>
                                <span className="mt-1 block text-sm text-muted-foreground">{auth.user.email}</span>

                                <div className="mt-3">
                                    {auth.user.email_verified_at ? (
                                        <span className="inline-flex items-center gap-1.5 rounded-full bg-success/10 px-3 py-1 text-xs font-medium text-success">
                                            <Shield className="h-3 w-3" />
                                            Verified
                                        </span>
                                    ) : (
                                        <span className="inline-flex items-center gap-1.5 rounded-full bg-warning/10 px-3 py-1 text-xs font-medium text-warning">
                                            <Shield className="h-3 w-3" />
                                            Unverified
                                        </span>
                                    )}
                                </div>
                            </div>

                            <div className="mt-6 border-t border-border pt-5">
                                <Link
                                    href={route('profile.edit')}
                                    className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
                                >
                                    <Edit3 className="h-4 w-4" />
                                    Edit Profile
                                </Link>
                            </div>
                        </div>
                    </div>

                    <div className="md:col-span-8">
                        <div className="space-y-4">
                            <div className="rounded-div border border-border bg-card p-6">
                                <h3 className="mb-5 text-base font-semibold text-foreground">Personal Information</h3>
                                <div className="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                    <InfoCard icon={<User className="h-4 w-4" />} label="Full Name" value={auth.user.name} />
                                    <InfoCard icon={<Mail className="h-4 w-4" />} label="Email Address" value={auth.user.email} />
                                    <InfoCard icon={<Phone className="h-4 w-4" />} label="Phone Number" value={(auth.user.phone as string) || 'Not added'} />
                                    <InfoCard icon={<Calendar className="h-4 w-4" />} label="Member Since" value={(auth.user as { created_date?: string }).created_date || 'N/A'} />
                                </div>
                            </div>

                            <div className="rounded-div border border-border bg-card p-6">
                                <h3 className="mb-4 text-base font-semibold text-foreground">Account Security</h3>
                                <div className="flex items-center justify-between rounded-div bg-muted/30 px-4 py-3">
                                    <div className="flex items-center gap-3">
                                        <div className="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10">
                                            <Shield className="h-4 w-4 text-primary" />
                                        </div>
                                        <div>
                                            <span className="block text-sm font-medium text-foreground">Email Verification</span>
                                            <span className="block text-xs text-muted-foreground">
                                                {auth.user.email_verified_at ? 'Your email is verified' : 'Your email is not verified'}
                                            </span>
                                        </div>
                                    </div>
                                    {mustVerifyEmail && !auth.user.email_verified_at && (
                                        <Link
                                            href={route('verification.send')}
                                            method="post"
                                            as="button"
                                            className="cursor-pointer rounded-button bg-warning/10 px-3 py-1.5 text-xs font-medium text-warning transition-colors hover:bg-warning/20"
                                        >
                                            Verify Now
                                        </Link>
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
                            <div className="mt-4 rounded-div border border-warning/30 bg-warning/5 p-4">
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
            </div>
        </AppLayout>
    );
}

function InfoCard({ icon, label, value }: { icon: React.ReactNode; label: string; value: string }) {
    return (
        <div className="rounded-div border border-border/50 bg-muted/20 p-4 transition-colors hover:bg-muted/40">
            <div className="flex items-center gap-2 text-primary">
                {icon}
                <span className="text-xs font-medium uppercase tracking-wide text-muted-foreground">{label}</span>
            </div>
            <span className="mt-2 block text-sm font-medium text-foreground">{value}</span>
        </div>
    );
}
