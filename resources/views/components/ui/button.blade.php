@props([
    'method' => 'post',
    'href' => '',
    'style' => null,
    'confirmTitle' => null,
    'confirmText' => null,
    'confirmButtonText' => null,
    'text' => '',
    'size' => 'small',
    'disabled' => false,
    'data' => [],
])

@php
    // Auto-set style to 'destructive' if method is 'delete' and style is not provided
    $finalStyle = $style ?? ($method === 'delete' ? 'destructive' : 'primary');

    $styleClasses = match($finalStyle) {
        'primary' => 'bg-primary/80 text-primary-foreground hover:bg-primary',
        'secondary' => 'bg-secondary/80 text-secondary-foreground hover:bg-secondary',
        'success' => 'bg-success/80 text-success-foreground hover:bg-success',
        'warning' => 'bg-warning/80 text-warning-foreground hover:bg-warning',
        'destructive' => 'bg-destructive/80 text-destructive-foreground hover:bg-destructive',
        default => 'bg-primary/80 text-primary-foreground hover:bg-primary',
    };

    $sizeClasses = match($size) {
        'small', 'sm' => 'w-fit px-3 py-1 text-sm',
        'medium' => 'w-fit px-4 py-2 text-base',
        'full' => 'w-full px-4 py-2 text-base',
        'lg' => 'w-fit px-6 py-3 text-lg',
        default => 'w-fit px-3 py-1 text-sm',
    };

    $defaultConfirmTitle = $confirmTitle ?? 'Are you sure?';
    $defaultConfirmText = $confirmText ?? "You won't be able to revert this!";
    $defaultConfirmButtonText = $confirmButtonText ?? ($method === 'delete' ? 'Yes, delete it!' : 'Yes, Submit it!');
    $confirmButtonColor = $method === 'delete' ? '#dc2626' : '#3085d6';
@endphp

<div
    x-data="{
        processing: false,
        handleClick() {
            if (this.processing) return;

            Swal.fire({
                title: '{{ $defaultConfirmTitle }}',
                text: '{{ $defaultConfirmText }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '{{ $confirmButtonColor }}',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '{{ $defaultConfirmButtonText }}',
            }).then((result) => {
                if (result.isConfirmed) {
                    this.processing = true;
                    this.$refs.form.submit();
                }
            });
        }
    }"
    class="inline-block"
>
    <form x-ref="form" action="{{ $href }}" method="POST" class="hidden">
        @csrf
        @if($method === 'delete')
            @method('DELETE')
        @elseif($method === 'put')
            @method('PUT')
        @endif
        @foreach($data as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
    </form>

    <button
        type="button"
        x-on:click="handleClick()"
        :disabled="processing || {{ $disabled ? 'true' : 'false' }}"
        class="cursor-pointer items-center rounded-button p-2 text-center transition-colors disabled:cursor-not-allowed disabled:opacity-60 {{ $sizeClasses }} {{ $styleClasses }}"
    >
        @if($text)
            {{ $text }}
        @else
            {{ $slot }}
        @endif
    </button>
</div>
