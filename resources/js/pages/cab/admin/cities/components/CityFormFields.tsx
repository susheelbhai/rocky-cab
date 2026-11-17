import { InputDiv } from '@/components/form/container/input-div';
import type { InputDivData } from './types';

export default function CityFormFields({ inputDivData }: { inputDivData: InputDivData }) {
    return (
        <>
            <InputDiv type="text" label="Name" name="name" inputDivData={inputDivData} />
            <InputDiv type="text" label="Slug (optional)" name="slug" inputDivData={inputDivData} />
            <InputDiv type="number" label="Sort Order" name="sort_order" inputDivData={inputDivData} />
            <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
        </>
    );
}
