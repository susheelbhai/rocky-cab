import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import type { SharedData } from '@/types';

type FormType = {
    id: number;
    text: string;
    url: string;
    target: string;
    sort_order: number;
    is_active: number;
};

interface PageProps extends SharedData {
    data: FormType;
    targetOptions: { label: string; value: string }[];
}

export default function Edit() {
    const { data: marquee, targetOptions } = usePage<PageProps>().props;

    const initialValues: FormType = {
        id: marquee?.id || 0,
        text: marquee?.text || '',
        url: marquee?.url || '',
        target: marquee?.target || '_self',
        sort_order: marquee?.sort_order ?? 0,
        is_active: marquee?.is_active ?? 1,
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.marquee.update', marquee?.id),
        initialValues,
        method: 'PUT',
    });

    return (
        <AppLayout>
            <Head title="Edit Marquee" />
            <FormContainer onSubmit={submit} processing={processing}>
                <InputDiv type="text" label="Text" name="text" inputDivData={inputDivData} />
                <InputDiv type="url" label="URL (optional)" name="url" inputDivData={inputDivData} />
                <InputDiv type="select" label="Target" name="target" inputDivData={inputDivData} options={targetOptions} />
                <InputDiv type="number" label="Sort Order" name="sort_order" inputDivData={inputDivData} />
                <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
            </FormContainer>
        </AppLayout>
    );
}
