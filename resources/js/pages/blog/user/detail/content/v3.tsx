// Blog Detail Content v3 — Card-wrapped sections with dividers
import { type BlogDetailData } from '../components/types';

interface Props {
    blog: BlogDetailData;
}

export default function DetailContentV3({ blog }: Props) {
    return (
        <div className="space-y-8">
            <div className="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
                <p className="text-lg leading-relaxed text-muted-foreground md:text-xl">
                    {blog.short_description}
                </p>
            </div>

            <div className="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
                <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg" dangerouslySetInnerHTML={{ __html: blog.long_description1 }} />
            </div>

            {blog.highlighted_text1 && (
                <div className="rounded-div bg-primary/5 p-6 ring-1 ring-primary/20 md:p-8">
                    <div className="flex gap-4">
                        <div className="w-1 shrink-0 rounded-full bg-primary" />
                        <p className="text-lg font-medium italic text-foreground/80 md:text-xl">
                            {blog.highlighted_text1}
                        </p>
                    </div>
                </div>
            )}

            <div className="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
                <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg" dangerouslySetInnerHTML={{ __html: blog.long_description2 }} />
            </div>

            {blog.highlighted_text2 && (
                <div className="rounded-div bg-accent/5 p-6 ring-1 ring-accent/20 md:p-8">
                    <div className="flex gap-4">
                        <div className="w-1 shrink-0 rounded-full bg-accent" />
                        <p className="text-lg font-medium italic text-foreground/80 md:text-xl">
                            {blog.highlighted_text2}
                        </p>
                    </div>
                </div>
            )}

            <div className="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
                <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg" dangerouslySetInnerHTML={{ __html: blog.long_description3 }} />
            </div>
        </div>
    );
}
