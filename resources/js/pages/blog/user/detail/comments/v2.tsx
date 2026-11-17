// Blog Detail Comments v2 — Bubble-style chat layout
import { useForm, usePage } from '@inertiajs/react';
import { type BlogComment } from '../components/types';

interface Props {
    comments: BlogComment[];
    blogId: number;
}

export default function CommentsV2({ comments, blogId }: Props) {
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
        <div className="mt-12 border-t border-border pt-10">
            <h3 className="mb-6 text-2xl font-bold text-foreground">
                Discussion ({comments.length})
            </h3>

            {comments.length > 0 ? (
                <div className="space-y-4">
                    {comments.map((comment) => (
                        <div key={comment.id} className="flex gap-3">
                            <div className="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-semibold text-primary">
                                {(comment.user?.name ?? 'U').charAt(0).toUpperCase()}
                            </div>
                            <div className="flex-1">
                                <div className="rounded-div rounded-tl-none bg-muted/60 p-4">
                                    <div className="mb-1 flex items-center gap-2">
                                        <span className="text-sm font-semibold text-foreground">
                                            {comment.user?.name ?? 'Anonymous'}
                                        </span>
                                        <span className="text-xs text-muted-foreground">{comment.created_date}</span>
                                    </div>
                                    <p className="text-sm leading-relaxed text-foreground/80">{comment.message}</p>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            ) : (
                <p className="text-muted-foreground">No comments yet. Start the discussion!</p>
            )}

            {/* Comment form */}
            <div className="mt-8">
                <form onSubmit={handleSubmit} className="flex flex-col gap-3">
                    {!isLoggedIn && (
                        <div className="grid gap-3 md:grid-cols-3">
                            <input type="text" value={data.name} onChange={(e) => setData('name', e.target.value)} required className="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Name" />
                            <input type="email" value={data.email} onChange={(e) => setData('email', e.target.value)} required className="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Email" />
                            <input type="tel" value={data.phone} onChange={(e) => setData('phone', e.target.value)} required className="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Phone" />
                        </div>
                    )}
                    <div className="flex gap-2">
                        <textarea value={data.comment} onChange={(e) => setData('comment', e.target.value)} rows={2} required className="flex-1 rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Write a comment..." />
                        <button type="submit" disabled={processing} className="cursor-pointer self-end rounded-button bg-primary px-5 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-60">
                            Send
                        </button>
                    </div>
                </form>
            </div>
        </div>
    );
}
