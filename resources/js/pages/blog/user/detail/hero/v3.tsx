// Blog Detail Hero v3 — Split layout (image left, text right)
import { Container } from '@/components/ui/layout/container';
import { type BlogDetailData } from '../components/types';

interface Props {
    blog: BlogDetailData;
}

export default function DetailHeroV3({ blog }: Props) {
    return (
        <section className="py-12 md:py-20">
            <Container className="px-6 md:px-4">
                <div className="grid items-center gap-8 md:grid-cols-2">
                    {blog.display_img && (
                        <div className="overflow-hidden rounded-div shadow-xl ring-1 ring-border">
                            <img src={blog.display_img} alt={blog.title} className="h-64 w-full object-cover md:h-96" />
                        </div>
                    )}
                    <div>
                        {blog.category && (
                            <span className="mb-3 inline-block rounded-full bg-primary/10 px-4 py-1 text-xs font-bold uppercase tracking-widest text-primary">
                                {blog.category}
                            </span>
                        )}
                        <h1 className="text-3xl font-black leading-tight tracking-tight md:text-4xl lg:text-5xl">
                            {blog.title}
                        </h1>
                        <p className="mt-4 text-lg text-muted-foreground">{blog.short_description}</p>
                        <div className="mt-6 flex flex-wrap items-center gap-4 text-sm text-muted-foreground">
                            {blog.author && <span>By {blog.author}</span>}
                            {blog.created_date && <span>• {blog.created_date}</span>}
                        </div>
                    </div>
                </div>
            </Container>
        </section>
    );
}
