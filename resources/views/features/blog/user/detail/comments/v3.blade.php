{{-- Blog Detail Comments v3 — Minimal threaded style --}}
<div class="mt-12 pt-10">
    <div class="flex items-center gap-4 mb-8">
        <h3 class="text-lg font-bold text-foreground">{{ count($comments) }} Comments</h3>
        <div class="h-px flex-1 bg-border"></div>
    </div>

    @if (count($comments) > 0)
        <div class="space-y-0 divide-y divide-border">
            @foreach ($comments as $comment)
                <div class="py-5 first:pt-0 last:pb-0">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-sm font-semibold text-foreground">{{ $comment->user->name ?? 'Anonymous' }}</span>
                        <span class="text-xs text-muted-foreground">·</span>
                        <span class="text-xs text-muted-foreground">{{ $comment->created_date }}</span>
                    </div>
                    <p class="text-sm leading-relaxed text-foreground/80">{{ $comment->message }}</p>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-muted-foreground">Be the first to share your thoughts.</p>
    @endif

    {{-- Comment form --}}
    <div class="mt-10 rounded-div border border-dashed border-border p-6">
        <h4 class="mb-4 text-sm font-bold uppercase tracking-wider text-muted-foreground">Add Your Comment</h4>
        <form action="{{ route('blog.comment', $data['id']) }}" method="POST" class="space-y-4">
            @csrf
            @guest
                <div class="grid gap-4 md:grid-cols-3">
                    <input type="text" name="name" required class="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Your name" />
                    <input type="email" name="email" required class="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Your email" />
                    <input type="tel" name="phone" required class="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Your phone" />
                </div>
            @endguest
            <textarea name="comment" rows="3" required class="w-full rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Share your thoughts..."></textarea>
            <button type="submit" class="cursor-pointer rounded-button bg-primary px-6 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                Post Comment
            </button>
        </form>
    </div>
</div>
