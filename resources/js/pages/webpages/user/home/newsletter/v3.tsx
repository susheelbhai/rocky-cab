import { useEffect, useRef } from "react";
import { Container } from "@/components/ui/layout/container";
import { useFormHandler } from "@/lib/use-form-handler";
import { Mail } from "lucide-react";

type NewsletterForm = { email: string };

export default function NewsletterSection() {
    const { submit, inputDivData, processing } = useFormHandler<NewsletterForm>({
        url: route("newsletter"),
        initialValues: { email: "" },
        method: "POST",
    });
    const { data, setData, errors } = inputDivData;
    const sectionRef = useRef<HTMLElement | null>(null);

    useEffect(() => {
        if (errors.email && sectionRef.current) {
            sectionRef.current.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    }, [errors.email]);

    return (
        <section ref={sectionRef} className="border-y border-border bg-card py-14 md:py-20">
            <Container className="px-6 md:px-4">
                <div className="flex flex-col items-center gap-6 md:flex-row md:justify-between">
                    <div className="flex items-center gap-4">
                        <div className="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10">
                            <Mail className="h-5 w-5 text-primary" />
                        </div>
                        <div>
                            <h3 className="text-lg font-bold">Subscribe to our Newsletter</h3>
                            <p className="text-sm text-muted-foreground">Get updates and tips delivered to your inbox.</p>
                        </div>
                    </div>
                    <form onSubmit={submit} className="flex w-full gap-2 md:w-auto">
                        <input
                            type="email"
                            value={data.email}
                            onChange={(e) => setData("email", e.target.value)}
                            placeholder="Enter your email"
                            className="w-full rounded-button border border-border bg-background px-4 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary md:w-64"
                        />
                        <button type="submit" disabled={processing} className="cursor-pointer shrink-0 rounded-button bg-primary px-5 py-2.5 text-sm font-bold text-primary-foreground transition hover:bg-primary/90 disabled:opacity-60">
                            {processing ? '...' : 'Subscribe'}
                        </button>
                    </form>
                </div>
                {errors.email && <p className="mt-2 text-center text-sm text-red-500 md:text-left">{errors.email}</p>}
            </Container>
        </section>
    );
}
