@props(['data' => '', 'colspan' => 1])
@php $data2 = $data; @endphp

<td colspan="{{ $colspan }}" {{ $attributes->merge(['class' => 'p-3 align-top text-sm text-foreground']) }}>
    {{ $data2 ?? '' }}
    {{ $slot }}
</td>
