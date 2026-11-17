import { Head } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import CityFormFields from './components/CityFormFields';
import type { CityForm } from './components/types';

export default function Create() {
    const initialValues: CityForm = { name: '', slug: '', sort_order: 0, is_active: 1 };

    const { submit, inputDivData, processing } = useFormHandler<CityForm>({
        url: route('admin.cab.cities.store'),
        initialValues,
        method: 'POST',
    });

    return (
        <AppLayout>
            <Head title="Create City" />
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Create City">
                <CityFormFields inputDivData={inputDivData} />
            </FormContainer>
        </AppLayout>
    );
}
