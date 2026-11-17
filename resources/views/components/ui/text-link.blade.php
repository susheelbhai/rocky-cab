@props([
    'href' => '#',
    'class' => '',
])

<a
    href="{{ $href }}"
    class="cursor-pointer text-primary decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current dark:decoration-neutral-500 {{ $class }}"
>{{ $slot }}</a>
