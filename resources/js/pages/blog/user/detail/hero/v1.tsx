// Blog Detail Hero v1 — Full-width image with overlay and metadata
import { Container } from '@/components/ui/layout/container';
import { type BlogDetailData } from '../components/types';

interface Props {
    blog: BlogDetailData;
}

export default function DetailHeroV1({ blog }: Props) {
    return (
        <section className="relative h-[45vh] min-h-[300px] w-full overflow-hidden md:h-[55vh]">
            {blog.display_img && (
                <img src={blog.display_img} alt={blog.title} className="absolute inset-0 h-full w-full object-cover" />
            )}
            <div className="absolute inset-0 bg-linear-to-t from-background via-black/50 to-black/60" />
            <div className="relative z-10 flex h-full items-end px-6 pb-10">
                <Container>
                    <div className="mx-auto max-w-3xl">
                        {blog.category && (
                            <span className="mb-3 inline-block rounded-full bg-primary/20 px-4 py-1 text-xs font-bold uppercase tracking-widest text-primary backdrop-blur-sm">
                                {blog.category}
                            </span>
                        )}
                        <h1 className="text-3xl font-black leading-tight tracking-tight text-white md:text-5xl">
                            {blog.title}
                        </h1>
                        <div className="mt-4 flex flex-wrap items-center gap-4 text-sm text-white/60">
                            {blog.author && <span>By {blog.author}</span>}
                            {blog.created_date && <span>• {blog.created_date}</span>}
                        </div>
                    </div>
                </Container>
            </div>
        </section>
    );
}
