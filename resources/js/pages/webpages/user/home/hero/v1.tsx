import { useCallback, useEffect, useState } from 'react';
import { Container } from '@/components/ui/layout/container';
import { useFontAwesome } from '@/hooks/use-font-awesome';
import type { HeroSlide } from '../types';
import HeroBackgroundImage from './hero-background-image';

interface HeroSectionProps {
    data?: {
        appData?: { name?: string; whatsapp?: string };
        data?: { banner_image?: string; banner_heading?: string; banner_description?: string };
        heroData?: { badge?: string; highlights?: Array<{ icon: string; label: string }> };
        heroSliders?: HeroSlide[];
        heroFallbackSrcset?: string | null;
    };
}

export default function HeroSection({ data }: HeroSectionProps) {
    const slides = data?.heroSliders ?? [];
    useFontAwesome();

    // Fallback: if no hero sliders in DB, show old static banner
    if (slides.length === 0) {
        return <HeroFallback data={data} />;
    }

    if (slides.length === 1) {
        return <SingleSlide slide={slides[0]} isLcp />;
    }

    return <SliderCarousel slides={slides} />;
}

/* ─── Single Static Slide ─── */
function SingleSlide({ slide, isLcp = false }: { slide: HeroSlide; isLcp?: boolean }) {
    return (
        <section className="relative min-h-[70svh] overflow-hidden md:min-h-[calc(100vh-var(--header-height,0px))]">
            <SlideContent slide={slide} isLcp={isLcp} />
        </section>
    );
}

/* ─── Multi-Slide Carousel ─── */
function SliderCarousel({ slides }: { slides: HeroSlide[] }) {
    const [current, setCurrent] = useState(0);
    const total = slides.length;

    const next = useCallback(() => setCurrent((p) => (p + 1) % total), [total]);
    const prev = useCallback(() => setCurrent((p) => (p - 1 + total) % total), [total]);

    // Auto-play
    useEffect(() => {
        const timer = setInterval(next, 5000);
        return () => clearInterval(timer);
    }, [next]);

    return (
        <section className="relative min-h-[calc(100vh-var(--header-height,0px))] overflow-hidden">
            {slides.map((slide, i) => (
                <div
                    key={slide.id}
                    className={`absolute inset-0 transition-opacity duration-700 ${i === current ? 'opacity-100 z-10' : 'opacity-0 z-0'}`}
                >
                    <SlideContent slide={slide} isLcp={i === 0} />
                </div>
            ))}

            {/* Navigation Arrows */}
            <button
                onClick={prev}
                className="absolute left-4 top-1/2 z-20 -translate-y-1/2 cursor-pointer rounded-full bg-black/30 p-3 text-white backdrop-blur-sm transition hover:bg-black/50"
                aria-label="Previous slide"
            >
                <svg className="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" /></svg>
            </button>
            <button
                onClick={next}
                className="absolute right-4 top-1/2 z-20 -translate-y-1/2 cursor-pointer rounded-full bg-black/30 p-3 text-white backdrop-blur-sm transition hover:bg-black/50"
                aria-label="Next slide"
            >
                <svg className="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" /></svg>
            </button>

            {/* Dots */}
            <div className="absolute bottom-6 left-1/2 z-20 flex -translate-x-1/2 gap-2">
                {slides.map((_, i) => (
                    <button
                        key={i}
                        onClick={() => setCurrent(i)}
                        className={`h-2.5 w-2.5 cursor-pointer rounded-full transition ${i === current ? 'bg-primary w-6' : 'bg-white/60'}`}
                        aria-label={`Go to slide ${i + 1}`}
                    />
                ))}
            </div>
        </section>
    );
}

function safeColor(value: string | null | undefined, fallback: string): string {
    const color = (value ?? '').trim();

    return /^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/.test(color) ? color : fallback;
}

function safePercent(value: string | number | null | undefined, fallback: string): string {
    const raw = String(value ?? '').trim().replace(/%$/, '');

    return /^\d+(\.\d+)?$/.test(raw) ? `${raw}%` : fallback;
}

function safeLength(value: string | number | null | undefined): string | null {
    const length = String(value ?? '').trim();

    if (!/^-?\d+(\.\d+)?(px|rem|em|%|vh|vw)$/.test(length)) {
        return null;
    }

    return length;
}

function safeOpacity(value: number | null | undefined): string {
    const opacity = Number(value ?? 0);

    if (!Number.isFinite(opacity)) {
        return '0';
    }

    return String(Math.min(100, Math.max(0, opacity)) / 100);
}

/** Dynamic slide values live in a stylesheet, not style attributes. */
function heroSlideCss(slide: HeroSlide): string {
    const scope = `#hero-slide-${Number(slide.id)}`;
    const copy = [`max-width: ${safePercent(slide.text_width, '50%')}`];
    const textOffsetX = safeLength(slide.text_offset_x);
    const textOffsetY = safeLength(slide.text_offset_y);

    if (textOffsetX && slide.text_position_x === 'left') {
        copy.push(`margin-left: ${textOffsetX}`);
    }

    if (textOffsetX && slide.text_position_x === 'right') {
        copy.push(`margin-right: ${textOffsetX}`);
    }

    if (textOffsetY) {
        copy.push(`margin-top: ${textOffsetY}`);
    }

    const rules = [
        `${scope} .hero-slide-copy { ${copy.join('; ')}; }`,
        `${scope} .hero-slide-heading { color: ${safeColor(slide.heading_color, '#1e293b')}; }`,
        `${scope} .hero-slide-description { color: ${safeColor(slide.description_color, '#475569')}; }`,
        `${scope} .hero-slide-badge { color: ${safeColor(slide.badge_color, '#1e40af')}; background-color: ${safeColor(slide.badge_bg_color, '#eff6ff')}; }`,
    ];

    if (slide.overlay_color && slide.overlay_opacity > 0) {
        rules.push(`${scope} .hero-slide-overlay { background-color: ${safeColor(slide.overlay_color, 'transparent')}; opacity: ${safeOpacity(slide.overlay_opacity)}; }`);
    }

    const foreground = [`width: ${safePercent(slide.foreground_width, '40%')}`];
    const foregroundOffsetX = safeLength(slide.foreground_offset_x);
    const foregroundOffsetY = safeLength(slide.foreground_offset_y);

    if (foregroundOffsetX && (slide.foreground_position_x || 'right') === 'left') {
        foreground.push(`margin-left: ${foregroundOffsetX}`);
    }

    if (foregroundOffsetX && (slide.foreground_position_x || 'right') === 'right') {
        foreground.push(`margin-right: ${foregroundOffsetX}`);
    }

    if (foregroundOffsetY) {
        foreground.push(`margin-top: ${foregroundOffsetY}`);
    }

    rules.push(`${scope} .hero-slide-foreground { ${foreground.join('; ')}; }`);

    if (slide.buttons_position === 'custom') {
        const buttonShift = [];
        const buttonOffsetX = safeLength(slide.buttons_offset_x);
        const buttonOffsetY = safeLength(slide.buttons_offset_y);

        if (buttonOffsetX) {
            buttonShift.push(`margin-left: ${buttonOffsetX}`);
        }

        if (buttonOffsetY) {
            buttonShift.push(`margin-top: ${buttonOffsetY}`);
        }

        if (buttonShift.length > 0) {
            rules.push(`${scope} .hero-slide-buttons { ${buttonShift.join('; ')}; }`);
        }
    }

    return rules.join('\n');
}

/* ─── Slide Content (shared between single + carousel) ─── */
function SlideContent({ slide, isLcp = false }: { slide: HeroSlide; isLcp?: boolean }) {
    const textAlignX = slide.text_position_x;
    const textAlignY = slide.text_position_y;
    const textAlignment = slide.text_alignment || 'left';

    // Build positioning classes for text container
    const justifyMap: Record<string, string> = { left: 'justify-start', center: 'justify-center', right: 'justify-end' };
    const textAlignMap: Record<string, string> = { left: 'text-left', center: 'text-center', right: 'text-right' };

    // Foreground image positioning
    const fgPosX = slide.foreground_position_x || 'right';
    const fgPosY = slide.foreground_position_y || 'center';

    const fgJustify: Record<string, string> = { left: 'left-0', center: 'left-1/2 -translate-x-1/2', right: 'right-0' };
    const fgAlign: Record<string, string> = { top: 'top-0', center: 'top-1/2 -translate-y-1/2', bottom: 'bottom-0' };

    return (
        <div id={`hero-slide-${slide.id}`} className="relative flex min-h-[70svh] w-full pt-24 pb-10 md:min-h-[calc(100vh-var(--header-height,0px))] md:pt-0 md:pb-0">
            <style>{heroSlideCss(slide)}</style>
            <HeroBackgroundImage slide={slide} isLcp={isLcp} />

            {/* Overlay */}
            {slide.overlay_color && slide.overlay_opacity > 0 && (
                <div className="hero-slide-overlay absolute inset-0" />
            )}

            {/* Foreground Image */}
            {slide.foreground_image && (
                <div
                    className={`hero-slide-foreground absolute ${fgJustify[fgPosX] || 'right-0'} ${fgAlign[fgPosY] || 'top-1/2 -translate-y-1/2'} z-[1] hidden md:block`}
                >
                    <img src={slide.foreground_image} alt="" width={800} height={800} className="h-auto w-full object-contain" />
                </div>
            )}

            {/* Text Content */}
            <Container className={`relative z-[2] flex w-full items-start px-6 pt-[var(--slide-pt,0px)] md:min-h-[calc(100vh-var(--header-height,0px))] md:px-4 ${justifyMap[textAlignX] || 'justify-start'} ${textAlignY === 'top' ? 'md:items-start' : textAlignY === 'bottom' ? 'md:items-end' : 'md:items-center'}`}>
                <div
                    className={`hero-slide-copy flex w-full flex-col max-lg:!max-w-full ${textAlignMap[textAlignment] || 'text-left'}`}
                >
                    {/* Badge */}
                    {slide.badge_text && (
                        <div className="mb-5 self-start">
                            <span
                                className="hero-slide-badge inline-flex w-fit max-w-full items-center gap-1.5 rounded-full px-3 py-1.5 text-[10px] font-semibold uppercase tracking-wide shadow-sm backdrop-blur-sm md:gap-2 md:px-4 md:text-[11px] md:font-bold md:tracking-widest"
                            >
                                <span className="h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400 md:h-2 md:w-2" />
                                {slide.badge_text}
                            </span>
                        </div>
                    )}

                    {/* Heading */}
                    <h1 className="hero-slide-heading max-md:max-w-[75%] text-3xl leading-tight font-bold md:max-w-[70%] md:text-5xl lg:max-w-none lg:text-6xl">
                        {slide.heading}
                    </h1>

                    {/* Description */}
                    {slide.description && (
                        <p className="hero-slide-description mt-6 max-w-md max-md:!max-w-[75%] text-base leading-relaxed md:!max-w-[70%] md:text-lg lg:!max-w-md">
                            {slide.description}
                        </p>
                    )}

                    {/* Buttons */}
                    {(slide.button1_text || slide.button2_text) && (
                        <div className="hero-slide-buttons mt-8 flex w-full flex-wrap gap-4">
                            {slide.button1_text && (
                                <a href={slide.button1_url || '#'} target={slide.button1_target} className="inline-flex cursor-pointer">
                                    <button
                                        className={`cursor-pointer inline-flex min-h-11 items-center justify-center rounded-button px-6 py-3 font-semibold transition ${
                                            slide.button1_style === 'filled'
                                                ? 'bg-primary text-primary-foreground hover:bg-primary/80'
                                                : 'border border-primary text-primary hover:bg-primary hover:text-primary-foreground'
                                        }`}
                                    >
                                        {slide.button1_text}
                                    </button>
                                </a>
                            )}
                            {slide.button2_text && (
                                <a href={slide.button2_url || '#'} target={slide.button2_target} className="inline-flex cursor-pointer">
                                    <button
                                        className={`cursor-pointer inline-flex min-h-11 items-center justify-center rounded-button px-6 py-3 font-semibold transition ${
                                            slide.button2_style === 'filled'
                                                ? 'bg-primary text-primary-foreground hover:bg-primary/80'
                                                : 'border border-primary text-primary hover:bg-primary hover:text-primary-foreground'
                                        }`}
                                    >
                                        {slide.button2_text}
                                    </button>
                                </a>
                            )}
                        </div>
                    )}

                    {/* Feature Highlights */}
                    {slide.features_json && slide.features_json.length > 0 && (
                        <div className="mt-10 border-t border-border/50 pt-6">
                            <div className="grid grid-cols-2 gap-4 md:grid-cols-4 md:gap-4">
                                {slide.features_json.map((item, i) => (
                                    <div key={i} className="flex flex-col items-center gap-2 text-center">
                                        {item.icon && (
                                            <div className="inline-flex items-center justify-center rounded-div bg-primary/20 p-3">
                                                <i className={`${item.icon} text-3xl text-primary-foreground`} />
                                            </div>
                                        )}
                                        <span className="text-xs font-semibold uppercase tracking-wider text-foreground">
                                            {item.label}
                                        </span>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}
                </div>
            </Container>
        </div>
    );
}

/* ─── Fallback: original static hero when no DB slides exist ─── */
function HeroFallback({ data }: HeroSectionProps) {
    const bannerImage = data?.data?.banner_image;
    const bannerSrcset = data?.heroFallbackSrcset;
    const heroData = data?.heroData;

    return (
        <section
            id="home"
            className={`relative min-h-[calc(100vh-var(--header-height,0px))] overflow-hidden pt-24 text-left md:pt-32 ${bannerImage ? 'bg-transparent' : 'bg-background'}`}
        >
            {bannerImage && (
                <img
                    src={bannerImage}
                    srcSet={bannerSrcset || undefined}
                    sizes={bannerSrcset ? '100vw' : undefined}
                    alt={(data?.data?.banner_heading || '').replace(/<[^>]*>/g, '').trim() || 'Hero'}
                    width={1920}
                    height={1080}
                    loading="eager"
                    decoding="async"
                    className="absolute inset-0 h-full w-full object-cover"
                />
            )}
            <Container className="relative z-10 flex min-h-[calc(100vh-var(--header-height,0px)-8rem)] flex-col justify-center px-6 md:grid md:grid-cols-2 md:gap-8 md:px-4">
                <div className="flex flex-col justify-center">
                    {heroData?.badge && (
                        <div className="mb-5">
                            <span className="inline-flex items-center gap-2 rounded-full bg-card/80 px-4 py-1.5 text-[11px] font-bold uppercase tracking-widest text-foreground/80 shadow-sm backdrop-blur-sm">
                                <span className="h-2 w-2 rounded-full bg-amber-400" />
                                {heroData.badge}
                            </span>
                        </div>
                    )}
                    <h1 className="text-4xl leading-tight font-bold md:text-6xl">
                        <div dangerouslySetInnerHTML={{ __html: data?.data?.banner_heading || '' }} />
                    </h1>
                    <div className="mt-6 max-w-md text-muted-foreground">
                        <div dangerouslySetInnerHTML={{ __html: data?.data?.banner_description || '' }} />
                    </div>
                    {heroData?.highlights && heroData.highlights.length > 0 && (
                        <div className="mt-10 border-t border-border/50 pt-6">
                            <div className="flex flex-wrap gap-6 md:gap-8">
                                {heroData.highlights.map((item, i) => (
                                    <div key={i} className="flex flex-col items-center gap-2 text-center">
                                        <span className="h-6 w-6 text-primary [&>svg]:h-full [&>svg]:w-full" dangerouslySetInnerHTML={{ __html: item.icon }} />
                                        <span className="text-xs font-semibold uppercase tracking-wider text-foreground">{item.label}</span>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}
                </div>
                <div className="h-20 md:h-auto"></div>
            </Container>
        </section>
    );
}
