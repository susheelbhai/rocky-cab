import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import type { SharedData } from '@/types';

type FormType = {
    title: string;
    description: string;
    images: { id: number; url: string }[] | null;
};

interface GalleryEditPageProps extends SharedData {
    data: {
        id: number;
        title: string;
        description: string;
        media: Array<{ id: number; original_url: string }>;
    };
}

export default function Edit() {
    const { data } = usePage<GalleryEditPageProps>().props;
    const item = data;

    const initialValues: FormType = {
        title: item.title || '',
        description: item.description || '',
        images: item.media
            ? item.media.map((m) => ({ id: m.id, url: m.original_url }))
            : null,
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.gallery.update', item.id),
        initialValues,
        method: 'PUT',
        onSuccess: () => console.log('Gallery item updated successfully!'),
    });

    return (
        <AppLayout>
            <Head title="Edit Gallery Item" />

            <FormContainer
                onSubmit={submit}
                processing={processing}
                buttonLabel="Update Gallery Item"
            >
                <InputDiv
                    type="text"
                    label="Title"
                    name="title"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="textarea"
                    label="Description"
                    name="description"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="images"
                    label="Images"
                    name="images"
                    inputDivData={inputDivData}
                />
            </FormContainer>
        </AppLayout>
    );
}

