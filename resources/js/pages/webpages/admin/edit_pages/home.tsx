import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import type { SharedData } from '@/types';

type FormType = {
    id: number;
    about_heading: string;
    about_description: string;
    about_image: string;
    why_us_heading: string;
    why_us_description: string;
    why_us_image: string;
};

export default function PageHome() {
    const data = ((usePage<SharedData>().props as SharedData & { data: FormType })?.data) || {} as FormType;
    const initialValues: FormType = {
        id: data.id,
        about_heading: data.about_heading,
        about_description: data.about_description,
        about_image: data.about_image,
        why_us_heading: data.why_us_heading,
        why_us_description: data.why_us_description,
        why_us_image: data.why_us_image,
    };
    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.pages.updateHomePage'),
        initialValues,
        method: 'PATCH',
        onSuccess: () => console.log('Simple form created successfully!'),
    });

    return (
        <AppLayout>
            <Head title="Edit Home Page" />
            <FormContainer onSubmit={submit} processing={processing}>
                <InputDiv
                    type="textarea"
                    label="About Heading"
                    name="about_heading"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="editor"
                    label="About Description"
                    name="about_description"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="image"
                    label="About Image"
                    name="about_image"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="textarea"
                    label="Why Us Heading"
                    name="why_us_heading"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="editor"
                    label="Why Us Description"
                    name="why_us_description"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="image"
                    label="Why Us Image"
                    name="why_us_image"
                    inputDivData={inputDivData}
                />

                
            </FormContainer>
        </AppLayout>
    );
}
