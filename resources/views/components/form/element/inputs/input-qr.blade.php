{{-- input-qr.tsx: text input with camera button on right + full-screen scanner overlay --}}
<div class="mb-4 space-y-1">
    <label for="{{ $name }}" class="{{ $labelClass }}">
        {{ $label }}{!! $requiredMark !!}
    </label>
    @include($__formTheme . '.inputs.partials.help-tooltip')
    <div
        x-data="{
            value: '{{ old($name, $value) }}',
            scanning: false,
            error: '',
            async startScan() {
                this.error = '';
                this.scanning = true;
                try {
                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        this.error = 'Camera not supported on this device.';
                        this.scanning = false;
                        return;
                    }
                    const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                    const video = this.$refs.video;
                    video.srcObject = stream;
                    video.play();
                } catch (e) {
                    this.error = 'Camera access denied or not available.';
                    this.scanning = false;
                }
            },
            stopScan() {
                this.scanning = false;
                const video = this.$refs.video;
                if (video && video.srcObject) {
                    video.srcObject.getTracks().forEach(track => track.stop());
                    video.srcObject = null;
                }
            }
        }"
    >
        <div class="relative">
            <input
                type="text"
                id="{{ $name }}"
                name="{{ $name }}"
                x-model="value"
                placeholder="{{ $placeholder ?: 'Scan or enter value' }}"
                class="{{ $inputBase }} pr-14"
                {{ $required }}
                {{ $attributes }}
            >
            <button
                type="button"
                @click="startScan()"
                class="absolute right-0 top-1/2 -translate-y-1/2 flex h-full cursor-pointer items-center border-l border-border bg-muted/50 pl-3 pr-3 text-foreground transition-colors hover:bg-muted hover:text-primary rounded-r-input"
                title="Scan QR code"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9V5a2 2 0 012-2h4M15 3h4a2 2 0 012 2v4M21 15v4a2 2 0 01-2 2h-4M9 21H5a2 2 0 01-2-2v-4"/>
                </svg>
            </button>
        </div>

        {{-- Error --}}
        <p x-show="error" x-text="error" class="mt-1 text-sm text-destructive"></p>

        {{-- Full-screen scanner overlay --}}
        <template x-if="scanning">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/70" @click.self="stopScan()">
                <div class="relative w-full max-w-sm rounded-div bg-card p-4 shadow-lg">
                    <button
                        type="button"
                        @click="stopScan()"
                        class="absolute right-3 top-3 z-10 cursor-pointer text-muted-foreground hover:text-foreground"
                        title="Close scanner"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    <p class="mb-3 text-center text-sm font-medium text-foreground">Point camera at QR code</p>
                    <div class="relative min-h-[280px] overflow-hidden rounded-div bg-muted">
                        <video x-ref="video" class="h-full w-full object-cover"></video>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="h-32 w-32 border-2 border-dashed border-primary"></div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
    @include($__formTheme . '.inputs.partials.field-error')
</div>
