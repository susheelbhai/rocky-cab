@props(['items' => []])

<nav {{ $attributes->merge(['class' => 'flex items-center gap-4']) }}>
    @foreach($items as $item)
        <a
            href="{{ $item['href'] ?? '#' }}"
            class="cursor-pointer px-3 py-2 text-sm transition-colors
                {{ ($item['active'] ?? false)
                    ? 'text-foreground font-medium border-b-2 border-primary'
                    : 'text-muted-foreground hover:text-foreground' }}"
        >
            {{ $item['label'] ?? '' }}
        </a>
    @endforeach
</nav>
