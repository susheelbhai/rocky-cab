// Version 2 — Split Panel Profile (edit)

import { Link, usePage } from '@inertiajs/react';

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

export default function ProfileEditV2({
    pendingContactChanges = {},
}: {
    pendingContactChanges?: { email?: string; phone?: string };
}) {
    const page = usePage<SharedData>();
    const { auth } = page.props;
    const profilePicUrl = currentProfilePicUrl(auth.user);

    const initialValues: FormType = {
        name: auth.user.name,
        email: auth.user.email,
        phone: (auth.user.phone as string | null | undefined) ?? '',
        profile_pic: profilePicUrl,
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('profile.update'),
        initialValues,
        method: 'PATCH',
    });

    return (
        <AppLayout title="Edit Profile">
            <div className="mx-auto w-full max-w-5xl px-4 py-10">
                <FormContainer onSubmit={submit} processing={processing} showButton={false} className="grid grid-cols-1 gap-6 md:grid-cols-12">
                    <div className="md:col-span-4">
                        <div className="rounded-div border border-border bg-card p-6">
                            <div className="flex flex-col items-center text-center">
                                <InputDiv
                                    type="image"
                                    name="profile_pic"
                                    label="Profile Picture"
                                    inputDivData={inputDivData}
                                    widthMultiplier={1}
                                    heightMultiplier={0.42}
                                    maxFileSizeKb={5120}
                                />
                                <h2 className="mt-4 text-lg font-semibold text-foreground">{auth.user.name}</h2>
                                <span className="mt-1 block text-sm text-muted-foreground">{auth.user.email}</span>
                            </div>

                            <div className="mt-6 border-t border-border pt-5">
                                <Link
                                    href={route('profile.show')}
                                    className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-button border border-border bg-card px-4 py-2.5 text-sm font-medium text-foreground transition-colors hover:bg-muted"
                                >
                                    Cancel Editing
                                </Link>
                            </div>
                        </div>
                    </div>

                    <div className="md:col-span-8">
                        <div className="rounded-div border border-border bg-card p-6">
                            <h3 className="mb-5 text-base font-semibold text-foreground">Edit Profile</h3>
                            <div className="space-y-5">
                                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <InputDiv type="text" name="name" label="Full Name" inputDivData={inputDivData} />
                                    <InputDiv type="email" name="email" label="Email" inputDivData={inputDivData} />
                                    <InputDiv type="tel" name="phone" label="Phone" inputDivData={inputDivData} />
                                </div>

                                <div className="flex gap-3 pt-2">
                                    <Button type="submit" disabled={processing} className="cursor-pointer">
                                        Save Changes
                                    </Button>
                                    <Link
                                        href={route('profile.show')}
                                        className="cursor-pointer rounded-button border border-border bg-card px-4 py-2 text-sm font-medium text-foreground transition-colors hover:bg-muted"
                                    >
                                        Cancel
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <ContactChangeConfirm
                            pending={pendingContactChanges}
                            confirmUrl={route('profile.confirm-contact-change')}
                            cancelUrl={route('profile.cancel-contact-change')}
                            resendUrl={route('profile.resend-contact-change')}
                        />
                    </div>
                </FormContainer>
            </div>
        </AppLayout>
    );
}
