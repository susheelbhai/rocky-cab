import { Head } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';

type FormType = {
    title: string;
    sort_order: number;
    is_active: number;
};

export default function Create() {
    const initialValues: FormType = {
        title: '',
        sort_order: 0,
        is_active: 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.pricing-category.store'),
        initialValues,
        method: 'POST',
    });

    return (
        <AppLayout>
            <Head title="Create Pricing Category" />
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Create Category">
                <InputDiv type="text" label="Title" name="title" inputDivData={inputDivData} />
                <InputDiv type="number" label="Sort Order" name="sort_order" inputDivData={inputDivData} />
                <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
            </FormContainer>
        </AppLayout>
    );
}
