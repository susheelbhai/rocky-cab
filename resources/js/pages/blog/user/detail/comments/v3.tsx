// Blog Detail Comments v3 — Minimal threaded style
import { useForm, usePage } from '@inertiajs/react';
import { type BlogComment } from '../components/types';

interface Props {
    comments: BlogComment[];
    blogId: number;
}

export default function CommentsV3({ comments, blogId }: Props) {
    const { auth } = usePage().props as any;
    const isLoggedIn = !!auth?.user;

    const { data, setData, post, processing, reset } = useForm({
        name: '',
        email: '',
        phone: '',
        comment: '',
    });

    function handleSubmit(e: React.FormEvent) {
        e.preventDefault();
        post(route('blog.comment', blogId), {
            onSuccess: () => reset(),
        });
    }

    return (
        <div className="mt-12 pt-10">
            <div className="flex items-center gap-4 mb-8">
                <h3 className="text-lg font-bold text-foreground">{comments.length} Comments</h3>
                <div className="h-px flex-1 bg-border" />
            </div>

            {comments.length > 0 ? (
                <div className="space-y-0 divide-y divide-border">
                    {comments.map((comment) => (
                        <div key={comment.id} className="py-5 first:pt-0 last:pb-0">
                            <div className="flex items-center gap-2 mb-2">
                                <span className="text-sm font-semibold text-foreground">
                                    {comment.user?.name ?? 'Anonymous'}
                                </span>
                                <span className="text-xs text-muted-foreground">·</span>
                                <span className="text-xs text-muted-foreground">{comment.created_date}</span>
                            </div>
                            <p className="text-sm leading-relaxed text-foreground/80">{comment.message}</p>
                        </div>
                    ))}
                </div>
            ) : (
                <p className="text-sm text-muted-foreground">Be the first to share your thoughts.</p>
            )}

            {/* Comment form */}
            <div className="mt-10 rounded-div border border-dashed border-border p-6">
                <h4 className="mb-4 text-sm font-bold uppercase tracking-wider text-muted-foreground">Add Your Comment</h4>
                <form onSubmit={handleSubmit} className="space-y-4">
                    {!isLoggedIn && (
                        <div className="grid gap-4 md:grid-cols-3">
                            <input type="text" value={data.name} onChange={(e) => setData('name', e.target.value)} required className="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Your name" />
                            <input type="email" value={data.email} onChange={(e) => setData('email', e.target.value)} required className="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Your email" />
                            <input type="tel" value={data.phone} onChange={(e) => setData('phone', e.target.value)} required className="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Your phone" />
                        </div>
                    )}
                    <textarea value={data.comment} onChange={(e) => setData('comment', e.target.value)} rows={3} required className="w-full rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Share your thoughts..." />
                    <button type="submit" disabled={processing} className="cursor-pointer rounded-button bg-primary px-6 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-60">
                        Post Comment
                    </button>
                </form>
            </div>
        </div>
    );
}
