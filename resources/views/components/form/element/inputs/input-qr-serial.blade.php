{{-- input-qr-serial.tsx --}}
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
                    this.error = 'Unable to access camera. Please grant permission.';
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
            },
            onScanned(result) {
                this.value = result;
                this.stopScan();
            }
        }"
    >
        <div class="flex items-center gap-2">
            <input
                type="text"
                id="{{ $name }}"
                name="{{ $name }}"
                x-model="value"
                placeholder="{{ $placeholder ?: 'Enter serial number' }}"
                class="{{ $inputBase }} flex-1"
                {{ $required }}
                {{ $attributes }}
            >
            <button
                type="button"
                @click="startScan()"
                class="cursor-pointer rounded-button border border-border bg-card p-2 text-foreground transition hover:bg-accent"
                title="Scan QR Code"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9V5a2 2 0 012-2h4M15 3h4a2 2 0 012 2v4M21 15v4a2 2 0 01-2 2h-4M9 21H5a2 2 0 01-2-2v-4"/>
                </svg>
            </button>
        </div>

        {{-- Scanner Section --}}
        <div x-show="scanning" x-cloak class="relative mt-2 overflow-hidden rounded-div border border-border bg-background">
            <video x-ref="video" class="h-48 w-full object-cover"></video>
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="h-32 w-32 border-2 border-dashed border-primary"></div>
            </div>
            <div class="absolute bottom-2 left-0 right-0 flex justify-center">
                <button type="button" @click="stopScan()" class="cursor-pointer rounded-button bg-destructive px-3 py-1 text-sm text-destructive-foreground">
                    Cancel
                </button>
            </div>
        </div>

        {{-- Error --}}
        <p x-show="error" x-text="error" class="mt-1 text-sm text-destructive"></p>
    </div>
    @include($__formTheme . '.inputs.partials.field-error')
</div>
