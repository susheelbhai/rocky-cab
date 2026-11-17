// Blog Detail Sidebar v2 — Compact card with category badge + recent posts
import { Link } from '@inertiajs/react';
import { type BlogDetailData } from '../components/types';

interface Props {
    blog: BlogDetailData;
}

export default function DetailSidebarV2({ blog }: Props) {
    return (
        <aside className="md:col-span-1">
            <div className="sticky top-24 space-y-6">
                {/* Category badge */}
                {blog.category && (
                    <div className="rounded-div bg-primary/5 p-5 ring-1 ring-primary/20">
                        <span className="text-xs font-bold uppercase tracking-widest text-primary">Category</span>
                        <p className="mt-2 text-lg font-bold">{blog.category}</p>
                    </div>
                )}

                {/* Author info */}
                {blog.author && (
                    <div className="rounded-div border border-border bg-card p-5">
                        <div className="flex items-center gap-3">
                            <div className="flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-sm font-bold text-primary">
                                {blog.author.charAt(0).toUpperCase()}
                            </div>
                            <div>
                                <p className="text-sm font-semibold">{blog.author}</p>
                                <p className="text-xs text-muted-foreground">Author</p>
                            </div>
                        </div>
                    </div>
                )}

                {/* Ad */}
                {blog.ad_url && blog.ad_img && (
                    <a href={blog.ad_url} target="_blank" rel="noopener noreferrer" className="block cursor-pointer overflow-hidden rounded-div shadow-sm ring-1 ring-border">
                        <img src={blog.ad_img} alt="" className="w-full" />
                    </a>
                )}

                {/* Related */}
                {blog.related_blogs && blog.related_blogs.length > 0 && (
                    <div className="rounded-div border border-border bg-card p-5">
                        <h3 className="mb-4 text-sm font-bold uppercase tracking-wider text-muted-foreground">Recent Posts</h3>
                        <div className="space-y-3">
                            {blog.related_blogs.map((related) => (
                                <Link key={related.id} href={route('blog.show', related.slug)} className="group block cursor-pointer rounded-div bg-muted/50 p-3 transition-colors hover:bg-muted">
                                    <span className="text-sm font-medium leading-snug text-foreground transition-colors group-hover:text-primary">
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
