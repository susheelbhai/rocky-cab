@props(['title' => '', 'type' => 'success', 'size' => 'lg'])

<span class="badge badge-{{ $size }} badge-{{ $type }}">
    {{ $title }}
</span>
