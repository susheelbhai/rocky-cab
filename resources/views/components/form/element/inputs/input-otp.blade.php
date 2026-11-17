{{-- input-otp.tsx --}}
<div class="mb-4 space-y-1">
    <label for="{{ $name }}" class="{{ $labelClass }}">
        {{ $label }}{!! $requiredMark !!}
    </label>
    @include($__formTheme . '.inputs.partials.help-tooltip')
    <div
        x-data="{
            digits: ['', '', '', '', '', ''],
            length: {{ $length ?? 6 }},
            get otpValue() {
                return this.digits.join('');
            },
            handleInput(index, event) {
                const value = event.target.value;
                if (!/^\d*$/.test(value)) {
                    event.target.value = '';
                    this.digits[index] = '';
                    return;
                }
                this.digits[index] = value.slice(-1);
                event.target.value = this.digits[index];
                if (value && index < this.length - 1) {
                    this.$refs['digit' + (index + 1)].focus();
                }
            },
            handleKeydown(index, event) {
                if (event.key === 'Backspace' && !this.digits[index] && index > 0) {
                    this.$refs['digit' + (index - 1)].focus();
                }
            },
            handlePaste(event) {
                event.preventDefault();
                const paste = event.clipboardData.getData('text').replace(/\D/g, '').slice(0, this.length);
                for (let i = 0; i < this.length; i++) {
                    this.digits[i] = paste[i] || '';
                }
                const focusIndex = Math.min(paste.length, this.length - 1);
                this.$refs['digit' + focusIndex].focus();
            },
            init() {
                const initial = '{{ old($name, $value) }}';
                if (initial) {
                    for (let i = 0; i < this.length; i++) {
                        this.digits[i] = initial[i] || '';
                    }
                }
            }
        }"
        class="flex items-center gap-2"
    >
        <input type="hidden" name="{{ $name }}" :value="otpValue">
        <template x-for="(digit, index) in digits" :key="index">
            <input
                type="text"
                inputmode="numeric"
                maxlength="1"
                :x-ref="'digit' + index"
                :value="digit"
                @input="handleInput(index, $event)"
                @keydown="handleKeydown(index, $event)"
                @paste="handlePaste($event)"
                class="h-12 w-12 rounded-div border border-border bg-background text-center text-lg font-semibold text-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                {{ $required }}
            >
        </template>
    </div>
    @include($__formTheme . '.inputs.partials.field-error')
</div>
