import { Link } from '@inertiajs/react';
import { type ServiceData } from './types';

interface BentoCardProps {
    service: ServiceData;
    index: number;
    isLarge: boolean;
}

export default function BentoCard({ service, index, isLarge }: BentoCardProps) {
    return (
        <Link
            href={route('serviceDetail', service.slug)}
            className={`group relative block cursor-pointer overflow-hidden rounded-div transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl ${isLarge ? 'md:col-span-2 md:row-span-2' : ''}`}
        >
            <div className={`relative ${isLarge ? 'h-72 md:h-full min-h-[400px]' : 'h-56 md:h-64'}`}>
                {service.display_img ? (
                    <img
                        src={service.display_img}
                        alt={service.title}
                        className="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                ) : (
                    <div className="absolute inset-0 bg-linear-to-br from-primary/20 via-primary/10 to-accent/20" />
                )}
                <div className="absolute inset-0 bg-linear-to-t from-black/80 via-black/30 to-transparent" />
            </div>

            <div className="absolute inset-0 flex flex-col justify-end p-6 md:p-8">
                <span className="mb-2 text-xs font-bold uppercase tracking-widest text-primary">
                    {String(index + 1).padStart(2, '0')}
                </span>
                <h3 className={`font-bold text-white ${isLarge ? 'text-2xl md:text-3xl' : 'text-lg md:text-xl'}`}>
                    {service.title}
                </h3>
                <p className="mt-2 line-clamp-2 text-sm text-white/70">
                    {service.short_description}
                </p>
                <span className="mt-3 inline-flex items-center text-sm font-semibold text-primary opacity-0 transition-opacity group-hover:opacity-100">
                    Explore →
                </span>
            </div>
        </Link>
    );
}
