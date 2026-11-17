import { Container } from '@/components/ui/layout/container';

export default function TestimonialSection(data: any) {
    return data.data.length === 0 ? null : (
        <section id="testimonials" className="bg-background py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mb-12 text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">Testimonials</span>
                    <h2 className="mt-3 text-3xl font-black tracking-tight md:text-4xl">What People Say About Us</h2>
                </div>

                <div className="mx-auto max-w-4xl space-y-6">
                    {data.data.map((testimonial: any) => (
                        <div key={testimonial.id} className="flex gap-5 rounded-div border border-border bg-card p-6 shadow-sm transition hover:shadow-md md:p-8">
                            <div className="shrink-0">
                                <img
                                    src={testimonial.image}
                                    alt={testimonial.name}
                                    className="h-14 w-14 rounded-full object-cover ring-2 ring-primary/20"
                                />
                            </div>
                            <div>
                                <p className="text-sm leading-relaxed text-muted-foreground md:text-base">&ldquo;{testimonial.message}&rdquo;</p>
                                <div className="mt-3">
                                    <p className="text-sm font-bold text-foreground">{testimonial.name}</p>
                                    <p className="text-xs text-primary">{testimonial.designation}{testimonial.organisation ? `, ${testimonial.organisation}` : ''}</p>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </Container>
        </section>
    );
}
