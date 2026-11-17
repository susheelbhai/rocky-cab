// Version 1 — Centered Card Profile (view)

import { Link, usePage } from '@inertiajs/react';
import { Camera, Mail, Phone, Calendar, User } from 'lucide-react';

import { Button } from '@/components/ui/button/button';
import ContactChangeConfirm from '@/components/user/contact-change-confirm';
import AppLayout from '@/layouts/user/app-sidebar-layout';
import { type SharedData } from '@/types';

export default function ProfileV1({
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
            <div className="flex min-h-[60vh] items-center justify-center px-4 py-12">
                <div className="w-full max-w-md">
                    <div className="rounded-div border border-border bg-card shadow-sm">
                        <div className="flex flex-col items-center border-b border-border px-6 pb-6 pt-8">
                            <div className="relative">
                                {auth.user.profile_pic ? (
                                    <img
                                        src={auth.user.profile_pic}
                                        alt=""
                                        className="h-24 w-24 rounded-full object-cover ring-4 ring-primary/10"
                                    />
                                ) : (
                                    <div className="flex h-24 w-24 items-center justify-center rounded-full bg-primary/10 ring-4 ring-primary/5">
                                        <User className="h-10 w-10 text-primary" />
                                    </div>
                                )}
                                <div className="absolute -bottom-1 -right-1 flex h-7 w-7 items-center justify-center rounded-full bg-primary shadow-md">
                                    <Camera className="h-3.5 w-3.5 text-primary-foreground" />
                                </div>
                            </div>
                            <h2 className="mt-4 text-xl font-semibold text-foreground">{auth.user.name}</h2>
                            <span className="mt-1 block text-sm text-muted-foreground">{auth.user.email}</span>
                        </div>

                        <div className="px-6 py-5">
                            <div className="space-y-4">
                                <DetailRow icon={<User className="h-4 w-4" />} label="Full Name" value={auth.user.name} />
                                <DetailRow icon={<Mail className="h-4 w-4" />} label="Email" value={auth.user.email} />
                                <DetailRow icon={<Phone className="h-4 w-4" />} label="Phone" value={(auth.user.phone as string) || 'Not added'} />
                                <DetailRow icon={<Calendar className="h-4 w-4" />} label="Member Since" value={(auth.user as { created_date?: string }).created_date || 'N/A'} />
                            </div>

                            <div className="mt-6">
                                <Button href={route('profile.edit')} className="w-full cursor-pointer">
                                    Edit Profile
                                </Button>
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
                                    Click here to resend the verification email.
                                </Link>
                            </p>
                            {status === 'verification-link-sent' && (
                                <p className="mt-2 text-sm font-medium text-success">
                                    A new verification link has been sent to your email address.
                                </p>
                            )}
                        </div>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}

function DetailRow({ icon, label, value }: { icon: React.ReactNode; label: string; value: string }) {
    return (
        <div className="flex items-center gap-3 rounded-div bg-muted/30 px-4 py-3">
            <div className="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                {icon}
            </div>
            <div className="min-w-0 flex-1">
                <span className="block text-xs font-medium uppercase tracking-wide text-muted-foreground">{label}</span>
                <span className="mt-0.5 block truncate text-sm font-medium text-foreground">{value}</span>
            </div>
        </div>
    );
}
