// About Story v1 — Editorial layout with drop cap
import { Container } from '@/components/ui/layout/container';
import { type AboutPageData } from '../types';

interface Props {
    data: AboutPageData;
}

export default function StoryV1({ data }: Props) {
    return (
        <section className="py-12 md:py-32 relative">
            <div className="absolute inset-0 opacity-[0.02]" style={{ backgroundImage: 'radial-gradient(circle, currentColor 1px, transparent 1px)', backgroundSize: '40px 40px' }} />

            <Container className="relative px-6 md:px-4">
                <div className="flex items-center gap-4 mb-8 md:mb-16">
                    <div className="h-px flex-1 bg-border" />
                    <span className="text-xs font-bold uppercase tracking-[0.3em] text-muted-foreground">Our Story</span>
                    <div className="h-px flex-1 bg-border" />
                </div>

                <div className="grid md:grid-cols-12 gap-8 md:gap-12">
                    <div className="hidden md:flex md:col-span-2 items-start justify-center">
                        <span className="text-[180px] font-black leading-none text-primary/10 select-none">
                            &ldquo;
                        </span>
                    </div>

                    <div className="md:col-span-5">
                        <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-relaxed md:prose-lg prose-strong:text-foreground">
                            <div dangerouslySetInnerHTML={{ __html: data.para1 }} />
                        </div>
                    </div>

                    <div className="md:col-span-5 md:pt-12">
                        <div className="prose max-w-none text-muted-foreground prose-p:mb-5 prose-p:leading-relaxed">
                            <div dangerouslySetInnerHTML={{ __html: data.para2 }} />
                        </div>
                    </div>
                </div>
            </Container>
        </section>
    );
}
