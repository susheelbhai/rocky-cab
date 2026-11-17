import { Head } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';

type FormType = {
   

    file: string | File;
    files: (string | File)[];

};

const initialValues: FormType = {
 
    file: '',
    files: [],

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
                
                {/* File / Multi File */}
                <InputDiv type="file" label="File" name="file" inputDivData={inputDivData} />
                <InputDiv type="files" label="Multi File" name="files" inputDivData={inputDivData} />

            </FormContainer>
        </AppLayout>
    );
}
