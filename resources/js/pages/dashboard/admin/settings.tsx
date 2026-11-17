import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import type { SharedData } from '@/types';

type CreateForm = {
    id: number;
    app_name: string;
    short_description: string;
    address: string;
    dark_logo: string;
    light_logo: string;
    square_dark_logo: string;
    square_light_logo: string;
    favicon: string;
    email: string;
    phone: string;
    phone2: string;
    facebook: string;
    instagram: string;
    linkedin: string;
    twitter: string;
    youtube: string;
    whatsapp: string;
    working_hours: string;
};

export default function GeneralSetting() {
    const data = usePage<SharedData>().props.setting as CreateForm;
    const initialValues = {
        id: data.id,
        app_name: data.app_name || '',
        short_description: data.short_description || '',
        address: data.address || '',
        dark_logo: data.dark_logo || '',
        light_logo: data.light_logo || '',
        favicon: data.favicon || '',
        square_dark_logo: data.square_dark_logo || '',
        square_light_logo: data.square_light_logo || '',
        email: data.email || '',
        phone: data.phone || '',
        phone2: data.phone2 || '',
        facebook: data.facebook || '',
        instagram: data.instagram || '',
        linkedin: data.linkedin || '',
        twitter: data.twitter || '',
        youtube: data.youtube || '',
        whatsapp: data.whatsapp || '',
        working_hours: data.working_hours || '',
    };

    const { submit, inputDivData, processing } = useFormHandler<CreateForm>({
        url: route('admin.settings.general', initialValues.id),
        initialValues,
        method: 'PATCH',
        onSuccess: () => console.log('Settings updated successfully!'),
    });

    return (
        <AppLayout>
            <Head title="Website Settings" />
            <FormContainer onSubmit={submit} processing={processing}>
                <InputDiv
                    type="text"
                    label="App Name"
                    name="app_name"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="textarea"
                    label="Description"
                    name="short_description"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="textarea"
                    label="Address"
                    name="address"
                    inputDivData={inputDivData}
                />
                <div className="grid w-full grid-cols-[2fr_1fr_2fr_1fr] gap-4">
                    <InputDiv
                        type="image"
                        label="Dark Logo"
                        name="dark_logo"
                        inputDivData={inputDivData}
                        fluid
                    />
                    <InputDiv
                        type="image"
                        label="Square Dark Logo"
                        name="square_dark_logo"
                        inputDivData={inputDivData}
                        widthMultiplier={1}
                        fluid
                    />
                    <InputDiv
                        type="image"
                        label="Light Logo"
                        name="light_logo"
                        inputDivData={inputDivData}
                        fluid
                    />
                    <InputDiv
                        type="image"
                        label="Square Light Logo"
                        name="square_light_logo"
                        inputDivData={inputDivData}
                        widthMultiplier={1}
                        fluid
                    />
                </div>
                <InputDiv
                    type="text"
                    label="Phone"
                    name="phone"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="text"
                    label="Phone 2"
                    name="phone2"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="text"
                    label="Working Hours"
                    name="working_hours"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="text"
                    label="Email"
                    name="email"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="url"
                    label="Facebook"
                    name="facebook"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="url"
                    label="Twitter"
                    name="twitter"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="url"
                    label="Linkedin"
                    name="linkedin"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="url"
                    label="Instagram"
                    name="instagram"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="url"
                    label="Youtube"
                    name="youtube"
                    inputDivData={inputDivData}
                />

                <InputDiv
                    type="text"
                    label="Whatsapp"
                    name="whatsapp"
                    inputDivData={inputDivData}
                />

            </FormContainer>
        </AppLayout>
    );
}
