// Version 1 — Centered Card Profile (edit)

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

export default function ProfileEditV1({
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
            <div className="flex min-h-[60vh] items-center justify-center px-4 py-12">
                <div className="w-full max-w-md">
                    <div className="rounded-div border border-border bg-card shadow-sm">
                        <div className="flex flex-col items-center border-b border-border px-6 pb-6 pt-8">
                            <h2 className="text-xl font-semibold text-foreground">Edit Profile</h2>
                            <span className="mt-1 block text-sm text-muted-foreground">Update your personal information</span>
                        </div>

                        <FormContainer onSubmit={submit} processing={processing} showButton={false} className="space-y-4 px-6 py-5">
                            <InputDiv type="text" name="name" label="Name" inputDivData={inputDivData} />
                            <InputDiv type="email" name="email" label="Email" inputDivData={inputDivData} />
                            <InputDiv type="tel" name="phone" label="Phone" inputDivData={inputDivData} />
                            <InputDiv type="image" name="profile_pic" label="Profile Picture" inputDivData={inputDivData} maxFileSizeKb={5120} />

                            <div className="mt-6 flex gap-3">
                                <Button type="submit" disabled={processing} className="flex-1 cursor-pointer">
                                    Save Changes
                                </Button>
                                <Link
                                    href={route('profile.show')}
                                    className="flex flex-1 cursor-pointer items-center justify-center rounded-button border border-border bg-card px-4 py-2.5 text-sm font-medium text-foreground transition-colors hover:bg-muted"
                                >
                                    Cancel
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
