import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import { useFormHandler } from '@/lib/use-form-handler';
import type { BookingFormType, BookingPayload } from './types';

export default function BookingForm({ booking }: { booking: BookingPayload }) {
    const { defaults, pickupSource, dropSource, vehicleSource, tripTypeOptions } = booking;

    const initialValues: BookingFormType = {
        name: '',
        phone: '',
        pickup_city_id: String(defaults?.pickup_city_id ?? ''),
        drop_city_id: String(defaults?.drop_city_id ?? ''),
        travel_date: '',
        travel_time: '',
        trip_type: String(defaults?.trip_type ?? ''),
        vehicle_id: String(defaults?.vehicle_id ?? ''),
        cab_route_id: String(defaults?.cab_route_id ?? ''),
    };

    const { submit, inputDivData, processing } = useFormHandler<BookingFormType>({
        url: route('cab.booking.store'),
        initialValues,
        method: 'POST',
    });

    return (
        <FormContainer onSubmit={submit} processing={processing} buttonLabel="Book Now">
            <InputDiv type="hidden" name="cab_route_id" inputDivData={inputDivData} />
            <div className="grid gap-6 md:grid-cols-2">
                <InputDiv type="text" label="Name" name="name" inputDivData={inputDivData} />
                <InputDiv type="tel" label="Phone" name="phone" inputDivData={inputDivData} />
            </div>
            <div className="grid gap-6 md:grid-cols-2">
                <InputDiv type="select-source" label="Pickup City" name="pickup_city_id" inputDivData={inputDivData} source={pickupSource} />
                <InputDiv type="select-source" label="Drop City" name="drop_city_id" inputDivData={inputDivData} source={dropSource} />
            </div>
            <div className="grid gap-6 md:grid-cols-2">
                <InputDiv type="date-picker" label="Travel Date" name="travel_date" inputDivData={inputDivData} />
                <InputDiv type="time-picker" label="Travel Time" name="travel_time" inputDivData={inputDivData} />
            </div>
            <div className="grid gap-6 md:grid-cols-2">
                <InputDiv type="select" label="Trip Type" name="trip_type" inputDivData={inputDivData} options={tripTypeOptions} />
                <InputDiv type="select-source" label="Vehicle" name="vehicle_id" inputDivData={inputDivData} source={vehicleSource} />
            </div>
        </FormContainer>
    );
}
