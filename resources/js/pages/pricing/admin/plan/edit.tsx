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

interface PlanData {
    id: number;
    pricing_sub_category_id: number;
    title: string;
    description: string;
    old_price: string | null;
    price: string;
    price_suffix: string | null;
    features: string[] | null;
    is_popular: number;
    button_text: string | null;
    sort_order: number;
    is_active: number;
}

interface SubCategoryOption {
    label: string;
    value: number;
}

interface PageProps extends SharedData {
    data: PlanData;
    subCategories: SubCategoryOption[];
}

export default function Edit() {
    const { data, subCategories } = usePage<PageProps>().props;

    const initialValues: FormType = {
        pricing_sub_category_id: String(data.pricing_sub_category_id ?? ''),
        title: data.title,
        description: data.description || '',
        old_price: data.old_price ?? '',
        price: data.price ?? '',
        price_suffix: data.price_suffix || '',
        features: data.features ?? [],
        is_popular: data.is_popular ?? 0,
        button_text: data.button_text || 'Get Started',
        sort_order: data.sort_order ?? 0,
        is_active: data.is_active ?? 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.pricing-plan.update', data.id),
        initialValues,
        method: 'PATCH',
    });

    return (
        <AppLayout>
            <Head title="Edit Pricing Plan" />
            <FormContainer onSubmit={submit} processing={processing}>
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
