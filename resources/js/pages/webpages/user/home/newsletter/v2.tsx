import { useEffect, useRef } from "react";
import { Container } from "@/components/ui/layout/container";
import { useFormHandler } from "@/lib/use-form-handler";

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
        <section ref={sectionRef} className="bg-primary py-16 text-primary-foreground md:py-20">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-2xl text-center">
                    <h2 className="text-2xl font-black md:text-3xl">Stay Updated</h2>
                    <p className="mt-2 text-sm text-primary-foreground/70">Get updates and tips delivered to your inbox.</p>
                    <form onSubmit={submit} className="mt-6 flex gap-2">
                        <input
                            type="email"
                            value={data.email}
                            onChange={(e) => setData("email", e.target.value)}
                            placeholder="Your email"
                            className="flex-1 rounded-button border-0 bg-primary-foreground/10 px-4 py-3 text-sm text-primary-foreground placeholder:text-primary-foreground/50 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-primary-foreground/30"
                        />
                        <button type="submit" disabled={processing} className="cursor-pointer rounded-button bg-white px-6 py-3 text-sm font-bold text-primary transition hover:bg-white/90 disabled:opacity-60">
                            {processing ? '...' : 'Subscribe'}
                        </button>
                    </form>
                    {errors.email && <p className="mt-2 text-sm text-red-200">{errors.email}</p>}
                </div>
            </Container>
        </section>
    );
}
