import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type SharedData } from '@/types';
import type { SelectOption, VehicleEditData, VehicleForm } from './components/types';
import VehicleFormFields from './components/VehicleFormFields';

type PageProps = SharedData & {
    data: VehicleEditData;
    categoryOptions: SelectOption[];
};

export default function Edit() {
    const { data: vehicle, categoryOptions } = usePage<PageProps>().props;

    const initialValues: VehicleForm = {
        name: vehicle.name || '',
        slug: vehicle.slug || '',
        category: vehicle.category || '',
        seats: vehicle.seats ?? '',
        luggage_capacity: vehicle.luggage_capacity ?? 0,
        has_ac: vehicle.has_ac ?? 1,
        rate_per_km: vehicle.rate_per_km ?? '',
        features: vehicle.features ?? [],
        inclusions: vehicle.inclusions ?? [],
        exclusions: vehicle.exclusions ?? [],
        description: vehicle.description || '',
        image: vehicle.image || '',
        gallery: vehicle.gallery_images ?? [],
        is_featured: vehicle.is_featured ?? 0,
        sort_order: vehicle.sort_order ?? 0,
        is_active: vehicle.is_active ?? 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<VehicleForm>({
        url: route('admin.cab.vehicles.update', vehicle.id),
        initialValues,
        method: 'PUT',
    });

    return (
        <AppLayout>
            <Head title="Edit Vehicle" />
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Update Vehicle">
                <VehicleFormFields inputDivData={inputDivData} categoryOptions={categoryOptions} />
            </FormContainer>
        </AppLayout>
    );
}
