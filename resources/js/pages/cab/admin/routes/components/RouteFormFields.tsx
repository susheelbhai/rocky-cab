import { InputDiv } from '@/components/form/container/input-div';
import type { CitySources, InputDivData } from './types';

export default function RouteFormFields({
    inputDivData,
    pickupCitySource,
    dropCitySource,
}: { inputDivData: InputDivData } & CitySources) {
    return (
        <>
            <InputDiv
                type="select-source"
                label="Pickup City"
                name="pickup_city_id"
                inputDivData={inputDivData}
                source={pickupCitySource}
                placeholder="Search pickup city…"
            />
            <InputDiv
                type="select-source"
                label="Drop City"
                name="drop_city_id"
                inputDivData={inputDivData}
                source={dropCitySource}
                placeholder="Search drop city…"
            />
            <InputDiv type="text" label="Slug (optional)" name="slug" inputDivData={inputDivData} />
            <InputDiv type="number" label="Distance (km)" name="distance_km" inputDivData={inputDivData} />
            <InputDiv type="number" label="Duration (minutes)" name="duration_minutes" inputDivData={inputDivData} />
            <InputDiv type="number" label="Starting Fare (₹)" name="starting_fare" inputDivData={inputDivData} />
            <InputDiv type="textarea" label="Description" name="description" inputDivData={inputDivData} />
            <InputDiv type="textarea" label="Travel Tips" name="travel_tips" inputDivData={inputDivData} />
            <InputDiv type="switch" label="Featured" name="is_featured" inputDivData={inputDivData} />
            <InputDiv type="number" label="Sort Order" name="sort_order" inputDivData={inputDivData} />
            <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
        </>
    );
}
