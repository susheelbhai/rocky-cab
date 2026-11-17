import { InputDiv } from '@/components/form/container/input-div';
import type { InputDivData, SelectOption } from './types';

export default function VehicleFormFields({
    inputDivData,
    categoryOptions,
}: {
    inputDivData: InputDivData;
    categoryOptions: SelectOption[];
}) {
    return (
        <>
            <InputDiv type="text" label="Name" name="name" inputDivData={inputDivData} />
            <InputDiv type="text" label="Slug (optional)" name="slug" inputDivData={inputDivData} />
            <InputDiv type="select" label="Category" name="category" inputDivData={inputDivData} options={categoryOptions} />
            <InputDiv type="number" label="Seats" name="seats" inputDivData={inputDivData} />
            <InputDiv type="number" label="Luggage Capacity" name="luggage_capacity" inputDivData={inputDivData} />
            <InputDiv type="switch" label="Air Conditioned" name="has_ac" inputDivData={inputDivData} />
            <InputDiv type="number" label="Rate per km (₹)" name="rate_per_km" inputDivData={inputDivData} />
            <InputDiv type="tags" label="Features" name="features" inputDivData={inputDivData} placeholder="Add a feature and press Enter" />
            <InputDiv type="tags" label="Inclusions" name="inclusions" inputDivData={inputDivData} placeholder="Add an inclusion and press Enter" />
            <InputDiv type="tags" label="Exclusions" name="exclusions" inputDivData={inputDivData} placeholder="Add an exclusion and press Enter" />
            <InputDiv type="textarea" label="Description" name="description" inputDivData={inputDivData} />
            <InputDiv type="image" label="Image" name="image" inputDivData={inputDivData} />
            <InputDiv type="images" label="Gallery" name="gallery" inputDivData={inputDivData} />
            <InputDiv type="switch" label="Featured" name="is_featured" inputDivData={inputDivData} />
            <InputDiv type="number" label="Sort Order" name="sort_order" inputDivData={inputDivData} />
            <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
        </>
    );
}
