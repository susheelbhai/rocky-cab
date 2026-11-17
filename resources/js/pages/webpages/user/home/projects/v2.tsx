import { Container } from '@/components/ui/layout/container';
import { handleProductImageError, PRODUCT_FALLBACK_IMAGE_URL } from '@/lib/product-image-fallback';

interface ProjectData { image: string; title: string; category: string; }

export default function ProjectSection({ data }: { data: ProjectData[] }) {
    if (!data || data.length === 0) return null;

    return (
        <section id="projects" className="bg-background py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mb-12 text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">Our Projects</span>
                    <h2 className="mt-3 text-3xl font-black tracking-tight md:text-4xl">Latest Case Studies</h2>
                </div>

                <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {data.map((project, i) => (
                        <div key={i} className="group overflow-hidden rounded-div ring-1 ring-border transition hover:shadow-lg">
                            <div className="h-48 overflow-hidden">
                                <img src={project.image || PRODUCT_FALLBACK_IMAGE_URL} alt={project.title} className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" onError={handleProductImageError} />
                            </div>
                            <div className="bg-card p-5">
                                <span className="text-[11px] font-bold uppercase tracking-widest text-primary">{project.category}</span>
                                <h3 className="mt-1 text-lg font-bold">{project.title}</h3>
                            </div>
                        </div>
                    ))}
                </div>
            </Container>
        </section>
    );
}
