@props(['data' => '', 'colspan' => 1])
@php $data2 = $data; @endphp

<th colspan="{{ $colspan }}" {{ $attributes->merge(['class' => 'p-3 text-left text-sm font-semibold']) }}>
    {{ $data2 ?? '' }}
</th>
