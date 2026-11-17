import { Link } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import { type ServiceData } from './types';

interface NumberedListItemProps {
    service: ServiceData;
    index: number;
}

export default function NumberedListItem({ service, index }: NumberedListItemProps) {
    return (
        <Link
            href={route('serviceDetail', service.slug)}
            className="group block border-b border-border py-10 transition-colors hover:bg-muted/30 md:py-14"
        >
            <div className="grid items-center gap-6 md:grid-cols-12">
                <div className="md:col-span-1">
                    <span className="text-3xl font-black text-primary/20 transition-colors group-hover:text-primary/50 md:text-4xl">
                        {String(index + 1).padStart(2, '0')}
                    </span>
                </div>

                <div className="md:col-span-8">
                    <h2 className="text-2xl font-bold transition-colors group-hover:text-primary md:text-3xl">
                        {service.title}
                    </h2>
                    <p className="mt-3 max-w-2xl text-base text-muted-foreground">
                        {service.short_description}
                    </p>
                </div>

                <div className="flex md:col-span-3 md:justify-end">
                    <div className="flex h-12 w-12 items-center justify-center rounded-full border border-border transition-all group-hover:border-primary group-hover:bg-primary group-hover:text-primary-foreground">
                        <ArrowUpRight className="h-5 w-5" />
                    </div>
                </div>
            </div>
        </Link>
    );
}
