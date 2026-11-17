import { Head } from '@inertiajs/react';

import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import HeadingSmall from '@/components/ui/typography/heading-small';
import AppLayout from '@/layouts/partner/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type BreadcrumbItem } from '@/types';
import SettingsLayout from '../../../themes/admin_default/settings/layout';
import { sidebarNavItems } from './data';

type FormType = {
    current_password: string;
    password: string;
    password_confirmation: string;
};

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Password settings',
        href: '/settings/password',
    },
];

export default function Password() {
    const initialValues: FormType = {
        current_password: '',
        password: '',
        password_confirmation: '',
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('partner.password.update'),
        initialValues,
        method: 'PUT',
    });

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Password settings" />
            <SettingsLayout sidebarNavItems={sidebarNavItems}>
                <div className="space-y-6">
                    <HeadingSmall
                        title="Update password"
                        description="Ensure your account is using a long, random password to stay secure"
                    />

                    <FormContainer
                        onSubmit={submit}
                        processing={processing}
                        buttonLabel="Save password"
                        className="space-y-6"
                    >
                        <InputDiv
                            type="password"
                            label="Current password"
                            name="current_password"
                            inputDivData={inputDivData}
                            required
                            autoComplete="current-password"
                            placeholder="Current password"
                        />
                        <InputDiv
                            type="password"
                            label="New password"
                            name="password"
                            inputDivData={inputDivData}
                            required
                            autoComplete="new-password"
                            placeholder="New password"
                        />
                        <InputDiv
                            type="password"
                            label="Confirm password"
                            name="password_confirmation"
                            inputDivData={inputDivData}
                            required
                            autoComplete="new-password"
                            placeholder="Confirm password"
                        />
                    </FormContainer>
                </div>
            </SettingsLayout>
        </AppLayout>
    );
}
