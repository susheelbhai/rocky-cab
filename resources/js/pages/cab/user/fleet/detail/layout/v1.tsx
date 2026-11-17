// Fleet detail layout v1 — gallery + details on the left, booking on the right
import { Container } from '@/components/ui/layout/container';
import ChecklistCard from '../components/ChecklistCard';
import SpecsTable from '../components/SpecsTable';
import { type LayoutProps } from '../components/types';

export default function LayoutV1({ data, booking, GalleryComponent, BookingComponent }: LayoutProps) {
    const images = data.gallery.length > 0 ? data.gallery : data.display_img ? [data.display_img] : [];

    return (
        <section className="py-12 md:py-16">
            <Container>
                <span className="text-xs font-bold uppercase tracking-widest text-primary">{data.category_label}</span>
                <h1 className="mt-2 mb-8 text-3xl font-black tracking-tight md:text-5xl">{data.name}</h1>
                <div className="grid gap-8 lg:grid-cols-5">
                    <div className="space-y-6 lg:col-span-3">
                        <GalleryComponent name={data.name} images={images} />
                        {data.description && <p className="text-muted-foreground">{data.description}</p>}
                        <SpecsTable specs={data.specs} />
                        <div className="grid gap-4 md:grid-cols-2">
                            <ChecklistCard title="Features" items={data.features} />
                            <ChecklistCard title="Inclusions" items={data.inclusions} />
                            <ChecklistCard title="Exclusions" items={data.exclusions} />
                        </div>
                    </div>
                    <div className="lg:col-span-2">
                        <BookingComponent booking={booking} />
                    </div>
                </div>
            </Container>
        </section>
    );
}
