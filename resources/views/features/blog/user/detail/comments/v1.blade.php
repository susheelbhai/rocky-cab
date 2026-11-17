{{-- Blog Detail Comments v1 — Comment list + form --}}
<div class="mt-12 border-t border-border pt-10">
    <h3 class="mb-6 text-2xl font-bold text-foreground">Comments ({{ count($comments) }})</h3>

    @if (count($comments) > 0)
        <div class="space-y-6">
            @foreach ($comments as $comment)
                <div class="rounded-div border border-border bg-card p-5">
                    <div class="mb-2 flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-primary/10 text-sm font-semibold text-primary">
                            {{ strtoupper(substr($comment->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-foreground">{{ $comment->user->name ?? 'Anonymous' }}</p>
                            <p class="text-xs text-muted-foreground">{{ $comment->created_date }}</p>
                        </div>
                    </div>
                    <p class="text-sm leading-relaxed text-foreground/80">{{ $comment->message }}</p>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted-foreground">No comments yet. Be the first to comment!</p>
    @endif

    {{-- Comment form --}}
    <div class="mt-8 rounded-div border border-border bg-card p-6">
        <h4 class="mb-4 text-lg font-semibold text-foreground">Leave a Comment</h4>
        <form action="{{ route('blog.comment', $data['id']) }}" method="POST">
            @csrf
            @guest
                <div class="mb-4 grid gap-4 md:grid-cols-3">
                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-foreground">Name</label>
                        <input type="text" name="name" id="name" required
                            class="w-full rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none"
                            placeholder="Your name">
                    </div>
                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-foreground">Email</label>
                        <input type="email" name="email" id="email" required
                            class="w-full rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none"
                            placeholder="Your email">
                    </div>
                    <div>
                        <label for="phone" class="mb-1 block text-sm font-medium text-foreground">Phone</label>
                        <input type="tel" name="phone" id="phone" required
                            class="w-full rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none"
                            placeholder="Your phone">
                    </div>
                </div>
            @endguest
            <div class="mb-4">
                <label for="comment" class="mb-1 block text-sm font-medium text-foreground">Comment</label>
                <textarea name="comment" id="comment" rows="4" required
                    class="w-full rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none"
                    placeholder="Write your comment..."></textarea>
            </div>
            <button type="submit" class="cursor-pointer rounded-button bg-primary px-6 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                Post Comment
            </button>
        </form>
    </div>
</div>
