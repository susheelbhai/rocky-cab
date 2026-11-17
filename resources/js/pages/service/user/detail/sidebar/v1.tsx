// Service Detail Sidebar v1 — Features list + CTA button
import { CheckCircle } from 'lucide-react';
import { type ServiceDetailData } from '../components/types';

interface Props {
    service: ServiceDetailData;
}

export default function SidebarV1({ service }: Props) {
    return (
        <aside className="md:col-span-1">
            <div className="sticky top-24 rounded-div border border-border bg-card p-6 shadow-sm">
                <h3 className="mb-4 text-lg font-bold">Key Benefits</h3>
                {service.features && service.features.length > 0 ? (
                    <ul className="space-y-3">
                        {service.features.map((feature, idx) => (
                            <li key={idx} className="flex items-start gap-3 text-sm text-muted-foreground">
                                <CheckCircle className="mt-0.5 h-4 w-4 shrink-0 text-primary" />
                                <span>{feature}</span>
                            </li>
                        ))}
                    </ul>
                ) : (
                    <p className="text-sm text-muted-foreground">Personalized care and evidence-based approach for your specific needs.</p>
                )}

                <a href="#appointment" className="mt-6 flex w-full cursor-pointer items-center justify-center rounded-button bg-primary py-3 text-sm font-bold text-primary-foreground transition hover:bg-primary/90">
                    Book Appointment
                </a>
            </div>
        </aside>
    );
}
