import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type SharedData } from '@/types';

type FormType = {
    pricing_sub_category_id: string;
    title: string;
    description: string;
    old_price: number | string;
    price: number | string;
    price_suffix: string;
    features: string[];
    is_popular: number;
    button_text: string;
    sort_order: number;
    is_active: number;
};

interface SubCategoryOption {
    label: string;
    value: number;
}

interface PageProps extends SharedData {
    subCategories: SubCategoryOption[];
}

export default function Create() {
    const { subCategories } = usePage<PageProps>().props;

    const initialValues: FormType = {
        pricing_sub_category_id: '',
        title: '',
        description: '',
        old_price: '',
        price: '',
        price_suffix: '',
        features: [],
        is_popular: 0,
        button_text: 'Get Started',
        sort_order: 0,
        is_active: 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.pricing-plan.store'),
        initialValues,
        method: 'POST',
    });

    return (
        <AppLayout>
            <Head title="Create Pricing Plan" />
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Create Plan">
                <InputDiv type="select" label="Sub-Category" name="pricing_sub_category_id" options={subCategories} inputDivData={inputDivData} />
                <InputDiv type="text" label="Title" name="title" inputDivData={inputDivData} />
                <InputDiv type="textarea" label="Description" name="description" inputDivData={inputDivData} />
                <InputDiv type="number" label="Old Price (struck through)" name="old_price" inputDivData={inputDivData} />
                <InputDiv type="number" label="Price" name="price" inputDivData={inputDivData} />
                <InputDiv type="text" label="Price Suffix (e.g. / month)" name="price_suffix" inputDivData={inputDivData} />
                <InputDiv type="tags" label="Features" name="features" inputDivData={inputDivData} placeholder="Add a feature and press Enter" />
                <InputDiv type="switch" label="Most Popular" name="is_popular" inputDivData={inputDivData} />
                <InputDiv type="text" label="Button Text" name="button_text" inputDivData={inputDivData} />
                <InputDiv type="number" label="Sort Order" name="sort_order" inputDivData={inputDivData} />
                <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
            </FormContainer>
        </AppLayout>
    );
}
