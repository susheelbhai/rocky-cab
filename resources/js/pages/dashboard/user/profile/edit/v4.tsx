// Version 4 — Wide Card Profile (edit)

import { Link, usePage } from '@inertiajs/react';

import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import { Button } from '@/components/ui/button/button';
import { Container } from '@/components/ui/layout/container';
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

export default function ProfileEditV4({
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
            <div className="bg-gradient-to-br from-background via-background to-muted/20 py-8 sm:py-12">
                <Container className="max-w-5xl">
                    <div className="mb-8 text-center">
                        <span className="mb-3 inline-flex items-center rounded-full bg-primary/10 px-4 py-1.5 text-xs font-medium uppercase tracking-wide text-primary">
                            Account Settings
                        </span>
                        <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">Edit Profile</h1>
                        <span className="mx-auto mt-2 block max-w-2xl text-sm text-muted-foreground sm:text-base">
                            Update your name, email and other profile details.
                        </span>
                    </div>

                    <div className="overflow-hidden rounded-div bg-card shadow-sm ring-1 ring-border">
                        <FormContainer
                            onSubmit={submit}
                            processing={processing}
                            showButton={false}
                            className="space-y-6 p-6 sm:p-8 lg:p-10"
                        >
                            <div className="grid gap-4 sm:grid-cols-2">
                                <InputDiv type="text" name="name" label="Full Name" inputDivData={inputDivData} />
                                <InputDiv type="email" name="email" label="Email Address" inputDivData={inputDivData} />
                            </div>
                            <InputDiv type="tel" name="phone" label="Phone Number" inputDivData={inputDivData} />
                            <InputDiv type="image" name="profile_pic" label="Profile Picture" inputDivData={inputDivData} maxFileSizeKb={5120} />

                            <div className="flex items-center gap-3 pt-4">
                                <Button type="submit" disabled={processing} className="cursor-pointer rounded-button">
                                    {processing ? 'Saving...' : 'Save Changes'}
                                </Button>
                                <Link
                                    href={route('profile.show')}
                                    className="cursor-pointer rounded-button border border-border bg-card px-4 py-2 text-sm font-medium text-foreground hover:bg-muted"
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
                </Container>
            </div>
        </AppLayout>
    );
}
