@props(['value' => ''])

<p {{ $attributes->merge(['class' => 'mt-1 text-sm text-destructive']) }}>
    {{ $value }}
</p>
