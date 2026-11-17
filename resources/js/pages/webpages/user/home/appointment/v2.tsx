import { Phone, MapPin, Headset } from 'lucide-react';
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
    const address = appData?.address;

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
        <section className="bg-primary py-20 text-primary-foreground md:py-28">
            <Container id="appointment" className="px-6 md:px-4">
                <div className="grid gap-10 md:grid-cols-2">
                    {/* Left — Info */}
                    <div>
                        <span className="text-xs font-bold uppercase tracking-widest text-primary-foreground/60">Contact</span>
                        <h2 className="mt-3 text-3xl font-black md:text-4xl">Book Your Visit</h2>
                        <p className="mt-4 max-w-md text-primary-foreground/70">Walk-ins welcome. For priority scheduling, book ahead.</p>

                        <div className="mt-8 space-y-4">
                            {address && (
                                <div className="flex items-start gap-3">
                                    <MapPin className="mt-0.5 h-5 w-5 shrink-0 text-primary-foreground/60" />
                                    <p className="text-sm text-primary-foreground/80">{address}</p>
                                </div>
                            )}
                            {phone && (
                                <div className="flex items-center gap-3">
                                    <Phone className="h-5 w-5 shrink-0 text-primary-foreground/60" />
                                    <a href={`tel:${phone}`} className="cursor-pointer text-sm font-medium text-primary-foreground hover:underline">{phone}</a>
                                </div>
                            )}
                            {whatsapp && (
                                <div className="flex items-center gap-3">
                                    <FaWhatsapp className="h-5 w-5 shrink-0 text-green-300" />
                                    <a href={`https://wa.me/${whatsapp}`} target="_blank" rel="noopener noreferrer" className="cursor-pointer text-sm font-medium text-primary-foreground hover:underline">WhatsApp Us</a>
                                </div>
                            )}
                        </div>
                    </div>

                    {/* Right — Form */}
                    <div className="rounded-div bg-card p-6 text-foreground shadow-xl md:p-8">
                        <div className="mb-5 flex items-center gap-2">
                            <Headset className="h-5 w-5 text-primary" />
                            <h3 className="text-lg font-bold">Request Appointment</h3>
                        </div>
                        <FormContainer
                            onSubmit={submit}
                            processing={processing}
                            className="space-y-3"
                            buttonLabel="Book Now"
                            buttonClassName="w-full inline-flex items-center justify-center gap-2"
                        >
                            <InputDiv type="text" label="Full Name" name="name" inputDivData={inputDivData} placeholder="Full Name" />
                            <InputDiv type="tel" label="Phone" name="phone" inputDivData={inputDivData} placeholder="Phone" />
                            <InputDiv type="email" label="Email (optional)" name="email" inputDivData={inputDivData} placeholder="Email" />
                            <InputDiv type="textarea" label="Message (optional)" name="message" inputDivData={inputDivData} placeholder="Message" />
                            <InputDiv type="recaptcha" name="g-recaptcha-response" inputDivData={inputDivData} />
                        </FormContainer>
                    </div>
                </div>
            </Container>
        </section>
    );
}
