// Blog Detail Sidebar v3 — Minimal with large image related articles
import { Link } from '@inertiajs/react';
import { type BlogDetailData } from '../components/types';

interface Props {
    blog: BlogDetailData;
}

export default function DetailSidebarV3({ blog }: Props) {
    return (
        <aside className="md:col-span-1">
            <div className="sticky top-24 space-y-6">
                {/* Ad */}
                {blog.ad_url && blog.ad_img && (
                    <a href={blog.ad_url} target="_blank" rel="noopener noreferrer" className="block cursor-pointer overflow-hidden rounded-div shadow-sm ring-1 ring-border">
                        <img src={blog.ad_img} alt="" className="w-full" />
                    </a>
                )}

                {/* Related blogs — large image cards */}
                {blog.related_blogs && blog.related_blogs.length > 0 && (
                    <div>
                        <h3 className="mb-4 text-xs font-bold uppercase tracking-widest text-muted-foreground">You Might Also Like</h3>
                        <div className="space-y-4">
                            {blog.related_blogs.map((related) => (
                                <Link key={related.id} href={route('blog.show', related.slug)} className="group block cursor-pointer overflow-hidden rounded-div ring-1 ring-border transition-all hover:shadow-lg hover:ring-primary/30">
                                    {related.display_img && (
                                        <div className="h-32 overflow-hidden">
                                            <img src={related.display_img} alt="" className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                        </div>
                                    )}
                                    <div className="bg-card p-4">
                                        <span className="text-sm font-semibold leading-snug text-foreground transition-colors group-hover:text-primary">
                                            {related.title}
                                        </span>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </div>
                )}
            </div>
        </aside>
    );
}
