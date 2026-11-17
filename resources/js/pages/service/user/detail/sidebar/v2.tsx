// Service Detail Sidebar v2 — Feature cards with icons
import { CheckCircle, ArrowRight } from 'lucide-react';
import { type ServiceDetailData } from '../components/types';

interface Props {
    service: ServiceDetailData;
}

export default function SidebarV2({ service }: Props) {
    return (
        <aside className="md:col-span-1">
            <div className="sticky top-24 space-y-4">
                {service.features && service.features.length > 0 && (
                    <>
                        {service.features.slice(0, 5).map((feature, idx) => (
                            <div key={idx} className="rounded-div border border-border bg-card p-4 transition-all hover:border-primary/30 hover:shadow-sm">
                                <div className="flex items-start gap-3">
                                    <div className="flex h-8 w-8 shrink-0 items-center justify-center rounded-div bg-primary/10">
                                        <CheckCircle className="h-4 w-4 text-primary" />
                                    </div>
                                    <span className="text-sm font-medium text-foreground">{feature}</span>
                                </div>
                            </div>
                        ))}
                    </>
                )}

                <a href="#appointment" className="group flex w-full cursor-pointer items-center justify-between rounded-button bg-primary px-5 py-3.5 text-sm font-bold text-primary-foreground transition hover:bg-primary/90">
                    Book Appointment
                    <ArrowRight className="h-4 w-4 transition-transform group-hover:translate-x-1" />
                </a>
            </div>
        </aside>
    );
}
