@props([
    'href' => null,
    'class' => '',
])

@if($href)
    <a
        href="{{ $href }}"
        class="cursor-pointer bg-transparent text-primary underline underline-offset-4 transition-colors duration-200 hover:text-primary/80 {{ $class }}"
    >{{ $slot }}</a>
@else
    <button
        type="button"
        class="cursor-pointer border-0 bg-transparent text-primary underline underline-offset-4 transition-colors duration-200 hover:text-primary/80 {{ $class }}"
    >{{ $slot }}</button>
@endif
