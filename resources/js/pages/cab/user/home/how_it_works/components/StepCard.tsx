import type { HowItWorksStep } from './types';

export default function StepCard({ step, number }: { step: HowItWorksStep; number: number }) {
    return (
        <div className="relative flex flex-col items-center text-center">
            <div className="relative z-10 flex h-14 w-14 items-center justify-center rounded-full bg-primary text-xl font-bold text-primary-foreground ring-8 ring-background2">
                {number}
            </div>
            <h3 className="mt-5 text-lg font-semibold text-foreground">{step.title}</h3>
            <p className="mt-2 max-w-xs text-sm leading-relaxed text-muted-foreground">{step.description}</p>
        </div>
    );
}
