// Blog Detail Hero v2 — Minimal centered text on muted background
import { Container } from '@/components/ui/layout/container';
import { type BlogDetailData } from '../components/types';

interface Props {
    blog: BlogDetailData;
}

export default function DetailHeroV2({ blog }: Props) {
    return (
        <section className="border-b border-border bg-muted/30 py-16 md:py-24">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-3xl text-center">
                    {blog.category && (
                        <span className="mb-4 inline-block text-xs font-bold uppercase tracking-widest text-primary">
                            {blog.category}
                        </span>
                    )}
                    <h1 className="text-3xl font-black leading-tight tracking-tight md:text-5xl lg:text-6xl">
                        {blog.title}
                    </h1>
                    <div className="mt-6 flex flex-wrap items-center justify-center gap-4 text-sm text-muted-foreground">
                        {blog.author && <span>By {blog.author}</span>}
                        {blog.created_date && <span>• {blog.created_date}</span>}
                    </div>
                    {blog.display_img && (
                        <div className="mt-10 overflow-hidden rounded-div shadow-lg ring-1 ring-border">
                            <img src={blog.display_img} alt={blog.title} className="h-64 w-full object-cover md:h-96" />
                        </div>
                    )}
                </div>
            </Container>
        </section>
    );
}
