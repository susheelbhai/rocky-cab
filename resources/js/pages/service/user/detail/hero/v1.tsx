// Service Detail Hero v1 — Full-width image with overlay
import { Container } from '@/components/ui/layout/container';
import { type ServiceDetailData } from '../components/types';

interface Props {
    service: ServiceDetailData;
}

export default function HeroV1({ service }: Props) {
    return (
        <section className="relative h-[40vh] min-h-[280px] w-full overflow-hidden md:h-[50vh]">
            {service.display_img && (
                <img src={service.display_img} alt={service.title} className="absolute inset-0 h-full w-full object-cover" />
            )}
            <div className="absolute inset-0 bg-linear-to-t from-background via-black/50 to-black/60" />
            <div className="relative z-10 flex h-full items-end px-6 pb-10">
                <Container>
                    <span className="mb-3 inline-block rounded-full bg-primary/20 px-4 py-1 text-xs font-bold uppercase tracking-widest text-primary backdrop-blur-sm">
                        Service
                    </span>
                    <h1 className="text-3xl font-black tracking-tight text-white md:text-5xl">
                        {service.title}
                    </h1>
                </Container>
            </div>
        </section>
    );
}
