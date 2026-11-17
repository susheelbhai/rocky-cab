/**
 * Appointment Version 3 — Single-column centered layout
 * Centered form card on top, horizontal contact info cards row below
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

export default function AppointmentVersion3({ services }: { services?: string[] }) {
    const { appData } = usePage().props as any;
    const phone = appData?.phone;
    const whatsapp = appData?.whatsapp;
    const address = appData?.address;
    const workingHour = appData?.working_hour;
    const email = resolvePublicEmail(appData);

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
        <section className="bg-background py-20 md:py-28">
            <Container id="appointment" className="px-4">
                {/* Section header */}
                <div className="mx-auto max-w-2xl text-center">
                    <div className="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5">
                        <Headset className="h-4 w-4 text-primary" />
                        <span className="text-xs font-semibold uppercase tracking-wider text-primary">Get In Touch</span>
                    </div>
                    <h2 className="mt-4 text-3xl font-bold md:text-4xl lg:text-5xl">Contact Support Team</h2>
                    <p className="mt-3 text-muted-foreground">
                        Need a cab, an outstation trip, or help with a booking? Our support team is available 24x7 to assist you.
                    </p>
                </div>

                {/* Centered form card */}
                <div className="mx-auto mt-12 max-w-xl">
                    <div className="rounded-div border border-border bg-card p-6 shadow-lg md:p-8">
                        <FormContainer
                            onSubmit={submit}
                            processing={processing}
                            className="space-y-5"
                            buttonLabel="Request Appointment"
                            buttonClassName="w-full inline-flex items-center justify-center gap-2"
                        >
                            <InputDiv type="text" label="Full Name" name="name" inputDivData={inputDivData} placeholder="Enter your full name" />
                            <div className="grid gap-5 sm:grid-cols-2">
                                <InputDiv type="tel" label="Phone" name="phone" inputDivData={inputDivData} placeholder="Your phone number" />
                                <InputDiv type="email" label="Email" name="email" inputDivData={inputDivData} placeholder="your@email.com" />
                            </div>
                            <InputDiv
                                type="select"
                                label="Service"
                                name="subject"
                                inputDivData={inputDivData}
                                options={services?.map((s) => ({ label: s, value: s })) || []}
                            />
                            <InputDiv type="textarea" label="Message" name="message" inputDivData={inputDivData} placeholder="Tell us about your concern or any preferences..." />
                            <InputDiv type="recaptcha" name="g-recaptcha-response" inputDivData={inputDivData} />
                        </FormContainer>
                    </div>
                </div>

                {/* Contact info row below the form */}
                <div className="mx-auto mt-12 grid max-w-4xl gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    {address && (
                        <div className="flex flex-col items-center rounded-div border border-border bg-card p-5 text-center transition hover:shadow-md">
                            <div className="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-full bg-primary/10">
                                <MapPin className="h-5 w-5 text-primary" />
                            </div>
                            <h4 className="text-sm font-semibold">Office Address</h4>
                            <p className="mt-1 text-xs leading-relaxed text-muted-foreground">{address}</p>
                        </div>
                    )}

                    {phone && (
                        <div className="flex flex-col items-center rounded-div border border-border bg-card p-5 text-center transition hover:shadow-md">
                            <div className="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-full bg-primary/10">
                                <Phone className="h-5 w-5 text-primary" />
                            </div>
                            <h4 className="text-sm font-semibold">Call Us</h4>
                            <a href={`tel:${phone}`} className="mt-1 cursor-pointer text-xs font-medium text-primary hover:underline">{phone}</a>
                            {whatsapp && (
                                <a
                                    href={`https://wa.me/${whatsapp}?text=Hi%2C%20I%27d%20like%20to%20book%20an%20appointment`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="mt-1 inline-flex cursor-pointer items-center gap-1 text-xs font-medium text-green-700 hover:underline dark:text-green-400"
                                >
                                    <FaWhatsapp className="h-3.5 w-3.5" /> WhatsApp
                                </a>
                            )}
                        </div>
                    )}

                    {workingHour && (
                        <div className="flex flex-col items-center rounded-div border border-border bg-card p-5 text-center transition hover:shadow-md">
                            <div className="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-full bg-primary/10">
                                <Clock className="h-5 w-5 text-primary" />
                            </div>
                            <h4 className="text-sm font-semibold">Working Hours</h4>
                            <p className="mt-1 text-xs leading-relaxed text-muted-foreground">{workingHour}</p>
                        </div>
                    )}

                    {email && (
                        <div className="flex flex-col items-center rounded-div border border-border bg-card p-5 text-center transition hover:shadow-md">
                            <div className="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-full bg-primary/10">
                                <Mail className="h-5 w-5 text-primary" />
                            </div>
                            <h4 className="text-sm font-semibold">Email Us</h4>
                            <EmailImageLink
                                email={email}
                                variant="plain"
                                color="174491"
                                darkColor="38bdf8"
                                fontSize={12}
                                className="mt-1 cursor-pointer hover:underline"
                            />
                        </div>
                    )}
                </div>
            </Container>
        </section>
    );
}
