// About CTA v2 — Gradient strip (same layout as v1)
import { Container } from '@/components/ui/layout/container';
import { type AboutHeroData } from '../types';

interface Props {
    hero: AboutHeroData;
}

export default function CtaV2({ hero }: Props) {
    return (
        <section className="py-12 md:py-16 bg-linear-to-r from-primary/5 via-card to-accent/5 border-t border-border">
            <Container className="px-6 md:px-4">
                <div className="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div>
                        <h3 className="text-2xl md:text-3xl font-bold">{hero?.cta_title ?? 'Ready to work with us?'}</h3>
                        <p className="text-muted-foreground mt-1">{hero?.cta_subtitle ?? "Let's build something meaningful together."}</p>
                    </div>
                    <a href="#appointment" className="cursor-pointer">
                        <button className="cursor-pointer rounded-button bg-primary px-8 py-3.5 text-sm font-bold uppercase tracking-wider text-primary-foreground transition-all hover:bg-primary/90 hover:shadow-lg hover:shadow-primary/20">
                            Get in Touch
                        </button>
                    </a>
                </div>
            </Container>
        </section>
    );
}
