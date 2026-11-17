import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type SharedData } from '@/types';
import type { SelectOption, VehicleForm } from './components/types';
import VehicleFormFields from './components/VehicleFormFields';

type PageProps = SharedData & { categoryOptions: SelectOption[] };

export default function Create() {
    const { categoryOptions } = usePage<PageProps>().props;

    const initialValues: VehicleForm = {
        name: '',
        slug: '',
        category: '',
        seats: '',
        luggage_capacity: 0,
        has_ac: 1,
        rate_per_km: '',
        features: [],
        inclusions: [],
        exclusions: [],
        description: '',
        image: '',
        gallery: [],
        is_featured: 0,
        sort_order: 0,
        is_active: 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<VehicleForm>({
        url: route('admin.cab.vehicles.store'),
        initialValues,
        method: 'POST',
    });

    return (
        <AppLayout>
            <Head title="Create Vehicle" />
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Create Vehicle">
                <VehicleFormFields inputDivData={inputDivData} categoryOptions={categoryOptions} />
            </FormContainer>
        </AppLayout>
    );
}
