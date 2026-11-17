import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type SharedData } from '@/types';
import FareMatrixSection from './components/FareMatrixSection';
import RouteFormFields from './components/RouteFormFields';
import type { CitySources, FareRow, RouteEditData, RouteForm } from './components/types';

type PageProps = SharedData &
    CitySources & {
        data: RouteEditData;
        fares: FareRow[];
    };

export default function Edit() {
    const { data: route_, fares, pickupCitySource, dropCitySource } = usePage<PageProps>().props;

    const initialValues: RouteForm = {
        pickup_city_id: route_.pickup_city_id ? String(route_.pickup_city_id) : '',
        drop_city_id: route_.drop_city_id ? String(route_.drop_city_id) : '',
        slug: route_.slug || '',
        distance_km: route_.distance_km ?? '',
        duration_minutes: route_.duration_minutes ?? '',
        starting_fare: route_.starting_fare ?? '',
        description: route_.description || '',
        travel_tips: route_.travel_tips || '',
        sort_order: route_.sort_order ?? 0,
        is_featured: route_.is_featured ?? 0,
        is_active: route_.is_active ?? 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<RouteForm>({
        url: route('admin.cab.routes.update', route_.id),
        initialValues,
        method: 'PUT',
    });

    return (
        <AppLayout>
            <Head title="Edit Route" />
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Update Route">
                <RouteFormFields
                    inputDivData={inputDivData}
                    pickupCitySource={pickupCitySource}
                    dropCitySource={dropCitySource}
                />
            </FormContainer>
            <FareMatrixSection routeId={route_.id} fares={fares} />
        </AppLayout>
    );
}
