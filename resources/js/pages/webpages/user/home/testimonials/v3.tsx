import { Container } from '@/components/ui/layout/container';
import { Quote } from 'lucide-react';

export default function TestimonialSection(data: any) {
    return data.data.length === 0 ? null : (
        <section id="testimonials" className="bg-primary py-20 text-primary-foreground md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mb-12 text-center">
                    <span className="text-xs font-bold uppercase tracking-widest text-primary-foreground/60">Testimonials</span>
                    <h2 className="mt-3 text-3xl font-black tracking-tight md:text-4xl">Voices of Trust</h2>
                </div>

                <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    {data.data.map((testimonial: any) => (
                        <div key={testimonial.id} className="relative rounded-div bg-primary-foreground/10 p-6 backdrop-blur-sm">
                            <Quote className="mb-3 h-6 w-6 text-primary-foreground/30" />
                            <p className="text-sm leading-relaxed text-primary-foreground/80 md:text-base">{testimonial.message}</p>
                            <div className="mt-5 flex items-center gap-3 border-t border-primary-foreground/10 pt-4">
                                <img src={testimonial.image} alt={testimonial.name} className="h-10 w-10 rounded-full object-cover" />
                                <div>
                                    <p className="text-sm font-bold">{testimonial.name}</p>
                                    <p className="text-xs text-primary-foreground/60">{testimonial.designation}</p>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </Container>
        </section>
    );
}
