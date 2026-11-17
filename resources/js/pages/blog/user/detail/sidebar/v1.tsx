// Blog Detail Sidebar v1 — Ad banner + related articles
import { Link } from '@inertiajs/react';
import { type BlogDetailData } from '../components/types';

interface Props {
    blog: BlogDetailData;
}

export default function DetailSidebarV1({ blog }: Props) {
    return (
        <aside className="md:col-span-1">
            <div className="sticky top-24 space-y-6">
                {/* Ad */}
                {blog.ad_url && blog.ad_img && (
                    <a href={blog.ad_url} target="_blank" rel="noopener noreferrer" className="block cursor-pointer overflow-hidden rounded-div shadow-sm ring-1 ring-border">
                        <img src={blog.ad_img} alt="" className="w-full" />
                    </a>
                )}

                {/* Related blogs */}
                {blog.related_blogs && blog.related_blogs.length > 0 && (
                    <div className="rounded-div border border-border bg-card p-5 shadow-sm">
                        <h3 className="mb-4 text-base font-bold">Related Articles</h3>
                        <div className="space-y-4">
                            {blog.related_blogs.map((related) => (
                                <Link key={related.id} href={route('blog.show', related.slug)} className="group flex cursor-pointer gap-3">
                                    {related.display_img && (
                                        <img src={related.display_img} alt="" className="h-14 w-14 shrink-0 rounded-div object-cover" />
                                    )}
                                    <span className="text-sm leading-snug text-muted-foreground transition-colors group-hover:text-primary">
                                        {related.title}
                                    </span>
                                </Link>
                            ))}
                        </div>
                    </div>
                )}
            </div>
        </aside>
    );
}
