@props([
    'data',
    'type' => 'classic',
    'route' => null,
    'filters' => [],
    'buttonLabel' => 'Load More',
])

{{-- Blade always uses classic pagination (page links).
     Infinite scroll and load-more are TSX-only. --}}
{{ $slot }}
@include('components.pagination.classic', ['data' => $data])
