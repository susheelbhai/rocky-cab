{{-- Blog Card v2 — List card (horizontal image + text) --}}
<x-cards.list-card :item="$blog" :href="route('blog.show', $blog->slug)" />
