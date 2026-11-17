// Service Detail Sidebar v3 — CTA-focused with minimal features
import { type ServiceDetailData } from '../components/types';

interface Props {
    service: ServiceDetailData;
}

export default function SidebarV3({ service }: Props) {
    return (
        <aside className="md:col-span-1">
            <div className="sticky top-24 space-y-6">
                {/* CTA card */}
                <div className="rounded-div bg-primary p-6 text-primary-foreground shadow-lg">
                    <h3 className="text-lg font-bold">Ready to get started?</h3>
                    <p className="mt-2 text-sm text-primary-foreground/80">
                        Schedule a consultation to discuss how this service can help you.
                    </p>
                    <a href="#appointment" className="mt-4 flex w-full cursor-pointer items-center justify-center rounded-button bg-primary-foreground py-3 text-sm font-bold text-primary transition hover:bg-primary-foreground/90">
                        Book Now
                    </a>
                </div>

                {/* Features */}
                {service.features && service.features.length > 0 && (
                    <div className="rounded-div border border-border bg-card p-5">
                        <h4 className="mb-3 text-xs font-bold uppercase tracking-widest text-muted-foreground">Includes</h4>
                        <ul className="space-y-2">
                            {service.features.map((feature, idx) => (
                                <li key={idx} className="flex items-center gap-2 text-sm text-foreground">
                                    <div className="h-1.5 w-1.5 rounded-full bg-primary" />
                                    {feature}
                                </li>
                            ))}
                        </ul>
                    </div>
                )}
            </div>
        </aside>
    );
}
