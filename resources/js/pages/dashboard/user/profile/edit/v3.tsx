// Version 3 — Hero Profile (edit)

import { Link, usePage } from '@inertiajs/react';
import { User } from 'lucide-react';

import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import { Button } from '@/components/ui/button/button';
import ContactChangeConfirm from '@/components/user/contact-change-confirm';
import AppLayout from '@/layouts/user/app-sidebar-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type SharedData } from '@/types';

type FormType = {
    name: string;
    email: string;
    phone?: string;
    profile_pic: string | File;
};

function currentProfilePicUrl(user: SharedData['auth']['user']): string {
    const pic = typeof user.profile_pic === 'string' ? user.profile_pic : '';

    if (pic === '' || pic.includes('avatar.svg')) {
        return '';
    }

    return pic;
}

export default function ProfileEditV3({
    pendingContactChanges = {},
}: {
    pendingContactChanges?: { email?: string; phone?: string };
}) {
    const page = usePage<SharedData>();
    const { auth } = page.props;

    const initialValues: FormType = {
        name: auth.user.name,
        email: auth.user.email,
        phone: (auth.user.phone as string | null | undefined) ?? '',
        profile_pic: currentProfilePicUrl(auth.user),
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('profile.update'),
        initialValues,
        method: 'PATCH',
    });

    return (
        <AppLayout title="Edit Profile">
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
                            </div>

                            <div className="mt-3 text-center md:mb-2 md:mt-0 md:text-left">
                                <h1 className="text-xl font-bold text-foreground md:text-2xl">Edit Profile</h1>
                                <span className="mt-0.5 block text-sm text-muted-foreground">Update your personal information</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="mx-auto max-w-4xl px-4 pb-12 pt-24 md:pt-20">
                    <div className="rounded-div border border-border bg-card p-6 md:p-8">
                        <div className="mb-6 flex items-center justify-between">
                            <div>
                                <h3 className="text-lg font-semibold text-foreground">Edit Profile</h3>
                                <span className="mt-1 block text-sm text-muted-foreground">Update your personal information</span>
                            </div>
                            <Link
                                href={route('profile.show')}
                                className="cursor-pointer rounded-button border border-border px-3 py-1.5 text-xs font-medium text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                            >
                                Cancel
                            </Link>
                        </div>

                        <FormContainer onSubmit={submit} processing={processing} showButton={false} className="space-y-5">
                            <div className="grid grid-cols-1 gap-5 md:grid-cols-2">
                                <div className="grid content-start gap-5">
                                    <InputDiv type="text" name="name" label="Full Name" inputDivData={inputDivData} />
                                    <InputDiv type="email" name="email" label="Email Address" inputDivData={inputDivData} />
                                    <InputDiv type="tel" name="phone" label="Phone Number" inputDivData={inputDivData} />
                                </div>
                                <InputDiv type="image" name="profile_pic" label="Profile Picture" inputDivData={inputDivData} maxFileSizeKb={5120} />
                            </div>

                            <div className="flex gap-3 border-t border-border pt-5">
                                <Button type="submit" disabled={processing} className="cursor-pointer">
                                    Save Changes
                                </Button>
                                <Link
                                    href={route('profile.show')}
                                    className="cursor-pointer rounded-button border border-border bg-card px-4 py-2.5 text-sm font-medium text-foreground transition-colors hover:bg-muted"
                                >
                                    Discard
                                </Link>
                            </div>
                        </FormContainer>
                    </div>

                    <ContactChangeConfirm
                        pending={pendingContactChanges}
                        confirmUrl={route('profile.confirm-contact-change')}
                        cancelUrl={route('profile.cancel-contact-change')}
                        resendUrl={route('profile.resend-contact-change')}
                    />
                </div>
            </div>
        </AppLayout>
    );
}
