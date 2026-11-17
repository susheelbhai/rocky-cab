// Blog Detail Content v1 — Prose with highlighted blockquotes
import { type BlogDetailData } from '../components/types';

interface Props {
    blog: BlogDetailData;
}

export default function DetailContentV1({ blog }: Props) {
    return (
        <div>
            <div className="mx-auto max-w-none">
                <p className="text-lg leading-relaxed text-muted-foreground md:text-xl">
                    {blog.short_description}
                </p>

                <div className="mt-10 space-y-8">
                    <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg" dangerouslySetInnerHTML={{ __html: blog.long_description1 }} />

                    {blog.highlighted_text1 && (
                        <blockquote className="border-l-4 border-primary bg-primary/5 py-4 pl-6 pr-4 text-lg font-medium italic text-foreground/80 md:text-xl">
                            {blog.highlighted_text1}
                        </blockquote>
                    )}

                    <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg" dangerouslySetInnerHTML={{ __html: blog.long_description2 }} />

                    {blog.highlighted_text2 && (
                        <blockquote className="border-l-4 border-accent bg-accent/5 py-4 pl-6 pr-4 text-lg font-medium italic text-foreground/80 md:text-xl">
                            {blog.highlighted_text2}
                        </blockquote>
                    )}

                    <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg" dangerouslySetInnerHTML={{ __html: blog.long_description3 }} />
                </div>
            </div>
        </div>
    );
}
