import { Head } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';

type FormType = {
    image: string | File;
    images: (string | File)[];
    videos: (string | File)[];
};

const initialValues: FormType = {
    image: '',
    images: [],
    videos: [],
};

export default function CreateForm() {
    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.forms.simple.store'),
        initialValues,
        method: 'PATCH',
        onSuccess: () => console.log('Simple form created successfully!'),
    });
    return (
        <AppLayout>
            <Head title="Create Simple Form" />

            <FormContainer onSubmit={submit} processing={processing}>
                <InputDiv
                    type="image"
                    label="Image"
                    name="image"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="images"
                    label="Multi Image"
                    name="images"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="videos"
                    label="Videos"
                    name="videos"
                    inputDivData={inputDivData}
                />
            </FormContainer>
        </AppLayout>
    );
}
