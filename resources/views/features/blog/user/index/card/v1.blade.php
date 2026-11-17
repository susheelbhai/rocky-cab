{{-- Blog Card v1 — Content card (vertical image + text) --}}
<x-cards.content-card :item="$blog" :href="route('blog.show', $blog->slug)" />
