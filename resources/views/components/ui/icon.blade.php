@props(['name', 'size' => 24, 'class' => ''])

<svg
    class="inline-block {{ $class }}"
    width="{{ $size }}"
    height="{{ $size }}"
    fill="none"
    stroke="currentColor"
    stroke-width="2"
    stroke-linecap="round"
    stroke-linejoin="round"
>
    <use href="/icons/lucide-sprite.svg#{{ $name }}"></use>
</svg>
