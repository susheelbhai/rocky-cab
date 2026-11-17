{{-- input-image-multiple.tsx: 3-state (empty/dragging/selected) with design tokens, grid previews + remove --}}
@php
    $__imid = 'imgs_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
@endphp
<div class="mb-4 space-y-1">
    <label for="{{ $__imid }}_ctl" class="{{ $labelClass }}">
        {{ $label }}{!! $requiredMark !!}
    </label>
    <input
        id="{{ $__imid }}_ctl"
        name="{{ $name }}[]"
        type="file"
        accept="image/*"
        multiple
        class="hidden"
        {{ $required }}
        {{ $attributes }}
    >
    <div
        id="{{ $__imid }}_box"
        role="button"
        tabindex="0"
        onclick="document.getElementById('{{ $__imid }}_ctl').click()"
        onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();document.getElementById('{{ $__imid }}_ctl').click();}"
        ondragover="event.preventDefault(); this.classList.add('border-primary','bg-primary/10'); this.classList.remove('border-input-border','bg-input-bg','border-success','bg-success/10');"
        ondragleave="event.preventDefault(); this.classList.remove('border-primary','bg-primary/10'); document.getElementById('{{ $__imid }}_ctl').files&&document.getElementById('{{ $__imid }}_ctl').files.length ? (this.classList.add('border-success','bg-success/10')) : (this.classList.add('border-input-border','bg-input-bg'));"
        ondrop="event.preventDefault(); this.classList.remove('border-primary','bg-primary/10'); var inp=document.getElementById('{{ $__imid }}_ctl'); var src=event.dataTransfer.files; if(src&&src.length){var d=new DataTransfer(); for(var i=0;i<src.length;i++){d.items.add(src[i]);} inp.files=d.files; inp.dispatchEvent(new Event('change'));}"
        class="relative flex w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-div border-2 border-dashed border-input-border bg-input-bg transition-colors hover:bg-input-hover-bg"
        style="min-height: 120px;"
    >
        <div id="{{ $__imid }}_empty" class="px-4 text-center">
            <p class="text-sm font-medium text-muted-foreground">Click or drag to upload multiple images</p>
        </div>
        <div id="{{ $__imid }}_grid" class="hidden w-full px-3 py-2">
            <div id="{{ $__imid }}_previews" class="grid gap-2 overflow-y-auto" style="grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); max-height: 200px;"></div>
            <p class="mt-2 text-center text-xs text-muted-foreground">Click or drag to add more</p>
        </div>
    </div>
    @error($name)
        <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
    @foreach ($errors->keys() as $__errKey)
        @if (str_starts_with($__errKey, $name.'.'))
            @foreach ($errors->get($__errKey) as $__msg)
                <p class="text-sm text-red-600 dark:text-red-400">{{ $__msg }}</p>
            @endforeach
        @endif
    @endforeach
</div>
<script>
    (function() {
        var ctl = document.getElementById('{{ $__imid }}_ctl');
        var box = document.getElementById('{{ $__imid }}_box');
        var emptyEl = document.getElementById('{{ $__imid }}_empty');
        var gridEl = document.getElementById('{{ $__imid }}_grid');
        var previewsEl = document.getElementById('{{ $__imid }}_previews');
        if (!ctl || !box || !emptyEl || !gridEl || !previewsEl) return;

        var files = [];

        function syncInput() {
            var dt = new DataTransfer();
            files.forEach(function(f) { dt.items.add(f); });
            ctl.files = dt.files;
        }

        function render() {
            previewsEl.innerHTML = '';
            if (files.length === 0) {
                emptyEl.classList.remove('hidden');
                gridEl.classList.add('hidden');
                box.classList.remove('border-success', 'bg-success/10');
                box.classList.add('border-input-border', 'bg-input-bg');
            } else {
                emptyEl.classList.add('hidden');
                gridEl.classList.remove('hidden');
                box.classList.remove('border-input-border', 'bg-input-bg', 'border-primary', 'bg-primary/10');
                box.classList.add('border-success', 'bg-success/10');
                files.forEach(function(file, idx) {
                    var wrap = document.createElement('div');
                    wrap.className = 'relative group rounded-div overflow-hidden border border-input-border aspect-square';
                    var img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.className = 'w-full h-full object-cover';
                    img.alt = '';
                    wrap.appendChild(img);
                    var rm = document.createElement('button');
                    rm.type = 'button';
                    rm.className = 'cursor-pointer absolute top-0.5 right-0.5 bg-black/60 hover:bg-destructive text-white text-xs px-1.5 py-0.5 rounded-div opacity-0 group-hover:opacity-100 transition';
                    rm.textContent = '✕';
                    rm.onclick = function(e) {
                        e.stopPropagation();
                        files.splice(idx, 1);
                        syncInput();
                        render();
                    };
                    wrap.appendChild(rm);
                    wrap.onclick = function(e) { e.stopPropagation(); };
                    previewsEl.appendChild(wrap);
                });
            }
        }

        ctl.addEventListener('change', function() {
            if (!ctl.files || !ctl.files.length) return;
            for (var i = 0; i < ctl.files.length; i++) {
                files.push(ctl.files[i]);
            }
            syncInput();
            render();
        });

        render();
    })();
</script>
