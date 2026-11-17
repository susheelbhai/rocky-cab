import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type SharedData } from '@/types';
import CityFormFields from './components/CityFormFields';
import type { CityForm } from './components/types';

interface PageProps extends SharedData {
    data: CityForm & { id: number };
}

export default function Edit() {
    const city = usePage<PageProps>().props.data;

    const initialValues: CityForm = {
        name: city.name || '',
        slug: city.slug || '',
        sort_order: city.sort_order ?? 0,
        is_active: city.is_active ?? 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<CityForm>({
        url: route('admin.cab.cities.update', city.id),
        initialValues,
        method: 'PUT',
    });

    return (
        <AppLayout>
            <Head title="Edit City" />
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Update City">
                <CityFormFields inputDivData={inputDivData} />
            </FormContainer>
        </AppLayout>
    );
}
