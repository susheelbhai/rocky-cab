// Service Detail Content v2 — Card-wrapped sections
import { type ServiceDetailData } from '../components/types';

interface Props {
    service: ServiceDetailData;
}

export default function ContentV2({ service }: Props) {
    return (
        <div className="space-y-6">
            <div className="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
                <p className="text-lg leading-relaxed text-muted-foreground md:text-xl">
                    {service.short_description}
                </p>
            </div>

            <div className="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
                <h2 className="mb-4 text-xl font-bold">Overview</h2>
                <div className="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed" dangerouslySetInnerHTML={{ __html: service.long_description1 }} />
            </div>

            <div className="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
                <h2 className="mb-4 text-xl font-bold">How It Works</h2>
                <div className="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed" dangerouslySetInnerHTML={{ __html: service.long_description2 }} />
            </div>

            <div className="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
                <h2 className="mb-4 text-xl font-bold">Why Choose Us</h2>
                <div className="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed" dangerouslySetInnerHTML={{ __html: service.long_description3 }} />
            </div>
        </div>
    );
}
