import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import type { SharedData } from '@/types';
import PurposesRepeater from './components/PurposesRepeater';
import { type DpdpConsentForm, type DpdpPurpose } from './components/types';

export default function DpdpConsentSettings() {
    const data = ((usePage<SharedData>().props as SharedData & { data: DpdpConsentForm })?.data) || {} as DpdpConsentForm;
    const initialValues: DpdpConsentForm = {
        is_active: data.is_active ? 1 : 0,
        title: data.title || '',
        description: data.description || '',
        data_fiduciary_name: data.data_fiduciary_name || '',
        grievance_email: data.grievance_email || '',
        accept_label: data.accept_label || '',
        reject_label: data.reject_label || '',
        manage_label: data.manage_label || '',
        save_label: data.save_label || '',
        privacy_url: data.privacy_url || '',
        cookie_expiry_days: data.cookie_expiry_days || 365,
        purposes: Array.isArray(data.purposes) ? data.purposes : [],
    };

    const { submit, inputDivData, processing, data: formData, setData } = useFormHandler<DpdpConsentForm>({
        url: route('admin.pages.updateDpdpPage'),
        initialValues,
        method: 'PATCH',
    });

    return (
        <AppLayout>
            <Head title="DPDP Consent" />
            <FormContainer onSubmit={submit} processing={processing}>
                <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
                <InputDiv type="text" label="Title" name="title" inputDivData={inputDivData} />
                <InputDiv type="textarea" label="Notice" name="description" inputDivData={inputDivData} />
                <InputDiv type="text" label="Data fiduciary name" name="data_fiduciary_name" inputDivData={inputDivData} />
                <InputDiv type="email" label="Grievance email" name="grievance_email" inputDivData={inputDivData} />
                <InputDiv type="text" label="Accept label" name="accept_label" inputDivData={inputDivData} />
                <InputDiv type="text" label="Reject optional label" name="reject_label" inputDivData={inputDivData} />
                <InputDiv type="text" label="Manage label" name="manage_label" inputDivData={inputDivData} />
                <InputDiv type="text" label="Save label" name="save_label" inputDivData={inputDivData} />
                <InputDiv type="text" label="Privacy policy URL" name="privacy_url" inputDivData={inputDivData} />
                <InputDiv type="number" label="Cookie expiry (days)" name="cookie_expiry_days" inputDivData={inputDivData} />
                <PurposesRepeater
                    purposes={formData.purposes}
                    onChange={(purposes: DpdpPurpose[]) => setData('purposes', purposes)}
                />
            </FormContainer>
        </AppLayout>
    );
}
