// Blog Detail Comments v1 — Comment list + form
import { useForm, usePage } from '@inertiajs/react';
import { type BlogComment } from '../components/types';

interface Props {
    comments: BlogComment[];
    blogId: number;
}

export default function CommentsV1({ comments, blogId }: Props) {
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
                Comments ({comments.length})
            </h3>

            {comments.length > 0 ? (
                <div className="space-y-6">
                    {comments.map((comment) => (
                        <div key={comment.id} className="rounded-div border border-border bg-card p-5">
                            <div className="mb-2 flex items-center gap-3">
                                <div className="flex h-9 w-9 items-center justify-center rounded-full bg-primary/10 text-sm font-semibold text-primary">
                                    {(comment.user?.name ?? 'U').charAt(0).toUpperCase()}
                                </div>
                                <div>
                                    <p className="text-sm font-medium text-foreground">
                                        {comment.user?.name ?? 'Anonymous'}
                                    </p>
                                    <p className="text-xs text-muted-foreground">{comment.created_date}</p>
                                </div>
                            </div>
                            <p className="text-sm leading-relaxed text-foreground/80">{comment.message}</p>
                        </div>
                    ))}
                </div>
            ) : (
                <p className="text-muted-foreground">No comments yet. Be the first to comment!</p>
            )}

            {/* Comment form */}
            <div className="mt-8 rounded-div border border-border bg-card p-6">
                <h4 className="mb-4 text-lg font-semibold text-foreground">Leave a Comment</h4>
                <form onSubmit={handleSubmit}>
                    {!isLoggedIn && (
                        <div className="mb-4 grid gap-4 md:grid-cols-3">
                            <div>
                                <label htmlFor="name" className="mb-1 block text-sm font-medium text-foreground">Name</label>
                                <input
                                    type="text"
                                    id="name"
                                    value={data.name}
                                    onChange={(e) => setData('name', e.target.value)}
                                    required
                                    className="w-full rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none"
                                    placeholder="Your name"
                                />
                            </div>
                            <div>
                                <label htmlFor="email" className="mb-1 block text-sm font-medium text-foreground">Email</label>
                                <input
                                    type="email"
                                    id="email"
                                    value={data.email}
                                    onChange={(e) => setData('email', e.target.value)}
                                    required
                                    className="w-full rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none"
                                    placeholder="Your email"
                                />
                            </div>
                            <div>
                                <label htmlFor="phone" className="mb-1 block text-sm font-medium text-foreground">Phone</label>
                                <input
                                    type="tel"
                                    id="phone"
                                    value={data.phone}
                                    onChange={(e) => setData('phone', e.target.value)}
                                    required
                                    className="w-full rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none"
                                    placeholder="Your phone"
                                />
                            </div>
                        </div>
                    )}
                    <div className="mb-4">
                        <label htmlFor="comment" className="mb-1 block text-sm font-medium text-foreground">Comment</label>
                        <textarea
                            id="comment"
                            value={data.comment}
                            onChange={(e) => setData('comment', e.target.value)}
                            rows={4}
                            required
                            className="w-full rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none"
                            placeholder="Write your comment..."
                        />
                    </div>
                    <button
                        type="submit"
                        disabled={processing}
                        className="cursor-pointer rounded-button bg-primary px-6 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Post Comment
                    </button>
                </form>
            </div>
        </div>
    );
}
