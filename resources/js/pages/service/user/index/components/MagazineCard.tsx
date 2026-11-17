import { Link } from '@inertiajs/react';
import { type ServiceData } from './types';

interface MagazineCardProps {
    service: ServiceData;
    isFirst: boolean;
}

export default function MagazineCard({ service, isFirst }: MagazineCardProps) {
    return (
        <Link
            href={route('serviceDetail', service.slug)}
            className={`group relative block overflow-hidden rounded-div ring-1 ring-border transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:ring-primary/30 ${isFirst ? 'md:col-span-2 md:row-span-2' : ''}`}
        >
            {service.display_img && (
                <div className={`w-full overflow-hidden ${isFirst ? 'h-64 md:h-full' : 'h-48'}`}>
                    <img
                        src={service.display_img}
                        alt={service.title}
                        className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                </div>
            )}

            <div className={`${service.display_img ? 'absolute inset-0 flex flex-col justify-end bg-linear-to-t from-black/80 via-black/40 to-transparent p-6 md:p-8' : 'bg-card p-6 md:p-8'}`}>
                <div>
                    <h3 className={`text-xl font-bold transition-colors md:text-2xl ${service.display_img ? 'text-white' : 'text-foreground group-hover:text-primary'}`}>
                        {service.title}
                    </h3>
                    <p className={`mt-2 text-sm leading-relaxed line-clamp-3 ${service.display_img ? 'text-white/70' : 'text-muted-foreground'}`}>
                        {service.short_description}
                    </p>
                    <span className={`mt-3 inline-flex items-center text-sm font-semibold text-primary opacity-0 transition-opacity group-hover:opacity-100`}>
                        Learn More →
                    </span>
                </div>
            </div>
        </Link>
    );
}
