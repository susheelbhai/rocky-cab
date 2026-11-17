// Hero v3 — Centered text over full-bleed image with decorative elements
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
        const timer = setInterval(next, 6000);
        return () => clearInterval(timer);
    }, [next]);

    return (
        <section className="relative min-h-screen overflow-hidden">
            {slides.map((slide, i) => (
                <div
                    key={slide.id}
                    className={`absolute inset-0 transition-all duration-1000 ease-in-out ${i === current ? 'opacity-100 scale-100 z-10' : 'opacity-0 scale-105 z-0'}`}
                >
                    <SlideContent slide={slide} isLcp={i === 0} />
                </div>
            ))}

            {/* Side arrows */}
            <button onClick={prev} className="absolute left-6 top-1/2 z-20 -translate-y-1/2 cursor-pointer rounded-full border border-white/30 bg-white/10 p-3 text-white backdrop-blur-md transition hover:bg-white/20" aria-label="Previous">
                <svg className="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 19l-7-7 7-7" /></svg>
            </button>
            <button onClick={next} className="absolute right-6 top-1/2 z-20 -translate-y-1/2 cursor-pointer rounded-full border border-white/30 bg-white/10 p-3 text-white backdrop-blur-md transition hover:bg-white/20" aria-label="Next">
                <svg className="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" /></svg>
            </button>

            {/* Progress bar */}
            <div className="absolute bottom-0 left-0 z-20 flex w-full">
                {slides.map((_, i) => (
                    <button
                        key={i}
                        onClick={() => setCurrent(i)}
                        className={`h-1 cursor-pointer flex-1 transition-all duration-300 ${i === current ? 'bg-primary' : 'bg-white/20'}`}
                        aria-label={`Slide ${i + 1}`}
                    />
                ))}
            </div>
        </section>
    );
}

function SlideContent({ slide, isLcp = false }: { slide: HeroSlide; isLcp?: boolean }) {
    return (
        <div className="relative flex min-h-screen w-full items-center justify-center">
            {/* Background */}
            <HeroBackgroundImage slide={slide} isLcp={isLcp} />

            {/* Dark overlay for text readability */}
            <div className="absolute inset-0 bg-black/40" style={{
                backgroundColor: slide.overlay_color || 'rgba(0,0,0,0.4)',
                opacity: slide.overlay_opacity > 0 ? slide.overlay_opacity / 100 : 0.4,
            }} />

            {/* Decorative blobs */}
            <div className="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-primary/10 blur-3xl" />
            <div className="absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-accent/10 blur-3xl" />

            {/* Content — centered */}
            <Container className="relative z-10 px-6 text-center md:px-4">
                <div className="mx-auto max-w-3xl">
                    {/* Badge */}
                    {slide.badge_text && (
                        <div className="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-5 py-2 backdrop-blur-sm">
                            <span className="h-2 w-2 rounded-full bg-primary" />
                            <span className="text-xs font-bold uppercase tracking-widest text-white">
                                {slide.badge_text}
                            </span>
                        </div>
                    )}

                    {/* Heading */}
                    <h1 className="text-4xl font-black leading-tight text-white md:text-6xl lg:text-7xl">
                        {slide.heading}
                    </h1>

                    {/* Description */}
                    {slide.description && (
                        <p className="mx-auto mt-6 max-w-xl text-base leading-relaxed text-white/80 md:text-lg">
                            {slide.description}
                        </p>
                    )}

                    {/* Buttons */}
                    {(slide.button1_text || slide.button2_text) && (
                        <div className="mt-10 flex flex-wrap justify-center gap-4">
                            {slide.button1_text && (
                                <a href={slide.button1_url || '#'} target={slide.button1_target} className="cursor-pointer">
                                    <button className={`cursor-pointer rounded-button px-8 py-3.5 text-sm font-bold uppercase tracking-wider transition ${slide.button1_style === 'filled' ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/30 hover:bg-primary/90' : 'border-2 border-white text-white hover:bg-white hover:text-black'}`}>
                                        {slide.button1_text}
                                    </button>
                                </a>
                            )}
                            {slide.button2_text && (
                                <a href={slide.button2_url || '#'} target={slide.button2_target} className="cursor-pointer">
                                    <button className={`cursor-pointer rounded-button px-8 py-3.5 text-sm font-bold uppercase tracking-wider transition ${slide.button2_style === 'filled' ? 'bg-white text-black hover:bg-white/90' : 'border-2 border-white/60 text-white hover:border-white hover:bg-white/10'}`}>
                                        {slide.button2_text}
                                    </button>
                                </a>
                            )}
                        </div>
                    )}

                    {/* Features */}
                    {slide.features_json && slide.features_json.length > 0 && (
                        <div className="mt-12 flex flex-wrap justify-center gap-8">
                            {slide.features_json.map((item, i) => (
                                <div key={i} className="flex flex-col items-center gap-1">
                                    {item.icon && <i className={`${item.icon} text-white text-lg`} />}
                                    <span className="text-xs font-bold uppercase tracking-widest text-white/70">
                                        {item.label}
                                    </span>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </Container>

            {/* Foreground image — bottom right decorative */}
            {slide.foreground_image && (
                <div className="absolute bottom-0 right-0 z-[1] hidden w-1/3 md:block">
                    <img src={slide.foreground_image} alt="" className="w-full object-contain opacity-80" />
                </div>
            )}
        </div>
    );
}

function HeroFallback({ data }: HeroSectionProps) {
    const bannerImage = data?.data?.banner_image;
    return (
        <section className="relative flex min-h-screen items-center justify-center overflow-hidden">
            {bannerImage && <div className="absolute inset-0 bg-cover bg-center" style={{ backgroundImage: `url("${bannerImage}")` }} />}
            <div className="absolute inset-0 bg-black/40" />
            <Container className="relative z-10 px-6 text-center">
                <h1 className="text-4xl font-black text-white md:text-6xl">
                    <div dangerouslySetInnerHTML={{ __html: data?.data?.banner_heading || '' }} />
                </h1>
                <div className="mx-auto mt-6 max-w-lg text-white/80">
                    <div dangerouslySetInnerHTML={{ __html: data?.data?.banner_description || '' }} />
                </div>
            </Container>
        </section>
    );
}
