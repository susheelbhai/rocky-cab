{{-- Blog Card v4 — Row card (compact horizontal with accent bar) --}}
<x-cards.row-card :item="$blog" :href="route('blog.show', $blog->slug)" />
