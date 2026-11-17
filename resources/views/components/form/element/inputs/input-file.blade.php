{{-- input-file.tsx: 3-state (empty/dragging/selected) with design tokens --}}
@php
    $__fid = 'f_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
    $hasExistingFile = filled(old($name, $value));
@endphp
<div class="mb-4 space-y-1">
    <label for="{{ $__fid }}_ctl" class="{{ $labelClass }}">
        {{ $label }}{!! $requiredMark !!}
    </label>
    <div class="space-y-2">
        <input
            id="{{ $__fid }}_ctl"
            name="{{ $name }}"
            type="file"
            class="hidden"
            {{ $required }}
            {{ $attributes }}
        >
        <div
            id="{{ $__fid }}_zone"
            role="button"
            tabindex="0"
            onclick="document.getElementById('{{ $__fid }}_ctl').click()"
            onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();document.getElementById('{{ $__fid }}_ctl').click();}"
            ondragover="event.preventDefault(); this.classList.add('border-primary','bg-primary/10'); this.classList.remove('border-border','bg-muted','border-success','bg-success/10');"
            ondragleave="event.preventDefault(); this.classList.remove('border-primary','bg-primary/10'); document.getElementById('{{ $__fid }}_ctl').files&&document.getElementById('{{ $__fid }}_ctl').files.length ? (this.classList.add('border-success','bg-success/10')) : (this.classList.add('border-border','bg-muted'));"
            ondrop="event.preventDefault(); this.classList.remove('border-primary','bg-primary/10'); var inp=document.getElementById('{{ $__fid }}_ctl'); var f=event.dataTransfer.files; if(f&&f[0]){var d=new DataTransfer(); d.items.add(f[0]); inp.files=d.files; inp.dispatchEvent(new Event('change'));}"
            class="relative flex h-32 w-full max-w-2xl cursor-pointer items-center justify-center overflow-hidden rounded-div border-2 border-dashed transition-colors {{ $hasExistingFile ? 'border-success bg-success/10' : 'border-border bg-muted' }}"
        >
            <div class="px-4 text-center" data-file-label>
                @if ($hasExistingFile)
                    <p class="text-sm font-bold text-foreground">File is selected</p>
                    <p class="mt-1 truncate text-sm text-muted-foreground">{{ old($name, $value) }}</p>
                @else
                    <p class="text-sm font-medium text-muted-foreground">Drag & drop or click to upload</p>
                @endif
            </div>
        </div>
    </div>
    @include($__formTheme . '.inputs.partials.field-error')
</div>
<script>
    (function() {
        var ctl = document.getElementById('{{ $__fid }}_ctl');
        var zone = document.getElementById('{{ $__fid }}_zone');
        if (!ctl || !zone) return;
        ctl.addEventListener('change', function() {
            var label = zone.querySelector('[data-file-label]');
            if (ctl.files && ctl.files[0]) {
                zone.classList.remove('border-border', 'bg-muted', 'border-primary', 'bg-primary/10');
                zone.classList.add('border-success', 'bg-success/10');
                label.innerHTML = '<p class="text-sm font-bold text-foreground">File is selected</p><p class="mt-1 truncate text-sm text-muted-foreground">' + ctl.files[0].name + '</p>';
            } else {
                zone.classList.remove('border-success', 'bg-success/10', 'border-primary', 'bg-primary/10');
                zone.classList.add('border-border', 'bg-muted');
                label.innerHTML = '<p class="text-sm font-medium text-muted-foreground">Drag & drop or click to upload</p>';
            }
        });
    })();
</script>
