import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

export function ComingSoonAtmosphere({
    children,
    className,
}: {
    children: ReactNode;
    className?: string;
}) {
    return (
        <div
            className={cn(
                'dark relative min-h-screen overflow-hidden bg-background text-foreground',
                className,
            )}
            style={{
                backgroundImage:
                    'radial-gradient(circle at 20% 20%, color-mix(in oklab, var(--primary) 35%, transparent), transparent 30%), radial-gradient(circle at 80% 80%, color-mix(in oklab, var(--secondary) 35%, transparent), transparent 30%)',
            }}
        >
            <style>{`
                @keyframes coming-soon-shine {
                    from { transform: translateX(-30%) rotate(20deg); }
                    to { transform: translateX(30%) rotate(20deg); }
                }
                @keyframes coming-soon-float {
                    0%, 100% { transform: translateY(0); }
                    50% { transform: translateY(-25px); }
                }
            `}</style>
            <div
                className="pointer-events-none fixed inset-[-50%] bg-gradient-to-r from-transparent via-white/4 to-transparent"
                style={{ animation: 'coming-soon-shine 8s linear infinite' }}
            />
            <div
                className="pointer-events-none fixed top-[10%] left-[5%] h-[180px] w-[180px] rounded-full bg-primary/20 opacity-50 blur-[1px]"
                style={{ animation: 'coming-soon-float 7s ease-in-out infinite' }}
            />
            <div
                className="pointer-events-none fixed right-[5%] -bottom-20 h-[250px] w-[250px] rounded-full bg-secondary/20 opacity-50 blur-[1px]"
                style={{ animation: 'coming-soon-float 7s ease-in-out infinite', animationDelay: '2s' }}
            />
            {children}
        </div>
    );
}
