import { Head } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';

type FormType = {
    qr: string;
    qr_serial: string;
    star: number;
    color: string;
};

const initialValues: FormType = {
    qr: '',
    qr_serial: '',
    star: 0,
    color: '#2563eb',
};

export default function CreateForm() {
    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.forms.simple.store'),
        initialValues,
        method: 'PATCH',
        onSuccess: () => console.log('Other form created successfully!'),
    });

    return (
        <AppLayout>
            <Head title="Create Other Form" />
            <FormContainer onSubmit={submit} processing={processing}>
                <InputDiv
                    type="qr"
                    label="QR"
                    name="qr"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="qrSerial"
                    label="QR Serial"
                    name="qr_serial"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="star"
                    label="Star"
                    name="star"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="color"
                    label="Color"
                    name="color"
                    inputDivData={inputDivData}
                />
            </FormContainer>
        </AppLayout>
    );
}
