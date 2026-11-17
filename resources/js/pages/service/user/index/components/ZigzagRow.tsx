import { Link } from '@inertiajs/react';
import { ArrowRight } from 'lucide-react';
import { type ServiceData } from './types';

interface ZigzagRowProps {
    service: ServiceData;
    index: number;
}

export default function ZigzagRow({ service, index }: ZigzagRowProps) {
    const isReversed = index % 2 === 1;

    return (
        <Link href={route('serviceDetail', service.slug)} className="group block">
            <div className={`grid items-center gap-8 md:grid-cols-2 ${isReversed ? 'md:direction-rtl' : ''}`}>
                <div className={`overflow-hidden rounded-div shadow-lg ring-1 ring-border ${isReversed ? 'md:order-2' : ''}`}>
                    {service.display_img ? (
                        <img
                            src={service.display_img}
                            alt={service.title}
                            className="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105 md:h-72"
                        />
                    ) : (
                        <div className="flex h-56 w-full items-center justify-center bg-primary/5 md:h-72">
                            <span className="text-6xl font-black text-primary/10">{String(index + 1).padStart(2, '0')}</span>
                        </div>
                    )}
                </div>

                <div className={`${isReversed ? 'md:order-1 md:text-right' : ''}`}>
                    <span className="text-xs font-bold uppercase tracking-widest text-primary">
                        {String(index + 1).padStart(2, '0')}
                    </span>
                    <h2 className="mt-3 text-2xl font-bold transition-colors group-hover:text-primary md:text-3xl">
                        {service.title}
                    </h2>
                    <p className="mt-4 text-base leading-relaxed text-muted-foreground">
                        {service.short_description}
                    </p>
                    <div className={`mt-5 inline-flex items-center gap-2 text-sm font-semibold text-primary transition-all group-hover:gap-3 ${isReversed ? 'md:flex-row-reverse' : ''}`}>
                        <span>Read More</span>
                        <ArrowRight className="h-4 w-4" />
                    </div>
                </div>
            </div>
        </Link>
    );
}
