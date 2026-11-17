import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type SharedData } from '@/types';

type FormType = {
    pricing_category_id: string;
    title: string;
    short_description: string;
    is_default: number;
    sort_order: number;
    is_active: number;
};

interface CategoryOption {
    label: string;
    value: number;
}

interface PageProps extends SharedData {
    categories: CategoryOption[];
}

export default function Create() {
    const { categories } = usePage<PageProps>().props;

    const initialValues: FormType = {
        pricing_category_id: '',
        title: '',
        short_description: '',
        is_default: 0,
        sort_order: 0,
        is_active: 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.pricing-sub-category.store'),
        initialValues,
        method: 'POST',
    });

    return (
        <AppLayout>
            <Head title="Create Pricing Sub-Category" />
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Create Sub-Category">
                <InputDiv type="select" label="Category" name="pricing_category_id" options={categories} inputDivData={inputDivData} />
                <InputDiv type="text" label="Title" name="title" inputDivData={inputDivData} />
                <InputDiv type="textarea" label="Short Description" name="short_description" inputDivData={inputDivData} />
                <InputDiv type="switch" label="Default (landing sub-category)" name="is_default" inputDivData={inputDivData} />
                <InputDiv type="number" label="Sort Order" name="sort_order" inputDivData={inputDivData} />
                <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
            </FormContainer>
        </AppLayout>
    );
}
