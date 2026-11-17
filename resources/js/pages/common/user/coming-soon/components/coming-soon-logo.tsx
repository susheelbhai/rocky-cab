import { cn } from '@/lib/utils';

export function ComingSoonLogo({
    url,
    mark,
    alt,
    className,
}: {
    url: string | null;
    mark: string;
    alt: string;
    className?: string;
}) {
    if (url) {
        return (
            <img
                src={url}
                alt={alt}
                className={cn('h-12 w-auto object-contain', className)}
            />
        );
    }

    return (
        <div
            className={cn(
                'rounded-div flex h-[70px] w-[70px] items-center justify-center border border-white/12 bg-white/8 text-[28px] font-bold shadow-xl',
                className,
            )}
        >
            {mark}
        </div>
    );
}
