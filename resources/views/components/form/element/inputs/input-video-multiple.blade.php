{{-- input-video-multiple.tsx: 3-state (empty/dragging/selected) with design tokens --}}
<div class="mb-4 space-y-1">
    <label for="{{ $name }}" class="{{ $labelClass }}">
        {{ $label }}{!! $requiredMark !!}
    </label>
    @include($__formTheme . '.inputs.partials.help-tooltip')
    <div
        x-data="{
            files: [],
            previews: [],
            dragging: false,
            addFiles(event) {
                const newFiles = Array.from(event.target.files);
                newFiles.forEach(file => {
                    this.files.push(file);
                    this.previews.push({
                        name: file.name,
                        size: (file.size / (1024 * 1024)).toFixed(2) + ' MB',
                        url: URL.createObjectURL(file)
                    });
                });
                this.syncInput();
            },
            removeFile(index) {
                URL.revokeObjectURL(this.previews[index].url);
                this.files.splice(index, 1);
                this.previews.splice(index, 1);
                this.syncInput();
            },
            syncInput() {
                const dt = new DataTransfer();
                this.files.forEach(file => dt.items.add(file));
                this.$refs.fileInput.files = dt.files;
            },
            handleDrop(event) {
                this.dragging = false;
                const droppedFiles = Array.from(event.dataTransfer.files);
                droppedFiles.forEach(file => {
                    this.files.push(file);
                    this.previews.push({
                        name: file.name,
                        size: (file.size / (1024 * 1024)).toFixed(2) + ' MB',
                        url: URL.createObjectURL(file)
                    });
                });
                this.syncInput();
            }
        }"
    >
        {{-- Upload Area --}}
        <div
            @dragover.prevent="dragging = true"
            @dragleave.prevent="dragging = false"
            @drop.prevent="handleDrop($event)"
            @click="$refs.fileInput.click()"
            class="cursor-pointer rounded-div border-2 border-dashed p-4 text-center transition-colors"
            :class="dragging ? 'border-primary bg-primary/10' : (previews.length > 0 ? 'border-success bg-success/10' : 'border-input-border bg-input-bg hover:bg-input-hover-bg')"
            style="min-height: 120px;"
        >
            <input
                type="file"
                x-ref="fileInput"
                id="{{ $name }}"
                name="{{ $name }}[]"
                accept="video/mp4,video/mpeg,video/webm"
                multiple
                @change="addFiles($event)"
                class="hidden"
                {{ $required }}
                {{ $attributes }}
            >
            <div x-show="previews.length === 0" class="flex flex-col items-center justify-center gap-2">
                <svg class="h-8 w-8 text-muted-foreground" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                </svg>
                <span class="text-sm font-medium text-muted-foreground">Click or drag to upload videos</span>
                <span class="text-xs text-muted-foreground">MP4, MPEG, WebM supported</span>
            </div>
            <div x-show="previews.length > 0" @click.stop class="w-full">
                <p class="text-xs text-muted-foreground text-center mb-2">Click or drag to add more</p>
            </div>
        </div>

        {{-- File Previews --}}
        <div x-show="previews.length > 0" class="mt-3 space-y-2">
            <template x-for="(preview, index) in previews" :key="index">
                <div class="flex items-center gap-3 rounded-div border border-input-border bg-card px-3 py-2">
                    <video :src="preview.url" class="h-12 w-16 rounded object-cover"></video>
                    <div class="flex-1 overflow-hidden">
                        <p class="truncate text-sm text-foreground" x-text="preview.name"></p>
                        <p class="text-xs text-muted-foreground" x-text="preview.size"></p>
                    </div>
                    <button
                        type="button"
                        @click.stop="removeFile(index)"
                        class="cursor-pointer text-muted-foreground hover:text-destructive"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </template>
        </div>
    </div>
    @include($__formTheme . '.inputs.partials.field-error')
</div>
