// Cab home / how_it_works — v1: numbered steps joined by a connector line on desktop, stacked on mobile.
import { Container } from '@/components/ui/layout/container';
import StepCard from './components/StepCard';
import type { HowItWorksStep } from './components/types';

export default function HowItWorksV1({ data }: { data: HowItWorksStep[] }) {
    return (
        <section id="how-it-works" className="bg-background2 py-16 md:py-24">
            <Container>
                <div className="mb-12 text-center">
                    <span className="text-sm font-semibold tracking-wider text-primary uppercase">Simple booking</span>
                    <h2 className="mt-2 text-3xl font-bold text-foreground md:text-4xl">How It Works</h2>
                </div>
                <div className="relative grid gap-10 md:grid-cols-3 md:gap-6">
                    <div className="absolute top-7 right-[16%] left-[16%] hidden h-0.5 bg-border md:block" aria-hidden="true" />
                    {data.map((step, index) => (
                        <StepCard key={step.title} step={step} number={index + 1} />
                    ))}
                </div>
            </Container>
        </section>
    );
}
