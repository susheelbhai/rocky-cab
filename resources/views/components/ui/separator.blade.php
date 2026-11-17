@props(['orientation' => 'horizontal', 'class' => ''])

@if($orientation === 'vertical')
    <div class="h-full w-px bg-border {{ $class }}"></div>
@else
    <hr class="border-border {{ $class }}">
@endif
