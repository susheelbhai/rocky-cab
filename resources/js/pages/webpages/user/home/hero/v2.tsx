// Hero v2 — Split layout: text on left with solid bg, image contained on right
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
    };
}

export default function HeroSection({ data }: HeroSectionProps) {
    const slides = data?.heroSliders ?? [];
    useFontAwesome();

    if (slides.length === 0) {
        return <HeroFallback data={data} />;
    }

    if (slides.length === 1) {
        return (
            <section className="relative min-h-screen overflow-hidden">
                <SlideContent slide={slides[0]} isLcp />
            </section>
        );
    }

    return <SliderCarousel slides={slides} />;
}

function SliderCarousel({ slides }: { slides: HeroSlide[] }) {
    const [current, setCurrent] = useState(0);
    const total = slides.length;

    const next = useCallback(() => setCurrent((p) => (p + 1) % total), [total]);
    const prev = useCallback(() => setCurrent((p) => (p - 1 + total) % total), [total]);

    useEffect(() => {
        const timer = setInterval(next, 5000);
        return () => clearInterval(timer);
    }, [next]);

    return (
        <section className="relative min-h-screen overflow-hidden">
            {slides.map((slide, i) => (
                <div
                    key={slide.id}
                    className={`absolute inset-0 transition-all duration-700 ${i === current ? 'opacity-100 translate-y-0 z-10' : 'opacity-0 translate-y-4 z-0'}`}
                >
                    <SlideContent slide={slide} isLcp={i === 0} />
                </div>
            ))}

            {/* Navigation */}
            <div className="absolute bottom-8 left-1/2 z-20 flex -translate-x-1/2 items-center gap-4">
                <button onClick={prev} className="cursor-pointer rounded-full bg-primary/20 p-2 text-primary backdrop-blur-sm transition hover:bg-primary/40" aria-label="Previous">
                    <svg className="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" /></svg>
                </button>
                {slides.map((_, i) => (
                    <button
                        key={i}
                        onClick={() => setCurrent(i)}
                        className={`h-2 cursor-pointer rounded-full transition-all ${i === current ? 'w-8 bg-primary' : 'w-2 bg-muted-foreground/40'}`}
                        aria-label={`Slide ${i + 1}`}
                    />
                ))}
                <button onClick={next} className="cursor-pointer rounded-full bg-primary/20 p-2 text-primary backdrop-blur-sm transition hover:bg-primary/40" aria-label="Next">
                    <svg className="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" /></svg>
                </button>
            </div>
        </section>
    );
}

function SlideContent({ slide, isLcp = false }: { slide: HeroSlide; isLcp?: boolean }) {
    return (
        <div className="flex min-h-screen w-full">
            {/* Left: Text content with solid background */}
            <div className="flex w-full flex-col justify-center bg-background px-8 py-20 md:w-1/2 md:px-16">
                <div className="max-w-lg">
                    {/* Badge */}
                    {slide.badge_text && (
                        <div className="mb-6">
                            <span
                                className="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-semibold uppercase tracking-wider"
                                style={{ color: slide.badge_color || '#1e40af', backgroundColor: slide.badge_bg_color || '#eff6ff' }}
                            >
                                {slide.badge_text}
                            </span>
                        </div>
                    )}

                    {/* Heading */}
                    <h1
                        className="text-3xl font-black leading-tight tracking-tight md:text-5xl lg:text-6xl"
                        style={{ color: slide.heading_color }}
                    >
                        {slide.heading}
                    </h1>

                    {/* Description */}
                    {slide.description && (
                        <p className="mt-5 text-base leading-relaxed md:text-lg" style={{ color: slide.description_color }}>
                            {slide.description}
                        </p>
                    )}

                    {/* Buttons */}
                    {(slide.button1_text || slide.button2_text) && (
                        <div className="mt-8 flex flex-wrap gap-3">
                            {slide.button1_text && (
                                <a href={slide.button1_url || '#'} target={slide.button1_target} className="cursor-pointer">
                                    <button className={`cursor-pointer rounded-button px-6 py-3 text-sm font-bold uppercase tracking-wider transition ${slide.button1_style === 'filled' ? 'bg-primary text-primary-foreground hover:bg-primary/90' : 'border-2 border-primary text-primary hover:bg-primary hover:text-primary-foreground'}`}>
                                        {slide.button1_text}
                                    </button>
                                </a>
                            )}
                            {slide.button2_text && (
                                <a href={slide.button2_url || '#'} target={slide.button2_target} className="cursor-pointer">
                                    <button className={`cursor-pointer rounded-button px-6 py-3 text-sm font-bold uppercase tracking-wider transition ${slide.button2_style === 'filled' ? 'bg-primary text-primary-foreground hover:bg-primary/90' : 'border-2 border-primary text-primary hover:bg-primary hover:text-primary-foreground'}`}>
                                        {slide.button2_text}
                                    </button>
                                </a>
                            )}
                        </div>
                    )}

                    {/* Features */}
                    {slide.features_json && slide.features_json.length > 0 && (
                        <div className="mt-10 flex flex-wrap gap-6 border-t border-border pt-6">
                            {slide.features_json.map((item, i) => (
                                <div key={i} className="flex items-center gap-2">
                                    {item.icon && <i className={`${item.icon} text-primary`} />}
                                    <span className="text-xs font-semibold uppercase tracking-wider text-muted-foreground">
                                        {item.label}
                                    </span>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </div>

            {/* Right: Image area */}
            <div className="relative hidden w-1/2 md:block">
                <HeroBackgroundImage slide={slide} isLcp={isLcp} />
                {/* Overlay */}
                {slide.overlay_color && slide.overlay_opacity > 0 && (
                    <div className="absolute inset-0" style={{ backgroundColor: slide.overlay_color, opacity: slide.overlay_opacity / 100 }} />
                )}
                {/* Foreground image */}
                {slide.foreground_image && (
                    <div className="absolute inset-0 flex items-center justify-center p-8">
                        <img src={slide.foreground_image} alt="" className="max-h-full max-w-full object-contain drop-shadow-2xl" />
                    </div>
                )}
            </div>
        </div>
    );
}

function HeroFallback({ data }: HeroSectionProps) {
    const bannerImage = data?.data?.banner_image;
    return (
        <section className="relative flex min-h-screen overflow-hidden">
            <div className="flex w-full flex-col justify-center bg-background px-8 py-20 md:w-1/2 md:px-16">
                <h1 className="text-4xl font-black leading-tight md:text-6xl">
                    <div dangerouslySetInnerHTML={{ __html: data?.data?.banner_heading || '' }} />
                </h1>
                <div className="mt-6 max-w-md text-muted-foreground">
                    <div dangerouslySetInnerHTML={{ __html: data?.data?.banner_description || '' }} />
                </div>
            </div>
            {bannerImage && (
                <div className="relative hidden w-1/2 md:block">
                    <img src={bannerImage} alt="" className="absolute inset-0 h-full w-full object-cover" />
                </div>
            )}
        </section>
    );
}
