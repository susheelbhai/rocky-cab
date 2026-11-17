{{-- Reusable QR block. Props: $value (link), $label, $size (px, default 176) --}}
@php $size = $size ?? 176; @endphp
<div class="flex flex-col items-center gap-3">
    <div class="rounded-div border border-border bg-white p-3">
        <img
            src="https://api.qrserver.com/v1/create-qr-code/?size={{ $size }}x{{ $size }}&data={{ urlencode($value) }}"
            width="{{ $size }}" height="{{ $size }}" alt="{{ $label }} download QR code">
    </div>
    <div class="text-sm font-medium text-muted-foreground">{{ $label }}</div>
</div>
