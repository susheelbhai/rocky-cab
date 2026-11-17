{{-- Blog Card v3 — Masonry card (varied heights) --}}
<x-cards.masonry-card :item="$blog" :href="route('blog.show', $blog->slug)" :index="$idx" />
