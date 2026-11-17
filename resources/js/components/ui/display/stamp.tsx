import { cn } from '@/lib/utils';

interface StampProps {
    label: string;
    className?: string;
}

/**
 * Rubber-stamp style SVG overlay. Position/size/color via className
 * (e.g. absolute placement + text-success). Uses currentColor for stroke/fill.
 */
export default function Stamp({ label, className }: StampProps) {
    const fontSize = label.length > 10 ? 18 : label.length > 7 ? 22 : 26;

    return (
        <svg
            viewBox="0 0 180 90"
            className={cn(
                'pointer-events-none absolute top-1/2 right-6 z-10 h-20 w-40 -translate-y-1/2 -rotate-[18deg] opacity-90',
                className,
            )}
            aria-hidden="true"
        >
            <rect
                x="4"
                y="8"
                width="172"
                height="74"
                rx="8"
                fill="none"
                stroke="currentColor"
                strokeWidth="4"
            />
            <rect
                x="12"
                y="16"
                width="156"
                height="58"
                rx="4"
                fill="none"
                stroke="currentColor"
                strokeWidth="2"
            />
            <text
                x="90"
                y="55"
                textAnchor="middle"
                fill="currentColor"
                fontSize={fontSize}
                fontWeight="800"
                letterSpacing="4"
                fontFamily="ui-sans-serif, system-ui, sans-serif"
            >
                {label}
            </text>
        </svg>
    );
}
