// Contact Info + Form v1 — Two-column card (info left, form right)
import { Clock, LoaderCircle, Mail, MessageCircle, MapPin, Phone } from 'lucide-react';
import { InputDiv } from '@/components/form/container/input-div';
import { Button } from '@/components/ui/button/button';
import { EmailImageLink } from '@/components/ui/email-image-link';
import { useFormHandler } from '@/lib/use-form-handler';
import { type AppData, type ContactData } from '../types';

type FormType = {
    name: string;
    email: string;
    phone: string;
    subject: string;
    message: string;
    'g-recaptcha-response': string;
};

interface Props {
    appData: AppData;
    contactData: ContactData;
}

export default function InfoFormV1({ appData, contactData }: Props) {
    const initialValues: FormType = {
        name: '',
        email: '',
        phone: '',
        subject: '',
        message: '',
        'g-recaptcha-response': '',
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('contact'),
        initialValues,
        method: 'POST',
        onSuccess: () => console.log('Contact form submitted successfully!'),
    });

    const processing1 = appData.debug ? false : processing;

    return (
        <div className="grid gap-10 rounded-div bg-card p-6 shadow-[0_24px_60px_rgba(0,0,0,0.08)] ring-1 ring-border md:grid-cols-5 md:p-8 lg:p-10">
            {/* Left: Contact Info */}
            <div className="space-y-6 border-b border-border pb-6 md:col-span-2 md:border-r md:border-b-0 md:pr-8 md:pb-0">
                <h2 className="text-xl font-semibold">Contact Information</h2>
                <p className="text-sm text-muted-foreground">
                    Reach out to us via phone, email, or visit us during working hours.
                </p>

                <div className="space-y-4">
                    <div className="flex gap-3 rounded-div bg-muted/80 p-3.5">
                        <div className="flex h-10 w-10 items-center justify-center rounded-div bg-primary/10">
                            <Phone className="h-5 w-5 text-primary" />
                        </div>
                        <div>
                            <p className="text-xs font-medium tracking-wide text-muted-foreground uppercase">Phone</p>
                            <a href={`tel:${appData.phone}`} className="cursor-pointer text-sm font-semibold hover:text-accent">
                                {appData.phone}
                            </a>
                        </div>
                    </div>

                    {appData.whatsapp && (
                        <div className="flex gap-3 rounded-div bg-muted/80 p-3.5">
                            <div className="flex h-10 w-10 items-center justify-center rounded-div bg-primary/10">
                                <MessageCircle className="h-5 w-5 text-primary" />
                            </div>
                            <div>
                                <div className="text-xs font-medium tracking-wide text-muted-foreground uppercase">WhatsApp</div>
                                <a
                                    href={`https://wa.me/${appData.whatsapp.replace(/\D/g, '')}`}
                                    className="cursor-pointer text-sm font-semibold hover:text-accent"
                                >
                                    {appData.whatsapp}
                                </a>
                            </div>
                        </div>
                    )}
                    <div className="flex gap-3 rounded-div bg-muted/80 p-3.5">
                        <div className="flex h-10 w-10 items-center justify-center rounded-div bg-primary/10">
                            <Mail className="h-5 w-5 text-primary" />
                        </div>
                        <div>
                            <p className="text-xs font-medium tracking-wide text-muted-foreground uppercase">Email</p>
                            <EmailImageLink
                                variant="plain"
                                color="174491"
                                darkColor="38bdf8"
                                fontSize={14}
                                className="inline-block cursor-pointer hover:opacity-90"
                            />
                        </div>
                    </div>

                    <div className="flex gap-3 rounded-div bg-muted/80 p-3.5">
                        <div className="flex h-10 w-10 items-center justify-center rounded-div bg-primary/10">
                            <MapPin className="h-5 w-5 text-primary" />
                        </div>
                        <div>
                            <p className="text-xs font-medium tracking-wide text-muted-foreground uppercase">Address</p>
                            <p className="text-sm font-semibold whitespace-pre-line">{appData.address}</p>
                        </div>
                    </div>

                    <div className="flex gap-3 rounded-div bg-muted/80 p-3.5">
                        <div className="flex h-10 w-10 items-center justify-center rounded-div bg-primary/10">
                            <Clock className="h-5 w-5 text-primary" />
                        </div>
                        <div>
                            <p className="text-xs font-medium tracking-wide text-muted-foreground uppercase">Working Hours</p>
                            <p className="text-sm font-semibold">{appData.working_hours || contactData.working_hour}</p>
                        </div>
                    </div>
                </div>

                <p className="pt-2 text-xs text-muted-foreground">
                    We usually respond within{' '}
                    <span className="font-semibold">24–48 business hours.</span>
                </p>
            </div>

            {/* Right: Contact Form */}
            <div className="md:col-span-3 md:pl-6 lg:pl-10">
                <h2 className="mb-4 text-xl font-semibold">Send us a message</h2>
                <p className="mb-6 text-sm text-muted-foreground">
                    Fill out the form below and we&apos;ll get back to you as soon as we can.
                </p>

                <form className="flex flex-col gap-4" onSubmit={submit}>
                    <div className="grid gap-4 md:grid-cols-2">
                        <InputDiv type="text" label="Name" name="name" inputDivData={inputDivData} />
                        <InputDiv type="email" label="Email" name="email" inputDivData={inputDivData} />
                    </div>

                    <div className="grid gap-4 md:grid-cols-2">
                        <InputDiv type="tel" label="Phone" name="phone" inputDivData={inputDivData} />
                        <InputDiv type="text" label="Subject" name="subject" inputDivData={inputDivData} />
                    </div>

                    <InputDiv type="textarea" label="Message" name="message" inputDivData={inputDivData} />

                    <InputDiv type="recaptcha" name="g-recaptcha-response" inputDivData={inputDivData} />

                    <div className="pt-2">
                        <Button
                            type="submit"
                            className="relative mt-2 flex w-full items-center justify-center gap-2 rounded-div bg-primary px-6 py-2.5 text-sm font-semibold text-primary-foreground shadow hover:bg-accent/90 disabled:opacity-70 md:w-auto"
                            tabIndex={4}
                            disabled={processing1}
                        >
                            {processing1 && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            {processing1 ? 'Sending...' : 'Submit Message'}
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    );
}
