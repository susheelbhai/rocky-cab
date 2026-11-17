{{-- Blog Card v5 — Expandable item (accordion-style) --}}
<x-cards.expandable-item :item="$blog" :href="route('blog.show', $blog->slug)" :index="$idx" />
