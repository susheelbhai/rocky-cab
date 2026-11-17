// Service Detail Content v1 — Prose with section headings and accent bars
import { type ServiceDetailData } from '../components/types';

interface Props {
    service: ServiceDetailData;
}

export default function ContentV1({ service }: Props) {
    return (
        <div>
            <p className="text-lg leading-relaxed text-muted-foreground md:text-xl">
                {service.short_description}
            </p>

            <div className="mt-10 space-y-10">
                <section>
                    <h2 className="mb-4 flex items-center gap-2 text-xl font-bold md:text-2xl">
                        <div className="h-1 w-6 rounded-full bg-primary" />
                        Overview
                    </h2>
                    <div className="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed" dangerouslySetInnerHTML={{ __html: service.long_description1 }} />
                </section>

                <section>
                    <h2 className="mb-4 flex items-center gap-2 text-xl font-bold md:text-2xl">
                        <div className="h-1 w-6 rounded-full bg-primary" />
                        How It Works
                    </h2>
                    <div className="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed" dangerouslySetInnerHTML={{ __html: service.long_description2 }} />
                </section>

                <section>
                    <h2 className="mb-4 flex items-center gap-2 text-xl font-bold md:text-2xl">
                        <div className="h-1 w-6 rounded-full bg-primary" />
                        Why Choose Us
                    </h2>
                    <div className="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed" dangerouslySetInnerHTML={{ __html: service.long_description3 }} />
                </section>
            </div>
        </div>
    );
}
