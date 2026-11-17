import { useEffect, useRef, useState } from 'react';
import { Container } from '@/components/ui/layout/container';
import type { StatData } from '../types';

function useCountUp(end: number, duration: number = 2000, start: boolean = false) {
    const [count, setCount] = useState(0);

    useEffect(() => {
        if (!start) return;
        let startTime: number | null = null;
        let animationFrame: number;

        const animate = (timestamp: number) => {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            setCount(Math.floor(progress * end));
            if (progress < 1) {
                animationFrame = requestAnimationFrame(animate);
            }
        };

        animationFrame = requestAnimationFrame(animate);
        return () => cancelAnimationFrame(animationFrame);
    }, [end, duration, start]);

    return count;
}

function StatItem({ value, label, started }: { value: string; label: string; started: boolean }) {
    const numericMatch = value.match(/^(\d+)/);
    const numericValue = numericMatch ? parseInt(numericMatch[1], 10) : 0;
    const suffix = value.replace(/^\d+/, '');
    const count = useCountUp(numericValue, 2000, started);

    return (
        <div className="text-center">
            <p className="text-3xl font-bold text-primary-foreground md:text-4xl">
                {numericValue > 0 ? `${count}${suffix}` : value}
            </p>
            <p className="mt-1 text-sm text-primary-foreground/80">{label}</p>
        </div>
    );
}

export default function StatsSection({ data }: { data: StatData[] }) {
    const sectionRef = useRef<HTMLElement | null>(null);
    const [started, setStarted] = useState(false);

    useEffect(() => {
        const el = sectionRef.current;
        if (!el) return;

        const observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting && !started) {
                    setStarted(true);
                }
            },
            { threshold: 0.3 }
        );

        observer.observe(el);
        return () => observer.unobserve(el);
    }, [started]);

    if (!data || data.length === 0) return null;

    return (
        <section ref={sectionRef} className="bg-primary py-14 md:py-20">
            <Container className="px-6 md:px-4">
                <div className="grid grid-cols-2 gap-8 text-center md:grid-cols-4">
                    {data.map((stat, i) => (
                        <StatItem key={i} value={stat.value} label={stat.label} started={started} />
                    ))}
                </div>
            </Container>
        </section>
    );
}
