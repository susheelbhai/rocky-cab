{{-- Blog Detail Comments v2 — Bubble-style chat layout --}}
<div class="mt-12 border-t border-border pt-10">
    <h3 class="mb-6 text-2xl font-bold text-foreground">Discussion ({{ count($comments) }})</h3>

    @if (count($comments) > 0)
        <div class="space-y-4">
            @foreach ($comments as $comment)
                <div class="flex gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-xs font-semibold text-primary">
                        {{ strtoupper(substr($comment->user->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <div class="rounded-div rounded-tl-none bg-muted/60 p-4">
                            <div class="mb-1 flex items-center gap-2">
                                <span class="text-sm font-semibold text-foreground">{{ $comment->user->name ?? 'Anonymous' }}</span>
                                <span class="text-xs text-muted-foreground">{{ $comment->created_date }}</span>
                            </div>
                            <p class="text-sm leading-relaxed text-foreground/80">{{ $comment->message }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted-foreground">No comments yet. Start the discussion!</p>
    @endif

    {{-- Comment form --}}
    <div class="mt-8">
        <form action="{{ route('blog.comment', $data['id']) }}" method="POST" class="flex flex-col gap-3">
            @csrf
            @guest
                <div class="grid gap-3 md:grid-cols-3">
                    <input type="text" name="name" required class="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Name" />
                    <input type="email" name="email" required class="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Email" />
                    <input type="tel" name="phone" required class="rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Phone" />
                </div>
            @endguest
            <div class="flex gap-2">
                <textarea name="comment" rows="2" required class="flex-1 rounded-div border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none" placeholder="Write a comment..."></textarea>
                <button type="submit" class="cursor-pointer self-end rounded-button bg-primary px-5 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                    Send
                </button>
            </div>
        </form>
    </div>
</div>
