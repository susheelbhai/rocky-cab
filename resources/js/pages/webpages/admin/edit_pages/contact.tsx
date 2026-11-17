import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import type { SharedData } from '@/types';

type FormType = {
    banner: string;
    form_heading1: string;
    form_paragraph1: string;
    map_embad_url: string;
    working_hour: string;
};

export default function PageContact() {
    const data = ((usePage<SharedData>().props as SharedData & { data: FormType })?.data) || {} as FormType;
    const initialValues: FormType = {
        banner: data.banner,
        form_heading1: data.form_heading1,
        form_paragraph1: data.form_paragraph1,
        map_embad_url: data.map_embad_url,
        working_hour: data.working_hour,
    };
    const { submit, inputDivData, processing, setData } = useFormHandler<FormType>({
        url: route('admin.pages.updateContactPage'),
        initialValues,
        method: 'PATCH',
    });

    const handleMapPaste = (e: React.ClipboardEvent) => {
        const pasted = e.clipboardData.getData('text');
        if (pasted && pasted.toLowerCase().includes('<iframe')) {
            e.preventDefault();
            const match = pasted.match(/src=["']([^"']+)["']/i);
            if (match) {
                setData('map_embad_url', match[1]);
            }
        }
    };

    return (
        <AppLayout>
            <Head title="Edit Contact Page" />
            <FormContainer onSubmit={submit} processing={processing}>
                <InputDiv
                    type="text"
                    label="Form Heading"
                    name="form_heading1"
                    inputDivData={inputDivData}
                />
                <InputDiv
                    type="textarea"
                    label="Form Paragraph"
                    name="form_paragraph1"
                    inputDivData={inputDivData}
                />
                <div className="grid grid-cols-1 items-stretch gap-4 md:grid-cols-2">
                    <InputDiv
                        type="textarea"
                        label="Map Embed URL"
                        name="map_embad_url"
                        inputDivData={inputDivData}
                        onPaste={handleMapPaste}
                        className="[&_textarea]:h-[200px]"
                    />
                    <div className="flex flex-col">
                        {inputDivData.data.map_embad_url ? (
                            <div className="flex-1 overflow-hidden rounded-input border-2 border-primary">
                                <iframe
                                    src={inputDivData.data.map_embad_url}
                                    width="100%"
                                    height="100%"
                                    style={{ border: 0, display: 'block' }}
                                    allowFullScreen
                                    loading="lazy"
                                    referrerPolicy="no-referrer-when-downgrade"
                                />
                            </div>
                        ) : (
                            <div className="flex flex-1 items-center justify-center rounded-input border-2 border-dashed border-primary bg-muted/30 text-sm text-muted-foreground">
                                Paste a Google Maps embed URL to preview
                            </div>
                        )}
                    </div>
                </div>
                <InputDiv
                    type="text"
                    label="Working Hour"
                    name="working_hour"
                    inputDivData={inputDivData}
                />
            </FormContainer>
        </AppLayout>
    );
}
