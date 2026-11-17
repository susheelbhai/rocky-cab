import type { HeroSlide } from '../types';

interface HeroBackgroundImageProps {
    slide: HeroSlide;
    isLcp?: boolean;
    className?: string;
}

export default function HeroBackgroundImage({
    slide,
    isLcp = false,
    className = 'absolute inset-0 h-full w-full object-cover',
}: HeroBackgroundImageProps) {
    if (!slide.background_image) {
        return null;
    }

    return (
        <img
            src={slide.background_image}
            srcSet={slide.background_image_srcset || undefined}
            sizes={slide.background_image_srcset ? (slide.background_image_sizes || '100vw') : undefined}
            alt={slide.heading?.trim() || 'Hero'}
            aria-hidden={slide.heading?.trim() ? true : undefined}
            width={1920}
            height={1080}
            loading={isLcp ? 'eager' : 'lazy'}
            decoding="async"
            className={className}
        />
    );
}
