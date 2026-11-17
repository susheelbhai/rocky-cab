// Blog Detail Content v2 — Magazine style with drop cap and pull quotes
import { type BlogDetailData } from '../components/types';

interface Props {
    blog: BlogDetailData;
}

export default function DetailContentV2({ blog }: Props) {
    return (
        <div>
            <p className="text-xl font-light leading-relaxed text-foreground/70 first-letter:float-left first-letter:mr-3 first-letter:text-6xl first-letter:font-black first-letter:text-primary md:text-2xl">
                {blog.short_description}
            </p>

            <div className="mt-12 space-y-10">
                <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-[1.8] prose-headings:font-bold md:prose-lg" dangerouslySetInnerHTML={{ __html: blog.long_description1 }} />

                {blog.highlighted_text1 && (
                    <div className="relative my-10 py-8">
                        <div className="absolute left-0 top-0 text-6xl font-black leading-none text-primary/10">&ldquo;</div>
                        <p className="pl-8 text-xl font-medium italic leading-relaxed text-foreground/80 md:text-2xl">
                            {blog.highlighted_text1}
                        </p>
                        <div className="mt-4 ml-8 h-1 w-16 rounded-full bg-primary/30" />
                    </div>
                )}

                <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-[1.8] prose-headings:font-bold md:prose-lg" dangerouslySetInnerHTML={{ __html: blog.long_description2 }} />

                {blog.highlighted_text2 && (
                    <div className="relative my-10 py-8">
                        <div className="absolute left-0 top-0 text-6xl font-black leading-none text-accent/10">&ldquo;</div>
                        <p className="pl-8 text-xl font-medium italic leading-relaxed text-foreground/80 md:text-2xl">
                            {blog.highlighted_text2}
                        </p>
                        <div className="mt-4 ml-8 h-1 w-16 rounded-full bg-accent/30" />
                    </div>
                )}

                <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-[1.8] prose-headings:font-bold md:prose-lg" dangerouslySetInnerHTML={{ __html: blog.long_description3 }} />
            </div>
        </div>
    );
}
