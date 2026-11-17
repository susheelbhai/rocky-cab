import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import type { SharedData } from '@/types';

type FormType = {
    id: number;
    title: string;
    author: string;
    tags: string;
    short_description: string;
    long_description1: string;
    long_description2: string;
    long_description3: string;
    highlighted_text1: string;
    highlighted_text2: string;
    category: string;
    sort_order: number;
    is_active: number;
    display_img: string | File;
    ad_img: string | File;
    ad_url: string;
};

interface BlogPageProps extends SharedData {
    data: FormType;
}

export default function Create() {
    const blog = (usePage<BlogPageProps>().props.data) || {} as FormType;

    const initialValues: FormType = {
        id: blog?.id || 0,
        title: blog?.title || '',
        author: blog?.author || '',
        tags: blog?.tags || '',
        short_description: blog?.short_description || '',
        long_description1: blog?.long_description1 || '',
        long_description2: blog?.long_description2 || '',
        long_description3: blog?.long_description3 || '',
        highlighted_text1: blog?.highlighted_text1 || '',
        highlighted_text2: blog?.highlighted_text2 || '',
        category: blog?.category || '',
        sort_order: blog?.sort_order ?? 0,
        is_active: blog?.is_active ?? 1,
        display_img: blog?.display_img || '',
        ad_img: blog?.ad_img || '',
        ad_url: blog?.ad_url || '',
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.blog.update', blog?.id),
        initialValues,
        method: 'PUT',
        onSuccess: () => console.log('Simple form created successfully!'),
    });

    return (
        <AppLayout>
            <Head title="Edit Blog" />
            <FormContainer onSubmit={submit} processing={processing}>
                <InputDiv
                    type="text"
                    label="Title"
                    name="title"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="text"
                    label="Author"
                    name="author"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="text"
                    label="Tags"
                    name="tags"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="textarea"
                    label="Short Description"
                    name="short_description"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="editor"
                    label="Long Description"
                    name="long_description1"
                    inputDivData={inputDivData}
                />

                <InputDiv
                    type="editor"
                    label="Long Description 2"
                    name="long_description2"
                    inputDivData={inputDivData}
                />

                <InputDiv
                    type="editor"
                    label="Long Description 3"
                    name="long_description3"
                    inputDivData={inputDivData}
                />

                <InputDiv
                    type="textarea"
                    label="Highlighted Text 1"
                    name="highlighted_text1"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="textarea"
                    label="Highlighted Text 2"
                    name="highlighted_text2"
                    inputDivData={inputDivData}
                />

                <InputDiv
                    type="text"
                    label="Category"
                    name="category"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="image"
                    label="Image"
                    name="display_img"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="image"
                    label="Ad Image"
                    name="ad_img"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="url"
                    label="Ad URL"
                    name="ad_url"
                    inputDivData={inputDivData}
                />

                <InputDiv
                    type="number"
                    label="Sort Order"
                    name="sort_order"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="switch"
                    label="Active"
                    name="is_active"
                    inputDivData={inputDivData}
                />                
            </FormContainer>
        </AppLayout>
    );
}
