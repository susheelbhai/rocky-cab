// Marquee v1 — full-width horizontal scroll below header
import { Container } from '@/components/ui/layout/container';

interface MarqueeItem {
    id: number;
    text: string;
    url: string | null;
    target: string;
}

interface MarqueeProps {
    data: MarqueeItem[];
    speed?: number;
}

export default function MarqueeSection({ data, speed = 30 }: MarqueeProps) {
    if (!data || data.length === 0) return null;

    return (
        <section className="overflow-hidden bg-primary py-2">
            <div
                className="animate-marquee flex whitespace-nowrap"
                style={{ animationDuration: `${speed}s` }}
            >
                {/* Duplicate items for seamless loop */}
                {[...data, ...data].map((item, index) => (
                    <span key={`${item.id}-${index}`} className="mx-6 inline-flex items-center text-sm font-medium text-primary-foreground">
                        {item.url ? (
                            <a
                                href={item.url}
                                target={item.target}
                                rel={item.target === '_blank' ? 'noopener noreferrer' : undefined}
                                className="cursor-pointer hover:underline"
                            >
                                {item.text}
                            </a>
                        ) : (
                            <span>{item.text}</span>
                        )}
                        <span className="ml-6 text-primary-foreground/50">•</span>
                    </span>
                ))}
            </div>
        </section>
    );
}
