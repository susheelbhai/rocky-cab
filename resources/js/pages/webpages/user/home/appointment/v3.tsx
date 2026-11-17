import { Phone, Headset } from 'lucide-react';
import { FaWhatsapp } from 'react-icons/fa';
import { usePage } from '@inertiajs/react';
import { Container } from '@/components/ui/layout/container';
import { useFormHandler } from '@/lib/use-form-handler';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';

type AppointmentForm = {
    name: string;
    phone: string;
    email: string;
    message: string;
    'g-recaptcha-response': string;
};

export default function AppointmentSection({ services }: { services?: string[] }) {
    const { appData } = usePage().props as any;
    const phone = appData?.phone;
    const whatsapp = appData?.whatsapp;

    const initialValues: AppointmentForm = {
        name: '',
        phone: '',
        email: '',
        message: '',
        'g-recaptcha-response': '',
    };

    const { submit, inputDivData, processing } = useFormHandler<AppointmentForm>({
        url: '/contact',
        initialValues,
        method: 'POST',
    });

    return (
        <section className="bg-background py-20 md:py-28">
            <Container id="appointment" className="px-6 md:px-4">
                <div className="mx-auto max-w-xl text-center">
                    <Headset className="mx-auto h-10 w-10 text-primary" />
                    <h2 className="mt-4 text-3xl font-black md:text-4xl">Contact Support Team</h2>
                    <p className="mt-3 text-muted-foreground">Fill in the form below and we'll get back to you shortly.</p>

                    <FormContainer
                        onSubmit={submit}
                        processing={processing}
                        className="mt-8 space-y-4 text-left"
                        buttonLabel="Request Appointment"
                        buttonClassName="w-full inline-flex items-center justify-center gap-2"
                    >
                        <div className="grid gap-4 sm:grid-cols-2">
                            <InputDiv type="text" label="Name" name="name" inputDivData={inputDivData} placeholder="Name" />
                            <InputDiv type="tel" label="Phone" name="phone" inputDivData={inputDivData} placeholder="Phone" />
                        </div>
                        <InputDiv type="email" label="Email (optional)" name="email" inputDivData={inputDivData} placeholder="Email" />
                        <InputDiv type="textarea" label="Message (optional)" name="message" inputDivData={inputDivData} placeholder="Message" />
                        <InputDiv type="recaptcha" name="g-recaptcha-response" inputDivData={inputDivData} />
                    </FormContainer>

                    {(phone || whatsapp) && (
                        <div className="mt-8 flex flex-wrap items-center justify-center gap-4">
                            {phone && (
                                <a href={`tel:${phone}`} className="cursor-pointer inline-flex items-center gap-2 text-sm font-medium text-primary hover:underline">
                                    <Phone className="h-4 w-4" /> {phone}
                                </a>
                            )}
                            {whatsapp && (
                                <a href={`https://wa.me/${whatsapp}`} target="_blank" rel="noopener noreferrer" className="cursor-pointer inline-flex items-center gap-2 text-sm font-medium text-green-600 hover:underline">
                                    <FaWhatsapp className="h-4 w-4" /> WhatsApp
                                </a>
                            )}
                        </div>
                    )}
                </div>
            </Container>
        </section>
    );
}
