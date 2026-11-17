/**
 * Appointment Version 1 — Two-column layout
 * Left: stacked contact info cards | Right: appointment form
 */
import { Headset, Clock, Mail, MapPin, Phone } from 'lucide-react';
import { FaWhatsapp } from 'react-icons/fa';
import { usePage } from '@inertiajs/react';
import { EmailImageLink, resolvePublicEmail } from '@/components/ui/email-image-link';
import { Container } from '@/components/ui/layout/container';
import { useFormHandler } from '@/lib/use-form-handler';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';

type AppointmentForm = {
    name: string;
    phone: string;
    email: string;
    subject: string;
    message: string;
    'g-recaptcha-response': string;
};

export default function AppointmentVersion1({ services }: { services?: string[] }) {
    const { appData } = usePage().props as any;
    const phone = appData?.phone;
    const whatsapp = appData?.whatsapp;
    const address = appData?.address;
    const workingHour = appData?.working_hour;
    const email = resolvePublicEmail(appData);
    const appName = appData?.name;

    const initialValues: AppointmentForm = {
        name: '',
        phone: '',
        email: '',
        subject: '',
        message: '',
        'g-recaptcha-response': '',
    };

    const { submit, inputDivData, processing } = useFormHandler<AppointmentForm>({
        url: '/contact',
        initialValues,
        method: 'POST',
    });

    return (
        <section className="bg-background pb-20 md:py-28">
            <Container id="appointment" className="px-4">
                <div className="mb-12 text-center">
                    <span className="text-sm font-semibold uppercase tracking-wider text-primary">Get In Touch</span>
                    <h2 className="mt-2 text-3xl font-bold md:text-4xl lg:text-5xl">Contact Support Team</h2>
                    <p className="mx-auto mt-4 max-w-xl text-muted-foreground">
                        Need a cab, an outstation trip, or help with a booking? Our support team is available 24x7 to assist you.
                    </p>
                </div>

                <div className="grid gap-8 md:grid-cols-2">
                    {/* Left: Contact info boxes */}
                    <div className="order-2 flex flex-col gap-4 md:order-1">
                        {address && (
                            <div className="rounded-div bg-card p-6 ring-1 ring-border">
                                <div className="flex items-start gap-4">
                                    <div className="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10">
                                        <MapPin className="h-5 w-5 text-primary" />
                                    </div>
                                    <div>
                                        <h3 className="text-base font-semibold">Office Address</h3>
                                        <p className="mt-1 text-sm text-muted-foreground">{address}</p>
                                    </div>
                                </div>
                            </div>
                        )}

                        {phone && (
                            <div className="rounded-div bg-card p-6 ring-1 ring-border">
                                <div className="flex items-start gap-4">
                                    <div className="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10">
                                        <Phone className="h-5 w-5 text-primary" />
                                    </div>
                                    <div>
                                        <h3 className="text-base font-semibold">Call Us</h3>
                                        <a href={`tel:${phone}`} className="mt-1 inline-block cursor-pointer text-sm font-medium text-primary hover:underline">
                                            {phone}
                                        </a>
                                        {whatsapp && (
                                            <div className="mt-1">
                                                <a
                                                    href={`https://wa.me/${whatsapp}?text=Hi%2C%20I%27d%20like%20to%20book%20an%20appointment%20at%20${encodeURIComponent(appName || '')}`}
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    className="inline-flex cursor-pointer items-center gap-1.5 text-sm font-medium text-green-700 hover:underline dark:text-green-400"
                                                >
                                                    <FaWhatsapp className="h-4 w-4" /> WhatsApp
                                                </a>
                                            </div>
                                        )}
                                    </div>
                                </div>
                            </div>
                        )}

                        {workingHour && (
                            <div className="rounded-div bg-card p-6 ring-1 ring-border">
                                <div className="flex items-start gap-4">
                                    <div className="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10">
                                        <Clock className="h-5 w-5 text-primary" />
                                    </div>
                                    <div>
                                        <h3 className="text-base font-semibold">Working Hours</h3>
                                        <p className="mt-1 text-sm text-muted-foreground">{workingHour}</p>
                                    </div>
                                </div>
                            </div>
                        )}

                        {email && (
                            <div className="rounded-div bg-card p-6 ring-1 ring-border">
                                <div className="flex items-start gap-4">
                                    <div className="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10">
                                        <Mail className="h-5 w-5 text-primary" />
                                    </div>
                                    <div>
                                        <h3 className="text-base font-semibold">Email Us</h3>
                                        <EmailImageLink
                                            email={email}
                                            variant="plain"
                                            color="174491"
                                            darkColor="38bdf8"
                                            fontSize={14}
                                            className="mt-1 inline-block cursor-pointer hover:underline"
                                        />
                                    </div>
                                </div>
                            </div>
                        )}
                    </div>

                    {/* Right: Appointment form */}
                    <div className="order-1 rounded-div bg-card p-6 shadow-lg ring-1 ring-border md:order-2 md:p-8">
                        <div className="mb-6 flex items-center gap-2">
                            <Headset className="h-5 w-5 text-primary" />
                            <h3 className="text-lg font-bold">Contact Support Team</h3>
                        </div>

                        <FormContainer
                            onSubmit={submit}
                            processing={processing}
                            className="space-y-4"
                            buttonLabel="Request Appointment"
                            buttonClassName="w-full inline-flex items-center justify-center gap-2"
                        >
                            <InputDiv type="text" label="Your Full Name" name="name" inputDivData={inputDivData} placeholder="Your Full Name" />
                            <InputDiv type="tel" label="Phone Number" name="phone" inputDivData={inputDivData} placeholder="Phone Number" />
                            <InputDiv type="email" label="Email (optional)" name="email" inputDivData={inputDivData} placeholder="Email" />
                            <InputDiv
                                type="select"
                                label="Service"
                                name="subject"
                                inputDivData={inputDivData}
                                options={services?.map((s) => ({ label: s, value: s })) || []}
                            />
                            <InputDiv type="textarea" label="Message (optional)" name="message" inputDivData={inputDivData} placeholder="Any message" />
                            <InputDiv type="recaptcha" name="g-recaptcha-response" inputDivData={inputDivData} />
                        </FormContainer>
                    </div>
                </div>
            </Container>
        </section>
    );
}
