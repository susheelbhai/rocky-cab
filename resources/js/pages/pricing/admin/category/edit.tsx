import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type SharedData } from '@/types';

type FormType = {
    title: string;
    sort_order: number;
    is_active: number;
};

interface CategoryData {
    id: number;
    title: string;
    sort_order: number;
    is_active: number;
}

export default function Edit() {
    const data = usePage<SharedData>().props.data as CategoryData;

    const initialValues: FormType = {
        title: data.title,
        sort_order: data.sort_order ?? 0,
        is_active: data.is_active ?? 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.pricing-category.update', data.id),
        initialValues,
        method: 'PATCH',
    });

    return (
        <AppLayout>
            <Head title="Edit Pricing Category" />
            <FormContainer onSubmit={submit} processing={processing}>
                <InputDiv type="text" label="Title" name="title" inputDivData={inputDivData} />
                <InputDiv type="number" label="Sort Order" name="sort_order" inputDivData={inputDivData} />
                <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
            </FormContainer>
        </AppLayout>
    );
}
