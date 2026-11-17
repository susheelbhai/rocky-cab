@props(['title' => '', 'type' => '', 'size' => 'lg'])

<span class="badge badge-{{ $size }} light badge-{{ $type }}">
    {{ $title }}
</span>
