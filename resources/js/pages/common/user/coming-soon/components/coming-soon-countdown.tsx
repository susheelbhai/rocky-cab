import type { CountdownParts } from '../use-countdown';
import { cn } from '@/lib/utils';

const units: Array<{ key: keyof CountdownParts; label: string }> = [
    { key: 'days', label: 'Days' },
    { key: 'hours', label: 'Hours' },
    { key: 'minutes', label: 'Minutes' },
    { key: 'seconds', label: 'Seconds' },
];

export function ComingSoonCountdown({
    parts,
    className,
    variant = 'default',
}: {
    parts: CountdownParts;
    className?: string;
    variant?: 'default' | 'strip';
}) {
    const isStrip = variant === 'strip';

    return (
        <div
            className={cn(
                isStrip ? 'grid w-full grid-cols-2 border-t border-white/10 md:grid-cols-4' : 'mb-11 flex flex-wrap justify-center gap-4',
                className,
            )}
        >
            {units.map((unit, index) => (
                <div
                    key={unit.key}
                    className={
                        isStrip
                            ? cn(
                                  'px-4 py-5 md:px-6 md:py-8',
                                  index < 3 && 'md:border-r md:border-white/10',
                                  index % 2 === 0 && 'max-md:border-r max-md:border-white/10',
                                  index < 2 && 'max-md:border-b max-md:border-white/10',
                              )
                            : 'rounded-div min-w-[75px] border border-white/10 bg-white/5 px-2.5 py-3.5 backdrop-blur-md sm:min-w-[95px] sm:px-4 sm:py-[18px]'
                    }
                >
                    <span
                        className={
                            isStrip
                                ? 'block text-[clamp(2.25rem,7vw,4.75rem)] leading-none font-extrabold tracking-tighter'
                                : 'block text-[25px] font-bold sm:text-[32px]'
                        }
                    >
                        {parts[unit.key]}
                    </span>
                    <span className="mt-1.5 block text-[11px] uppercase tracking-widest text-muted-foreground">
                        {unit.label}
                    </span>
                </div>
            ))}
        </div>
    );
}
