import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type SharedData } from '@/types';
import RouteFormFields from './components/RouteFormFields';
import type { CitySources, RouteForm } from './components/types';

type PageProps = SharedData & CitySources;

export default function Create() {
    const { pickupCitySource, dropCitySource } = usePage<PageProps>().props;

    const initialValues: RouteForm = {
        pickup_city_id: '',
        drop_city_id: '',
        slug: '',
        distance_km: '',
        duration_minutes: '',
        starting_fare: '',
        description: '',
        travel_tips: '',
        sort_order: 0,
        is_featured: 0,
        is_active: 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<RouteForm>({
        url: route('admin.cab.routes.store'),
        initialValues,
        method: 'POST',
    });

    return (
        <AppLayout>
            <Head title="Create Route" />
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Create Route">
                <RouteFormFields
                    inputDivData={inputDivData}
                    pickupCitySource={pickupCitySource}
                    dropCitySource={dropCitySource}
                />
            </FormContainer>
        </AppLayout>
    );
}
