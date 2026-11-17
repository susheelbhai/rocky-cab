import { Container } from '@/components/ui/layout/container';
import { handleProductImageError, PRODUCT_FALLBACK_IMAGE_URL } from '@/lib/product-image-fallback';

interface ProjectData { image: string; title: string; category: string; }

export default function ProjectSection({ data }: { data: ProjectData[] }) {
    if (!data || data.length === 0) return null;

    return (
        <section id="projects" className="bg-muted/30 py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mb-12 text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">Portfolio</span>
                    <h2 className="mt-3 text-3xl font-black tracking-tight md:text-4xl">Our Work</h2>
                </div>

                <div className="columns-1 gap-5 sm:columns-2 lg:columns-3">
                    {data.map((project, i) => (
                        <div key={i} className="mb-5 break-inside-avoid overflow-hidden rounded-div ring-1 ring-border transition hover:shadow-lg">
                            <img src={project.image || PRODUCT_FALLBACK_IMAGE_URL} alt={project.title} className="w-full object-cover" onError={handleProductImageError} />
                            <div className="bg-card p-4">
                                <span className="text-[10px] font-bold uppercase tracking-widest text-primary">{project.category}</span>
                                <h3 className="mt-1 text-base font-bold">{project.title}</h3>
                            </div>
                        </div>
                    ))}
                </div>
            </Container>
        </section>
    );
}
