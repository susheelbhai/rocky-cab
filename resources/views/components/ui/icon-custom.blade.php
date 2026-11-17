@props(['name', 'class' => ''])

<span class="inline-flex items-center justify-center {{ $class }}" data-icon="{{ $name }}">
    @if(view()->exists("icons.{$name}"))
        @include("icons.{$name}")
    @else
        <svg
            class="inline-block"
            width="24"
            height="24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <use href="/icons/custom-sprite.svg#{{ $name }}"></use>
        </svg>
    @endif
</span>
