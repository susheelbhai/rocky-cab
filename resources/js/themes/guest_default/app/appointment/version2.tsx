/**
 * Appointment Version 2 — Split-screen panel design
 * Left 2/5: primary-colored panel with contact info
 * Right 3/5: form on card background with labeled inputs in 2-column grid
 */
import { ArrowRight, Headset, Clock, Mail, MapPin, Phone } from 'lucide-react';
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

export default function AppointmentVersion2({ services }: { services?: string[] }) {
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
                <div className="overflow-hidden rounded-div shadow-xl ring-1 ring-border">
                    <div className="grid md:grid-cols-5">
                        {/* Left panel — primary-colored background */}
                        <div className="relative bg-primary p-8 md:col-span-2 md:p-10">
                            {/* Decorative circles */}
                            <div className="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/5" />
                            <div className="pointer-events-none absolute -bottom-10 -left-10 h-36 w-36 rounded-full bg-white/5" />

                            <h2 className="relative text-2xl font-bold text-primary-foreground md:text-3xl">Contact Support Team</h2>
                            <p className="relative mt-3 text-sm text-primary-foreground/80">
                                Need a cab, an outstation trip, or help with a booking? Our support team is available 24x7 to assist you.
                            </p>

                            <div className="relative mt-10 space-y-6">
                                {address && (
                                    <div className="flex items-start gap-3">
                                        <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10">
                                            <MapPin className="h-4 w-4 text-primary-foreground" />
                                        </div>
                                        <div>
                                            <h4 className="text-sm font-semibold text-primary-foreground">Office Address</h4>
                                            <p className="mt-0.5 text-xs text-primary-foreground/70">{address}</p>
                                        </div>
                                    </div>
                                )}

                                {phone && (
                                    <div className="flex items-start gap-3">
                                        <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10">
                                            <Phone className="h-4 w-4 text-primary-foreground" />
                                        </div>
                                        <div>
                                            <h4 className="text-sm font-semibold text-primary-foreground">Call Us</h4>
                                            <a href={`tel:${phone}`} className="mt-0.5 inline-block cursor-pointer text-xs font-medium text-primary-foreground/90 hover:text-primary-foreground">
                                                {phone}
                                            </a>
                                            {whatsapp && (
                                                <div className="mt-1">
                                                    <a
                                                        href={`https://wa.me/${whatsapp}?text=Hi%2C%20I%27d%20like%20to%20book%20an%20appointment`}
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        className="inline-flex cursor-pointer items-center gap-1 text-xs font-medium text-green-200 hover:text-green-100"
                                                    >
                                                        <FaWhatsapp className="h-3.5 w-3.5" /> WhatsApp
                                                    </a>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                )}

                                {workingHour && (
                                    <div className="flex items-start gap-3">
                                        <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10">
                                            <Clock className="h-4 w-4 text-primary-foreground" />
                                        </div>
                                        <div>
                                            <h4 className="text-sm font-semibold text-primary-foreground">Working Hours</h4>
                                            <p className="mt-0.5 text-xs text-primary-foreground/70">{workingHour}</p>
                                        </div>
                                    </div>
                                )}

                                {email && (
                                    <div className="flex items-start gap-3">
                                        <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10">
                                            <Mail className="h-4 w-4 text-primary-foreground" />
                                        </div>
                                        <div>
                                            <h4 className="text-sm font-semibold text-primary-foreground">Email Us</h4>
                                            <EmailImageLink
                                                email={email}
                                                variant="plain"
                                                color="ffffff"
                                                fontSize={12}
                                                className="mt-0.5 inline-block cursor-pointer hover:opacity-90"
                                            />
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>

                        {/* Right panel — form on card background */}
                        <div className="bg-card p-8 md:col-span-3 md:p-10">
                            <div className="mb-1">
                                <span className="text-xs font-semibold uppercase tracking-wider text-primary">Get In Touch</span>
                            </div>
                            <h3 className="text-xl font-bold">Schedule Your Visit</h3>
                            <p className="mt-1 text-sm text-muted-foreground">Fill out the form below and we'll get back to you shortly.</p>

                            <FormContainer
                                onSubmit={submit}
                                processing={processing}
                                className="mt-6 space-y-4"
                                buttonLabel="Request Appointment"
                                buttonClassName="inline-flex items-center justify-center gap-2"
                            >
                                <div className="grid gap-4 sm:grid-cols-2">
                                    <InputDiv type="text" label="Full Name" name="name" inputDivData={inputDivData} />
                                    <InputDiv type="tel" label="Phone" name="phone" inputDivData={inputDivData} />
                                </div>
                                <div className="grid gap-4 sm:grid-cols-2">
                                    <InputDiv type="email" label="Email" name="email" inputDivData={inputDivData} />
                                    <InputDiv
                                        type="select"
                                        label="Service"
                                        name="subject"
                                        inputDivData={inputDivData}
                                        options={services?.map((s) => ({ label: s, value: s })) || []}
                                    />
                                </div>
                                <InputDiv type="textarea" label="Message" name="message" inputDivData={inputDivData} placeholder="Any additional notes..." />
                                <InputDiv type="recaptcha" name="g-recaptcha-response" inputDivData={inputDivData} />
                            </FormContainer>
                        </div>
                    </div>
                </div>
            </Container>
        </section>
    );
}
